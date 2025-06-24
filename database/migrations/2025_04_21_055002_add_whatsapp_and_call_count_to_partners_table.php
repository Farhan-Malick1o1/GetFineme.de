<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWhatsappAndCallCountToPartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->unsignedBigInteger('interaction_count')->default(0)->after('visit_count');
            $table->unsignedBigInteger('whatsapp_count')->default(0)->after('interaction_count');
            $table->unsignedBigInteger('call_count')->default(0)->after('whatsapp_count');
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
            $table->dropColumn([' interaction_count', 'whatsapp_count', 'call_count']);
        });
    }
}
