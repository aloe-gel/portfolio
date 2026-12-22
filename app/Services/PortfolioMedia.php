<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PortfolioMedia
{
    public function store(UploadedFile $file, string $resource): string
    {
        $disk = Storage::disk('local');
        if ($resource === 'resumes') {
            $path = $disk->putFileAs('portfolio/resumes', $file, Str::uuid().'.pdf');
            if ($path === false) {
                throw new RuntimeException('Unable to store the resume.');
            }

            return $path;
        }

        $source = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($source === false) {
            throw ValidationException::withMessages(['upload' => 'The image could not be decoded.']);
        }

        $width = min(1600, imagesx($source));
        $optimized = imagescale($source, $width);
        if ($optimized === false) {
            throw ValidationException::withMessages(['upload' => 'The image could not be resized.']);
        }

        imagepalettetotruecolor($optimized);
        imagealphablending($optimized, false);
        imagesavealpha($optimized, true);
        ob_start();
        try {
            $encoded = imagewebp($optimized, null, 84);
        } finally {
            $bytes = ob_get_clean();
        }

        $path = 'portfolio/screenshots/'.Str::uuid().'.webp';
        if (! $encoded || ! $bytes || ! $disk->put($path, $bytes)) {
            throw new RuntimeException('Unable to store the screenshot.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && ! Storage::disk('local')->delete($path)) {
            report(new RuntimeException('Unable to remove an obsolete portfolio file.'));
        }
    }
}
