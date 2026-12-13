<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Libraries\SchemaGenerator;
use App\Models\MetaTag;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StructuredDataTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['setting.brand.name' => 'هدلایت مارکت سنندج', 'setting.product_settlement_ratio' => 1, 'setting.shipping_cost' => 0]);
        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->unsignedBigInteger('value')->nullable();
            $table->string('detail')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
        });
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('value');
            $table->timestamp('expire_at')->nullable();
            $table->timestamps();
        });
        Schema::create('contact', function (Blueprint $table) {
            $table->id();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->text('tel')->nullable();
            $table->string('sender_phone')->nullable();
            $table->timestamps();
        });
        Schema::create('socials', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('link')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });
    }

    private function ldJson($script)
    {
        $this->assertStringStartsWith('<script type="application/ld+json">', $script);
        return json_decode(substr($script, strlen('<script type="application/ld+json">'), -strlen('</script>')), true);
    }

    private function product(array $attributes = [], $price = 500000)
    {
        $product = new Product($attributes + ['name' => 'چراغ جلو 206', 'quantity' => 3, 'model' => 'HL-206']);
        $product->id = 7;
        $product->setRelation('metaTag', new MetaTag(['flag' => 'چراغ-جلو-206']));
        $product->setRelation('variant_attributes', collect());
        if ($price !== null)
            DB::table('prices')->insert(['product_id' => 7, 'value' => $price]);
        return $product;
    }

    public function test_product_price_goes_out_in_rials_with_its_real_stock()
    {
        $data = $this->ldJson(SchemaGenerator::product($this->product(), 'MZM', [], ['sum' => 0, 'count' => 0]));

        $this->assertSame('Offer', $data['offers']['@type']);
        $this->assertSame(5000000, $data['offers']['price']);
        $this->assertSame('IRR', $data['offers']['priceCurrency']);
        $this->assertSame('https://schema.org/InStock', $data['offers']['availability']);
        $this->assertSame('IR', $data['offers']['hasMerchantReturnPolicy']['applicableCountry']);
        $this->assertSame(['@type' => 'Brand', 'name' => 'MZM'], $data['brand']);
        $this->assertSame('HL-206', $data['sku']);
        $this->assertArrayNotHasKey('priceValidUntil', $data['offers']);

        $soldOut = $this->ldJson(SchemaGenerator::product($this->product(['quantity' => 0], null), '', [], ['sum' => 0, 'count' => 0]));
        $this->assertSame('https://schema.org/OutOfStock', $soldOut['offers']['availability']);
    }

    public function test_no_invented_ratings_brands_or_prices()
    {
        $data = $this->ldJson(SchemaGenerator::product($this->product([], null), '', [], ['sum' => 0, 'count' => 0]));
        $this->assertArrayNotHasKey('aggregateRating', $data);
        $this->assertArrayNotHasKey('brand', $data);
        $this->assertArrayNotHasKey('offers', $data, 'a product without a price has no offer');

        $rated = $this->ldJson(SchemaGenerator::product($this->product(), '', [], ['sum' => 4.25, 'count' => 3]));
        $this->assertSame(['@type' => 'AggregateRating', 'ratingValue' => 4.3, 'ratingCount' => 3, 'bestRating' => 5, 'worstRating' => 1], $rated['aggregateRating']);
    }

    public function test_discount_end_is_how_long_the_price_holds()
    {
        DB::table('discounts')->insert(['product_id' => 7, 'value' => 10, 'expire_at' => now()->addDays(5)]);
        $data = $this->ldJson(SchemaGenerator::product($this->product(), '', [], ['sum' => 0, 'count' => 0]));
        $this->assertSame(4500000, $data['offers']['price']);
        $this->assertSame(now()->addDays(5)->format('Y-m-d'), $data['offers']['priceValidUntil']);
    }

    public function test_product_list_is_a_real_list_of_links()
    {
        $products = collect([$this->product([], null), tap($this->product(['name' => 'چراغ عقب'], null), function ($p) {
            $p->id = 8;
            $p->setRelation('metaTag', new MetaTag(['flag' => 'چراغ-عقب']));
        })]);
        $data = $this->ldJson(SchemaGenerator::list($products));
        $this->assertSame([1, 2], array_column($data['itemListElement'], 'position'));
        $this->assertStringEndsWith('/product/چراغ-عقب', $data['itemListElement'][1]['url']);
        $this->assertSame('', SchemaGenerator::list(collect()));
    }

    public function test_store_is_a_local_shop_once_its_address_is_set()
    {
        $this->assertSame('Organization', $this->ldJson(SchemaGenerator::organization())['@type']);

        DB::table('contact')->insert(['address' => 'بلوار کردستان', 'tel' => json_encode(['08733334444'])]);
        DB::table('socials')->insert([['link' => 'https://instagram.com/headlight'], ['link' => 'not a url']]);
        $data = $this->ldJson(SchemaGenerator::organization());
        $this->assertSame('AutoPartsStore', $data['@type']);
        $this->assertSame('بلوار کردستان', $data['address']['streetAddress']);
        $this->assertSame('08733334444', $data['telephone']);
        $this->assertSame(['https://instagram.com/headlight'], $data['sameAs']);
    }

    public function test_faq_text_from_the_panel_cannot_break_out_of_the_script()
    {
        $script = SchemaGenerator::faq([['question' => 'گارانتی دارد؟', 'answer' => 'بله</script><script>alert(1)</script>'], ['question' => '', 'answer' => 'x']]);
        $this->assertStringNotContainsString('</script><script>', $script);
        $data = $this->ldJson($script);
        $this->assertCount(1, $data['mainEntity']);
        $this->assertSame('بله</script><script>alert(1)</script>', $data['mainEntity'][0]['acceptedAnswer']['text']);
        $this->assertSame('', SchemaGenerator::faq([]));
    }

    public function test_unknown_address_is_a_real_404_and_robots_points_at_the_sitemap()
    {
        $this->stubNotFoundPage();
        $this->withoutMiddleware(RedirectMiddleware::class);

        $this->get('/no-such-page')->assertStatus(404)->assertSee('یافت نشد');
        $this->get('/404')->assertStatus(404);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /panel')->assertSee('Sitemap: '.url('sitemap.xml'));
    }
}
