<?php

namespace App\Console\Commands;

use App\Models\Pet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GeneratePetThumbnails extends Command
{
    protected $signature = 'pets:generate-thumbnails {--force : Regenerate thumbnails even if they already exist}';

    protected $description = 'Generate WebP thumbnails for pet images';

    public function handle(): int
    {
        if (!class_exists('Imagick') && !function_exists('imagecreatefromjpeg')) {
            $this->error('No supported PHP image extension found. Install GD or Imagick to generate thumbnails.');
            return self::FAILURE;
        }

        $pets = Pet::query()->whereNotNull('image_url')->get();

        if ($pets->isEmpty()) {
            $this->info('No pet images found.');
            return self::SUCCESS;
        }

        $force = (bool) $this->option('force');
        $generated = 0;
        $skipped = 0;

        Storage::disk('public')->makeDirectory('pets/thumbs');

        foreach ($pets as $pet) {
            $imageUrl = $pet->image_url;
            $base = pathinfo($imageUrl, PATHINFO_FILENAME);

            if (str_starts_with($imageUrl, 'pets/')) {
                $sourcePath = Storage::disk('public')->path($imageUrl);
                $thumbPath = Storage::disk('public')->path('pets/thumbs/' . $base . '.webp');
            } else {
                $sourcePath = public_path('images/' . ltrim($imageUrl, '/'));
                $thumbDir = public_path('images/thumbs');
                if (!is_dir($thumbDir)) {
                    mkdir($thumbDir, 0755, true);
                }
                $thumbPath = $thumbDir . DIRECTORY_SEPARATOR . $base . '.webp';
            }

            if (!$force && is_file($thumbPath)) {
                $skipped++;
                continue;
            }

            if (!is_file($sourcePath)) {
                $this->warn("Missing source image for pet #{$pet->id}: {$sourcePath}");
                $skipped++;
                continue;
            }

            if ($this->makeWebpThumbnail($sourcePath, $thumbPath, 900, 82)) {
                $generated++;
            } else {
                $this->warn("Failed to generate thumbnail for pet #{$pet->id}");
                $skipped++;
            }
        }

        $this->info("Generated: {$generated}");
        $this->info("Skipped: {$skipped}");

        return self::SUCCESS;
    }

    private function makeWebpThumbnail(string $sourcePath, string $targetPath, int $maxWidth = 900, int $quality = 82): bool
    {
        if (class_exists('Imagick')) {
            try {
                $image = new \Imagick($sourcePath);
                $image->setImageOrientation(\Imagick::ORIENTATION_TOPLEFT);
                $image->thumbnailImage($maxWidth, 0, true);
                $image->setImageFormat('webp');
                $image->setImageCompressionQuality($quality);
                $ok = $image->writeImage($targetPath);
                $image->clear();
                $image->destroy();
                return $ok;
            } catch (\Throwable) {
                // Fall through to GD backend.
            }
        }

        if (!function_exists('imagecreatefromjpeg') || !function_exists('imagewebp')) {
            return false;
        }

        $info = @getimagesize($sourcePath);
        if (!$info || empty($info['mime'])) {
            return false;
        }

        $createFrom = match ($info['mime']) {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null,
        };

        if (!$createFrom || !function_exists($createFrom)) {
            return false;
        }

        $sourceImage = @$createFrom($sourcePath);
        if (!$sourceImage) {
            return false;
        }

        $srcWidth = imagesx($sourceImage);
        $srcHeight = imagesy($sourceImage);
        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($sourceImage);
            return false;
        }

        $targetWidth = min($maxWidth, $srcWidth);
        $targetHeight = (int) round(($srcHeight / $srcWidth) * $targetWidth);

        $thumbImage = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);

        imagecopyresampled($thumbImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);
        $ok = imagewebp($thumbImage, $targetPath, $quality);

        imagedestroy($thumbImage);
        imagedestroy($sourceImage);

        return $ok;
    }
}
