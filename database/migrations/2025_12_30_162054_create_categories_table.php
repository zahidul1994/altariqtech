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
        Schema::create('categories', function (Blueprint $table) {
             $table->id();
            $table->string('category_name',150);
            $table->enum('type', ['All','Blog', 'News', 'Ecommerce', 'Product', 'Tutorial','Assignment'])->default('All');
            $table->seoFields();
            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);
            $table->integer('sequence')->default(0);
            $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
