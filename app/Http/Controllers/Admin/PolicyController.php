<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'paragraphs_text' => ['required', 'string', 'max:10000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", $validated['paragraphs_text']))
        ));

        Policy::create([
            'title' => $validated['title'],
            'paragraphs' => $paragraphs,
            'sort_order' => $validated['sort_order'] ?? (Policy::max('sort_order') + 1),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm điều khoản Policy mới.');
    }

    public function update(Request $request, Policy $policy): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'paragraphs_text' => ['required', 'string', 'max:10000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", $validated['paragraphs_text']))
        ));

        $policy->update([
            'title' => $validated['title'],
            'paragraphs' => $paragraphs,
            'sort_order' => $validated['sort_order'] ?? $policy->sort_order,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật Policy.');
    }

    public function destroy(Policy $policy): RedirectResponse
    {
        $policy->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa Policy.');
    }
}

