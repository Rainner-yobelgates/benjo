<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class ShopLogo
{
    public static function store(UploadedFile $file): string
    {
        if ($file->getSize() > 2048 * 1024) {
            throw ValidationException::withMessages(['data.logo' => 'Ukuran logo maksimal 2 MB.']);
        }

        $contents = $file->get();
        $info = is_string($contents) ? @getimagesizefromstring($contents) : false;

        if (! $info || ! in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true)
            || $info[0] > 2048 || $info[1] > 2048) {
            throw ValidationException::withMessages(['data.logo' => 'Gunakan gambar PNG, JPEG, atau WebP maksimal 2048 x 2048 piksel.']);
        }

        $image = @imagecreatefromstring($contents);

        if ($image === false) {
            throw ValidationException::withMessages(['data.logo' => 'Gambar logo tidak dapat dibaca.']);
        }

        imagesavealpha($image, true);
        ob_start();

        try {
            $encoded = imagepng($image);
            $png = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        $path = 'settings/'.Str::ulid().'.png';

        if (! $encoded || ! $png || ! Storage::disk('public')->put($path, $png, 'public')) {
            throw new RuntimeException('Gagal menyimpan logo.');
        }

        return $path;
    }
}
