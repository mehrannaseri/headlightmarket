<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Libraries\Seo;
use App\Models\Admin;
use App\Models\MetaTag;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeoPageTest extends TestCase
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
        config(['setting.brand.name' => 'هدلایت مارکت سنندج']);
        foreach (['orders', 'buyers_comments', 'comments'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->integer('status')->default(1);
                $table->timestamps();
                if ($name === 'comments') $table->softDeletes();
            });
        }
        Schema::create('metatags', function (Blueprint $table) {
            $table->id();
            $table->string('flag')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('canonical')->nullable();
            $table->boolean('no_index')->nullable();
            $table->morphs('model');
            $table->timestamps();
        });
        require_once base_path('database/migrations/2026_12_12_000000_add_image_to_metatags_table.php');
        (new \AddImageToMetatagsTable())->up();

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

    public function test_pages_without_a_row_use_their_defaults()
    {
        $html = Seo::page('Home');
        $this->assertStringContainsString('<title>هدلایت مارکت سنندج | فروشگاه تخصصی چراغ و کاسه چراغ خودرو</title>', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow" />', $html);
        $this->assertStringContainsString('js/images/og-headlight.jpg', $html);
        $this->assertSame(1, substr_count($html, '<meta charset="utf-8">'));

        $this->assertStringContainsString('<meta name="robots" content="noindex, follow" />', Seo::page('Cart'));
        // the old string-type calls still work
        $this->assertSame(Seo::page('Blog'), Seo::metaTag('Blog'));
    }

    public function test_row_with_model_id_zero_overrides_the_page()
    {
        MetaTag::create(['model_type' => 'Home', 'model_id' => 0, 'title' => 'خرید چراغ خودرو در {brand}',
            'description' => 'توضیح سفارشی', 'canonical' => 'https://example.com/', 'no_index' => 0, 'image' => 'site/seo-home.jpg']);
        // a row of another page must not leak in
        MetaTag::create(['model_type' => 'Blog', 'model_id' => 0, 'title' => 'عنوان مجله']);

        $html = Seo::page('Home');
        $this->assertStringContainsString('<title>خرید چراغ خودرو در هدلایت مارکت سنندج</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="توضیح سفارشی" />', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://example.com/" />', $html);
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow" />', $html);
        $this->assertStringContainsString('img/site/seo-home.jpg', $html);
    }

    public function test_page_variables_are_filled_in_and_escaped()
    {
        $html = Seo::page('Search', ['q' => '"><script>alert(1)</script>']);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('جستجوی «&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;» | هدلایت مارکت سنندج', $html);

        MetaTag::create(['model_type' => 'Finder', 'model_id' => 0, 'title' => 'چراغ {title} اصل']);
        $this->assertStringContainsString('<title>چراغ پژو ۲۰۶ اصل</title>', Seo::page('Finder', ['title' => 'پژو ۲۰۶']));
    }

    public function test_later_pages_of_a_list_get_their_number_and_own_canonical()
    {
        $request = Request::create('http://localhost/shop', 'GET', ['page' => 3]);
        $this->app->instance('request', $request);
        url()->setRequest($request);

        $html = Seo::page('Shop');
        $this->assertStringContainsString('<title>فروشگاه | هدلایت مارکت سنندج - صفحه 3</title>', $html);
        $this->assertStringContainsString('<link rel="canonical" href="http://localhost/shop?page=3" />', $html);
        // pages that are not lists ignore it
        $this->assertStringNotContainsString('صفحه 3', Seo::page('Offers'));
    }

    public function test_forced_noindex_wins_over_the_panel()
    {
        MetaTag::create(['model_type' => 'Shop', 'model_id' => 0, 'no_index' => 1]);
        $this->assertStringContainsString('content="index, follow"', Seo::page('Shop'));
        $this->assertStringContainsString('content="noindex, follow"', Seo::page('Shop', [], ['noindex' => true]));
    }

    public function test_panel_lists_pages_and_saves_a_page_with_model_id_zero()
    {
        $this->get('/panel/setting')->assertOk()->assertSee('صفحه اصلی')->assertSee('مجله (فهرست مقالات)');
        $this->get('/panel/setting/page/Blog')->assertOk()->assertSee('{brand}');

        $this->post('/panel/setting/page/Blog', ['title' => 'مجله تخصصی {brand}', 'description' => 'آموزش ها', 'index' => '0'])
            ->assertRedirect('/panel/setting')->assertSessionHas('success');
        $row = MetaTag::where('model_type', 'Blog')->sole();
        $this->assertSame(0, (int) $row->model_id);
        $this->assertSame(0, (int) $row->no_index);
        $this->assertStringContainsString('<title>مجله تخصصی هدلایت مارکت سنندج</title>', Seo::page('Blog'));

        // emptying every field drops the row and the page is back on its defaults
        $this->post('/panel/setting/page/Blog', ['title' => '', 'description' => '', 'canonical' => '', 'index' => ''])->assertSessionHas('success');
        $this->assertSame(0, MetaTag::count());
    }

    public function test_panel_rejects_unknown_pages_and_bad_canonicals()
    {
        // the app sends every 404 to its /404 page
        $this->get('/panel/setting/page/Nope')->assertRedirect('/404');
        $this->post('/panel/setting/page/Nope', ['title' => 'x'])->assertRedirect('/404');
        $this->post('/panel/setting/page/Home', ['canonical' => 'not a link'])->assertSessionHasErrors('canonical');
        $this->assertSame(0, MetaTag::count());
    }

    public function test_share_image_is_uploaded_replaced_and_removed()
    {
        $this->post('/panel/setting/page/Home', ['image' => UploadedFile::fake()->image('home.jpg', 1200, 630)]);
        $first = public_path('img/'.MetaTag::sole()->image);
        $this->assertFileExists($first);

        $this->post('/panel/setting/page/Home', ['image' => UploadedFile::fake()->image('home.jpg', 1200, 630)]);
        $this->assertFileDoesNotExist($first);
        $second = public_path('img/'.MetaTag::sole()->image);
        $this->assertFileExists($second);

        $this->post('/panel/setting/page/Home', ['remove_image' => 1]);
        $this->assertFileDoesNotExist($second);
        $this->assertSame(0, MetaTag::count());
    }
}
