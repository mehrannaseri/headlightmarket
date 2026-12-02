<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id');
            $table->unsignedBigInteger('address_id');
            $table->string('factor_code', 10);
            $table->unsignedInteger('amount');
            $table->unsignedInteger('discount');
            $table->unsignedInteger('payable');
            $table->tinyInteger('status');
            $table->string('tracking')->nullable();
            $table->string('gateway');
            $table->json('notes')->nullable();
            $table->json('customer');
            $table->timestamps();
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('no action')->onUpdate('no action');
            $table->foreign('address_id')->references('id')->on('addresses')->onDelete('no action')->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
