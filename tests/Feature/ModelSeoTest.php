<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Libraries\Seo;
use App\Models\Admin;
use App\Models\Category;
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ModelSeoTest extends TestCase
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
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('status')->default(1);
            $table->integer('in_menu')->default(0);
            $table->timestamps();
        });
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

    private function product($name, MetaTag $metaTag = null)
    {
        $product = new Product(['name' => $name]);
        $product->id = 5;
        $product->setRelation('metaTag', $metaTag);
        $product->setRelation('files', collect());
        return $product;
    }

    private function save(Tag $tag, array $fields, array $files = [])
    {
        $request = Request::create('/', 'POST', $fields, [], $files);
        $tag->saveMetaTag($request);
        return $tag->metaTag->fresh();
    }

    public function test_every_model_uses_its_defaults_with_its_name()
    {
        $html = Seo::metaTag(Product::class, 5, $this->product('چراغ جلو 206'));
        $this->assertStringContainsString('<title>قیمت و خرید چراغ جلو 206 | هدلایت مارکت سنندج</title>', $html);
        $this->assertStringContainsString('content="index, follow"', $html);
        $this->assertStringContainsString('og:type" content="website"', $html);
        $this->assertStringContainsString('js/images/og-headlight.jpg', $html);

        $tag = new Tag(['title' => 'LED']);
        $tag->id = 2;
        $tag->setRelation('metaTag', null);
        $this->assertStringContainsString('<title>LED | هدلایت مارکت سنندج</title>', Seo::metaTag(Tag::class, 2, $tag));
    }

    public function test_panel_values_override_with_the_same_rules_as_static_pages()
    {
        $metaTag = new MetaTag(['title' => '{name} اورجینال | {brand}', 'description' => 'چراغ "LED" برای {name}',
            'canonical' => 'https://example.com/p', 'no_index' => 0, 'image' => 'site/seo-x.jpg']);
        $html = Seo::metaTag(Product::class, 5, $this->product('چراغ عقب', $metaTag));

        $this->assertStringContainsString('<title>چراغ عقب اورجینال | هدلایت مارکت سنندج</title>', $html);
        $this->assertStringContainsString('content="چراغ &quot;LED&quot; برای چراغ عقب"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://example.com/p" />', $html);
        // one robots wording everywhere
        $this->assertStringContainsString('content="noindex, follow"', $html);
        $this->assertStringContainsString('img/site/seo-x.jpg', $html);
    }

    public function test_paginated_model_pages_get_their_number()
    {
        $request = Request::create('http://localhost/products/x', 'GET', ['page' => 2]);
        $this->app->instance('request', $request);
        url()->setRequest($request);

        $category = new Category(['title' => 'چراغ جلو']);
        $category->id = 1;
        $category->setRelation('metaTag', null);
        $category->setRelation('file', null);
        $html = Seo::metaTag(Category::class, 1, $category);
        $this->assertStringContainsString('<title>قیمت و خرید چراغ جلو | هدلایت مارکت سنندج - صفحه 2</title>', $html);
        $this->assertStringContainsString('href="http://localhost/products/x?page=2"', $html);
        // a product page is not a list
        $this->assertStringNotContainsString('صفحه 2', Seo::metaTag(Product::class, 5, $this->product('چراغ')));
    }

    public function test_saving_fills_every_field_and_makes_a_missing_flag_from_the_name()
    {
        $tag = Tag::create(['title' => 'لامپ / زنون  H7']);
        $row = $this->save($tag, ['flag' => '', 'meta_title' => ' عنوان ', 'description' => 'توضیح', 'canonical' => 'https://example.com', 'meta_index' => '0']);

        $this->assertSame('لامپ-زنون-H7', $row->flag);
        $this->assertSame('عنوان', $row->title);
        $this->assertSame(0, (int) $row->no_index);
        $this->assertFalse($tag->isIndexable());

        // the next tag with the same name is numbered; a typed flag keeps its words joined by dashes
        $other = Tag::create(['title' => 'لامپ زنون H7']);
        $this->assertSame('لامپ-زنون-H7-2', $this->save($other, [])->flag);
        $this->assertSame('زنون-اصل', $this->save($other, ['flag' => Tag::normalizeFlag(' زنون اصل ')])->flag);

        // emptying the fields goes back to the defaults
        $row = $this->save($tag, ['flag' => 'لامپ-زنون-H7']);
        $this->assertNull($row->title);
        $this->assertNull($row->no_index);
        $this->assertTrue($tag->fresh()->isIndexable());
    }

    public function test_flag_is_unique_per_kind_of_page()
    {
        $tag = Tag::create(['title' => 'زنون']);
        $this->save($tag, []);
        MetaTag::create(['model_type' => Product::class, 'model_id' => 9, 'flag' => 'لامپ']);

        $this->assertTrue(Validator::make(['flag' => 'زنون'], Tag::seoRules())->fails());
        $this->assertTrue(Validator::make(['flag' => 'زنون'], Tag::seoRules($tag))->passes(), 'its own flag');
        $this->assertTrue(Validator::make(['flag' => 'لامپ'], Tag::seoRules())->passes(), 'a product may use the same word');
        $this->assertTrue(Validator::make(['canonical' => 'not a link'], Tag::seoRules())->fails());
    }

    public function test_share_image_is_uploaded_replaced_and_removed()
    {
        $tag = Tag::create(['title' => 'زنون']);
        $first = public_path('img/'.$this->save($tag, [], ['meta_image' => UploadedFile::fake()->image('a.jpg', 1200, 630)])->image);
        $this->assertFileExists($first);

        $second = public_path('img/'.$this->save($tag, [], ['meta_image' => UploadedFile::fake()->image('b.jpg', 1200, 630)])->image);
        $this->assertFileDoesNotExist($first);
        $this->assertFileExists($second);

        $this->assertNull($this->save($tag, ['meta_image_remove' => 1])->image);
        $this->assertFileDoesNotExist($second);
    }

    public function test_panel_tag_form_saves_seo_through_the_shared_fields()
    {
        $this->post('/panel/tags/new', ['title' => 'هدلایت LED', 'meta_title' => 'تگ {name}', 'meta_index' => '1'])->assertRedirect();
        $tag = Tag::with('metaTag')->where('title', 'هدلایت LED')->firstOrFail();
        $this->assertSame('هدلایت-LED', $tag->metaTag->flag);
        $this->assertSame(1, (int) $tag->metaTag->no_index);

        $this->get('/panel/tags/edit/page/'.$tag->id)->assertOk()->assertSee('{name}')->assertSee('noindex');

        // a second tag can't take the first one's url
        $other = Tag::create(['title' => 'دیگر']);
        $this->post('/panel/tags/update/page/'.$other->id, ['title' => 'دیگر', 'flag' => 'هدلایت LED'])->assertSessionHasErrors('flag');
    }

    public function test_unknown_tag_url_is_a_404_not_an_error()
    {
        // the app sends every 404 to its /404 page
        $this->get('/tag/no-such-tag')->assertRedirect('/404');
    }
}
