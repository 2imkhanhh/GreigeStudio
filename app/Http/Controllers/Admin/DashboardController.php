<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\Policy;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'unreadMessages' => ContactMessage::where('status', 'unread')->count(),
                'totalMessages' => ContactMessage::count(),
                'galleryCount' => GalleryItem::where('is_active', true)->count(),
                'servicesCount' => Service::where('is_active', true)->count(),
                'faqsCount' => Faq::where('is_active', true)->count(),
                'policiesCount' => Policy::where('is_active', true)->count(),
                'mediaCount' => Media::count(),
            ],
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}

