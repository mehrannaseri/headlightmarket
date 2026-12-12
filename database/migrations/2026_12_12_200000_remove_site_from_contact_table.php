<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The address and phone numbers belong to one site again: the row the storefront has been showing
 * (site = moboplus) stays, the copies made for the other site by add_site_to_contact_table go.
 */
class RemoveSiteFromContactTable extends Migration
{
    public function up()
    {
        $keep = DB::table('contact')->where('site', 'moboplus')->orderBy('id')->value('id')
            ?? DB::table('contact')->orderBy('id')->value('id');
        if ($keep)
            DB::table('contact')->where('id', '!=', $keep)->delete();

        Schema::table('contact', function (Blueprint $table) {
            $table->dropUnique(['site']);
        });
        Schema::table('contact', function (Blueprint $table) {
            $table->dropColumn('site');
        });
    }

    public function down()
    {
        // the deleted copies are not brought back; the remaining row is the moboplus one
        Schema::table('contact', function (Blueprint $table) {
            $table->string('site', 20)->default('moboplus')->after('id');
        });
        Schema::table('contact', function (Blueprint $table) {
            $table->unique('site');
        });
    }
}
