<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Light type (halogen, xenon, LED) as an ordinary attribute, so products get it on their attribute
 * page and the shop filters by it like any other. `code` is a fixed key for values the site itself
 * links to (the home page buyer's guide), so renaming a value in the panel keeps the links working.
 */
class AddLightTypeAttribute extends Migration
{
    const VALUES = ['halogen' => 'هالوژن', 'xenon' => 'زنون', 'led' => 'LED'];

    public function up()
    {
        Schema::table('values', function (Blueprint $table) {
            $table->string('code', 30)->nullable()->unique()->after('value');
        });

        $attributeId = DB::table('attributes')->where('name', 'نوع لامپ')->value('id')
            ?? DB::table('attributes')->insertGetId([
                'name' => 'نوع لامپ', 'display' => 'button', 'show_on_filter' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);

        foreach (self::VALUES as $code => $name) {
            $existing = DB::table('values')->where('attribute_id', $attributeId)->where('value', $name)->value('id');
            if ($existing)
                DB::table('values')->where('id', $existing)->update(['code' => $code]);
            else
                DB::table('values')->insert(['attribute_id' => $attributeId, 'value' => $name, 'code' => $code]);
        }
    }

    public function down()
    {
        $ids = DB::table('values')->whereIn('code', array_keys(self::VALUES))->pluck('id');
        DB::table('product_value')->whereIn('value_id', $ids)->delete();
        DB::table('values')->whereIn('id', $ids)->delete();
        DB::table('attributes')->where('name', 'نوع لامپ')->whereNotExists(function ($query) {
            $query->select(DB::raw(1))->from('values')->whereColumn('values.attribute_id', 'attributes.id');
        })->delete();

        Schema::table('values', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn('code');
        });
    }
}
