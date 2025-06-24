<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnGuestUserIdTableBookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    //create('bookings', function (Blueprint $table)
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('guest_user_id')->after('customer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('guest_user_id');
        });
    }
}
