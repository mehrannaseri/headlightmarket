<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LightTypeGuideTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('display')->nullable();
            $table->boolean('show_on_filter')->default(0);
            $table->timestamps();
        });
        Schema::create('values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attribute_id');
            $table->string('value');
            $table->string('color')->nullable();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_value', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('value_id');
        });
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_variant_value', function (Blueprint $table) {
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedBigInteger('value_id');
        });

        // an admin already made the attribute and one of its values by hand
        $attribute = DB::table('attributes')->insertGetId(['name' => 'نوع لامپ', 'show_on_filter' => 0]);
        DB::table('values')->insert(['attribute_id' => $attribute, 'value' => 'زنون']);
        require_once base_path('database/migrations/2026_12_12_300000_add_light_type_attribute.php');
        (new \AddLightTypeAttribute())->up();
    }

    private function links()
    {
        preg_match_all('~class="hl-tech__link" href="([^"]+)"~', view('part.home.guide')->render(), $m);
        return array_map('urldecode', $m[1]);
    }

    public function test_migration_adds_the_three_types_to_one_attribute_without_duplicates()
    {
        $this->assertSame(1, DB::table('attributes')->count());
        $values = DB::table('values')->pluck('value', 'code')->all();
        ksort($values);
        $this->assertSame(['halogen' => 'هالوژن', 'led' => 'LED', 'xenon' => 'زنون'], $values);
        // the hand-made value got its code instead of a twin
        $this->assertSame('xenon', DB::table('values')->where('id', 1)->value('code'));
    }

    public function test_cards_search_until_products_carry_the_type()
    {
        foreach ($this->links() as $link)
            $this->assertStringContainsString('/search?q=', $link);
    }

    public function test_card_opens_the_shop_filtered_by_its_type()
    {
        $led = DB::table('values')->where('code', 'led')->value('id');
        $xenon = DB::table('values')->where('code', 'xenon')->value('id');
        DB::table('products')->insert([['id' => 1, 'name' => 'لامپ LED H4', 'deleted_at' => null], ['id' => 2, 'name' => 'لامپ زنون', 'deleted_at' => now()]]);
        DB::table('product_value')->insert(['product_id' => 1, 'value_id' => $led]);
        // an inactive product doesn't count, even through a variant
        DB::table('product_variants')->insert(['id' => 1, 'product_id' => 2]);
        DB::table('product_variant_value')->insert(['product_variant_id' => 1, 'value_id' => $xenon]);

        [$halogenLink, $xenonLink, $ledLink] = $this->links();
        $this->assertStringContainsString('/search?q=', $halogenLink);
        $this->assertStringContainsString('/search?q=', $xenonLink);
        $this->assertStringEndsWith('/shop?value[0]='.$led, $ledLink);
    }

    public function test_renamed_value_keeps_its_link()
    {
        $led = DB::table('values')->where('code', 'led')->value('id');
        DB::table('values')->where('id', $led)->update(['value' => 'ال‌ای‌دی']);
        DB::table('products')->insert(['id' => 1, 'name' => 'لامپ']);
        DB::table('product_value')->insert(['product_id' => 1, 'value_id' => $led]);

        $this->assertStringEndsWith('/shop?value[0]='.$led, $this->links()[2]);
    }
}
