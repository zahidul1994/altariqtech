<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('rating')->default(0);
            $table->string('comment',2000)->nullable();
            $table->string('reply',1000)->nullable();
            $table->tinyInteger('customer_seen')->default(0)->comment('0 = Unseen, 1 = Seen');
            $table->tinyInteger('is_seen')->default(0)->comment('0 = Unseen, 1 = Seen');
             $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
