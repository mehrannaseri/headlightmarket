<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle fitment: which car models a product fits, and what kind of part it is.
 * Drives the vehicle finder on the home page (brand -> model -> part type).
 */
class CreateVehicleTables extends Migration
{
    public function up()
    {
        Schema::create('car_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('name_en', 60)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('car_brand_id');
            $table->string('name', 80);
            // shown as a quick link under the finder
            $table->boolean('is_popular')->default(0);
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->unique(['car_brand_id', 'name']);
            $table->foreign('car_brand_id')->references('id')->on('car_brands')->onDelete('cascade');
        });

        Schema::create('part_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::create('car_model_product', function (Blueprint $table) {
            $table->unsignedBigInteger('car_model_id');
            $table->unsignedBigInteger('product_id');
            $table->primary(['car_model_id', 'product_id']);
            $table->index('product_id');
            $table->foreign('car_model_id')->references('id')->on('car_models')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('part_type_id')->nullable()->after('model');
            $table->foreign('part_type_id')->references('id')->on('part_types')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['part_type_id']);
            $table->dropColumn('part_type_id');
        });
        Schema::dropIfExists('car_model_product');
        Schema::dropIfExists('part_types');
        Schema::dropIfExists('car_models');
        Schema::dropIfExists('car_brands');
    }
}
