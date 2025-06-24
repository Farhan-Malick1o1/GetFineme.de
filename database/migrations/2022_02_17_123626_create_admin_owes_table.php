<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminOwesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_owes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->comment('bookings.id');
            $table->foreign('booking_id')->references('id')->on('bookings');
            $table->unsignedBigInteger('partner_id')->comment('users.id');
            $table->foreign('partner_id')->references('id')->on('users');
            $table->string('amount');
            $table->enum('status', ['paid', 'unpaid']);
            $table->softDeletes();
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
        Schema::dropIfExists('admin_owes');
    }
}
