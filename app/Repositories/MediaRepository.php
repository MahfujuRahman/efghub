<?php

namespace App\Repositories;

use App\Enums\MediaTypeEnum;
use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaRepository extends Repository
{
    public static function model(): string
    {
        return Media::class;
    }

    public static function storeByRequest(UploadedFile $file, string $path, ?MediaTypeEnum $type = null): Model
    {
        $path = trim($path, '/');
        Storage::disk('public')->makeDirectory($path);
        $storedPath = Storage::disk('public')->put($path, $file);

        return self::create([
            'extension' => $file->extension(),
            'src' => $storedPath,
            'path' => $path,
            'type' => $type ?? self::detectMediaType($file),
            'size' => $file->getSize(),
            'original_file' => $file->getClientOriginalName(),
            'storage' => config('app.env'),
            'variants' => null,
        ]);
    }

    public static function typeFor(UploadedFile $file): MediaTypeEnum
    {
        return self::detectMediaType($file);
    }

    private static function detectMediaType(UploadedFile $file): MediaTypeEnum
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = (string) $file->getMimeType();

        // Images
        if (str_starts_with($mime, 'image/')) {
            return MediaTypeEnum::Image;
        }

        // Videos
        if (str_starts_with($mime, 'video/')) {
            return MediaTypeEnum::Video;
        }

        // Audio
        if (str_starts_with($mime, 'audio/')) {
            return MediaTypeEnum::Audio;
        }

        // Documents by extension
        return match ($extension) {
            'pdf' => MediaTypeEnum::Pdf,

            'doc', 'docx' => MediaTypeEnum::Doc,

            'xls', 'xlsx' => MediaTypeEnum::Xls,

            'ppt', 'pptx' => MediaTypeEnum::Ppt,

            'txt' => MediaTypeEnum::Txt,

            default => MediaTypeEnum::File,
        };
    }

    public static function updateByRequest(UploadedFile $file, Model $media, string $path, ?MediaTypeEnum $type = null): Model
    {
        $path = trim($path, '/');
        $storedPath = Storage::disk('public')->put($path, $file);

        if ($media->src && Storage::disk('public')->exists($media->src)) {
            Storage::disk('public')->delete($media->src);
        }

        $media->update([
            'extension' => $file->extension(),
            'src' => $storedPath,
            'path' => $path,
            'type' => $type ?? self::detectMediaType($file),
            'size' => $file->getSize(),
            'original_file' => $file->getClientOriginalName(),
            'storage' => config('app.env'),
            'variants' => null,
        ]);

        return $media;
    }

    public static function deleteMedia(?Model $media): void
    {
        if (! $media) {
            return;
        }

        // Files are written to the `public` disk in storeByRequest/updateByRequest,
        // so they must be removed from that same disk (not the default).
        if ($media->src && Storage::disk('public')->exists($media->src)) {
            Storage::disk('public')->delete($media->src);
        }
        if (! empty($media->variants)) {
            $variants = is_array($media->variants) ? $media->variants : json_decode($media->variants, true, 512, JSON_THROW_ON_ERROR);
            foreach ($variants as $variantPath) {
                if (Storage::disk('public')->exists($variantPath)) {
                    Storage::disk('public')->delete($variantPath);
                }
            }
        }

        $media->delete();
    }
}
