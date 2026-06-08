<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait InteractsWithUploadedImages
{
    /**
     * Priorité : fichier uploadé ; sinon champ texte `image_url` ; sinon conserve `$previous`.
     */
    protected function resolveImageFromRequest(
        Request $request,
        string $fileInputName,
        string $storageSubdir,
        ?string $previous = null,
        string $urlFieldName = 'image_url',
    ): ?string {
        if ($request->hasFile($fileInputName)) {
            $this->deleteStoredPublicImage($previous, $storageSubdir);

            $path = $request->file($fileInputName)->store($storageSubdir, 'public');

            return asset('storage/'.$path);
        }

        $url = $request->input($urlFieldName);
        if (is_string($url) && trim($url) !== '') {
            return trim($url);
        }

        if ($request->boolean('remove_image')) {
            $this->deleteStoredPublicImage($previous, $storageSubdir);

            return null;
        }

        return $previous;
    }

    protected function deleteStoredPublicImage(?string $imageValue, string $subdirMarker): void
    {
        if ($imageValue === null || $imageValue === '') {
            return;
        }

        $path = parse_url($imageValue, PHP_URL_PATH);
        if (! is_string($path) || ! str_contains($path, $subdirMarker)) {
            return;
        }

        $relative = ltrim(preg_replace('#^/storage/#', '', $path), '/');
        if ($relative !== '' && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}
