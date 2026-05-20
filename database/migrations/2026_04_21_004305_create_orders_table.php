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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
            $table->string('date');
            $table->string('payment_status')->default('Due');
            $table->string('note',500)->nullable();
			$table->float('discount',16,2)->default(0);
		    $table->float('sub_total',16,2)->default(0);
            $table->string('payment_method')->default('Cash');
            $table->json('payment_details')->nullable();
            $table->json('working_address')->nullable();
            $table->float('paid',16,2)->default(0);
            $table->float('due',16,2)->default(0);
            $table->integer('total_days')->default(0);
            $table->float('grand_total',22,2)->default(0);
             $table->unsignedBigInteger('review_id')->nullable();
             $table->tinyInteger('is_seen')->default(0)->comment('0 = Unseen, 1 = Seen');
            $table->commonFields();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
