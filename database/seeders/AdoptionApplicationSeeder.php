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

        // Peter applies for Coco (owned by Emma)
        AdoptionApplication::create([
            'user_id' => 3,
            'pet_id' => 6,
            'message' => 'My daughter would love a rabbit. We have experience with small animals and a safe indoor space.',
            'phone' => '+36 70 555 6666',
            'address' => 'Andrássy út 45, Budapest 1061',
            'has_yard' => true,
            'has_other_pets' => false,
            'status' => 'approved',
        ]);

        // Emma applies for Luna (owned by Anna)
        AdoptionApplication::create([
            'user_id' => 4,
            'pet_id' => 2,
            'message' => 'I am an experienced cat owner and Luna would be a wonderful addition to my home. I already have a calm cat, and I think they would get along.',
            'phone' => '+36 30 777 8888',
            'address' => 'Bartók Béla út 12, Budapest 1114',
            'has_yard' => false,
            'has_other_pets' => true,
            'status' => 'pending',
        ]);

        // Some favorites
        Favorite::create(['user_id' => 3, 'pet_id' => 1]);
        Favorite::create(['user_id' => 3, 'pet_id' => 2]);
        Favorite::create(['user_id' => 3, 'pet_id' => 5]);
        Favorite::create(['user_id' => 4, 'pet_id' => 1]);
        Favorite::create(['user_id' => 4, 'pet_id' => 7]);
        Favorite::create(['user_id' => 2, 'pet_id' => 3]);
        Favorite::create(['user_id' => 2, 'pet_id' => 10]);
    }
}