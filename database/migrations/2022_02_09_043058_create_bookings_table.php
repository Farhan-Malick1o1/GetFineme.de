<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->comment('user.id')->nullable();
            $table->unsignedBigInteger('partner_id')->comment('user.id');
            $table->unsignedBigInteger('employee_id')->comment('user.id');
            $table->foreign('customer_id')->references('id')->on('users');
            $table->foreign('partner_id')->references('id')->on('users');
            $table->string('booking_date');
            $table->string('booking_start_time');
            $table->string('booking_duration')->comments('minutes');
            $table->string('payment_method');
            $table->string('original_amount')->nullable();
            $table->string('extra_distance_amount')->nullable();
            $table->string('total_amount');
            $table->string('pdf_file');
            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->foreign('coupon_id')->references('id')->on('coupons');
            $table->string('discount')->nullable();
            $table->text('note');
            $table->enum('status', ['pending', 'accepted','processing','completed','cancel','refunded']);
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
        Schema::dropIfExists('bookings');
    }
}
