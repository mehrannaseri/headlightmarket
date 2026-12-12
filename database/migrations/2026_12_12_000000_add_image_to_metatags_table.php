<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Share image (og:image) for pages without a model of their own, whose row in metatags
 * has model_type = the page key (App\Libraries\Seo::PAGES) and model_id = 0.
 */
class AddImageToMetatagsTable extends Migration
{
    public function up()
    {
        Schema::table('metatags', function (Blueprint $table) {
            $table->string('image')->nullable()->after('canonical');
        });
    }

    public function down()
    {
        Schema::table('metatags', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
}
