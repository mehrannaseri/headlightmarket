<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSiteToContactTable extends Migration
{
    public function up()
    {
        Schema::table('contact', function (Blueprint $table) {
            $table->string('site', 20)->default('moboplus')->after('id');
        });

        // ردیف فعلی متعلق به موبوپلاس است؛ یک نسخه از آن برای موبایل ۵۱ ساخته می‌شود
        $moboplus = DB::table('contact')->where('site', 'moboplus')->orderBy('id')->first();
        if ($moboplus && ! DB::table('contact')->where('site', 'mobile51')->exists()) {
            $row = (array) $moboplus;
            unset($row['id']);
            $row['site'] = 'mobile51';
            DB::table('contact')->insert($row);
        }

        Schema::table('contact', function (Blueprint $table) {
            $table->unique('site');
        });
    }

    public function down()
    {
        DB::table('contact')->where('site', '!=', 'moboplus')->delete();
        Schema::table('contact', function (Blueprint $table) {
            $table->dropUnique(['site']);
            $table->dropColumn('site');
        });
    }
}
