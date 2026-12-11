@extends('layouts.app')

@php
  use App\Services\MediaService;
  $sec = $page?->sections ?? [];
  $mode = $sec['display_mode'] ?? 'image'; // image | list | both
  $showImageMenu = in_array($mode, ['image', 'both'], true);
  $showServiceList = in_array($mode, ['list', 'both'], true);
@endphp

@section('content')
  @include('partials.page-banner')

  <section class="services-menu-section" aria-label="Full Service Menu">
    <div class="container">
      @if ($showImageMenu && $menuImages->isNotEmpty())
        <div class="services-menu-images-stack">
          @foreach ($menuImages as $menuImage)
            <figure class="services-menu-figure reveal">
              <img src="{{ MediaService::resolveUrl($menuImage->image_path) }}"
                alt="{{ $menuImage->alt_text ?: $menuImage->title }}" class="services-menu-image">
            </figure>
          @endforeach
        </div>
      @endif

      @if ($showServiceList && $categories->isNotEmpty())
        <div class="services-catalog-wrap {{ ($showImageMenu && $menuImages->isNotEmpty()) ? 'has-top-spacing' : '' }}">
          <div class="services-filter-bar reveal" role="tablist" aria-label="Filter service categories">
            <button type="button" class="filter-pill is-active" data-filter="all" role="tab" aria-selected="true">
              {{ $sec['all_filter_label'] ?? 'All Treatments' }}
            </button>
            @foreach ($categories as $category)
              <button type="button" class="filter-pill" data-filter="{{ $category->slug }}" role="tab" aria-selected="false">
                {{ $category->name }}
              </button>
            @endforeach
          </div>

          <div class="services-categories-list">
            @foreach ($categories as $category)
              <section class="service-category reveal" data-category="{{ $category->slug }}">
                <div class="service-category-header">
                  <h2 class="service-category-title">{{ $category->name }}</h2>
                  @if (!empty($category->description))
                    <p class="service-category-desc">{{ $category->description }}</p>
                  @endif
                </div>

                <ul class="service-items-grid">
                  @foreach ($category->services as $service)
                    <li class="service-item-row">
                      <div class="service-item-main">
                        <h3 class="service-item-name">
                          {{ $service->name }}
                          @if ($service->is_featured)
                            <span class="service-item-badge">Signature</span>
                          @endif
                        </h3>
                        @if (!empty($service->description))
                          <p class="service-item-desc">{{ $service->description }}</p>
                        @endif
                      </div>
                      <div class="service-item-meta">
                        @if (!empty($service->price_display))
                          <span class="service-item-price">{{ $service->price_display }}</span>
                        @endif
                        @if (!empty($service->duration_display))
                          <span class="service-item-duration">{{ $service->duration_display }}</span>
                        @endif
                      </div>
                    </li>
                  @endforeach
                </ul>
              </section>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- Subtle Booking CTA -->
  <section class="services-closing-note">
    <div class="container reveal">
      <p class="services-closing-text">{{ $sec['closing_text'] ?? '' }}</p>
      <p class="services-closing-sub">{{ $sec['closing_sub'] ?? '' }}</p>
      @if (!empty($sec['closing_cta_label']))
        <a href="{{ $sec['closing_cta_url'] ?? route('contact') }}" class="btn-editorial">{{ $sec['closing_cta_label'] }}</a>
      @endif
    </div>
  </section>
@endsection

