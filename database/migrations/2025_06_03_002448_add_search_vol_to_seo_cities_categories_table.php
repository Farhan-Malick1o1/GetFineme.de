<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSearchVolToSeoCitiesCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seo_cities_categories', function (Blueprint $table) {
            $table->integer('search_vol')->nullable()->after('url'); // Add the new column

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seo_cities_categories', function (Blueprint $table) {
            $table->dropColumn('search_vol'); // Rollback the column

        });
    }
}
