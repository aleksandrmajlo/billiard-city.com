<?php

namespace App\Support;

class ImageOptimizer
{
    public static function galleryPreview(string $src, int $width = 351, int $height = 220): string
    {
        $src = ltrim($src, '/');

        $originalPath = public_path($src);

        if (!file_exists($originalPath)) {
            return asset($src);
        }

        $info = pathinfo($src);

        $optimizedDir = 'optimized/gallery';
        $optimizedName = $info['filename'] . "-{$width}x{$height}.webp";
        $optimizedRelative = $optimizedDir . '/' . $optimizedName;
        $optimizedPath = public_path($optimizedRelative);

        if (file_exists($optimizedPath)) {
            return asset($optimizedRelative);
        }

        if (!is_dir(public_path($optimizedDir))) {
            mkdir(public_path($optimizedDir), 0755, true);
        }

        self::makeWebp($originalPath, $optimizedPath, $width, $height);

        return file_exists($optimizedPath)
            ? asset($optimizedRelative)
            : asset($src);
    }

    private static function makeWebp(string $source, string $destination, int $width, int $height): void
    {
        if (!extension_loaded('gd')) {
            return;
        }

        $imageInfo = getimagesize($source);

        if (!$imageInfo) {
            return;
        }

        [$sourceWidth, $sourceHeight] = $imageInfo;
        $mime = $imageInfo['mime'] ?? '';

        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/png'  => imagecreatefrompng($source),
            'image/webp' => imagecreatefromwebp($source),
            default      => null,
        };

        if (!$image) {
            return;
        }

        $thumb = imagecreatetruecolor($width, $height);

        imagealphablending($thumb, true);
        imagesavealpha($thumb, true);

        $sourceRatio = $sourceWidth / $sourceHeight;
        $targetRatio = $width / $height;

        if ($sourceRatio > $targetRatio) {
            $newHeight = $sourceHeight;
            $newWidth = (int) ($sourceHeight * $targetRatio);
            $srcX = (int) (($sourceWidth - $newWidth) / 2);
            $srcY = 0;
        } else {
            $newWidth = $sourceWidth;
            $newHeight = (int) ($sourceWidth / $targetRatio);
            $srcX = 0;
            $srcY = (int) (($sourceHeight - $newHeight) / 2);
        }

        imagecopyresampled(
            $thumb,
            $image,
            0,
            0,
            $srcX,
            $srcY,
            $width,
            $height,
            $newWidth,
            $newHeight
        );

        imagewebp($thumb, $destination, 82);

        imagedestroy($image);
        imagedestroy($thumb);
    }

    public static function publicPreview(string $path, int $width, int $height): string
    {
        $path = ltrim($path, '/');

        $source = public_path($path);

        if (!file_exists($source)) {
            return asset($path);
        }

        $info = pathinfo($path);

        $targetDir = public_path('optimized/' . dirname($path));
        $targetPath = $targetDir . '/' . $info['filename'] . "-{$width}x{$height}.webp";

        $targetUrl = asset('optimized/' . dirname($path) . '/' . $info['filename'] . "-{$width}x{$height}.webp");

        if (file_exists($targetPath)) {
            return $targetUrl;
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $mime = mime_content_type($source);

        $image = match ($mime) {
            'image/png' => imagecreatefrompng($source),
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/webp' => imagecreatefromwebp($source),
            default => null,
        };

        if (!$image) {
            return asset($path);
        }

        $srcWidth = imagesx($image);
        $srcHeight = imagesy($image);

        $thumb = imagecreatetruecolor($width, $height);

        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);

        imagecopyresampled(
            $thumb,
            $image,
            0,
            0,
            0,
            0,
            $width,
            $height,
            $srcWidth,
            $srcHeight
        );

        imagewebp($thumb, $targetPath, 82);

        imagedestroy($image);
        imagedestroy($thumb);

        return $targetUrl;
    }
}
