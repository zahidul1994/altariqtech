<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class LocationSeeder extends Seeder
{
    
    public function run()
    {
        $sqlPath = database_path('sql/locations_data.sql');
        
        
        if (!file_exists($sqlPath)) {
            $this->command->error('SQL file not found at: ' . $sqlPath);
            return;
        }
        
       
        Schema::dropIfExists('thanas');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('countries');
        
        DB::unprepared(file_get_contents($sqlPath));

        $countriesCount = DB::table('countries')->get();
        foreach ($countriesCount as $country) {
           $countrySlug = Generate::Bnslug($country->country);
           DB::table('countries')->where('id', $country->id)->update(['slug' => $countrySlug]);
        }

        foreach (DB::table('divisions')->get() as $division) {
           $divisionSlug = Generate::Bnslug($division->bndivision);
           DB::table('divisions')->where('id', $division->id)->update(['slug' => $divisionSlug]);
        }
        foreach (DB::table('districts')->get() as $district) {
           $districtSlug = Generate::Bnslug($district->bndistrict);
           DB::table('districts')->where('id', $district->id)->update(['slug' => $districtSlug]);
        }
        foreach (DB::table('thanas')->get() as $thana) {
           $thanaSlug = Generate::Bnslug($thana->bnthana);
           DB::table('thanas')->where('id', $thana->id)->update(['slug' => $thanaSlug]);
        }

        $this->command->info('Location data seeded successfully.');
    }
}