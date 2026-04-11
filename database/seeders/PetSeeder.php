<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::all();

        $pets = [
            [
                'user_id' => 2,
                'name' => 'Buddy',
                'species' => 'dog',
                'breed' => 'Golden Retriever',
                'age' => 2,
                'birth_date' => now()->subYears(2)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'large',
                'color' => 'Golden',
                'weight' => 30.5,
                'image_url' => 'golden.jpg',
                'description' => 'Buddy is a friendly and playful Golden Retriever who loves long walks, belly rubs, and playing fetch. He is great with children and other dogs. House-trained and knows basic commands.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 7',
                'tags' => ['Friendly', 'House-trained', 'Good with kids', 'Good with dogs', 'Trained', 'golden.jpg'],
            ],
            [
                'user_id' => 2,
                'name' => 'Luna',
                'species' => 'cat',
                'breed' => 'Siamese',
                'age' => 1,
                'birth_date' => now()->subYears(1)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'small',
                'color' => 'Cream and brown',
                'weight' => 3.8,
                'image_url' => 'siamese.jpg',
                'description' => 'Luna is a beautiful Siamese cat with striking blue eyes. She is calm and affectionate, loves to curl up on laps. Perfect for apartment living.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 5',
                'tags' => ['Calm', 'Indoor only', 'Friendly', 'siamese.jpg'],
            ],
            [
                'user_id' => 4,
                'name' => 'Bella',
                'species' => 'dog',
                'breed' => 'Beagle',
                'age' => 1,
                'birth_date' => now()->subYears(1)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'medium',
                'color' => 'Tricolor',
                'weight' => 10.0,
                'image_url' => 'beagle.jpg',
                'description' => 'Bella is an adorable Beagle puppy full of energy. She loves exploring, sniffing everything, and playing with toys. Needs patience for training.',
                'is_vaccinated' => true,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Szeged',
                'tags' => ['Playful', 'Energetic', 'Puppy/Kitten', 'Good with dogs', 'beagle.jpg'],
            ],
            [
                'user_id' => 4,
                'name' => 'Rocky',
                'species' => 'dog',
                'breed' => 'Labrador Retriever',
                'age' => 5,
                'birth_date' => now()->subYears(5)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'large',
                'color' => 'Chocolate',
                'weight' => 32.0,
                'image_url' => 'labrador.jpg',
                'description' => 'Rocky is a gentle giant who loves swimming and long hikes. He is calm at home but full of energy outdoors. Great family dog.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Győr',
                'tags' => ['Friendly', 'Trained', 'Good with kids', 'Good with dogs', 'Energetic', 'labrador.jpg'],
            ],
            [
                'user_id' => 2,
                'name' => 'Duke',
                'species' => 'dog',
                'breed' => 'Australian Shepherd',
                'age' => 3,
                'birth_date' => now()->subYears(3)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'large',
                'color' => 'Blue Merle',
                'weight' => 28.0,
                'image_url' => 'australian-shepherd.jpg',
                'description' => 'Duke is an intelligent and active Australian Shepherd. He loves herding games and needs a lot of mental and physical stimulation. Perfect for active families.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 12',
                'tags' => ['Intelligent', 'Energetic', 'Trained', 'Good with kids', 'australian-shepherd.jpg'],
            ],
            [
                'user_id' => 4,
                'name' => 'Scout',
                'species' => 'dog',
                'breed' => 'Border Collie',
                'age' => 2,
                'birth_date' => now()->subYears(2)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'medium',
                'color' => 'Black and White',
                'weight' => 18.5,
                'image_url' => 'border-collie.jpg',
                'description' => 'Scout is a brilliant Border Collie with incredible intelligence and agility. She excels at agility competitions and needs lots of mental stimulation.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Debrecen',
                'tags' => ['Intelligent', 'Agile', 'Trained', 'Energetic', 'border-collie.jpg'],
            ],
            [
                'user_id' => 2,
                'name' => 'Storm',
                'species' => 'dog',
                'breed' => 'Husky',
                'age' => 4,
                'birth_date' => now()->subYears(4)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'large',
                'color' => 'Grey and White',
                'weight' => 26.0,
                'image_url' => 'husky.jpg',
                'description' => 'Storm is a majestic Husky with stunning blue eyes. He is friendly and social but needs plenty of exercise and a cool environment.',
                'is_vaccinated' => true,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Budapest, District 2',
                'tags' => ['Friendly', 'Energetic', 'Needs exercise', 'Social', 'husky.jpg'],
            ],
            [
                'user_id' => 4,
                'name' => 'Princess',
                'species' => 'dog',
                'breed' => 'Pomeranian',
                'age' => 3,
                'birth_date' => now()->subYears(3)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'small',
                'color' => 'Orange',
                'weight' => 3.2,
                'image_url' => 'pomeranian.jpg',
                'description' => 'Princess is a tiny but feisty Pomeranian with a big personality. She loves being pampered and is perfect for apartment living.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Pécs',
                'tags' => ['Friendly', 'Small', 'Indoor friendly', 'Affectionate', 'pomeranian.jpg'],
            ],
        ];

        foreach ($pets as $petData) {
            $tagNames = $petData['tags'];
            unset($petData['tags']);

            $pet = Pet::create($petData);

            $tagIds = $tags->whereIn('name', $tagNames)->pluck('id');
            $pet->tags()->attach($tagIds);
        }
    }
}
