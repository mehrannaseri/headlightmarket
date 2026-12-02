<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyersCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buyers_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('cart_item_id');
            $table->boolean('suggest_buying')->nullable();
            $table->unsignedTinyInteger('satisfaction_percentage')->nullable();
            $table->json('files')->nullable();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('status')->default(1)->comment('1 => منتظر نظر, 2 =>نظر ثبت شده است, 3 => تایید شده');
            $table->timestamps();
            $table->foreign('cart_item_id')->references('id')->on('cart_items');
            $table->foreign('order_id')->references('id')->on('orders');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buyers_comments');
    }
}
