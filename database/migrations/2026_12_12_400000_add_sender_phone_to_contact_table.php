<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Phone number printed as the sender's on shipping labels (panel/support/contact). */
class AddSenderPhoneToContactTable extends Migration
{
    public function up()
    {
        Schema::table('contact', function (Blueprint $table) {
            $table->string('sender_phone', 30)->nullable()->after('tel');
        });
    }

    public function down()
    {
        Schema::table('contact', function (Blueprint $table) {
            $table->dropColumn('sender_phone');
        });
    }
}
