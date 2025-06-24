<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('shop_name');
            $table->integer('is_self_service_provider')->default(0);
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('cover_photo');
            $table->string('certificate')->nullable();
            $table->string('total_earnings')->default(0);
            $table->string('total_orders')->default(0);
            $table->string('success_rate')->default(99);
            $table->string('open_time')->nullable()->comment('open time');
            $table->string('close_time')->nullable()->comment('close time');
            $table->longText('bookings_time')->nullable();
            $table->longText('description')->nullable();
            $table->string('legal_representative')->nullable();
            $table->string('company_register')->nullable();
            $table->string('company_register_no')->nullable();
            $table->string('vat_no')->nullable();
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
        Schema::dropIfExists('partners');
    }
}
