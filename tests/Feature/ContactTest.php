<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Libraries\Helper;
use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RedirectMiddleware::class);
        cache()->forget('contact');
        cache()->forget('result_contact');
        // the table as it was with one row per site
        Schema::create('contact', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('site', 20)->default('moboplus')->unique();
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
        DB::table('contact')->insert([
            ['id' => 1, 'site' => 'mobile51', 'address' => 'آدرس موبایل ۵۱', 'tel' => json_encode(['0871'])],
            ['id' => 2, 'site' => 'moboplus', 'address' => 'آدرس فروشگاه', 'tel' => json_encode(['0870'])],
        ]);
        require_once base_path('database/migrations/2026_12_12_200000_remove_site_from_contact_table.php');
        (new \RemoveSiteFromContactTable())->up();

        $admin = new Admin(['name' => 'مدیر']);
        $admin->id = 1;
        $admin->full_access = 1;
        $this->actingAs($admin, 'admin');
    }

    public function test_migration_keeps_only_the_row_the_storefront_showed()
    {
        $this->assertFalse(Schema::hasColumn('contact', 'site'));
        $this->assertSame(['آدرس فروشگاه'], DB::table('contact')->pluck('address')->all());
    }

    public function test_panel_has_no_site_choice_and_saves_the_single_row()
    {
        $this->get('/panel/support/contact')->assertOk()->assertSee('آدرس فروشگاه')
            ->assertDontSee('موبایل ۵۱')->assertDontSee('آدرس برای سایت');

        $this->post('/panel/support/contact/save', ['address' => 'آدرس جدید سنندج', 'tel' => '0870,0912'])->assertSessionHas('success');
        $this->assertSame(1, DB::table('contact')->count());
        $this->assertSame(['0870', '0912'], json_decode(DB::table('contact')->value('tel'), true));
        $this->assertStringContainsString('آدرس جدید سنندج', Helper::contact());
    }

    public function test_first_save_creates_the_row()
    {
        DB::table('contact')->delete();
        $this->post('/panel/support/contact/save', ['address' => 'آدرس اول'])->assertSessionHas('success');
        $this->assertSame(['آدرس اول'], DB::table('contact')->pluck('address')->all());
    }
}
