<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A product can now vary by several attributes at once (e.g. color + socket).
 *
 * product_variant_attributes  the attributes a product varies by, in display order
 * product_variants            one row per combination of values, holds the stock
 * product_variant_value       the values (one per attribute) that make up a variant
 * prices.variant_id           price history of a variant (replaces prices.value_id)
 * cart_items.variant_id       the variant that was bought (replaces cart_items.value_id)
 *
 * Existing single-attribute data (products.variable_attribute / value_id) is converted
 * into one-value variants before the old columns are dropped.
 */
class CreateProductVariantsTables extends Migration
{
    public function up()
    {
        Schema::table('attributes', function (Blueprint $table) {
            // how the product page shows the values: button | color | select
            $table->string('display', 10)->default('button')->after('name');
        });

        Schema::table('values', function (Blueprint $table) {
            // swatch color (#rrggbb) for attributes displayed as color
            $table->string('color', 7)->nullable()->after('value');
        });

        Schema::create('product_variant_attributes', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedTinyInteger('position')->default(0);
            $table->primary(['product_id', 'attribute_id']);
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('attribute_id')->references('id')->on('attributes')->onDelete('cascade');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            // sorted value ids joined by "-", identifies the combination within the product
            $table->string('combination', 191);
            $table->unsignedBigInteger('quantity')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['product_id', 'combination']);
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });

        Schema::create('product_variant_value', function (Blueprint $table) {
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedBigInteger('value_id');
            $table->primary(['product_variant_id', 'value_id']);
            $table->foreign('product_variant_id')->references('id')->on('product_variants')->onDelete('cascade');
            $table->foreign('value_id')->references('id')->on('values');
        });

        Schema::table('prices', function (Blueprint $table) {
            $table->unsignedBigInteger('variant_id')->nullable()->after('product_id');
            $table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('cascade');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->unsignedBigInteger('variant_id')->nullable()->after('product_id');
            $table->foreign('variant_id')->references('id')->on('product_variants');
        });

        $this->convertSingleAttributeVariants();

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['variable_attribute']);
            $table->dropColumn('variable_attribute');
        });

        Schema::table('prices', function (Blueprint $table) {
            $table->dropForeign(['value_id']);
            $table->dropColumn(['value_id', 'quantity']);
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['value_id']);
            $table->dropColumn('value_id');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('variable_attribute')->after('status')->nullable();
            $table->foreign('variable_attribute')->references('id')->on('attributes')->onDelete('cascade');
        });

        Schema::table('prices', function (Blueprint $table) {
            $table->unsignedBigInteger('value_id')->after('product_id')->nullable();
            $table->unsignedBigInteger('quantity')->after('value_id')->default(0);
            $table->foreign('value_id')->references('id')->on('values')->onDelete('cascade');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->unsignedBigInteger('value_id')->nullable()->after('product_id');
            $table->foreign('value_id')->references('id')->on('values')->onDelete('no action');
        });

        // only single-attribute variants can be expressed in the old structure
        $single = DB::table('product_variant_value')
            ->select('product_variant_id', DB::raw('MIN(value_id) as value_id'))
            ->groupBy('product_variant_id')->havingRaw('COUNT(*) = 1')
            ->pluck('value_id', 'product_variant_id');

        foreach (DB::table('product_variants')->whereIn('id', $single->keys())->get() as $variant) {
            $valueId = $single[$variant->id];
            DB::table('prices')->where('variant_id', $variant->id)
                ->update(['value_id' => $valueId, 'quantity' => $variant->quantity]);
            DB::table('cart_items')->where('variant_id', $variant->id)->update(['value_id' => $valueId]);
        }

        foreach (DB::table('product_variant_attributes')->orderByDesc('position')->get() as $row) {
            DB::table('products')->where('id', $row->product_id)->update(['variable_attribute' => $row->attribute_id]);
        }

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['variant_id']);
            $table->dropColumn('variant_id');
        });

        Schema::table('prices', function (Blueprint $table) {
            $table->dropForeign(['variant_id']);
            $table->dropColumn('variant_id');
        });

        Schema::dropIfExists('product_variant_value');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_variant_attributes');

        Schema::table('values', function (Blueprint $table) {
            $table->dropColumn('color');
        });

        Schema::table('attributes', function (Blueprint $table) {
            $table->dropColumn('display');
        });
    }

    private function convertSingleAttributeVariants()
    {
        $now = Carbon::now();

        foreach (DB::table('products')->whereNotNull('variable_attribute')->get(['id', 'variable_attribute']) as $product) {
            DB::table('product_variant_attributes')->insert([
                'product_id' => $product->id,
                'attribute_id' => $product->variable_attribute,
                'position' => 0,
            ]);
        }

        // every (product, value) pair ever priced or bought becomes a variant;
        // pairs without an active price row are kept as deleted variants for order history
        $pairs = DB::table('prices')->whereNotNull('value_id')->select('product_id', 'value_id')
            ->union(DB::table('cart_items')->whereNotNull('value_id')->select('product_id', 'value_id'))
            ->get();

        foreach ($pairs as $pair) {
            $active = DB::table('prices')->where('product_id', $pair->product_id)
                ->where('value_id', $pair->value_id)->whereNull('end_at')->orderByDesc('id')->first();

            $variantId = DB::table('product_variants')->insertGetId([
                'product_id' => $pair->product_id,
                'combination' => (string) $pair->value_id,
                'quantity' => $active ? $active->quantity : 0,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => $active ? null : $now,
            ]);
            DB::table('product_variant_value')->insert([
                'product_variant_id' => $variantId,
                'value_id' => $pair->value_id,
            ]);

            DB::table('prices')->where('product_id', $pair->product_id)->where('value_id', $pair->value_id)
                ->update(['variant_id' => $variantId]);
            DB::table('cart_items')->where('product_id', $pair->product_id)->where('value_id', $pair->value_id)
                ->update(['variant_id' => $variantId]);
        }
    }
}
