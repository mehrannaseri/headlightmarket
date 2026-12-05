<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Part types duplicated categories, so they are dropped: the vehicle finder now offers the
 * categories marked "in_finder" (a category also covers its subcategories).
 * Products that had a part type are put in the category of the same name (created if missing).
 */
class ReplacePartTypesWithCategories extends Migration
{
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('in_finder')->default(0)->after('selected');
        });

        $now = Carbon::now();
        foreach (DB::table('part_types')->orderBy('position')->get() as $type) {
            $productIds = DB::table('products')->where('part_type_id', $type->id)->pluck('id');
            $category = DB::table('categories')->where('title', $type->name)->first();
            if (! $category && $productIds->isEmpty())
                continue;

            if ($category) {
                $categoryId = $category->id;
                if ($type->status)
                    DB::table('categories')->where('id', $categoryId)->update(['in_finder' => 1]);
            }
            else {
                // new top-level category, coded after the last one (same rule as Helper::coding)
                $last = DB::table('categories')->whereNull('parent_id')->orderByDesc('id')->value('coding');
                $categoryId = DB::table('categories')->insertGetId([
                    'title' => $type->name,
                    'coding' => $last ? (string) ((int) $last + 1) : '10',
                    'in_finder' => $type->status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                DB::table('metatags')->insert([
                    'flag' => str_replace(' ', '-', $type->name),
                    'title' => $type->name,
                    'model_type' => 'App\Models\Category',
                    'model_id' => $categoryId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $linked = DB::table('category_product')->where('category_id', $categoryId)->pluck('product_id');
            DB::table('category_product')->insert($productIds->diff($linked)->map(function ($productId) use ($categoryId) {
                return ['category_id' => $categoryId, 'product_id' => $productId];
            })->values()->all());
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['part_type_id']);
            $table->dropColumn('part_type_id');
        });
        Schema::dropIfExists('part_types');
    }

    public function down()
    {
        Schema::create('part_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('part_type_id')->nullable()->after('model');
            $table->foreign('part_type_id')->references('id')->on('part_types')->onDelete('set null');
        });

        // finder categories become part types again; their products get that part type
        $now = Carbon::now();
        foreach (DB::table('categories')->where('in_finder', 1)->whereNull('deleted_at')->orderBy('coding')->get() as $position => $category) {
            $typeId = DB::table('part_types')->insertGetId([
                'name' => mb_substr($category->title, 0, 60),
                'position' => $position,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('products')->whereNull('part_type_id')
                ->whereIn('id', DB::table('category_product')->where('category_id', $category->id)->pluck('product_id'))
                ->update(['part_type_id' => $typeId]);
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('in_finder');
        });
    }
}
