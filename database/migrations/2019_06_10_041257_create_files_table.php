<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('files', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('size_id')->nullable();
            $table->string('title')->nullable();
            $table->string('type', 20);
            $table->string('url');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('file_model', function(Blueprint $table){
            $table->bigIncrements('id');
            $table->unsignedBigInteger('file_id');
            $table->morphs('model');
            $table->foreign('file_id')->references('id')->on('files');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('file_model');
    }
}
