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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('customer_id');
            $table->float('price', 16, 2)->default(0);
            $table->float('discount', 16, 2)->default(0);
            $table->float('paid', 16, 2)->default(0);
            $table->float('due', 16, 2)->default(0);
            $table->float('grand_total', 22, 2)->default(0);
            $table->string('document_drive_link', 500)->nullable();
            $table->enum('project_status', ['Pending', 'In Progress', 'Completed', 'Review'])->default('Pending');
            $table->string('icon_name', 50)->nullable();
            $table->json('conversations')->nullable();
            $table->json('assign_user_ids')->nullable();
            $table->boolean('seen')->default(false);
            $table->integer('progress')->default(0);
            $table->integer('rating')->default(0);
            $table->string('reviews', 3000)->nullable();
            $table->string('payment_method', 50)->default('Cash');
            $table->string('payment_information', 500)->nullable();
            $table->date('start_date')->nullable();
            $table->time('start_time')->nullable();
            $table->date('end_date')->nullable();
            $table->time('end_time')->nullable();
            $table->string('credential_information', 2000)->nullable();
             $table->mediumText('project_description')->nullable();
            $table->mediumText('accepted_proposal')->nullable();
            $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
