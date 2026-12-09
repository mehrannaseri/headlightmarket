<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Models\Admin;
use App\Models\FloatingContact;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FloatingContactTest extends TestCase
{
    private $publicPath;

    protected function setUp(): void
    {
        parent::setUp();
        // uploads land in a throwaway public folder
        $this->publicPath = sys_get_temp_dir().'/headlight-public-'.uniqid();
        File::makeDirectory($this->publicPath.'/img/site', 0777, true);
        $this->app->instance('path.public', $this->publicPath);
        $this->withoutMiddleware(RedirectMiddleware::class);
        foreach (['orders', 'buyers_comments', 'comments'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->integer('status')->default(1);
                $table->timestamps();
                if ($name === 'comments') $table->softDeletes();
            });
        }
        require_once base_path('database/migrations/2026_12_09_000000_create_floating_contacts_table.php');
        (new \CreateFloatingContactsTable())->up();
        FloatingContact::forgetCache();

        $admin = new Admin(['name' => 'مدیر']);
        $admin->id = 1;
        $admin->full_access = 1;
        $this->actingAs($admin, 'admin');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicPath);
        parent::tearDown();
    }

    public function test_migration_keeps_the_footer_whatsapp_number()
    {
        $contact = FloatingContact::sole();
        $this->assertSame('whatsapp', $contact->type);
        $this->assertSame('https://wa.me/'.config('setting.whatsapp'), $contact->url);
    }

    public function test_links_are_built_from_numbers_ids_and_full_links()
    {
        $url = function ($type, $value) { return (new FloatingContact(['type' => $type, 'value' => $value]))->url; };

        $this->assertSame('https://wa.me/989121234567', $url('whatsapp', '0912 123 4567'));
        $this->assertSame('https://wa.me/989121234567', $url('whatsapp', '۰۹۱۲۱۲۳۴۵۶۷'));
        $this->assertSame('https://wa.me/989121234567', $url('whatsapp', '+98 912 123 4567'));
        $this->assertSame('https://t.me/headlight', $url('telegram', '@headlight'));
        $this->assertSame('https://t.me/+989121234567', $url('telegram', '09121234567'));
        $this->assertSame('https://rubika.ir/headlight', $url('rubika', '@headlight'));
        $this->assertSame('https://ble.ir/headlight', $url('bale', 'headlight'));
        $this->assertSame('https://eitaa.com/headlight', $url('eitaa', 'headlight'));
        $this->assertSame('tel:08733334444', $url('phone', '087-3333 4444'));
        $this->assertSame('https://example.com/x', $url('link', 'example.com/x'));
        $this->assertSame('https://ble.ir/join/abc', $url('bale', 'https://ble.ir/join/abc'));
    }

    public function test_panel_adds_edits_and_removes_buttons()
    {
        $this->get('/panel/support/floating')->assertOk()->assertSee('پشتیبانی واتساپ');

        $this->post('/panel/support/floating', ['type' => 'rubika', 'value' => '@headlight', 'position' => 2, 'status' => 1])
            ->assertSessionHas('success');
        $rubika = FloatingContact::where('type', 'rubika')->firstOrFail();
        $this->assertSame('روبیکا', $rubika->label);
        $this->assertTrue($rubika->status);

        $this->post('/panel/support/floating/'.$rubika->id, ['type' => 'bale', 'value' => 'headlight', 'title' => 'پشتیبانی بله', 'position' => 3])
            ->assertSessionHas('success');
        $rubika->refresh();
        $this->assertSame('https://ble.ir/headlight', $rubika->url);
        $this->assertSame('پشتیبانی بله', $rubika->label);
        $this->assertFalse($rubika->status);

        $this->post('/panel/support/floating/'.$rubika->id.'/remove')->assertSessionHas('success');
        $this->assertSame(1, FloatingContact::count());
    }

    public function test_invalid_type_and_empty_value_are_rejected()
    {
        $this->post('/panel/support/floating', ['type' => 'myspace', 'value' => ''])->assertSessionHasErrors(['type', 'value']);
        $this->assertSame(1, FloatingContact::count());
    }

    public function test_uploaded_icon_is_replaced_and_removed_with_the_button()
    {
        $this->post('/panel/support/floating', ['type' => 'eitaa', 'value' => 'headlight', 'icon' => UploadedFile::fake()->image('eitaa.png', 64, 64), 'status' => 1]);
        $contact = FloatingContact::where('type', 'eitaa')->firstOrFail();
        $first = public_path('img/'.$contact->icon);
        $this->assertFileExists($first);

        $this->post('/panel/support/floating/'.$contact->id, ['type' => 'eitaa', 'value' => 'headlight', 'remove_icon' => 1, 'status' => 1]);
        $this->assertNull($contact->refresh()->icon);
        $this->assertFileDoesNotExist($first);

        $this->post('/panel/support/floating/'.$contact->id, ['type' => 'eitaa', 'value' => 'headlight', 'icon' => UploadedFile::fake()->image('eitaa.png', 64, 64), 'status' => 1]);
        $second = public_path('img/'.$contact->refresh()->icon);
        $this->assertFileExists($second);

        $this->post('/panel/support/floating/'.$contact->id.'/remove');
        $this->assertFileDoesNotExist($second);
    }

    public function test_site_shows_one_button_directly_and_folds_several_behind_a_toggle()
    {
        $html = view('part.floating-contacts')->render();
        $this->assertStringContainsString('https://wa.me/'.config('setting.whatsapp'), $html);
        $this->assertStringNotContainsString('hl-fab__toggle', $html);

        $this->post('/panel/support/floating', ['type' => 'telegram', 'value' => 'headlight', 'status' => 1]);
        $this->post('/panel/support/floating', ['type' => 'bale', 'value' => 'headlight']);
        $html = view('part.floating-contacts')->render();
        $this->assertStringContainsString('hl-fab__toggle', $html);
        $this->assertStringContainsString('https://t.me/headlight', $html);
        $this->assertStringNotContainsString('https://ble.ir/headlight', $html, 'inactive buttons stay hidden');

        FloatingContact::query()->update(['status' => 0]);
        FloatingContact::forgetCache();
        $this->assertSame('', trim(view('part.floating-contacts')->render()));
    }
}
