<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MediaController extends Controller
{
    public function index(): Response
    {
        $items = Media::query()
            ->latest()
            ->get()
            ->map(fn ($item) => [
                ...$item->toArray(),
                'url' => MediaService::resolveUrl($item->file_path),
            ]);

        return Inertia::render('Admin/Media/Index', [
            'mediaItems' => $items,
        ]);
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:8192'],
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:500'],
        ]);

        $mediaService->storeToLibrary(
            $request->file('file'),
            $validated['title'] ?? null,
            $validated['alt_text'] ?? null,
            'media'
        );

        return back()->with('success', 'Đã tải ảnh lên thư viện Storage.');
    }

    public function destroy(Media $media, MediaService $mediaService): RedirectResponse
    {
        $path = $media->file_path;
        $media->delete();
        $mediaService->deleteIfLocalAndUnused($path);

        return back()->with('success', 'Đã xóa ảnh khỏi thư viện Storage.');
    }
}

