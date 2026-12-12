<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\MediaService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'lightbox_caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['required_without:image_path', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'grid_slot' => ['required', 'integer', 'min:1', 'max:6'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $validated['image_path'] ?? '';
        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'gallery');
        }

        $slot = (int) $validated['grid_slot'];
        $gridSlot = in_array($slot, [4, 5], true) ? 3 : $slot;

        GalleryItem::create([
            'title' => $validated['title'],
            'lightbox_caption' => $validated['lightbox_caption'] ?? $validated['title'],
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'image_path' => $imagePath,
            'lightbox_image_path' => $imagePath,
            'grid_slot' => $gridSlot,
            'sort_order' => $validated['sort_order'] ?? (GalleryItem::max('sort_order') + 1),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm ảnh mới vào Gallery.');
    }

    public function update(Request $request, GalleryItem $item, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'lightbox_caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'grid_slot' => ['required', 'integer', 'min:1', 'max:6'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $oldPath = $item->image_path;
        $oldLightboxPath = $item->lightbox_image_path;
        $imagePath = ($validated['image_path'] ?? null) ?: $oldPath;
        $lightboxPath = $oldLightboxPath;

        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'gallery');
            $lightboxPath = $imagePath;
        } elseif (! empty($validated['image_path']) && $validated['image_path'] !== $oldPath) {
            $lightboxPath = $validated['image_path'];
        }

        $slot = (int) $validated['grid_slot'];
        $gridSlot = in_array($slot, [4, 5], true) ? 3 : $slot;

        $item->update([
            'title' => $validated['title'],
            'lightbox_caption' => $validated['lightbox_caption'] ?? $validated['title'],
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'image_path' => $imagePath,
            'lightbox_image_path' => $lightboxPath,
            'grid_slot' => $gridSlot,
            'sort_order' => $validated['sort_order'] ?? $item->sort_order,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if ($oldPath && $oldPath !== $imagePath) {
            $mediaService->deleteIfLocalAndUnused($oldPath);
        }
        if ($oldLightboxPath && $oldLightboxPath !== $lightboxPath && $oldLightboxPath !== $oldPath) {
            $mediaService->deleteIfLocalAndUnused($oldLightboxPath);
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật ảnh Gallery.');
    }

    public function destroy(GalleryItem $item, MediaService $mediaService): RedirectResponse
    {
        $imagePath = $item->image_path;
        $lightboxPath = $item->lightbox_image_path;
        $item->delete();

        $mediaService->deleteIfLocalAndUnused($imagePath);
        if ($lightboxPath && $lightboxPath !== $imagePath) {
            $mediaService->deleteIfLocalAndUnused($lightboxPath);
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa ảnh khỏi Gallery.');
    }
}

