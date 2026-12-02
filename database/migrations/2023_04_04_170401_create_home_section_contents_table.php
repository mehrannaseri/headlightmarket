<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeSectionContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('home_section_contents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('home_section_id');
            $table->morphs('content');
            $table->timestamps();
            $table->foreign('home_section_id')->references('id')->on('home_sections');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('home_section_contents');
    }
}
