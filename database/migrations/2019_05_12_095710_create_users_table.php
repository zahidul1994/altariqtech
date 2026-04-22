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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('user_type',['Superadmin','Admin','Staff','User','Customer'])->default('User');
            $table->json('language')->nullable();
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('id_number')->nullable();
            $table->string('phone')->unique();
            $table->string('country_code',10)->nullable();
            $table->tinyInteger('hide_number')->default(0)->comment('0=hide,1=show');
            $table->string('refer_id',30)->nullable();
            $table->string('password');
            $table->string('image',350)->default('not-found.webp');
            $table->timestamp('last_login')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->ipAddress('ip_address')->default('101.2.160.0');
            $table->integer('otp')->nullable();
            $table->string('address',350)->nullable();
            $table->tinyInteger('is_notify')->default(0)->comment('0=off,1=on');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
