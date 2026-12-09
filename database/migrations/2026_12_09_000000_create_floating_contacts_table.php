<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Floating contact buttons (WhatsApp, Telegram, Rubika, Bale, ...) shown in the corner of every page.
 * Starts with the WhatsApp number that used to be hard-coded in the footer.
 */
class CreateFloatingContactsTable extends Migration
{
    public function up()
    {
        Schema::create('floating_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('title', 60)->nullable();
            $table->string('value');
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        DB::table('floating_contacts')->insert([
            'type' => 'whatsapp',
            'title' => 'پشتیبانی واتساپ',
            'value' => config('setting.whatsapp'),
            'position' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('floating_contacts');
    }
}
