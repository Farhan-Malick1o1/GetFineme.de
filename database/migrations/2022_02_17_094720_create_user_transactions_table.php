<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id');
            $table->integer('booking_id')->comment('bookings.id');
            $table->unsignedBigInteger('user_id')->comment('users.id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('amount');
            $table->string('details');
            $table->enum('type', ['credit', 'debit']);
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
        Schema::dropIfExists('user_transactions');
    }
}
