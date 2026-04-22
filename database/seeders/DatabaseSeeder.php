<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\CreateSuperAdmin;
use Database\Seeders\PermissionTableSeeder;

class DatabaseSeeder extends Seeder
{

    public function run()
    {
        $this->call(PermissionTableSeeder::class);
         $this->call(LanguageSeeder::class);
        $this->call(SettingTableSeeder::class);
        $this->call(CreateSuperAdmin::class);
       
       
    }
}
