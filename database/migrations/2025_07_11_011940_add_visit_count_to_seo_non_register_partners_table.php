<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVisitCountToSeoNonRegisterPartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seo_non_register_partners', function (Blueprint $table) {
                    $table->integer('visit_count')->default(0)->after('call_count');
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
                    $table->dropColumn('visit_count');

        });
    }
}
