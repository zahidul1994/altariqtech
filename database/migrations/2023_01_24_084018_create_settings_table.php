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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('project_name')->nullable();
            $table->string('website_name', 500)->nullable();
            $table->string('website_title', 500)->nullable();
            $table->string('keyword', 500)->nullable();
            $table->string('canonical_tag', 350)->nullable();
            $table->string('meta_description')->nullable();
            $table->string('footer_information', 350)->nullable();
            $table->string('prefix', 5)->default('SBD');
            $table->float('refer_amount', 10, 2)->default(0);
            $table->string('address', 500)->nullable();
            $table->string('currency_name', 20)->default('BDT');
            $table->string('currency_icon', 16)->default('৳');
            $table->string('bin_number', 50)->nullable();
            $table->string('vat_number', 30)->nullable();
            $table->string('print_headline', 300)->nullable();
            $table->string('print_message')->nullable();
            $table->string('printing_logo', 300)->nullable();
            $table->string('calendar_url', 300)->nullable();
            $table->string('hot_url', 300)->nullable();
            $table->string('print_first_note')->default('You cannot exchange any product');
            $table->string('print_second_note')->default('Thank For Shopping');
            $table->string('favicon', 300)->default('default.png');
            $table->string('logo', 500)->default('default.png');
            $table->string('background_image', 500)->default('default.png');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('office_phone', 50)->nullable();
            $table->string('office_email')->nullable();
            $table->string('company_address', 300)->nullable();
            $table->string('web_address', 400)->nullable();
            $table->string('facebook', 300)->nullable();
            $table->string('youtube', 300)->nullable();
            $table->string('twitter', 300)->nullable();
            $table->string('instagram', 300)->nullable();
            $table->string('github', 300)->nullable();
            $table->string('upwork', 300)->nullable();
            $table->string('linkedin', 300)->nullable();
            $table->string('whatsapp', 198)->nullable();
            $table->string('owner_name')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('fraud_api_user_name')->nullable();
            $table->string('fraud_api_user_password')->nullable();
            $table->string('fraud_api_user_key')->nullable();
            $table->string('sms_user')->default('biz1994');
            $table->string('sms_password')->default('22932044');
            $table->string('api_key')->default('no_api');
            $table->string('api_secret')->default('no_key');
            $table->string('sender_id')->default('no_id');
            $table->float('sms_rate', 8, 2)->default(0.25);
            $table->enum('sms_type', ['Masking', 'Non-Masking'])->default('Non-Masking');
            $table->tinyInteger('sms_status')->default(0);
            $table->string('sms_text', 300)->default('Dear #CUSTOMER# Your Total Amount Is BDT #AMOUNT# TK. Thank For Shopping With Us. #COMPANYNAME#');
            $table->mediumText('json_schema')->nullable();
            $table->bigInteger('fb_page_id')->default(209201484717774);
            $table->string('google_tag_script', 500)->nullable();
            $table->string('google_tag_manager', 350)->nullable();
            $table->string('google_map_id')->nullable();
            $table->string('google_map_key')->nullable();
            $table->string('google_map_script', 500)->nullable()->comment('Google Map Embed Script');
            $table->bigInteger('created_user_id')->default(1);
            $table->bigInteger('updated_user_id')->default(1);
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
        Schema::dropIfExists('settings');
    }
};
