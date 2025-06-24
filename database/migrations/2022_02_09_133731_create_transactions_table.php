<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id');
            $table->unsignedBigInteger('booking_id')->comment('bookings.id');
            $table->foreign('booking_id')->references('id')->on('bookings');
            $table->unsignedBigInteger('customer_id')->comment('users.id');
            $table->foreign('customer_id')->references('id')->on('users');
            $table->string('payment_method');
            $table->string('amount');
            $table->enum('status', ['pending', 'success','processing','completed','cancel','refunded']);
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
        Schema::dropIfExists('transactions');
    }
}
