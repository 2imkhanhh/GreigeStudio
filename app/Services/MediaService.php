<?php

namespace App\Services;

use App\Models\AboutSpread;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\ServiceMenuImage;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public static function resolveUrl(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function storeUploadedFile(UploadedFile $file, string $folder = 'media'): string
    {
        return $file->store($folder, 'public');
    }

    public function deleteIfLocalAndUnused(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://', 'data:', '/'])) {
            return;
        }

        if ($this->isReferenced($path)) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function isReferenced(string $path): bool
    {
        if (Setting::where('value', $path)->exists()) {
            return true;
        }

        if (Page::where('banner_image', $path)->exists()) {
            return true;
        }

        if (Page::whereJsonContains('sections->hero_bg_image', $path)->exists()) {
            return true;
        }

        if (GalleryItem::where('image_path', $path)->orWhere('lightbox_image_path', $path)->exists()) {
            return true;
        }

        if (AboutSpread::where('image_path', $path)->exists()) {
            return true;
        }

        if (ServiceMenuImage::where('image_path', $path)->exists()) {
            return true;
        }

        return false;
    }
}

