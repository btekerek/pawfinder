<?php

namespace App\Console\Commands;

use App\Models\Pet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FetchPetImages extends Command
{
    protected $signature = 'pets:fetch-images';
    protected $description = 'Download random images for pet listings from free APIs';

    public function handle()
    {
        Storage::disk('public')->makeDirectory('pets');

        $pets = Pet::all();

        foreach ($pets as $pet) {
            $this->info("Fetching image for {$pet->name} ({$pet->species})...");

            $imageUrl = $this->getImageUrl($pet);

            if (!$imageUrl) {
                $this->warn("  ✗ Could not get URL for {$pet->name}");
                continue;
            }

            try {
                $response = Http::withoutVerifying()->timeout(15)->get($imageUrl);

                if ($response->successful() && str_starts_with($response->header('Content-Type'), 'image')) {
                    $filename = 'pets/' . $pet->id . '_' . strtolower($pet->name) . '.jpg';
                    Storage::disk('public')->put($filename, $response->body());
                    $pet->update(['image_url' => $filename]);
                    $this->info("  ✓ Saved: {$filename}");
                } else {
                    $this->warn("  ✗ Invalid response for {$pet->name}");
                }
            } catch (\Exception $e) {
                $this->warn("  ✗ Error: " . $e->getMessage());
            }

            usleep(800000);
        }

        $this->info("\nDone!");
    }

    private function getImageUrl(Pet $pet): ?string
    {
        $species = strtolower($pet->species);
        $breed   = $pet->breed ? strtolower($pet->breed) : null;

        try {
            // Try dog.ceo with breed-specific images first
            if ($species === 'dog') {
                $breedSlug = $this->normalizeDogBreedSlug($breed);

                if ($breedSlug) {
                    $res = Http::withoutVerifying()->timeout(10)->get(
                        "https://dog.ceo/api/breed/{$breedSlug}/images/random"
                    );

                    if ($res->successful() && $res->json('status') === 'success') {
                        return $res->json('message');
                    }
                }

                // Fallback to any dog image
                $res = Http::withoutVerifying()->timeout(10)->get('https://dog.ceo/api/breeds/image/random');
                if ($res->successful() && $res->json('status') === 'success') {
                    return $res->json('message');
                }
            }

            // For cats, we lean on keyword-based search with breed + species
            if ($species === 'cat') {
                $keywords = $breed ? "{$breed},cat" : 'cat,kitten';
                $encoded  = str_replace([' ', '/'], ['+', ','], $keywords);
                return "https://loremflickr.com/800/800/{$encoded}";
            }
        } catch (\Exception $e) {
            // Swallow and fall through to generic keyword-based fallback below.
        }

        // Generic fallback using breed + species keywords (works for rabbit, bird, reptile, other)
        $keywords = trim(($breed ? "{$breed}," : '') . $species);
        if ($keywords === '' || $keywords === ',') {
            $keywords = 'pet,animal';
        }

        $encoded = str_replace([' ', '/'], ['+', ','], $keywords);

        return "https://loremflickr.com/800/800/{$encoded}";
    }

    private function normalizeDogBreedSlug(?string $breed): ?string
    {
        if (!$breed) {
            return null;
        }

        // dog.ceo expects lowercase with hyphens for multi-word breeds, e.g. "golden retriever" → "golden-retriever"
        $slug = strtolower(trim($breed));
        $slug = str_replace(['/', '\\'], ' ', $slug);
        $slug = preg_replace('/\s+/', '-', $slug);

        return $slug ?: null;
    }
}