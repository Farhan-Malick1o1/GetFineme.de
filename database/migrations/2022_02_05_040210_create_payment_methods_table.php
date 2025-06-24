<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('type');
            $table->integer('enabled');
            $table->integer('sandbox');
            $table->float('fee');
            $table->float('fee_cents');
            $table->string('email');
            $table->string('token');
            $table->string('key');
            $table->string('key_secret');
            $table->string('slug');
            $table->string('recurrent');
            $table->string('logo');
            $table->string('webhook_secret');
            $table->string('subscription');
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
        Schema::dropIfExists('payment_methods');
    }
}
