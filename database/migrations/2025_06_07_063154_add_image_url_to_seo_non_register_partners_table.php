<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageUrlToSeoNonRegisterPartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seo_non_register_partners', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('longitude'); // Add the image_url column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seo_non_register_partners', function (Blueprint $table) {
            $table->dropColumn('image_url'); // Remove the image_url column
            
        });
    }
}
