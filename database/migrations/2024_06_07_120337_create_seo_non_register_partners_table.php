<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeoNonRegisterPartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('seo_non_register_partners', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('slug')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('city')->nullable();
            $table->string('city_breadcrumb')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('hours')->nullable();
            $table->string('average_ratings')->nullable();
            $table->string('total_reviews')->nullable();
            $table->string('website')->nullable();
            $table->string('searched_query')->nullable();
            $table->string('category')->nullable();
            $table->string('main_category_name')->nullable();
            $table->string('main_category_id')->nullable();
            $table->string('is_planity_partner')->nullable();
            $table->integer('is_self_service_provider')->default(0);
            $table->string('street_address')->nullable();
            $table->string('google_phone_number')->nullable();
            $table->string('google_website')->nullable();
            $table->string('google_complete_address')->nullable();
            $table->string('google_city')->nullable();
            $table->string('google_street')->nullable();
            $table->string('google_zip_code')->nullable();
            $table->string('partner_new_url')->nullable();
            $table->integer('is_verified_partner')->default(0);
            $table->string('cover_photo')->nullable();
            $table->string('shop_name')->nullable();

            $table->string('google_ratings')->nullable();
            $table->string('google_total_user_rate')->nullable();
            $table->string('minimum_booking_price')->nullable();
            $table->string('service_for')->nullable();
            $table->string('service_name')->nullable();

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
        Schema::dropIfExists('seo_non_register_partners');
    }
}
