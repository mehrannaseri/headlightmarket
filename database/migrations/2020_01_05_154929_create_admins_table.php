<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('mobile', 12);
            $table->string('password');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        DB::table('admins')->insert([
            'name' => 'mehran',
            'mobile' => '09184485763',
            'password' => \Illuminate\Support\Facades\Hash::make('some1017M&S'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admins');
    }
}
