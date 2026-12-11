<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceMenuImage;
use App\Services\MediaService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function storeMenuImage(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['required_without:image_path', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $validated['image_path'] ?? '';
        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'services');
        }

        ServiceMenuImage::create([
            'title' => $validated['title'] ?? 'Service Menu',
            'alt_text' => $validated['alt_text'] ?? ($validated['title'] ?? 'Greige Studio Service Menu'),
            'image_path' => $imagePath,
            'sort_order' => $validated['sort_order'] ?? (ServiceMenuImage::max('sort_order') + 1),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm ảnh Menu dịch vụ.');
    }

    public function updateMenuImage(Request $request, ServiceMenuImage $image, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $oldPath = $image->image_path;
        $imagePath = ($validated['image_path'] ?? null) ?: $oldPath;
        if ($request->hasFile('image_file')) {
            $imagePath = $mediaService->storeUploadedFile($request->file('image_file'), 'services');
        }

        $image->update([
            'title' => $validated['title'] ?? $image->title,
            'alt_text' => $validated['alt_text'] ?? $image->alt_text,
            'image_path' => $imagePath,
            'sort_order' => $validated['sort_order'] ?? $image->sort_order,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if ($oldPath && $oldPath !== $imagePath) {
            $mediaService->deleteIfLocalAndUnused($oldPath);
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật ảnh Menu.');
    }

    public function destroyMenuImage(ServiceMenuImage $image, MediaService $mediaService): RedirectResponse
    {
        $oldPath = $image->image_path;
        $image->delete();
        $mediaService->deleteIfLocalAndUnused($oldPath);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa ảnh Menu.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:service_categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['name']);
        if (ServiceCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        ServiceCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? (ServiceCategory::max('sort_order') + 1),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm danh mục dịch vụ.');
    }

    public function updateCategory(Request $request, ServiceCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:service_categories,slug,' . $category->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $category->sort_order,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật danh mục dịch vụ.');
    }

    public function destroyCategory(ServiceCategory $category): RedirectResponse
    {
        $category->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa danh mục dịch vụ.');
    }

    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_display' => ['nullable', 'string', 'max:64'],
            'duration_display' => ['nullable', 'string', 'max:64'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        Service::create($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm dịch vụ mới.');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_display' => ['nullable', 'string', 'max:64'],
            'duration_display' => ['nullable', 'string', 'max:64'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $service->update($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật dịch vụ.');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        $service->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa dịch vụ.');
    }
}

