<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request, SiteDataService $siteData): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
            'message' => trim($validated['message']),
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]);

        $settings = $siteData->getSettings();
        $phoneDisplay = $settings['phone_display'] ?? '(925) 837-1471';
        $siteName = $settings['site_name'] ?? 'Greige Studio';

        return redirect()
            ->to(route('contact') . '#contact-form')
            ->with(
                'contact_status',
                "Thank you, {$validated['name']}. Your message has been received by {$siteName}. For immediate assistance, please call or text {$phoneDisplay}."
            );
    }
}

