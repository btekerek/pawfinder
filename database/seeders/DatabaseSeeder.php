<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TagSeeder::class,
            UserSeeder::class,
            PetSeeder::class,
            AdoptionApplicationSeeder::class,
        ]);
    }
}