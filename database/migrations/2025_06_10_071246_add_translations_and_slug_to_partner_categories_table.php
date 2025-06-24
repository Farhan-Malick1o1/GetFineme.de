<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTranslationsAndSlugToPartnerCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partner_categories', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('name');
            $table->json('slug')->nullable()->after('translations');
        });
    }
    
    public function down()
    {
        Schema::table('partner_categories', function (Blueprint $table) {
            $table->dropColumn('translations');
            $table->dropColumn('slug');
        });
    }
}
