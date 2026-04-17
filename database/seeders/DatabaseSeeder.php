<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

     \App\Models\User::factory()->create([
         'name' => 'c.amoussou',
         'firstname' => 'Christian',
         'lastname' => 'AMOUSSOU',
         'email' => 'c.amoussou@admsecur.com',
         'password' => bcrypt('AbrUGdzr7&H3o2#f'),
     ]);
    }
}
