<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Friendly', 'House-trained', 'Good with kids', 'Good with cats',
            'Good with dogs', 'Energetic', 'Calm', 'Trained', 'Playful',
            'Indoor only', 'Needs yard', 'Hypoallergenic', 'Special needs',
            'Senior', 'Puppy/Kitten',
        ];

        foreach ($tags as $tag) {
            Tag::create(['name' => $tag]);
        }
    }
}