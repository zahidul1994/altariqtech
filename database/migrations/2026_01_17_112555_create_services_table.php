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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('language',10)->default('en');
            $table->string('service_name');
            $table->float('minimum_price', 16, 2)->nullable();
            $table->string('icon_name', 50)->nullable();
            $table->json('card_information')->nullable();
            $table->seoFields();
            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);
            $table->integer('total_orders')->default(0);
            $table->integer('total_review')->default(0);
            $table->decimal('average_rating',3,1)->default(0);
            $table->integer('sequence')->default(0);
            $table->unique(['slug', 'language']);
            $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
