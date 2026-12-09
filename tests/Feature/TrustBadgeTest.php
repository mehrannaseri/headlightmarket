<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Models\Admin;
use App\Models\TrustBadge;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TrustBadgeTest extends TestCase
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
        require_once base_path('database/migrations/2026_12_09_100000_create_trust_badges_table.php');
        (new \CreateTrustBadgesTable())->up();
        TrustBadge::forgetCache();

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

    public function test_migration_brings_over_the_footer_badges()
    {
        $this->assertSame(['نماد اعتماد الکترونیکی', 'بیت پی'], TrustBadge::active()->pluck('title')->all());
        $this->assertSame(5, TrustBadge::count());
    }

    public function test_footer_shows_only_active_badges_in_order()
    {
        $html = view('part.trust-badges')->render();
        $this->assertStringContainsString('trustseal.enamad.ir/?id=7716723', $html);
        $this->assertStringContainsString('img/site/bitpay-trusted-logo.svg', $html);
        $this->assertStringNotContainsString('samandehi', $html);
        $this->assertStringNotContainsString('zarinpal', $html);
        $this->assertLessThan(strpos($html, 'bitpay'), strpos($html, 'enamad'));

        // bitpay opens in a popup, enamad in a tab
        $this->assertSame(1, substr_count($html, 'window.open'));
    }

    public function test_code_badges_are_printed_as_is()
    {
        TrustBadge::where('title', 'زرین پال')->update(['status' => 1]);
        TrustBadge::forgetCache();
        $this->assertStringContainsString('<script src="https://www.zarinpal.com/webservice/TrustCode" type="text/javascript"></script>', view('part.trust-badges')->render());
    }

    public function test_footer_column_is_left_out_without_active_badges()
    {
        TrustBadge::query()->update(['status' => 0]);
        TrustBadge::forgetCache();
        $this->assertSame('', trim(view('part.trust-badges')->render()));
    }

    public function test_panel_adds_edits_and_removes_badges()
    {
        $this->get('/panel/trust-badges')->assertOk()->assertSee('نماد اعتماد الکترونیکی')->assertSee('زرین پال');

        $this->post('/panel/trust-badges', [
            'title' => 'نماد اینماد جدید', 'type' => 'code', 'position' => 0, 'status' => 1,
            'code' => "<a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=1&Code=x'><img src='https://trustseal.enamad.ir/logo.aspx?id=1&Code=x'></a>",
        ])->assertSessionHas('success');
        $badge = TrustBadge::where('title', 'نماد اینماد جدید')->firstOrFail();
        $this->assertSame('نماد اینماد جدید', TrustBadge::visible()->first()->title);

        $this->post('/panel/trust-badges/'.$badge->id, [
            'title' => 'ساماندهی', 'type' => 'image', 'image_url' => 'https://logo.samandehi.ir/logo.aspx?id=1',
            'link' => 'https://logo.samandehi.ir/Verify.aspx?id=1', 'popup' => 1, 'position' => 9,
        ])->assertSessionHas('success');
        $badge->refresh();
        $this->assertSame('https://logo.samandehi.ir/logo.aspx?id=1', $badge->image_url);
        $this->assertTrue($badge->popup);
        $this->assertFalse($badge->status);
        $this->assertNotContains('ساماندهی', TrustBadge::visible()->pluck('title')->all());

        $this->post('/panel/trust-badges/'.$badge->id.'/remove')->assertSessionHas('success');
        $this->assertSame(5, TrustBadge::count());
    }

    public function test_image_badge_needs_a_picture_and_code_badge_needs_code()
    {
        $this->post('/panel/trust-badges', ['title' => 'بدون تصویر', 'type' => 'image', 'link' => 'https://example.com'])->assertSessionHasErrors('image');
        $this->post('/panel/trust-badges', ['title' => 'بدون کد', 'type' => 'code'])->assertSessionHasErrors('code');
        $this->post('/panel/trust-badges', ['title' => 'لینک بد', 'type' => 'image', 'image_url' => 'not a link'])->assertSessionHasErrors('image_url');
        $this->assertSame(5, TrustBadge::count());
    }

    public function test_uploaded_image_is_replaced_and_removed_but_shared_images_are_kept()
    {
        $this->post('/panel/trust-badges', ['title' => 'مجوز', 'type' => 'image', 'image' => UploadedFile::fake()->image('licence.png', 70, 80), 'status' => 1]);
        $badge = TrustBadge::where('title', 'مجوز')->firstOrFail();
        $first = public_path('img/'.$badge->image);
        $this->assertFileExists($first);

        $this->post('/panel/trust-badges/'.$badge->id, ['title' => 'مجوز', 'type' => 'image', 'image' => UploadedFile::fake()->image('licence.png', 70, 80), 'status' => 1]);
        $second = public_path('img/'.$badge->refresh()->image);
        $this->assertFileDoesNotExist($first);
        $this->assertFileExists($second);

        $this->post('/panel/trust-badges/'.$badge->id.'/remove');
        $this->assertFileDoesNotExist($second);

        // the seeded badges point at images the site still ships; deleting them keeps the files
        File::put(public_path('img/site/ENAMAD.png'), 'png');
        $enamad = TrustBadge::where('image', 'site/ENAMAD.png')->firstOrFail();
        $this->post('/panel/trust-badges/'.$enamad->id.'/remove');
        $this->assertFileExists(public_path('img/site/ENAMAD.png'));
    }
}
