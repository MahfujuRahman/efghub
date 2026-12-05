<?php

namespace App\Repositories;

use App\Enums\MediaTypeEnum;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * KYC documents, drawn signatures and signed agreements (social-cart-app pattern). Each
 * file is encrypted with the app key before it is written to the private `kyc` disk,
 * which the web server never serves. The Media row keeps the original name, type and
 * size; `storage` is "kyc" for these rows.
 */
class KycFileRepository
{
    public const DISK = 'kyc';

    public static function store(UploadedFile $file, string $folder = 'documents'): Media
    {
        return self::storeContent(
            (string) file_get_contents($file->getRealPath()),
            $file->getClientOriginalName(),
            (string) $file->getMimeType(),
            MediaRepository::typeFor($file),
            $folder,
        );
    }

    public static function storeContent(string $content, string $originalName, string $mime, MediaTypeEnum $type, string $folder = 'documents'): Media
    {
        $path = $folder.'/'.Str::uuid()->toString().'.enc';

        Storage::disk(self::DISK)->put($path, Crypt::encryptString(base64_encode($content)));

        return Media::query()->create([
            'extension' => pathinfo($originalName, PATHINFO_EXTENSION) ?: null,
            'src' => $path,
            'path' => $folder,
            'type' => $type,
            'size' => strlen($content),
            'original_file' => Str::limit($originalName, 180, ''),
            'storage' => self::DISK,
            'variants' => ['mime' => $mime],
        ]);
    }

    /**
     * The decrypted file, or null when it is missing or cannot be decrypted.
     */
    public static function contents(Media $media): ?string
    {
        if ($media->storage !== self::DISK || ! Storage::disk(self::DISK)->exists($media->src)) {
            return null;
        }

        try {
            return base64_decode(Crypt::decryptString((string) Storage::disk(self::DISK)->get($media->src)), true) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function mime(Media $media): string
    {
        return (string) ($media->variants['mime'] ?? 'application/octet-stream');
    }

    /**
     * Removes the encrypted file and its Media row (a replaced draft document).
     */
    public static function delete(Media $media): void
    {
        if ($media->storage === self::DISK) {
            Storage::disk(self::DISK)->delete($media->src);
        }

        $media->forceDelete();
    }
}
