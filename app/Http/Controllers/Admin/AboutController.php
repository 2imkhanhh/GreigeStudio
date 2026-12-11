<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPillar;
use App\Models\AboutSpread;
use App\Services\MediaService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function storeSpread(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_position' => ['required', 'in:left,right'],
            'paragraphs_text' => ['required', 'string'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['required_without:image_path', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $validated['image_path'] ?? '';
        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'about');
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", $validated['paragraphs_text']))
        ));

        AboutSpread::create([
            'image_path' => $imagePath,
            'alt_text' => $validated['alt_text'] ?? '',
            'image_position' => $validated['image_position'],
            'paragraphs' => $paragraphs,
            'sort_order' => $validated['sort_order'] ?? (AboutSpread::max('sort_order') + 1),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm khối câu chuyện About Us.');
    }

    public function updateSpread(Request $request, AboutSpread $spread, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_position' => ['required', 'in:left,right'],
            'paragraphs_text' => ['required', 'string'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $oldPath = $spread->image_path;
        $imagePath = ($validated['image_path'] ?? null) ?: $oldPath;
        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'about');
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", $validated['paragraphs_text']))
        ));

        $spread->update([
            'image_path' => $imagePath,
            'alt_text' => $validated['alt_text'] ?? '',
            'image_position' => $validated['image_position'],
            'paragraphs' => $paragraphs,
            'sort_order' => $validated['sort_order'] ?? $spread->sort_order,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if ($oldPath && $oldPath !== $imagePath) {
            $mediaService->deleteIfLocalAndUnused($oldPath);
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật khối câu chuyện.');
    }

    public function destroySpread(AboutSpread $spread, MediaService $mediaService): RedirectResponse
    {
        $oldPath = $spread->image_path;
        $spread->delete();
        $mediaService->deleteIfLocalAndUnused($oldPath);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa khối câu chuyện.');
    }

    public function storePillar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        AboutPillar::create($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm Pillar mới.');
    }

    public function updatePillar(Request $request, AboutPillar $pillar): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $pillar->update($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật Pillar.');
    }

    public function destroyPillar(AboutPillar $pillar): RedirectResponse
    {
        $pillar->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa Pillar.');
    }
}

