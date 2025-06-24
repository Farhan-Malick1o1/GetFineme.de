<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeFieldsNullableInExistingTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            // Make 'super_category' nullable
            $table->string('super_category')->nullable()->change();
        });

        Schema::table('new_sub_categories', function (Blueprint $table) {
            // Make 'new_category_id' nullable
            $table->foreignId('new_category_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            // Revert 'super_category' to non-nullable
            $table->string('super_category')->nullable(false)->change();
        });

        Schema::table('new_sub_categories', function (Blueprint $table) {
            // Revert 'new_category_id' to non-nullable
            $table->foreignId('new_category_id')->nullable(false)->change();
        });
    }
}
