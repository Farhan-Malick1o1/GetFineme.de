<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTrackingCountsToSeoNonRegisterPartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seo_non_register_partners', function (Blueprint $table) {
            $table->unsignedInteger('whatsapp_count')->default(0)->after('slug');
            $table->unsignedInteger('call_count')->default(0)->after('whatsapp_count');
            $table->unsignedInteger('impression_count')->default(0)->after('call_count');
        });
    }
    
    public function down()
    {
        Schema::table('seo_non_register_partners', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_count', 'call_count', 'impression_count']);
        });
    }
    
}
