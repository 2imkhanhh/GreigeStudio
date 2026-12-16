<?php

namespace Database\Seeders;

use App\Models\AboutPillar;
use App\Models\AboutSpread;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Policy;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceMenuImage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->copyInitialAssetsToStorage();
        $this->seedSettings();
        $this->seedNavigation();
        $this->seedPages();
        $this->seedGallery();
        $this->seedAbout();
        $this->seedServices();
        $this->seedFaqs();
        $this->seedPolicies();
    }

    protected function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@greigestudio.com'],
            [
                'name' => 'Greige Studio Admin',
                'password' => Hash::make('password'),
            ]
        );
    }

    protected function copyInitialAssetsToStorage(): void
    {
        $sourceBase = base_path('static-template/assets/images');

        $mappings = [
            'logo1.svg' => 'branding/logo1.svg',
            'logo2.svg' => 'branding/logo2.svg',
            'banner-about.jpg' => 'banners/banner-about.jpg',
            'banner-services.jpg' => 'banners/banner-services.jpg',
            'banner-faq.jpg' => 'banners/banner-faq.jpg',
            'banner-policy.jpg' => 'banners/banner-policy.jpg',
            'banner-contact.jpg' => 'banners/banner-contact.jpg',
            'menu.jpg' => 'services/menu.jpg',
        ];

        foreach ($mappings as $srcFile => $destPath) {
            $fullSrc = $sourceBase . DIRECTORY_SEPARATOR . $srcFile;
            if (File::exists($fullSrc) && ! Storage::disk('public')->exists($destPath)) {
                Storage::disk('public')->put($destPath, File::get($fullSrc));
            }
        }
    }

    protected function seedSettings(): void
    {
        $settings = [
            // Branding
            ['key' => 'site_name', 'group' => 'branding', 'label' => 'Tên thương hiệu', 'value' => 'GREIGE STUDIO', 'type' => 'text'],
            ['key' => 'tagline', 'group' => 'branding', 'label' => 'Tagline', 'value' => 'A Little Space. A Moment Just for You.', 'type' => 'text'],
            ['key' => 'logo_light', 'group' => 'branding', 'label' => 'Logo sáng (Hero & Footer)', 'value' => 'branding/logo1.svg', 'type' => 'image'],
            ['key' => 'logo_dark', 'group' => 'branding', 'label' => 'Logo tối (Header & Mobile Drawer)', 'value' => 'branding/logo2.svg', 'type' => 'image'],
            ['key' => 'location_short', 'group' => 'branding', 'label' => 'Địa điểm ngắn', 'value' => 'Danville, California', 'type' => 'text'],

            // Contact & Hours
            ['key' => 'address_line', 'group' => 'contact', 'label' => 'Địa chỉ chính', 'value' => '207 Sycamore Valley Rd W, Danville, CA 94526', 'type' => 'text'],
            ['key' => 'address_sub', 'group' => 'contact', 'label' => 'Địa chỉ phụ / Khu mua sắm', 'value' => 'Danville Livery Shopping Center', 'type' => 'text'],
            ['key' => 'phone_display', 'group' => 'contact', 'label' => 'Số điện thoại hiển thị', 'value' => '(925) 837-1471', 'type' => 'text'],
            ['key' => 'phone_href', 'group' => 'contact', 'label' => 'Số điện thoại liên kết (tel:)', 'value' => '+19258371471', 'type' => 'text'],
            ['key' => 'email', 'group' => 'contact', 'label' => 'Email liên hệ', 'value' => 'greigestudio1102@gmail.com', 'type' => 'text'],
            ['key' => 'hours_line_1', 'group' => 'contact', 'label' => 'Giờ mở cửa (dòng 1)', 'value' => 'Monday – Saturday: 10AM – 7PM', 'type' => 'text'],
            ['key' => 'hours_line_2', 'group' => 'contact', 'label' => 'Giờ mở cửa (dòng 2)', 'value' => 'Sunday: CLOSED', 'type' => 'text'],
            ['key' => 'hours_short', 'group' => 'contact', 'label' => 'Giờ mở cửa rút gọn (Mobile)', 'value' => 'Mon - Sat: 10AM - 7PM · Sun: Closed', 'type' => 'text'],

            // Maps
            ['key' => 'google_maps_url', 'group' => 'maps', 'label' => 'Link Google Maps', 'value' => 'https://www.google.com/maps/place/Greige+Studio/@37.8104451,-121.9958897,19z/data=!4m6!3m5!1s0x808f8d379ec6714f:0x8df833d6c33e67af!8m2!3d37.8104862!4d-121.9956244!16s%2Fg%2F11_0qxjrv1?authuser=0&entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D', 'type' => 'url'],
            ['key' => 'google_maps_embed_url', 'group' => 'maps', 'label' => 'URL nhúng iframe Google Maps', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.6!2d-121.9956244!3d37.8104862!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808f8d379ec6714f%3A0x8df833d6c33e67af!2sGreige%20Studio!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus', 'type' => 'url'],
            ['key' => 'google_maps_title', 'group' => 'maps', 'label' => 'Tiêu đề bản đồ (Accessibility)', 'value' => 'Greige Studio on Google Maps — 207 Sycamore Valley Rd W, Danville, CA 94526', 'type' => 'text'],

            // Footer
            ['key' => 'footer_subnote', 'group' => 'footer', 'label' => 'Mô tả ngắn ở Footer', 'value' => 'Modern minimalist nail care in Danville, California - acrylic-free, low-odor, and thoughtfully unhurried.', 'type' => 'textarea'],
            ['key' => 'footer_nav_title', 'group' => 'footer', 'label' => 'Tiêu đề cột Navigation', 'value' => 'Navigation', 'type' => 'text'],
            ['key' => 'footer_info_title', 'group' => 'footer', 'label' => 'Tiêu đề cột Studio Info', 'value' => 'Studio Info', 'type' => 'text'],
            ['key' => 'copyright_text', 'group' => 'footer', 'label' => 'Bản quyền cuối trang', 'value' => '© 2026 GREIGE STUDIO. All Rights Reserved.', 'type' => 'text'],

            // Mail / SMTP
            ['key' => 'mail_enabled', 'group' => 'mail', 'label' => 'Bật gửi email thông báo Contact', 'value' => '0', 'type' => 'boolean'],
            ['key' => 'mail_to_address', 'group' => 'mail', 'label' => 'Email nhận thông báo', 'value' => 'greigestudio1102@gmail.com', 'type' => 'text'],
            ['key' => 'mail_mailer', 'group' => 'mail', 'label' => 'Giao thức gửi Mail', 'value' => 'smtp', 'type' => 'text'],
            ['key' => 'mail_host', 'group' => 'mail', 'label' => 'SMTP Host', 'value' => 'smtp.gmail.com', 'type' => 'text'],
            ['key' => 'mail_port', 'group' => 'mail', 'label' => 'SMTP Port', 'value' => '587', 'type' => 'text'],
            ['key' => 'mail_encryption', 'group' => 'mail', 'label' => 'Mã hóa SMTP', 'value' => 'tls', 'type' => 'text'],
            ['key' => 'mail_username', 'group' => 'mail', 'label' => 'Tài khoản SMTP', 'value' => '', 'type' => 'text'],
            ['key' => 'mail_password', 'group' => 'mail', 'label' => 'Mật khẩu SMTP / App Password', 'value' => '', 'type' => 'password'],
            ['key' => 'mail_from_address', 'group' => 'mail', 'label' => 'Email người gửi (From)', 'value' => '', 'type' => 'text'],
            ['key' => 'mail_from_name', 'group' => 'mail', 'label' => 'Tên người gửi (From Name)', 'value' => 'GREIGE STUDIO', 'type' => 'text'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }
    }

    protected function seedNavigation(): void
    {
        if (NavigationItem::count() > 0) {
            return;
        }

        $items = [
            ['label' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['label' => 'About Us', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'Services', 'url' => '/services', 'sort_order' => 3],
            ['label' => 'FAQ', 'url' => '/faq', 'sort_order' => 4],
            ['label' => 'Policy', 'url' => '/policy', 'sort_order' => 5],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            NavigationItem::create([
                ...$item,
                'open_in_new_tab' => false,
                'show_in_header' => true,
                'show_in_footer' => true,
                'is_active' => true,
            ]);
        }
    }

    protected function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'meta_title' => 'GREIGE STUDIO - Minimalist Luxury Nail Studio in Danville, CA',
                'meta_description' => 'Greige Studio is a modern minimalist nail studio in Danville, California. A Little Space. A Moment Just for You.',
                'banner_eyebrow' => 'Danville, California',
                'banner_title' => 'GREIGE STUDIO',
                'banner_image' => null,
                'sections' => [
                    'hero_location' => 'Danville, California',
                    'hero_sr_title' => 'GREIGE STUDIO — Minimalist Luxury Nail Studio in Danville, California',
                    'hero_tagline' => 'A Little Space. A Moment Just for You.',
                    'hero_bg_image' => 'https://images.pexels.com/photos/3738377/pexels-photo-3738377.jpeg?auto=compress&cs=tinysrgb&w=1920',
                    'hero_primary_cta_label' => 'Explore Services',
                    'hero_primary_cta_url' => '/services',
                    'hero_secondary_cta_label' => 'Visit Us',
                    'hero_secondary_cta_url' => '#visit-us',
                    'gallery_eyebrow' => 'Inside Greige Studio',
                    'gallery_heading' => 'The Studio',
                    'gallery_note' => 'Quiet Luxury · Acrylic-Free Nail Care',
                    'visit_eyebrow' => 'Danville, California',
                    'visit_heading' => 'Visit Us',
                    'visit_map_link_label' => 'Open in Google Maps →',
                ],
            ],
            [
                'slug' => 'about',
                'meta_title' => 'About Us — GREIGE STUDIO | Danville, CA',
                'meta_description' => 'Welcome to Greige Studio, a quiet escape in Danville inspired by modern minimalism, genuine personal attention, and effortless refinement.',
                'banner_eyebrow' => 'Our Story',
                'banner_title' => 'About Us',
                'banner_image' => 'banners/banner-about.jpg',
                'sections' => [
                    'welcome_statement' => 'Welcome to Greige Studio, a quiet escape in Danville.',
                    'pillars_eyebrow' => 'How We Work',
                    'pillars_heading' => 'The Greige Standard',
                    'signature_tagline' => 'A Little Space. A Moment Just for You.',
                    'signature_brand' => 'GREIGE STUDIO.',
                    'signature_primary_label' => 'View Services',
                    'signature_primary_url' => '/services',
                    'signature_secondary_label' => 'Contact Us',
                    'signature_secondary_url' => '/contact',
                ],
            ],
            [
                'slug' => 'services',
                'meta_title' => 'Services & Menu - GREIGE STUDIO | Danville, CA',
                'meta_description' => "Explore Greige Studio's curated menu of signature manicures, gel nail enhancements, nail art, pedicures, and kids services in Danville, California.",
                'banner_eyebrow' => 'Curated Treatments',
                'banner_title' => 'Services',
                'banner_image' => 'banners/banner-services.jpg',
                'sections' => [
                    'display_mode' => 'image', // image | list | both
                    'all_filter_label' => 'All Treatments',
                    'closing_text' => 'Ready for a moment just for you?',
                    'closing_sub' => 'Call or text (925) 837-1471 or send us a message to reserve your appointment.',
                    'closing_cta_label' => 'Book or Inquire',
                    'closing_cta_url' => '/contact',
                ],
            ],
            [
                'slug' => 'faq',
                'meta_title' => 'FAQ - GREIGE STUDIO | Danville, CA',
                'meta_description' => "Frequently asked questions about Greige Studio's location, appointments, acrylic-free gel services, 7-day repair policy, and sanitation standards.",
                'banner_eyebrow' => 'Guest Guide',
                'banner_title' => 'FAQ',
                'banner_image' => 'banners/banner-faq.jpg',
                'sections' => [
                    'closing_statement' => 'WE LOOK FORWARD TO WELCOMING YOU TO GREIGE STUDIO.',
                    'closing_cta_label' => 'Contact Us',
                    'closing_cta_url' => '/contact',
                ],
            ],
            [
                'slug' => 'policy',
                'meta_title' => 'Studio Policy - GREIGE STUDIO | Danville, CA',
                'meta_description' => "Review Greige Studio's policies on booking, cancellations, late arrivals, payments, 7-day repairs, gift cards, privacy, and studio etiquette.",
                'banner_eyebrow' => 'Studio Etiquette',
                'banner_title' => 'Policy',
                'banner_image' => 'banners/banner-policy.jpg',
                'sections' => [
                    'intro_text' => 'At Greige Studio, we are committed to providing a clean, relaxing, and comfortable experience. Please review our policies before your visit.',
                    'closing_statement' => 'THANK YOU FOR CHOOSING GREIGE STUDIO.',
                ],
            ],
            [
                'slug' => 'contact',
                'meta_title' => 'Contact - GREIGE STUDIO | Danville, CA',
                'meta_description' => 'Get in touch with Greige Studio in Danville, California. Visit 207 Sycamore Valley Rd W, call or text (925) 837-1471, or send us a message.',
                'banner_eyebrow' => 'Danville, California',
                'banner_title' => 'Get in Touch',
                'banner_image' => 'banners/banner-contact.jpg',
                'sections' => [
                    'info_eyebrow' => 'Studio Details',
                    'info_heading' => 'GREIGE STUDIO',
                    'directions_cta_label' => 'Open in Google Maps',
                    'form_title' => 'Send a Message',
                    'form_note' => 'Please share your preferred service, timing, or any questions below.',
                    'form_submit_label' => 'Send Message',
                    'map_heading' => 'Find the Studio',
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }

    protected function seedGallery(): void
    {
        if (GalleryItem::count() > 0) {
            return;
        }

        $items = [
            [
                'title' => 'Refined Manicure',
                'lightbox_caption' => 'Refined Natural Manicure',
                'alt_text' => 'Minimalist natural manicured hands with refined neutral polish',
                'image_path' => 'https://images.pexels.com/photos/3997384/pexels-photo-3997384.jpeg?auto=compress&cs=tinysrgb&w=1000',
                'lightbox_image_path' => 'https://images.pexels.com/photos/3997384/pexels-photo-3997384.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'The Salon Space',
                'lightbox_caption' => 'Minimalist Nail Salon Interior',
                'alt_text' => 'Calm modern minimalist nail salon interior with clean styling stations',
                'image_path' => 'https://images.pexels.com/photos/13068360/pexels-photo-13068360.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'lightbox_image_path' => 'https://images.pexels.com/photos/13068360/pexels-photo-13068360.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 2,
                'sort_order' => 2,
            ],
            [
                'title' => 'Personal Care',
                'lightbox_caption' => 'Attentive Manicure Care',
                'alt_text' => 'Nail technician providing attentive personal manicure care',
                'image_path' => 'https://images.pexels.com/photos/22668317/pexels-photo-22668317.jpeg?auto=compress&cs=tinysrgb&w=900',
                'lightbox_image_path' => 'https://images.pexels.com/photos/22668317/pexels-photo-22668317.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 3,
                'sort_order' => 3,
            ],
            [
                'title' => 'Gel Artistry',
                'lightbox_caption' => 'Soft Gel Craftsmanship',
                'alt_text' => 'Close-up of clean gel nail craftsmanship and delicate hand styling',
                'image_path' => 'https://images.pexels.com/photos/6830805/pexels-photo-6830805.jpeg?auto=compress&cs=tinysrgb&w=900',
                'lightbox_image_path' => 'https://images.pexels.com/photos/6830805/pexels-photo-6830805.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 3,
                'sort_order' => 4,
            ],
            [
                'title' => 'Spa Pedicure',
                'lightbox_caption' => 'Restorative Spa Pedicure',
                'alt_text' => 'Relaxing luxury spa pedicure session in a serene studio',
                'image_path' => 'https://images.pexels.com/photos/17056222/pexels-photo-17056222.jpeg?auto=compress&cs=tinysrgb&w=900',
                'lightbox_image_path' => 'https://images.pexels.com/photos/17056222/pexels-photo-17056222.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 3,
                'sort_order' => 5,
            ],
            [
                'title' => 'A Moment Just for You',
                'lightbox_caption' => 'Warm Ritual & Linen Details',
                'alt_text' => 'Calm neutral spa ritual details with warm linen towels and candle',
                'image_path' => 'https://images.pexels.com/photos/6188050/pexels-photo-6188050.jpeg?auto=compress&cs=tinysrgb&w=1400',
                'lightbox_image_path' => 'https://images.pexels.com/photos/6188050/pexels-photo-6188050.jpeg?auto=compress&cs=tinysrgb&w=1600',
                'grid_slot' => 6,
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::create([...$item, 'is_active' => true]);
        }
    }

    protected function seedAbout(): void
    {
        if (AboutSpread::count() === 0) {
            AboutSpread::create([
                'image_path' => 'https://images.pexels.com/photos/6794576/pexels-photo-6794576.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'alt_text' => 'Warm minimalist beige candle arrangement reflecting quiet studio calm',
                'image_position' => 'left',
                'paragraphs' => [
                    'Inspired by modern minimalism, we have thoughtfully created an intimate space that feels warm, calm, and effortlessly refined.',
                    "We believe luxury doesn't have to be extravagant. Sometimes, it's found in the simplest details and the little things that make you feel special.",
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]);

            AboutSpread::create([
                'image_path' => 'https://images.pexels.com/photos/16041439/pexels-photo-16041439.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'alt_text' => 'Gentle personal nail care and filing detail in a minimalist sanctuary',
                'image_position' => 'right',
                'paragraphs' => [
                    'At Greige Studio, we believe in quality over quantity, genuine personal attention, and creating an experience where every detail matters.',
                    'More than just a place for nail care, our studio is designed to be your personal retreat — a place to slow down, unwind, and take a moment just for yourself.',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ]);
        }

        if (AboutPillar::count() === 0) {
            $pillars = [
                ['number_label' => '01', 'title' => 'Care', 'description' => 'We listen first, then recommend — never upsell.', 'sort_order' => 1],
                ['number_label' => '02', 'title' => 'Craft', 'description' => 'Clean prep, even application, a finish that lasts.', 'sort_order' => 2],
                ['number_label' => '03', 'title' => 'Calm', 'description' => 'A bright, quiet studio and appointments that never feel rushed.', 'sort_order' => 3],
            ];

            foreach ($pillars as $pillar) {
                AboutPillar::create([...$pillar, 'is_active' => true]);
            }
        }
    }

    protected function seedServices(): void
    {
        if (ServiceMenuImage::count() === 0) {
            ServiceMenuImage::create([
                'title' => 'Greige Studio Service Menu',
                'image_path' => 'services/menu.jpg',
                'alt_text' => 'Greige Studio Service Menu',
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        if (ServiceCategory::count() === 0) {
            $categories = [
                [
                    'name' => 'Manicures',
                    'slug' => 'manicures',
                    'description' => 'Thoughtful cuticle care, natural nail shaping, and clean polish or gel finishes.',
                    'sort_order' => 1,
                    'items' => [
                        ['name' => 'Greige Signature Manicure', 'description' => 'Detailed cuticle care, nail shaping, warm towel wrap, and regular polish.', 'price_display' => '$38', 'duration_display' => '35 min'],
                        ['name' => 'Soft Gel Manicure', 'description' => 'Clean Japanese & Korean soft gel manicure with zero-odor curing.', 'price_display' => '$55', 'duration_display' => '50 min'],
                        ['name' => 'Structured Builder Gel (BIAB)', 'description' => 'Reinforcing overlay tailored for natural nail strength and refined structure.', 'price_display' => '$70', 'duration_display' => '65 min'],
                    ],
                ],
                [
                    'name' => 'Pedicures',
                    'slug' => 'pedicures',
                    'description' => 'Hygienic single-use jet liner rituals designed for unhurried restoration.',
                    'sort_order' => 2,
                    'items' => [
                        ['name' => 'Classic Calm Pedicure', 'description' => 'Soak, gentle exfoliation, cuticle care, massage, and regular polish.', 'price_display' => '$50', 'duration_display' => '45 min'],
                        ['name' => 'Greige Spa Gel Pedicure', 'description' => 'Botanical mineral soak, callus smoothing, hot stone massage, and gel finish.', 'price_display' => '$78', 'duration_display' => '60 min'],
                    ],
                ],
                [
                    'name' => 'Extensions & Art',
                    'slug' => 'extensions-art',
                    'description' => 'Acrylic-free extensions and subtle editorial nail artistry.',
                    'sort_order' => 3,
                    'items' => [
                        ['name' => 'Gel-X Soft Extensions', 'description' => 'Lightweight full-cover soft gel extensions customized to your natural nail bed.', 'price_display' => '$85+', 'duration_display' => '75 min'],
                        ['name' => 'Minimalist Nail Art', 'description' => 'French micro-tips, sheer aura gradients, chrome glaze, or delicate line work.', 'price_display' => '$15+', 'duration_display' => '15+ min'],
                    ],
                ],
            ];

            foreach ($categories as $catData) {
                $items = $catData['items'];
                unset($catData['items']);
                $category = ServiceCategory::create([...$catData, 'is_active' => true]);

                foreach ($items as $idx => $service) {
                    Service::create([
                        'service_category_id' => $category->id,
                        ...$service,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    protected function seedFaqs(): void
    {
        if (Faq::count() > 0) {
            return;
        }

        $faqs = [
            [
                'question' => 'Where is Greige Studio located, and is parking available?',
                'answer' => 'We are located at Danville Livery Shopping Center. 207 Sycamore Valley Rd, Danville, CA 94526. Complimentary parking is available throughout the shopping center.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Do I need an appointment, or do you accept walk-ins?',
                'answer' => 'We recommend booking online 24/7 or by phone to secure your preferred time and technician. Walk-ins are always welcome based on availability.',
                'sort_order' => 2,
            ],
            [
                'question' => 'What services does Greige Studio offer?',
                'answer' => 'We specialize in modern nail care, including luxury manicures and pedicures, soft gel, structured builder gel (BIAB), Gel-X extensions, and nail art.',
                'sort_order' => 3,
            ],
            [
                'question' => 'Do you offer traditional acrylic nails?',
                'answer' => 'No. Greige Studio is an acrylic-free, low-odor studio. We specialize in gel-based alternatives, including builder gel and soft gel extensions.',
                'sort_order' => 4,
            ],
            [
                'question' => 'What should I do if my nails chip or lift after my appointment?',
                'answer' => 'We offer a 7-day complimentary repair policy for qualifying application issues. Please contact us within 7 calendar days so our team can review and arrange an appropriate repair. Accidental damage and improper aftercare are not covered.',
                'sort_order' => 5,
            ],
            [
                'question' => 'What sanitation and hygiene practices do you follow?',
                'answer' => 'Your safety and comfort are our priority. We use a fresh, single-use jet and nail file kit for every guest to ensure a clean and hygienic experience with every visit. We are committed to following California State Board sanitation and disinfection requirements. All reusable implements are properly cleaned and disinfected between guests, and all single-use items are discarded after each service.',
                'sort_order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create([...$faq, 'is_active' => true]);
        }
    }

    protected function seedPolicies(): void
    {
        if (Policy::count() > 0) {
            return;
        }

        $policies = [
            [
                'title' => 'Booking & Confirmation',
                'paragraphs' => [
                    "Appointments can be booked online 24/7, by phone or in person. You'll receive a confirmation by email and, if provided, a text reminder 24 hours before your visit.",
                    'Please let us know about ALLERGIES, SENSITIVITIES or MEDICAL CONDITIONS when booking or confirming your appointment so we can adapt your treatment.',
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Cancellations, Rescheduling & Late Arrivals',
                'paragraphs' => [
                    "Please provide at least 24 hour's notice for cancellations or rescheduling. Arrivals more than 15 minutes late may result in shortened or rescheduled services. No-shows or repeated missed appointments may affect future booking privileges.",
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Payments, Pricing & Gratuity',
                'paragraphs' => [
                    'We accept cash, cards, Zelle, Venmo, and mobile wallets. Any add-on services or design adjustments may incur additional charges, which we will always share before beginning. Gratuity is never expected and always appreciated.',
                ],
                'sort_order' => 3,
            ],
            [
                'title' => 'Repairs, Service Concerns & Refunds',
                'paragraphs' => [
                    'Your comfort and satisfaction mean so much to us. Our team pours care and craftsmanship into every set, so all services are non-refundable once completed. If your nails experience any chipping, cracking, or lifting within 7 days of your visit, please reach out so we can offer a complimentary repair. If anything about your experience feels less than ideal, please let us know right away so our team can make it right through a thoughtful adjustment or touch-up.',
                ],
                'sort_order' => 4,
            ],
            [
                'title' => 'Gift Cards & Vouchers',
                'paragraphs' => [
                    'Purchased gift cards do not expire and may be used toward any services. Promotional vouchers are subject to their disclosed terms and restrictions.',
                ],
                'sort_order' => 5,
            ],
            [
                'title' => 'Privacy',
                'paragraphs' => [
                    'Guest information is used to manage appointments and provide services. Photos and videos for promotional purposes require guest permission.',
                ],
                'sort_order' => 6,
            ],
            [
                'title' => 'Respect & Personal Belongings',
                'paragraphs' => [
                    'We maintain a respectful environment and reserve the right to discontinue services for threatening or abusive behavior. Please keep personal belongings secure during your visit.',
                ],
                'sort_order' => 7,
            ],
        ];

        foreach ($policies as $policy) {
            Policy::create([...$policy, 'is_active' => true]);
        }
    }
}
