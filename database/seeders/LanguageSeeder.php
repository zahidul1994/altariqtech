<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        $language = Language::first();
        if (is_null($language)) {
            $language = new Language();
            $language->language = 'English';
            $language->shortname = 'en';
            $language->save();

            $language = new Language();
            $language->language = 'Arabic';
            $language->shortname = 'ar';
            $language->save();
    }
    }
}
