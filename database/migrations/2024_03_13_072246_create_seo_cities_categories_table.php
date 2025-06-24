<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeoCitiesCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seo_cities_categories', function (Blueprint $table) {
            $table->id();
            $table->string('city')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('city_breadcrumb')->nullable();
            $table->integer('category_id')->nullable();
            $table->string('category_name')->nullable();
            $table->string('keyword')->nullable();
            $table->string('url')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('title_h1')->nullable();
            $table->text('introduction')->nullable();
            $table->string('title_h2')->nullable();
            $table->text('end_long_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seo_cities_categories');
    }
}
