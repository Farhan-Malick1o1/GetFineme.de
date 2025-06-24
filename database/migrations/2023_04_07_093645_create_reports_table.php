<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->integer('reporter_id')->comment('users.id');
            $table->integer('user_id')->comment('reported to users.id');
            $table->integer('post_id')->comment('reported to posts.id');
            $table->text('reason')->comment('reason for reporting');
            $table->boolean('is_resolved')->default(false);
            $table->text('resolution')->nullable();
            $table->integer('resolved_by')->nullable()->comment('users.id');
            $table->timestamp('resolved_at')->nullable();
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
        Schema::dropIfExists('reports');
    }
}
