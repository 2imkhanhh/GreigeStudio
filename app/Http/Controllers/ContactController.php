<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use App\Services\MailConfigService;
use App\Services\SiteDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

        $contactMessage = ContactMessage::create([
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

        if (($settings['mail_enabled'] ?? '0') === '1') {
            $recipients = MailConfigService::parseRecipients(
                $settings['mail_to_address'] ?? ($settings['email'] ?? '')
            );

            if (! empty($recipients)) {
                try {
                    MailConfigService::apply($settings);
                    Mail::to($recipients)->send(new ContactInquiryMail($contactMessage, $siteName));
                } catch (\Throwable $e) {
                    Log::error('Contact inquiry email failed: ' . $e->getMessage());
                }
            }
        }

        return redirect()
            ->to(route('contact') . '#contact-form')
            ->with(
                'contact_status',
                "Thank you, {$validated['name']}. Your message has been received by {$siteName}. For immediate assistance, please call or text {$phoneDisplay}."
            );
    }
}
