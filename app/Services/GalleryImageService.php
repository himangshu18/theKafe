<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryImageService
{
    private const DERIVATIVE_WIDTH = 640;

    /**
     * Copy a static original asset (preserving original pixels untouched) and create WebP/AVIF + responsive derivatives.
     *
     * @return array{image_path: string, width: ?int, height: ?int}
     */
    public function publishFromPublicOriginal(string $sourcePublicRelativePath, string $targetPublicRelativePath): array
    {
        $sourceAbs = public_path(ltrim($sourcePublicRelativePath, '/'));
        $targetRelative = ltrim($targetPublicRelativePath, '/');
        $targetAbs = public_path($targetRelative);

        if (! is_file($sourceAbs)) {
            return [
                'image_path' => $targetRelative,
                'width' => null,
                'height' => null,
            ];
        }

        $targetDir = dirname($targetAbs);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (! is_file($targetAbs) || md5_file($targetAbs) !== md5_file($sourceAbs)) {
            copy($sourceAbs, $targetAbs);
        }

        [$width, $height] = $this->readDimensions($targetAbs);
        $this->generateDerivativesForFile($targetAbs);

        return [
            'image_path' => $targetRelative,
            'width' => $width,
            'height' => $height,
        ];
    }

    /**
     * Store a newly uploaded gallery photograph on public storage disk and build WebP/AVIF derivatives.
     *
     * @return array{image_path: string, width: ?int, height: ?int}
     */
    public function storeUploaded(UploadedFile $file, string $title): array
    {
        $slug = Str::slug($title) ?: 'kafe-gallery';
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = sprintf('%s-%s.%s', $slug, Str::lower(Str::random(6)), $ext);

        $storedRelative = $file->storeAs('gallery', $filename, 'public');
        $storedAbs = Storage::disk('public')->path($storedRelative);

        [$width, $height] = $this->readDimensions($storedAbs);
        $this->generateDerivativesForFile($storedAbs);

        return [
            'image_path' => $storedRelative,
            'width' => $width,
            'height' => $height,
        ];
    }

    public function generateDerivativesForStoragePath(string $storageRelativePath): void
    {
        $abs = Storage::disk('public')->path(ltrim($storageRelativePath, '/'));
        if (is_file($abs)) {
            $this->generateDerivativesForFile($abs);
        }
    }

    public function deleteManagedAsset(?string $imagePath): void
    {
        if (! $imagePath || str_starts_with($imagePath, 'images/')) {
            return;
        }

        $disk = Storage::disk('public');
        $abs = $disk->path($imagePath);
        $info = pathinfo($imagePath);
        $dir = ($info['dirname'] ?? '.') !== '.' ? $info['dirname'].'/' : '';
        $base = $info['filename'] ?? '';
        $ext = $info['extension'] ?? 'jpg';

        foreach ([
            $imagePath,
            "{$dir}{$base}.webp",
            "{$dir}{$base}.avif",
            "{$dir}{$base}-".self::DERIVATIVE_WIDTH."w.{$ext}",
            "{$dir}{$base}-".self::DERIVATIVE_WIDTH.'w.webp',
            "{$dir}{$base}-".self::DERIVATIVE_WIDTH.'w.avif',
        ] as $candidate) {
            if ($candidate !== '' && $disk->exists($candidate)) {
                $disk->delete($candidate);
            }
        }

        if (is_file($abs)) {
            @unlink($abs);
        }
    }

    public function publicUrl(string $imagePath): string
    {
        if (str_starts_with($imagePath, 'images/') || str_starts_with($imagePath, '/images/')) {
            return asset(ltrim($imagePath, '/'));
        }

        return asset('storage/'.ltrim($imagePath, '/'));
    }

    /**
     * @return array{
     *     fallback: string,
     *     srcset: ?string,
     *     webp_srcset: ?string,
     *     avif_srcset: ?string,
     *     width: ?int,
     *     height: ?int
     * }
     */
    public function resolvePictureData(?string $imagePath, ?int $width = null, ?int $height = null): array
    {
        if (! $imagePath) {
            return [
                'fallback' => '',
                'srcset' => null,
                'webp_srcset' => null,
                'avif_srcset' => null,
                'width' => $width,
                'height' => $height,
            ];
        }

        $isPublicAsset = str_starts_with($imagePath, 'images/') || str_starts_with($imagePath, '/images/');
        $cleanPath = ltrim($imagePath, '/');
        $abs = $isPublicAsset
            ? public_path($cleanPath)
            : Storage::disk('public')->path($cleanPath);

        if (($width === null || $height === null) && is_file($abs)) {
            [$width, $height] = $this->readDimensions($abs);
        }

        $info = pathinfo($abs);
        $dirAbs = $info['dirname'] ?? '';
        $base = $info['filename'] ?? '';
        $ext = $info['extension'] ?? 'jpg';

        $relInfo = pathinfo($cleanPath);
        $relDir = ($relInfo['dirname'] ?? '.') !== '.' ? $relInfo['dirname'].'/' : '';

        $urlFor = function (string $rel) use ($isPublicAsset): string {
            return $isPublicAsset ? asset($rel) : asset('storage/'.ltrim($rel, '/'));
        };

        $wFull = $width ?: 1080;
        $fallbackUrl = $urlFor($cleanPath);

        $fallbackSet = [$fallbackUrl.' '.$wFull.'w'];
        $smallOrigRel = "{$relDir}{$base}-".self::DERIVATIVE_WIDTH."w.{$ext}";
        if (is_file("{$dirAbs}/{$base}-".self::DERIVATIVE_WIDTH."w.{$ext}") && $wFull > self::DERIVATIVE_WIDTH) {
            array_unshift($fallbackSet, $urlFor($smallOrigRel).' '.self::DERIVATIVE_WIDTH.'w');
        }

        $webpSet = [];
        if (is_file("{$dirAbs}/{$base}-".self::DERIVATIVE_WIDTH.'w.webp') && $wFull > self::DERIVATIVE_WIDTH) {
            $webpSet[] = $urlFor("{$relDir}{$base}-".self::DERIVATIVE_WIDTH.'w.webp').' '.self::DERIVATIVE_WIDTH.'w';
        }
        if (is_file("{$dirAbs}/{$base}.webp")) {
            $webpSet[] = $urlFor("{$relDir}{$base}.webp").' '.$wFull.'w';
        }

        $avifSet = [];
        if (is_file("{$dirAbs}/{$base}-".self::DERIVATIVE_WIDTH.'w.avif') && $wFull > self::DERIVATIVE_WIDTH) {
            $avifSet[] = $urlFor("{$relDir}{$base}-".self::DERIVATIVE_WIDTH.'w.avif').' '.self::DERIVATIVE_WIDTH.'w';
        }
        if (is_file("{$dirAbs}/{$base}.avif")) {
            $avifSet[] = $urlFor("{$relDir}{$base}.avif").' '.$wFull.'w';
        }

        return [
            'fallback' => $fallbackUrl,
            'srcset' => count($fallbackSet) > 1 ? implode(', ', $fallbackSet) : null,
            'webp_srcset' => $webpSet !== [] ? implode(', ', $webpSet) : null,
            'avif_srcset' => $avifSet !== [] ? implode(', ', $avifSet) : null,
            'width' => $width,
            'height' => $height,
        ];
    }

    /**
     * @return array{0: ?int, 1: ?int}
     */
    private function readDimensions(string $filePath): array
    {
        if (! is_file($filePath)) {
            return [null, null];
        }

        $size = @getimagesize($filePath);
        if (! is_array($size)) {
            return [null, null];
        }

        return [(int) $size[0], (int) $size[1]];
    }

    private function generateDerivativesForFile(string $filePath): void
    {
        if (! is_file($filePath)) {
            return;
        }

        $info = pathinfo($filePath);
        $dir = $info['dirname'] ?? '';
        $base = $info['filename'] ?? '';
        $ext = strtolower($info['extension'] ?? '');

        $image = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($filePath),
            'png' => @imagecreatefrompng($filePath),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : false,
            default => false,
        };

        if (! $image) {
            return;
        }

        $srcW = imagesx($image);
        $srcH = imagesy($image);

        if (function_exists('imagewebp')) {
            $webpPath = "{$dir}/{$base}.webp";
            if (! is_file($webpPath)) {
                imagewebp($image, $webpPath, 84);
            }
        }

        if (function_exists('imageavif')) {
            $avifPath = "{$dir}/{$base}.avif";
            if (! is_file($avifPath)) {
                @imageavif($image, $avifPath, 68);
            }
        }

        if ($srcW > self::DERIVATIVE_WIDTH) {
            $smallH = (int) round($srcH * (self::DERIVATIVE_WIDTH / $srcW));
            $resized = imagecreatetruecolor(self::DERIVATIVE_WIDTH, $smallH);
            if ($resized) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, self::DERIVATIVE_WIDTH, $smallH, $srcW, $srcH);

                if (in_array($ext, ['jpg', 'jpeg'], true)) {
                    $smallOrig = "{$dir}/{$base}-".self::DERIVATIVE_WIDTH."w.{$ext}";
                    if (! is_file($smallOrig)) {
                        imagejpeg($resized, $smallOrig, 86);
                    }
                } elseif ($ext === 'png') {
                    $smallOrig = "{$dir}/{$base}-".self::DERIVATIVE_WIDTH."w.{$ext}";
                    if (! is_file($smallOrig)) {
                        imagepng($resized, $smallOrig, 7);
                    }
                }

                if (function_exists('imagewebp')) {
                    $smallWebp = "{$dir}/{$base}-".self::DERIVATIVE_WIDTH.'w.webp';
                    if (! is_file($smallWebp)) {
                        imagewebp($resized, $smallWebp, 84);
                    }
                }

                if (function_exists('imageavif')) {
                    $smallAvif = "{$dir}/{$base}-".self::DERIVATIVE_WIDTH.'w.avif';
                    if (! is_file($smallAvif)) {
                        @imageavif($resized, $smallAvif, 68);
                    }
                }

                imagedestroy($resized);
            }
        }

        imagedestroy($image);
    }
}
