<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

readonly class ImageService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(
            new Driver()
        );
    }

    /**
     * Get image url
     */
    public function getUrl(string $path, ?int $width = null, ?int $height = null): string
    {
        $path = $this->scale(
            path: $path,
            width: $width,
            height: $height
        );

        return Storage::url(str_replace(storage_path().'/app/public', '', $path));
    }

    /**
     * Resize image
     */
    public function scale(string $path, ?int $width = null, ?int $height = null): string
    {
        $baseName = pathinfo($path, PATHINFO_BASENAME);
        $newPath = pathinfo($path, PATHINFO_DIRNAME)
            .'/'
            .implode('x', [$width, $height])
            .':'
            .$baseName;

        if (!file_exists($newPath)) {
            $image = $this->manager->read($path);

            $image->scale(width: $width, height: $height);
            $image->save($newPath);
        }

        return $newPath;
    }
}
