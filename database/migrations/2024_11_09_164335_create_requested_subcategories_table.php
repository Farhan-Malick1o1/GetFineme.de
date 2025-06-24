<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestedSubcategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requested_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_category_id')->constrained('requested_categories')->onDelete('cascade');
            $table->string('subcategory'); // Subcategory name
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
        Schema::dropIfExists('requested_subcategories');
    }
}
