<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GreigeStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_all_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('GREIGE STUDIO')->assertSee('The Studio');
        $this->get('/about')->assertOk()->assertSee('Welcome to Greige Studio')->assertSee('The Greige Standard');
        $this->get('/services')->assertOk()->assertSee('Curated Treatments')->assertSee('services/menu.jpg');
        $this->get('/faq')->assertOk()->assertSee('Where is Greige Studio located');
        $this->get('/policy')->assertOk()->assertSee('Booking & Confirmation');
        $this->get('/contact')->assertOk()->assertSee('Send a Message');
    }

    public function test_legacy_html_urls_redirect_to_clean_routes(): void
    {
        $this->get('/index.html')->assertRedirect('/');
        $this->get('/about.html')->assertRedirect('/about');
        $this->get('/services.html')->assertRedirect('/services');
        $this->get('/faq.html')->assertRedirect('/faq');
        $this->get('/policy.html')->assertRedirect('/policy');
        $this->get('/contact.html')->assertRedirect('/contact');
    }

    public function test_contact_form_saves_message_and_flashes_status(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '(925) 555-1212',
            'message' => 'I would like to book a soft gel manicure this Friday.',
        ]);

        $response->assertRedirect(route('contact') . '#contact-form');
        $response->assertSessionHas('contact_status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'status' => 'unread',
        ]);
    }

    public function test_services_page_supports_both_modes(): void
    {
        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();

        $this->actingAs($admin)->put('/admin/pages/services', [
            'meta_title' => 'Services — GREIGE STUDIO',
            'meta_description' => 'Menu and services',
            'banner_eyebrow' => 'Curated Treatments',
            'banner_title' => 'Services',
            'sections' => [
                'display_mode' => 'both',
                'all_filter_label' => 'All Treatments',
                'closing_text' => 'Ready?',
                'closing_sub' => 'Call us',
                'closing_cta_label' => 'Book',
                'closing_cta_url' => '/contact',
            ],
        ])->assertRedirect();

        $this->get('/services')
            ->assertOk()
            ->assertSee('services/menu.jpg')
            ->assertSee('All Treatments')
            ->assertSee('Greige Signature Manicure');
    }

    public function test_admin_requires_authentication_and_can_crud_gallery_images_in_storage(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/pages/home')->assertOk();
        $this->get('/admin/messages')->assertOk();

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        // Create gallery item with uploaded image
        $file1 = UploadedFile::fake()->createWithContent('nail-look-1.png', $tinyPng);
        $this->post('/admin/gallery', [
            'title' => 'Test Lookbook',
            'lightbox_caption' => 'Test Lookbook Caption',
            'alt_text' => 'Test Alt',
            'image_file' => $file1,
            'grid_slot' => 3,
            'sort_order' => 7,
            'is_active' => true,
        ])->assertRedirect();

        $item = GalleryItem::where('title', 'Test Lookbook')->firstOrFail();
        $path1 = $item->image_path;
        $this->assertStringStartsWith('gallery/', $path1);
        Storage::disk('public')->assertExists($path1);

        // Update gallery item with replacement image -> old image should be deleted
        $file2 = UploadedFile::fake()->createWithContent('nail-look-2.png', $tinyPng);
        $this->put("/admin/gallery/{$item->id}", [
            'title' => 'Updated Lookbook',
            'lightbox_caption' => 'Updated Caption',
            'alt_text' => 'Updated Alt',
            'image_file' => $file2,
            'grid_slot' => 4,
            'sort_order' => 7,
            'is_active' => true,
        ])->assertRedirect();

        $item->refresh();
        $path2 = $item->image_path;
        $this->assertNotEquals($path1, $path2);
        Storage::disk('public')->assertMissing($path1);
        Storage::disk('public')->assertExists($path2);

        // Delete gallery item -> image should be deleted from storage
        $this->delete("/admin/gallery/{$item->id}")->assertRedirect();
        $this->assertDatabaseMissing('gallery_items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing($path2);
    }

    public function test_admin_can_update_settings_and_invalidate_public_cache(): void
    {
        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();

        $this->get('/')->assertOk()->assertSee('A Little Space. A Moment Just for You.');

        $this->actingAs($admin)->put('/admin/settings', [
            'values' => [
                'tagline' => 'Refined Minimalist Nail Care.',
                'phone_display' => '(925) 555-8899',
            ],
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Refined Minimalist Nail Care.')
            ->assertSee('tel:+19255558899');

        // Also test updating message status
        $msg = ContactMessage::create([
            'name' => 'Guest',
            'email' => 'guest@example.com',
            'message' => 'Hello Greige Studio',
            'status' => 'unread',
        ]);

        $this->actingAs($admin)->patch("/admin/messages/{$msg->id}", [
            'status' => 'replied',
            'admin_notes' => 'Called customer back.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'id' => $msg->id,
            'status' => 'replied',
            'admin_notes' => 'Called customer back.',
        ]);

        $this->actingAs($admin)->patch("/admin/messages/{$msg->id}", [
            'status' => 'read',
        ])->assertSessionHasErrors('status');
    }

    public function test_admin_messages_supports_ten_per_page_pagination_and_search(): void
    {
        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();

        for ($i = 1; $i <= 12; $i++) {
            ContactMessage::create([
                'name' => $i === 11 ? 'Special Guest Alice' : "Guest {$i}",
                'email' => "guest{$i}@example.com",
                'phone' => '92500000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'message' => $i === 11 ? 'Requesting Gel-X extension appointment' : "General inquiry number {$i}",
                'status' => 'unread',
            ]);
        }

        $page1 = $this->actingAs($admin)->get('/admin/messages');
        $page1->assertOk();
        $this->assertCount(10, $page1->viewData('page')['props']['messages']['data']);

        $page2 = $this->actingAs($admin)->get('/admin/messages?page=2');
        $page2->assertOk();
        $this->assertCount(2, $page2->viewData('page')['props']['messages']['data']);

        $searchRes = $this->actingAs($admin)->get('/admin/messages?search=Alice');
        $searchRes->assertOk();
        $searchData = $searchRes->viewData('page')['props']['messages']['data'];
        $this->assertCount(1, $searchData);
        $this->assertSame('Special Guest Alice', $searchData[0]['name']);
    }

    public function test_admin_automatically_logs_out_after_30_minutes_of_inactivity(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@greigestudio.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk();

        // Within 29 minutes: still authenticated
        $this->travel(29)->minutes();
        $this->get('/admin')->assertOk();

        // After 30 minutes without activity: logged out and redirected to login
        $this->travel(31)->minutes();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_can_change_password(): void
    {
        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();

        $this->actingAs($admin)->get('/admin/password')->assertOk();

        // Wrong current password fails
        $this->actingAs($admin)->put('/admin/password', [
            'current_password' => 'wrong-pass',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('current_password');

        // Valid change succeeds
        $this->actingAs($admin)->put('/admin/password', [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect()->assertSessionHas('success');

        $this->post('/admin/logout');
        $this->post('/admin/login', [
            'email' => 'admin@greigestudio.com',
            'password' => 'newpassword123',
        ])->assertRedirect('/admin');
    }

    public function test_contact_form_sends_email_when_mail_enabled_and_skips_when_disabled(): void
    {
        Mail::fake();

        // Disabled by default (mail_enabled = '0')
        $this->post('/contact', [
            'name' => 'Disabled Mail Guest',
            'email' => 'disabled@example.com',
            'message' => 'Should not send email.',
        ])->assertRedirect();

        Mail::assertNothingSent();

        // Enable mail notification
        $mailSettings = [
            'mail_enabled' => '1',
            'mail_to_address' => 'owner@greigestudio.com, manager@greigestudio.com',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_encryption' => 'tls',
            'mail_username' => 'mailer@greigestudio.com',
            'mail_password' => Crypt::encryptString('secret-app-password'),
            'mail_from_address' => 'mailer@greigestudio.com',
            'mail_from_name' => 'GREIGE STUDIO',
        ];
        foreach ($mailSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'mail']);
        }
        Cache::flush();

        $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-0199',
            'subject' => 'Bridal Makeup',
            'message' => 'Looking for booking availability.',
        ])->assertRedirect()->assertSessionHas('contact_status');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->hasTo('owner@greigestudio.com')
                && $mail->hasTo('manager@greigestudio.com')
                && $mail->hasReplyTo('jane@example.com', 'Jane Doe');
        });
    }

    public function test_admin_mail_settings_encrypts_password_and_preserves_when_blank(): void
    {
        $admin = User::where('email', 'admin@greigestudio.com')->firstOrFail();

        // Save new mail password
        $this->actingAs($admin)->put('/admin/settings', [
            'values' => [
                'mail_enabled' => '1',
                'mail_to_address' => 'studio@example.com',
                'mail_mailer' => 'smtp',
                'mail_host' => 'smtp.gmail.com',
                'mail_port' => '587',
                'mail_encryption' => 'tls',
                'mail_username' => 'studio@gmail.com',
                'mail_password' => 'my-16-char-app-pass',
                'mail_from_address' => 'studio@gmail.com',
                'mail_from_name' => 'GREIGE STUDIO',
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $encrypted = Setting::where('key', 'mail_password')->value('value');
        $this->assertNotEmpty($encrypted);
        $this->assertNotSame('my-16-char-app-pass', $encrypted);
        $this->assertSame('my-16-char-app-pass', Crypt::decryptString($encrypted));

        // Update settings with blank mail_password -> existing encrypted password preserved
        $this->actingAs($admin)->put('/admin/settings', [
            'values' => [
                'mail_enabled' => '1',
                'mail_to_address' => 'updated@example.com',
                'mail_password' => '',
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($encrypted, Setting::where('key', 'mail_password')->value('value'));
        $this->assertSame('updated@example.com', Setting::where('key', 'mail_to_address')->value('value'));

        // Settings page masks mail_password and passes hasMailPassword = true
        $res = $this->actingAs($admin)->get('/admin/settings?tab=mail');
        $res->assertOk();
        $props = $res->viewData('page')['props'];
        $this->assertTrue($props['hasMailPassword']);
        $this->assertSame('mail', $props['initialTab']);
        $this->assertSame('', $props['settings']['mail_password']['value']);
    }
}

