<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('user_id.id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('booking_id')->comment('booking_id.id');
            $table->foreign('booking_id')->references('id')->on('bookings');
            $table->string('type')->comment('customer,partner');
            $table->string('star');
            $table->text('feedback');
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
        Schema::dropIfExists('reviews');
    }
}
