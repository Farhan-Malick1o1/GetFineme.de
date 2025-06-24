<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsGoogleRatingsInPartner extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->text('google_ratings')->after('note')->nullable();
            $table->integer('google_total_user_rate')->after('google_ratings')->nullable();
            $table->text('google_company_name')->after('google_total_user_rate')->nullable();
            $table->text('google_company_address')->after('google_company_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn('google_ratings');
            $table->dropColumn('google_total_user_rate');
            $table->dropColumn('google_company_name');
            $table->dropColumn('google_company_address');
        });
    }
}
