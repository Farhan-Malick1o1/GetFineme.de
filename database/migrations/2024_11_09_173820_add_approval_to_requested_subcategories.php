<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovalToRequestedSubcategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('requested_subcategories', function (Blueprint $table) {
            $table->enum('approval', ['pending', 'approved'])->default('pending'); // Add approval column
        });
    }

    public function down()
    {
        Schema::table('requested_subcategories', function (Blueprint $table) {
            $table->dropColumn('approval'); // Remove approval column
        });
    }
}
