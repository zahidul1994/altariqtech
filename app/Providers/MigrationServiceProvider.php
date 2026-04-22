<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Schema\Blueprint;

class MigrationServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
    
    }

    public function boot(): void
    {
        Blueprint::macro('commonFields', function () {
            $this->tinyInteger('status')->default(0)->comment('0: Inactive, 1: Active');
            $this->unsignedBigInteger('created_user_id')->unsigned()->nullable();
            $this->unsignedBigInteger('updated_user_id')->unsigned()->nullable();
            $this->unsignedBigInteger('deleted_user_id')->unsigned()->nullable();
            $this->softDeletes();
            $this->timestamps();
        });
        Blueprint::macro('seoFields', function () {
            $this->string('slug')->nullable();
            $this->string('meta_title')->nullable();
            $this->string('meta_description')->nullable();
            $this->string('photo', 500)->nullable();
            $this->string('keyword', 500)->nullable();
            $this->string('canonical_tag', 350)->nullable();
            $this->mediumText('json_schema')->nullable();
            $this->mediumText('introduction')->nullable();
             $this->json('faqs')->nullable();
            $this->text('description')->nullable();
        });
        Blueprint::macro('locationFields', function () {
            $this->unsignedBigInteger('country_id')->nullable();
            $this->unsignedBigInteger('division_id')->nullable();
            $this->unsignedBigInteger('district_id')->nullable();
            $this->unsignedBigInteger('thana_id')->nullable();
        });
    }
}
