<?php

namespace Database\Seeders;
use App\Models\student;
use App\Models\city;
use App\Models\lecturer;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([

            StudentSeeder::class,
        CitySeeder::class,
        LecturerSeeder::class

        ]);        
    }
}
