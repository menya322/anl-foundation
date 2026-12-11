<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Writes resized WebP copies next to each photo in public/images:
 * photo.jpg -> photo-640.webp, photo-1280.webp (only sizes smaller than the original).
 * <x-img> picks them up automatically through srcset.
 */
class MakeImageVariants extends Command
{
    protected $signature = 'images:variants {--force : Rebuild variants that already exist}';

    protected $description = 'Generate responsive WebP variants for photos in public/images';

    public const WIDTHS = [640, 1280];

    public function handle(): int
    {
        $made = 0;

        foreach (File::allFiles(public_path('images')) as $file) {
            $path = $file->getPathname();

            if (! preg_match('/\.(jpe?g|png)$/i', $path) || preg_match('/-\d+\.webp$/', $path)
                || str_contains(str_replace('\\', '/', $path), '/images/misc/')) {
                continue;
            }

            [$w, $h] = getimagesize($path) ?: [0, 0];
            $src = null;

            foreach (self::WIDTHS as $target) {
                $out = preg_replace('/\.(jpe?g|png)$/i', "-{$target}.webp", $path);

                if ($target >= $w || (! $this->option('force') && file_exists($out))) {
                    continue;
                }

                $src ??= imagecreatefromstring(file_get_contents($path));
                $resized = imagescale($src, $target, (int) round($h * $target / $w), IMG_BICUBIC);
                imagepalettetotruecolor($resized);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagewebp($resized, $out, 72);
                imagedestroy($resized);
                $made++;
            }

            if ($src) {
                imagedestroy($src);
            }
        }

        $this->info("Wrote {$made} WebP variants.");

        return self::SUCCESS;
    }
}
