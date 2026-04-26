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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('language', 10)->default('en');
            $table->string('fp_post_id', 100)->nullable();
            $table->seoFields();
            $table->json('category_ids')->nullable();
            $table->date('publish_date')->nullable();
            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);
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
        Schema::dropIfExists('blogs');
    }
};
