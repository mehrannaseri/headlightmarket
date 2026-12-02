<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttributesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attributes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name',150);
            $table->timestamps();
        });

        Schema::create('values' , function(Blueprint $table){
            $table->bigIncrements('id');
            $table->unsignedBigInteger('attribute_id');
            $table->string('value');
            $table->foreign('attribute_id')->references('id')->on('attributes');
        });

        Schema::create('product_value' , function(Blueprint $table){
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('value_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('value_id')->references('id')->on('values');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('values');
        Schema::dropIfExists('product_value');
    }
}
