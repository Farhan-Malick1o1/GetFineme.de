<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('address_id')->nullable();
            $table->string('mobile')->nullable();
            $table->string('mobile_verified_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->enum('role_name', ['customer', 'partner','employee']);
            $table->string('avatar')->nullable();
            $table->integer('status')->default(0)->comment('0=Deactive,1=Active,2=Disabled');
            $table->integer('is_verified_partner')->default(0)->comment('0=not verified,1=Verified');
            $table->string('gender')->default('Female');
            $table->string('balance')->default(0);
            $table->string('owe_balance')->default(0);
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
