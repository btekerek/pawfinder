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

        // Image URLs for pets
        $dogImages = ['dog1.jpg', 'dog2.jpg', 'dog3.jpg', 'dog4.jpg', 'dog5.jpg'];
        $catImages = ['cat1.jpg', 'cat2.jpg', 'cat3.jpg'];
        $dogIndex = 0;
        $catIndex = 0;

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
                'description' => 'Buddy is a friendly and playful Golden Retriever who loves long walks, belly rubs, and playing fetch. He is great with children and other dogs. House-trained and knows basic commands.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 7',
                'tags' => ['Friendly', 'House-trained', 'Good with kids', 'Good with dogs', 'Trained'],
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
                'description' => 'Luna is a beautiful Siamese cat with striking blue eyes. She is calm and affectionate, loves to curl up on laps. Perfect for apartment living.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 5',
                'tags' => ['Calm', 'Indoor only', 'Friendly'],
            ],
            [
                'user_id' => 4,
                'name' => 'Max',
                'species' => 'dog',
                'breed' => 'German Shepherd',
                'age' => 3,
                'birth_date' => now()->subYears(3)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'large',
                'color' => 'Black and tan',
                'weight' => 35.0,
                'description' => 'Max is a loyal and intelligent German Shepherd. He needs an experienced owner with a yard. Very protective and well-trained.',
                'is_vaccinated' => true,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Debrecen',
                'tags' => ['Trained', 'Energetic', 'Needs yard', 'Good with kids'],
            ],
            [
                'user_id' => 2,
                'name' => 'Milo',
                'species' => 'cat',
                'breed' => 'Tabby',
                'age' => 4,
                'birth_date' => now()->subYears(4)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'medium',
                'color' => 'Grey',
                'weight' => 5.2,
                'description' => 'Milo is a chunky, cuddly British Shorthair. He enjoys quiet environments and is independent but affectionate when he wants to be.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'pending',
                'location' => 'Budapest, District 11',
                'tags' => ['Calm', 'Indoor only', 'Good with cats'],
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
                'description' => 'Bella is an adorable Beagle puppy full of energy. She loves exploring, sniffing everything, and playing with toys. Needs patience for training.',
                'is_vaccinated' => true,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Szeged',
                'tags' => ['Playful', 'Energetic', 'Puppy/Kitten', 'Good with dogs'],
            ],
            [
                'user_id' => 4,
                'name' => 'Coco',
                'species' => 'rabbit',
                'breed' => 'Rabbit',
                'age' => 1,
                'birth_date' => now()->subYears(1)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'small',
                'color' => 'Brown',
                'weight' => 1.8,
                'description' => 'Coco is a sweet little Holland Lop rabbit. She is gentle and loves being held. Great pet for families or first-time owners.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Pécs',
                'tags' => ['Calm', 'Friendly', 'Good with kids', 'Indoor only'],
            ],
            [
                'user_id' => 2,
                'name' => 'Kiwi',
                'species' => 'bird',
                'breed' => 'Parakeet',
                'age' => 2,
                'birth_date' => now()->subYears(2)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'small',
                'color' => 'Green and yellow',
                'weight' => 0.03,
                'description' => 'Kiwi is a cheerful budgie who loves to sing and chatter. He can say a few words and enjoys flying around the room. Comes with his cage.',
                'is_vaccinated' => false,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Budapest, District 13',
                'tags' => ['Playful', 'Indoor only'],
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
                'description' => 'Rocky is a gentle giant who loves swimming and long hikes. He is calm at home but full of energy outdoors. Great family dog.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'adopted',
                'location' => 'Győr',
                'tags' => ['Friendly', 'Trained', 'Good with kids', 'Good with dogs', 'Energetic'],
            ],
            [
                'user_id' => 2,
                'name' => 'Nala',
                'species' => 'cat',
                'breed' => 'Tabby',
                'age' => 3,
                'birth_date' => now()->subYears(3)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'female',
                'size' => 'large',
                'color' => 'Tabby',
                'weight' => 6.5,
                'description' => 'Nala is a majestic Maine Coon with a gentle personality. She gets along with other cats and is very social. Loves to be brushed.',
                'is_vaccinated' => true,
                'is_neutered' => true,
                'status' => 'available',
                'location' => 'Budapest, District 2',
                'tags' => ['Friendly', 'Calm', 'Good with cats', 'House-trained'],
            ],
            [
                'user_id' => 4,
                'name' => 'Spike',
                'species' => 'reptile',
                'breed' => 'Lizard',
                'age' => 2,
                'birth_date' => now()->subYears(2)->subMonths(rand(0, 11))->toDateString(),
                'gender' => 'male',
                'size' => 'small',
                'color' => 'Orange and tan',
                'weight' => 0.4,
                'description' => 'Spike is a docile bearded dragon who enjoys basking under his heat lamp. He is easy to handle and great for reptile beginners. Comes with full terrarium setup.',
                'is_vaccinated' => false,
                'is_neutered' => false,
                'status' => 'available',
                'location' => 'Miskolc',
                'tags' => ['Calm', 'Special needs', 'Indoor only'],
            ],
        ];

        foreach ($pets as $petData) {
            $tagNames = $petData['tags'];
            unset($petData['tags']);

            // Assign actual pet images based on species
            if ($petData['species'] === 'dog') {
                $petData['image_url'] = $dogImages[$dogIndex % count($dogImages)];
                $dogIndex++;
            } elseif ($petData['species'] === 'cat') {
                $petData['image_url'] = $catImages[$catIndex % count($catImages)];
                $catIndex++;
            } else {
                // For other species, use no image (will show paw emoji)
                $petData['image_url'] = null;
            }

            $pet = Pet::create($petData);

            $tagIds = $tags->whereIn('name', $tagNames)->pluck('id');
            $pet->tags()->attach($tagIds);
        }
    }
}
