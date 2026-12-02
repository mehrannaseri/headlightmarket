<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('tags', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title',30);
            $table->boolean('status')->comment('0->disable , 1 -> enable');
            $table->timestamps();
        });

        Schema::create('taggables' , function (Blueprint $table){
            $table->bigIncrements('id');
           $table->unsignedBigInteger('tag_id');
            $table->integer("taggable_id");
            $table->string("taggable_type");
           $table->foreign('tag_id')->references('id')->on('tags');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tags');
        Schema::dropIfExists('product_tag');
    }
}
