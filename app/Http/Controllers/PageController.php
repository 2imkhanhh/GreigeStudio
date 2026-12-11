<?php

namespace App\Http\Controllers;

use App\Services\SiteDataService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(protected SiteDataService $siteData)
    {
    }

    protected function sharedData(string $slug): array
    {
        return [
            'settings' => $this->siteData->getSettings(),
            'navigation' => $this->siteData->getNavigation(),
            'page' => $this->siteData->getPage($slug),
        ];
    }

    public function home(): View
    {
        return view('pages.home', [
            ...$this->sharedData('home'),
            ...$this->siteData->getHomeData(),
            'pageCss' => 'css/home.css',
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            ...$this->sharedData('about'),
            ...$this->siteData->getAboutData(),
            'pageCss' => 'css/about.css',
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            ...$this->sharedData('services'),
            ...$this->siteData->getServicesData(),
            'pageCss' => 'css/services.css',
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            ...$this->sharedData('faq'),
            ...$this->siteData->getFaqData(),
            'pageCss' => 'css/faq.css',
        ]);
    }

    public function policy(): View
    {
        return view('pages.policy', [
            ...$this->sharedData('policy'),
            ...$this->siteData->getPolicyData(),
            'pageCss' => 'css/policy.css',
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            ...$this->sharedData('contact'),
            'pageCss' => 'css/contact.css',
        ]);
    }
}

