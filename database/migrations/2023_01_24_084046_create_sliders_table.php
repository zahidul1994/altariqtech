<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('head_line_one')->nullable();
            $table->string('link_one_text')->nullable();
            $table->string('head_line_two')->nullable();
            $table->string('link_one', 300)->nullable();
            $table->string('link_one_icon')->nullable();
            $table->string('link_two', 300)->nullable();
            $table->string('link_two_text')->nullable();
            $table->string('link_two_icon')->nullable();
            $table->string('short_text', 500)->nullable();
            $table->string('tags')->nullable();
            $table->string('photo_link', 300)->nullable();
            $table->string('image', 500)->default('default.png');
            $table->unsignedBigInteger('created_user_id')->nullable();
            $table->unsignedBigInteger('updated_user_id')->nullable();
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('sliders');
    }
};
