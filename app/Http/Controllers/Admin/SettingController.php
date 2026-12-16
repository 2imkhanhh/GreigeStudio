<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\Setting;
use App\Services\MediaService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(Request $request): Response
    {
        $hasMailPassword = false;

        $settings = Setting::all()->map(function ($setting) use (&$hasMailPassword) {
            $value = $setting->value;
            if ($setting->key === 'mail_password') {
                $hasMailPassword = ! empty($value);
                $value = '';
            }

            return [
                'id' => $setting->id,
                'key' => $setting->key,
                'group' => $setting->group,
                'label' => $setting->label,
                'value' => $value,
                'type' => $setting->type,
                'preview_url' => $setting->type === 'image'
                    ? MediaService::resolveUrl($setting->value)
                    : null,
            ];
        })->keyBy('key');

        return Inertia::render('Admin/Settings/Index', [
            'settings' => $settings,
            'hasMailPassword' => $hasMailPassword,
            'initialTab' => $request->query('tab', 'branding'),
            'navigationItems' => NavigationItem::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(Request $request, MediaService $mediaService): RedirectResponse
    {
        $textKeys = [
            'site_name',
            'tagline',
            'location_short',
            'address_line',
            'address_sub',
            'phone_display',
            'phone_href',
            'email',
            'hours_line_1',
            'hours_line_2',
            'hours_short',
            'google_maps_url',
            'google_maps_embed_url',
            'google_maps_title',
            'footer_subnote',
            'footer_nav_title',
            'footer_info_title',
            'copyright_text',
        ];

        $validated = $request->validate([
            'values' => ['nullable', 'array'],
            'values.*' => ['nullable', 'string', 'max:5000'],
            'logo_light_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'logo_dark_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
        ]);

        $values = $validated['values'] ?? [];

        foreach ($textKeys as $key) {
            if (array_key_exists($key, $values)) {
                Setting::where('key', $key)->update(['value' => $values[$key]]);
            }
        }

        $mailFields = [
            'mail_enabled' => ['label' => 'Bật gửi email thông báo Contact', 'type' => 'boolean'],
            'mail_to_address' => ['label' => 'Email nhận thông báo', 'type' => 'text'],
            'mail_mailer' => ['label' => 'Giao thức gửi Mail', 'type' => 'text'],
            'mail_host' => ['label' => 'SMTP Host', 'type' => 'text'],
            'mail_port' => ['label' => 'SMTP Port', 'type' => 'text'],
            'mail_encryption' => ['label' => 'Mã hóa SMTP', 'type' => 'text'],
            'mail_username' => ['label' => 'Tài khoản SMTP', 'type' => 'text'],
            'mail_from_address' => ['label' => 'Email người gửi (From)', 'type' => 'text'],
            'mail_from_name' => ['label' => 'Tên người gửi (From Name)', 'type' => 'text'],
        ];

        foreach ($mailFields as $key => $meta) {
            if (array_key_exists($key, $values)) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => 'mail',
                        'label' => $meta['label'],
                        'value' => $values[$key] ?? '',
                        'type' => $meta['type'],
                    ]
                );
            }
        }

        if (isset($values['mail_password']) && trim($values['mail_password']) !== '') {
            Setting::updateOrCreate(
                ['key' => 'mail_password'],
                [
                    'group' => 'mail',
                    'label' => 'Mật khẩu SMTP / App Password',
                    'value' => Crypt::encryptString($values['mail_password']),
                    'type' => 'password',
                ]
            );
        }

        if (array_key_exists('phone_display', $values)) {
            Setting::updateOrCreate(
                ['key' => 'phone_href'],
                [
                    'group' => 'contact',
                    'label' => 'Số điện thoại liên kết (tel:)',
                    'value' => SiteDataService::formatPhoneHref($values['phone_display']),
                    'type' => 'text',
                ]
            );
        }

        foreach (['logo_light', 'logo_dark'] as $logoKey) {
            $fileField = "{$logoKey}_file";
            if ($request->hasFile($fileField)) {
                $setting = Setting::where('key', $logoKey)->first();
                $oldPath = $setting?->value;
                $newPath = $mediaService->storeUploadedFile(
                    $request->file($fileField),
                    'branding'
                );
                if ($setting) {
                    $setting->update(['value' => $newPath]);
                }
                if ($oldPath && $oldPath !== $newPath) {
                    $mediaService->deleteIfLocalAndUnused($oldPath);
                }
            } elseif (isset($values[$logoKey]) && is_string($values[$logoKey])) {
                Setting::where('key', $logoKey)->update(['value' => $values[$logoKey]]);
            }
        }

        SiteDataService::clearCache();

        return back()->with('success', 'Đã lưu cài đặt chung và thông tin Studio.');
    }

    public function storeNavigation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'open_in_new_tab' => ['boolean'],
            'show_in_header' => ['boolean'],
            'show_in_footer' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        NavigationItem::create($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm mục menu mới.');
    }

    public function updateNavigation(Request $request, NavigationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'open_in_new_tab' => ['boolean'],
            'show_in_header' => ['boolean'],
            'show_in_footer' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $item->update($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật mục menu.');
    }

    public function destroyNavigation(NavigationItem $item): RedirectResponse
    {
        $item->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa mục menu.');
    }
}
