<?php

namespace Database\Seeders;

use App\Models\AdoptionApplication;
use App\Models\Favorite;
use Illuminate\Database\Seeder;

class AdoptionApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // Peter applies for Buddy (owned by Anna)
        AdoptionApplication::create([
            'user_id' => 3,
            'pet_id' => 1,
            'message' => 'I have always wanted a Golden Retriever. I have a large garden and work from home, so Buddy would get plenty of attention and exercise.',
            'phone' => '+36 70 555 6666',
            'address' => 'Andrássy út 45, Budapest 1061',
            'has_yard' => true,
            'has_other_pets' => false,
            'status' => 'pending',
        ]);

        // Peter applies for Luna (owned by Anna)
        AdoptionApplication::create([
            'user_id' => 3,
            'pet_id' => 2,
            'message' => 'I am an experienced cat owner and Luna would be a wonderful addition to my home.',
            'phone' => '+36 70 555 6666',
            'address' => 'Andrássy út 45, Budapest 1061',
            'has_yard' => true,
            'has_other_pets' => false,
            'status' => 'approved',
        ]);

        // Emma applies for Bella (owned by Emma)
        AdoptionApplication::create([
            'user_id' => 4,
            'pet_id' => 3,
            'message' => 'I would love to give Bella a wonderful home. I have experience with dogs and plenty of time to train her.',
            'phone' => '+36 30 777 8888',
            'address' => 'Bartók Béla út 12, Budapest 1114',
            'has_yard' => true,
            'has_other_pets' => false,
            'status' => 'pending',
        ]);

        // Some favorites
        Favorite::create(['user_id' => 3, 'pet_id' => 1]);
        Favorite::create(['user_id' => 3, 'pet_id' => 2]);
        Favorite::create(['user_id' => 3, 'pet_id' => 4]);
        Favorite::create(['user_id' => 4, 'pet_id' => 1]);
        Favorite::create(['user_id' => 4, 'pet_id' => 5]);
        Favorite::create(['user_id' => 2, 'pet_id' => 3]);
        Favorite::create(['user_id' => 2, 'pet_id' => 6]);
    }
}