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
                    $safeName = preg_replace('/[^a-z0-9]+/', '_', strtolower($pet->name));
                    $filename = 'pets/' . $pet->id . '_' . trim($safeName, '_') . '.jpg';
                    Storage::disk('public')->put($filename, $response->body());
                    $this->generateStorageThumbnail($filename);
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

    private function generateStorageThumbnail(string $imagePath): void
    {
        $sourcePath = Storage::disk('public')->path($imagePath);
        if (!is_file($sourcePath)) {
            return;
        }

        $thumbDir = Storage::disk('public')->path('pets/thumbs');
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        $thumbPath = $thumbDir . DIRECTORY_SEPARATOR . pathinfo($imagePath, PATHINFO_FILENAME) . '.webp';

        if (class_exists('Imagick')) {
            try {
                $image = new \Imagick($sourcePath);
                $image->setImageOrientation(\Imagick::ORIENTATION_TOPLEFT);
                $image->thumbnailImage(900, 0, true);
                $image->setImageFormat('webp');
                $image->setImageCompressionQuality(82);
                $image->writeImage($thumbPath);
                $image->clear();
                $image->destroy();
                return;
            } catch (\Throwable) {
                // Fall through to GD backend.
            }
        }

        if (!function_exists('imagecreatefromjpeg') || !function_exists('imagewebp')) {
            return;
        }

        $info = @getimagesize($sourcePath);
        if (!$info || empty($info['mime'])) {
            return;
        }

        $createFrom = match ($info['mime']) {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null,
        };

        if (!$createFrom || !function_exists($createFrom)) {
            return;
        }

        $sourceImage = @$createFrom($sourcePath);
        if (!$sourceImage) {
            return;
        }

        $srcWidth = imagesx($sourceImage);
        $srcHeight = imagesy($sourceImage);
        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($sourceImage);
            return;
        }

        $targetWidth = min(900, $srcWidth);
        $targetHeight = (int) round(($srcHeight / $srcWidth) * $targetWidth);

        $thumbImage = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);

        imagecopyresampled($thumbImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);

        imagewebp($thumbImage, $thumbPath, 82);

        imagedestroy($thumbImage);
        imagedestroy($sourceImage);
    }
}