<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discount_reason', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->text('detail')->nullable();
            $table->timestamps();
        });
    
        Schema::create('discounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('discount_reason_id')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->float('value');
            $table->dateTime('expire_at');
            $table->timestamps();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('discount_reason_id')->references('id')->on('discount_reason');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('discount_reason');

    }
}
