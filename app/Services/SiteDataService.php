<?php

namespace App\Services;

use App\Models\AboutPillar;
use App\Models\AboutSpread;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Policy;
use App\Models\ServiceCategory;
use App\Models\ServiceMenuImage;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SiteDataService
{
    public const CACHE_KEYS = [
        'site.settings',
        'site.navigation',
        'site.pages',
        'site.home',
        'site.about',
        'site.services',
        'site.faq',
        'site.policy',
    ];

    public static function clearCache(): void
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    public static function formatPhoneHref(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        $trimmed = trim($phone);
        $hasPlus = str_starts_with($trimmed, '+');
        $digits = preg_replace('/\D+/', '', $trimmed) ?? '';

        if ($digits === '') {
            return '';
        }

        if ($hasPlus) {
            return '+' . $digits;
        }

        // Standard 10-digit US number (e.g. (925) 837-1471 -> +19258371471)
        if (strlen($digits) === 10 && ! str_starts_with($digits, '0')) {
            return '+1' . $digits;
        }

        return $digits;
    }

    public function getSettings(): array
    {
        return Cache::rememberForever('site.settings', function () {
            $settings = Setting::query()->pluck('value', 'key')->toArray();

            if (! empty($settings['phone_display'])) {
                $settings['phone_href'] = self::formatPhoneHref($settings['phone_display']);
            }

            return $settings;
        });
    }

    public function getNavigation(): array
    {
        return Cache::rememberForever('site.navigation', function () {
            $items = NavigationItem::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            return [
                'header' => $items->where('show_in_header', true)->values(),
                'footer' => $items->where('show_in_footer', true)->values(),
            ];
        });
    }

    public function getPage(string $slug): ?Page
    {
        $pages = Cache::rememberForever('site.pages', function () {
            return Page::all()->keyBy('slug');
        });

        return $pages->get($slug);
    }

    public function getHomeData(): array
    {
        return Cache::rememberForever('site.home', function () {
            return [
                'galleryItems' => GalleryItem::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ];
        });
    }

    public function getAboutData(): array
    {
        return Cache::rememberForever('site.about', function () {
            return [
                'spreads' => AboutSpread::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
                'pillars' => AboutPillar::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ];
        });
    }

    public function getServicesData(): array
    {
        return Cache::rememberForever('site.services', function () {
            return [
                'menuImages' => ServiceMenuImage::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
                'categories' => ServiceCategory::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->with(['services' => function ($query) {
                        $query->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('id');
                    }])
                    ->get(),
            ];
        });
    }

    public function getFaqData(): array
    {
        return Cache::rememberForever('site.faq', function () {
            return [
                'faqs' => Faq::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ];
        });
    }

    public function getPolicyData(): array
    {
        return Cache::rememberForever('site.policy', function () {
            return [
                'policies' => Policy::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ];
        });
    }
}

