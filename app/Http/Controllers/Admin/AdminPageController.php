<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPillar;
use App\Models\AboutSpread;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Policy;
use App\Models\ServiceCategory;
use App\Models\ServiceMenuImage;
use App\Services\MediaService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminPageController extends Controller
{
    public function edit(string $slug): Response
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $sections = $page->sections ?? [];
        if (isset($sections['hero_bg_image'])) {
            $sections['hero_bg_image_url'] = MediaService::resolveUrl($sections['hero_bg_image']);
        }

        $pageData = [
            'id' => $page->id,
            'slug' => $page->slug,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'banner_eyebrow' => $page->banner_eyebrow,
            'banner_title' => $page->banner_title,
            'banner_image' => $page->banner_image,
            'banner_image_url' => MediaService::resolveUrl($page->banner_image),
            'sections' => $sections,
        ];

        $extra = match ($slug) {
            'home' => [
                'galleryItems' => GalleryItem::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn ($item) => [
                        ...$item->toArray(),
                        'image_url' => MediaService::resolveUrl($item->image_path),
                        'lightbox_image_url' => MediaService::resolveUrl($item->lightbox_image_path ?: $item->image_path),
                    ]),
            ],
            'about' => [
                'spreads' => AboutSpread::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn ($item) => [
                        ...$item->toArray(),
                        'image_url' => MediaService::resolveUrl($item->image_path),
                    ]),
                'pillars' => AboutPillar::query()->orderBy('sort_order')->orderBy('id')->get(),
            ],
            'services' => [
                'menuImages' => ServiceMenuImage::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn ($item) => [
                        ...$item->toArray(),
                        'image_url' => MediaService::resolveUrl($item->image_path),
                    ]),
                'categories' => ServiceCategory::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->with('services')
                    ->get(),
            ],
            'faq' => [
                'faqs' => Faq::query()->orderBy('sort_order')->orderBy('id')->get(),
            ],
            'policy' => [
                'policies' => Policy::query()->orderBy('sort_order')->orderBy('id')->get(),
            ],
            default => [],
        };

        $component = 'Admin/Pages/' . ucfirst($slug);

        return Inertia::render($component, [
            'page' => $pageData,
            ...$extra,
        ]);
    }

    public function update(Request $request, string $slug, MediaService $mediaService): RedirectResponse
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'banner_eyebrow' => ['nullable', 'string', 'max:255'],
            'banner_title' => ['nullable', 'string', 'max:255'],
            'banner_image' => ['nullable', 'string', 'max:500'],
            'banner_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_bg_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sections' => ['nullable', 'array'],
        ]);

        $oldBanner = $page->banner_image;
        $bannerImage = $validated['banner_image'] ?? $oldBanner;
        if ($request->hasFile('banner_image_file')) {
            $bannerImage = $mediaService->storeUploadedFile(
                $request->file('banner_image_file'),
                'banners'
            );
        }

        $sections = array_merge($page->sections ?? [], $validated['sections'] ?? []);
        unset($sections['hero_bg_image_url']);

        foreach ($sections as $key => $val) {
            if (is_string($val) && str_ends_with($key, '_url')) {
                $sections[$key] = preg_replace('#^/+(https?://)#i', '$1', trim($val));
            }
        }

        $oldHero = $page->sections['hero_bg_image'] ?? null;
        if ($slug === 'home' && $request->hasFile('hero_bg_image_file')) {
            $sections['hero_bg_image'] = $mediaService->storeUploadedFile(
                $request->file('hero_bg_image_file'),
                'hero'
            );
        }

        $page->update([
            'meta_title' => $validated['meta_title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'banner_eyebrow' => $validated['banner_eyebrow'] ?? null,
            'banner_title' => $validated['banner_title'] ?? null,
            'banner_image' => $bannerImage,
            'sections' => $sections,
        ]);

        if ($oldBanner && $oldBanner !== $bannerImage) {
            $mediaService->deleteIfLocalAndUnused($oldBanner);
        }
        if ($slug === 'home' && $oldHero && isset($sections['hero_bg_image']) && $oldHero !== $sections['hero_bg_image']) {
            $mediaService->deleteIfLocalAndUnused($oldHero);
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã lưu nội dung trang ' . strtoupper($slug) . '.');
    }
}

