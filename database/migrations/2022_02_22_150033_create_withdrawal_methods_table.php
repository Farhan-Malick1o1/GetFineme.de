<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawalMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('withdrawal_methods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('users.id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('method');
            $table->string('paypal_email')->nullable();
            $table->string('isPrimary')->default(0);
            $table->string('account_type');
            $table->string('bank_name');
            $table->string('bank_country');
            $table->string('branch_name');
            $table->string('routing_number');
            $table->string('account_holder_name');
            $table->string('account_number');
            $table->enum('status',['active','pending','deactive']);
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
        Schema::dropIfExists('withdrawal_methods');
    }
}
