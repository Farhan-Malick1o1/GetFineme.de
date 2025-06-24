<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnGuestUserIdInCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->integer('guest_user_id')->after('user_id')->nullable();
            $table->integer('employee_id')->after('guest_user_id')->nullable();
            $table->datetime('booking_date')->after('employee_id')->nullable();
            $table->time('booking_start_time')->after('booking_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('guest_user_id');
            $table->dropColumn('employee_id');
            $table->dropColumn('booking_date');
            $table->dropColumn('booking_start_time');
        });
    }
}
