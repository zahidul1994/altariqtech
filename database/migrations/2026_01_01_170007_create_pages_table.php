<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_name');
             $table->string('language', 10)->default('bn');
            $table->string('page_link', 350);
            $table->seoFields();
            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);
            $table->integer('sequence')->default(0);
            $table->enum('type', ['default', 'tool', 'service', 'external', 'order'])->default('default');
            $table->unique(['page_name', 'language']);
            $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pages');
    }
}
