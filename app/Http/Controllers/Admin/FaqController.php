<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        Faq::create($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã thêm câu hỏi FAQ mới.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $faq->update($validated);
        SiteDataService::clearCache();

        return back()->with('success', 'Đã cập nhật FAQ.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        SiteDataService::clearCache();

        return back()->with('success', 'Đã xóa câu hỏi FAQ.');
    }
}

