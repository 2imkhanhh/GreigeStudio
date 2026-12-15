@extends('layouts.app')

@php
  use App\Services\MediaService;
  $sec = $page?->sections ?? [];
  $logoLight = MediaService::resolveUrl($settings['logo_light'] ?? 'branding/logo1.svg');
  $heroBg = MediaService::resolveUrl($sec['hero_bg_image'] ?? '');
  $siteName = $settings['site_name'] ?? 'GREIGE STUDIO';
@endphp

@section('content')
  <section class="hero-section" aria-label="Welcome to {{ $siteName }}">
    <div class="hero-media" aria-hidden="true">
      @if ($heroBg)
        <img src="{{ $heroBg }}" alt="" class="hero-bg-image">
      @endif
      <div class="hero-overlay"></div>
    </div>

    <div class="container">
      <div class="hero-content reveal">
        <span class="hero-location">{{ $sec['hero_location'] ?? ($settings['location_short'] ?? '') }}</span>
        <h1 class="hero-sr-title">{{ $sec['hero_sr_title'] ?? $siteName }}</h1>
        <div class="hero-logo-wrap">
          <img src="{{ $logoLight }}" alt="{{ $siteName }}" class="hero-logo">
        </div>
        <p class="hero-tagline">{{ $sec['hero_tagline'] ?? ($settings['tagline'] ?? '') }}</p>
        <div class="hero-actions">
          @if (!empty($sec['hero_primary_cta_label']))
            @php
              $cta1Url = preg_replace('#^/+(https?://)#i', '$1', trim($sec['hero_primary_cta_url'] ?? route('services')));
            @endphp
            <a href="{{ $cta1Url }}"
              @if (str_starts_with($cta1Url, 'http')) target="_blank" rel="noopener noreferrer" @endif
              class="btn-editorial btn-editorial-light">{{ $sec['hero_primary_cta_label'] }}</a>
          @endif
          @if (!empty($sec['hero_secondary_cta_label']))
            @php
              $cta2Url = preg_replace('#^/+(https?://)#i', '$1', trim($sec['hero_secondary_cta_url'] ?? '#visit-us'));
            @endphp
            <a href="{{ $cta2Url }}"
              @if (str_starts_with($cta2Url, 'http')) target="_blank" rel="noopener noreferrer" @endif
              class="btn-editorial btn-editorial-ghost-light">{{ $sec['hero_secondary_cta_label'] }}</a>
          @endif
        </div>
      </div>
    </div>
  </section>

  <section class="gallery-section" id="studio-gallery" aria-labelledby="studio-gallery-heading">
    <div class="container">
      <div class="gallery-header reveal">
        <div class="gallery-heading-group">
          <span class="eyebrow">{{ $sec['gallery_eyebrow'] ?? 'Inside Greige Studio' }}</span>
          <h2 class="section-heading" id="studio-gallery-heading">{{ $sec['gallery_heading'] ?? 'The Studio' }}</h2>
        </div>
        <span class="gallery-note">{{ $sec['gallery_note'] ?? '' }}</span>
      </div>

      <div class="gallery-grid">
        @foreach ($galleryItems as $index => $item)
          @php
            $thumbUrl = MediaService::resolveUrl($item->image_path);
            $fullUrl = MediaService::resolveUrl($item->lightbox_image_path ?: $item->image_path);
            $slot = $item->grid_slot ?: (($index % 6) + 1);
            $delayClass = $index % 3 === 1 ? 'reveal-delay-1' : ($index % 3 === 2 ? 'reveal-delay-2' : '');
            $numLabel = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
          @endphp
          <figure class="gallery-item gallery-item-{{ $slot }} reveal {{ $delayClass }}">
            <button type="button" class="gallery-trigger"
              data-lightbox-src="{{ $fullUrl }}"
              data-lightbox-caption="{{ $item->lightbox_caption ?: $item->title }}"
              aria-label="View {{ $item->lightbox_caption ?: $item->title }} in lightbox">
              <span class="gallery-index" aria-hidden="true">{{ $numLabel }}</span>
              <img src="{{ $thumbUrl }}" alt="{{ $item->alt_text ?: $item->title }}" class="gallery-image" loading="lazy">
              <span class="gallery-caption-bar">
                <span>{{ $item->title }}</span>
                <span>View +</span>
              </span>
            </button>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  <section class="visit-section" id="visit-us" aria-labelledby="visit-us-heading">
    <div class="container">
      <div class="visit-header reveal">
        <div class="visit-heading-group">
          <span class="eyebrow">{{ $sec['visit_eyebrow'] ?? ($settings['location_short'] ?? '') }}</span>
          <h2 class="section-heading" id="visit-us-heading">{{ $sec['visit_heading'] ?? 'Visit Us' }}</h2>
        </div>
        @if (!empty($settings['google_maps_url']))
          <a href="{{ $settings['google_maps_url'] }}" target="_blank" rel="noopener noreferrer"
            class="visit-map-link">{{ $sec['visit_map_link_label'] ?? 'Open in Google Maps →' }}</a>
        @endif
      </div>

      @if (!empty($settings['google_maps_embed_url']))
        <div class="visit-map-frame reveal reveal-delay-1">
          <iframe class="visit-map-iframe"
            title="{{ $settings['google_maps_title'] ?? 'Greige Studio on Google Maps' }}"
            src="{{ $settings['google_maps_embed_url'] }}"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      @endif
    </div>
  </section>
@endsection

@push('modals')
  <!-- Custom JS Lightbox Modal -->
  <div class="lightbox" id="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Studio image preview"
    aria-hidden="true">
    <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Close image preview">&times;</button>
    <button type="button" class="lightbox-nav lightbox-prev" id="lightbox-prev"
      aria-label="Previous image">&#8249;</button>
    <div class="lightbox-stage">
      <img src="data:image/gif;base64,R0lGODlhAQABAAAAACwAAAAAAQABAAA=" alt="" class="lightbox-image"
        id="lightbox-image">
      <div class="lightbox-meta">
        <span id="lightbox-caption"></span>
        <span id="lightbox-counter"></span>
      </div>
    </div>
    <button type="button" class="lightbox-nav lightbox-next" id="lightbox-next" aria-label="Next image">&#8250;</button>
  </div>
@endpush

