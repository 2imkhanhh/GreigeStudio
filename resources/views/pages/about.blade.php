@extends('layouts.app')

@php
  use App\Services\MediaService;
  $sec = $page?->sections ?? [];
@endphp

@section('content')
  @include('partials.page-banner')

  <!-- Dedicated Separated Welcome Statement -->
  @if (!empty($sec['welcome_statement']))
    <section class="about-welcome-section" aria-label="Welcome to {{ $settings['site_name'] ?? 'Greige Studio' }}">
      <div class="container">
        <div class="about-welcome-inner reveal">
          <h2 class="about-welcome-statement">{{ $sec['welcome_statement'] }}</h2>
        </div>
      </div>
    </section>
  @endif

  <section class="about-story-section" aria-label="Greige Studio Story">
    <div class="container">
      @foreach ($spreads as $index => $spread)
        @php
          $imageUrl = MediaService::resolveUrl($spread->image_path);
          $isRight = $spread->image_position === 'right';
          $paragraphs = is_array($spread->paragraphs) ? $spread->paragraphs : [];
        @endphp
        <div class="row about-spread {{ $index > 0 ? 'about-spread-secondary' : '' }}">
          @if ($isRight)
            <div class="col-lg-6 about-col-copy">
              <div class="about-editorial-copy-left reveal">
                @foreach ($paragraphs as $paragraph)
                  <p class="about-paragraph">{{ $paragraph }}</p>
                @endforeach
              </div>
            </div>
            <div class="col-lg-6 about-col-media">
              <figure class="about-figure about-figure-wide reveal reveal-delay-1">
                <img src="{{ $imageUrl }}" alt="{{ $spread->alt_text }}" class="editorial-photo" loading="lazy">
              </figure>
            </div>
          @else
            <div class="col-lg-6">
              <figure class="about-figure about-figure-tall reveal">
                <img src="{{ $imageUrl }}" alt="{{ $spread->alt_text }}" class="editorial-photo" loading="lazy">
              </figure>
            </div>
            <div class="col-lg-6">
              <div class="about-editorial-copy reveal reveal-delay-1">
                @foreach ($paragraphs as $paragraph)
                  <p class="about-paragraph">{{ $paragraph }}</p>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      @endforeach
    </div>
  </section>

  <section class="about-pillars-section" aria-labelledby="about-pillars-heading">
    <div class="container">
      <div class="about-pillars-header reveal">
        <div>
          <span class="eyebrow">{{ $sec['pillars_eyebrow'] ?? 'How We Work' }}</span>
          <h2 class="section-heading" id="about-pillars-heading">{{ $sec['pillars_heading'] ?? 'The Greige Standard' }}</h2>
        </div>
      </div>

      <div class="about-pillars-grid">
        @foreach ($pillars as $index => $pillar)
          @php
            $delayClass = $index === 1 ? 'reveal-delay-1' : ($index >= 2 ? 'reveal-delay-2' : '');
          @endphp
          <article class="pillar-card reveal {{ $delayClass }}">
            <span class="pillar-number">{{ $pillar->number_label }}</span>
            <h3 class="pillar-title">{{ $pillar->title }}</h3>
            <p class="pillar-desc">{{ $pillar->description }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="about-signature-section" aria-label="Greige Studio Signature">
    <div class="container">
      <div class="about-signature-inner reveal">
        <p class="about-signature-tagline">{{ $sec['signature_tagline'] ?? '' }}</p>
        <p class="about-signature-brand">{{ $sec['signature_brand'] ?? '' }}</p>
        <div class="about-signature-actions">
          @if (!empty($sec['signature_primary_label']))
            <a href="{{ $sec['signature_primary_url'] ?? route('services') }}"
              class="btn-editorial">{{ $sec['signature_primary_label'] }}</a>
          @endif
          @if (!empty($sec['signature_secondary_label']))
            <a href="{{ $sec['signature_secondary_url'] ?? route('contact') }}"
              class="btn-editorial btn-editorial-outline">{{ $sec['signature_secondary_label'] }}</a>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection

