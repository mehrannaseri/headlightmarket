<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Libraries\Helper;
use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RedirectMiddleware::class);
        Schema::create('contact', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('address', 255)->nullable();
            $table->string('email')->nullable();
            $table->text('tel')->nullable();
            $table->text('networks')->nullable();
            $table->string('up_time')->nullable();
            $table->timestamps();
        });
        foreach (['orders', 'buyers_comments', 'comments'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->integer('status')->default(1);
                $table->timestamps();
                if ($name === 'comments') $table->softDeletes();
            });
        }
        DB::table('contact')->insert(['id' => 1, 'address' => 'آدرس موبوپلاس', 'tel' => json_encode(['0870'])]);
        require_once base_path('database/migrations/2026_11_29_000001_add_site_to_contact_table.php');
        (new \AddSiteToContactTable())->up();

        $admin = new Admin(['name' => 'مدیر']);
        $admin->id = 1;
        $admin->full_access = 1;
        $this->actingAs($admin, 'admin');
    }

    public function test_migration_keeps_existing_row_for_moboplus_and_copies_it_for_mobile51()
    {
        $this->assertSame('moboplus', DB::table('contact')->where('id', 1)->value('site'));
        $this->assertSame('آدرس موبوپلاس', DB::table('contact')->where('site', 'mobile51')->value('address'));
        $this->assertSame(2, DB::table('contact')->count());
    }

    public function test_each_site_saves_its_own_row()
    {
        $this->post('/panel/support/contact/save', ['site' => 'mobile51', 'address' => 'آدرس موبایل ۵۱', 'tel' => '0912'])
            ->assertSessionHas('success');

        $this->assertSame('آدرس موبوپلاس', DB::table('contact')->where('site', 'moboplus')->value('address'));
        $this->assertSame('آدرس موبایل ۵۱', DB::table('contact')->where('site', 'mobile51')->value('address'));
        $this->assertSame(2, DB::table('contact')->count());

        $this->get('/panel/support/contact?site=mobile51')->assertOk()->assertSee('آدرس موبایل ۵۱');
        $this->get('/panel/support/contact')->assertOk()->assertSee('آدرس موبوپلاس');
    }

    public function test_invalid_site_is_rejected()
    {
        $this->post('/panel/support/contact/save', ['site' => 'other', 'address' => 'x'])->assertSessionHasErrors('site');
        $this->assertSame(2, DB::table('contact')->count());
    }

    public function test_storefront_uses_moboplus_address()
    {
        DB::table('contact')->where('site', 'mobile51')->update(['address' => 'آدرس موبایل ۵۱']);
        $this->assertStringContainsString('آدرس موبوپلاس', Helper::contact());
        $this->assertStringNotContainsString('آدرس موبایل ۵۱', Helper::contact());
    }
}
