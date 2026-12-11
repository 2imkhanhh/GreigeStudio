@extends('layouts.app')

@php
  $sec = $page?->sections ?? [];
@endphp

@section('content')
  @include('partials.page-banner')

  <!-- Two-Column Contact Details & Minimalist Form -->
  <section class="contact-main-section" aria-label="Studio Contact Details and Inquiry Form">
    <div class="container">
      <div class="row">
        <!-- Studio Contact Details -->
        <div class="col-lg-5">
          <div class="contact-info-panel reveal">
            <span class="eyebrow">{{ $sec['info_eyebrow'] ?? 'Studio Details' }}</span>
            <h2 class="contact-brand-name">{{ $sec['info_heading'] ?? ($settings['site_name'] ?? 'GREIGE STUDIO') }}</h2>

            <div class="contact-detail-list">
              <div class="contact-detail-item">
                <span class="contact-detail-label">Address</span>
                <div class="contact-detail-value">
                  {{ $settings['address_line'] ?? '' }}
                  @if (!empty($settings['address_sub']))
                    <span class="contact-detail-muted">{{ $settings['address_sub'] }}</span>
                  @endif
                </div>
              </div>

              <div class="contact-detail-item">
                <span class="contact-detail-label">Call or Text</span>
                <div class="contact-detail-value">
                  <a href="tel:{{ $settings['phone_href'] ?? '' }}">{{ $settings['phone_display'] ?? '' }}</a>
                </div>
              </div>

              <div class="contact-detail-item">
                <span class="contact-detail-label">Email</span>
                <div class="contact-detail-value">
                  <a href="mailto:{{ $settings['email'] ?? '' }}">{{ $settings['email'] ?? '' }}</a>
                </div>
              </div>

              <div class="contact-detail-item">
                <span class="contact-detail-label">Hours</span>
                <div class="contact-detail-value">
                  {{ $settings['hours_line_1'] ?? '' }}
                  @if (!empty($settings['hours_line_2']))
                    <span class="contact-detail-muted">{{ $settings['hours_line_2'] }}</span>
                  @endif
                </div>
              </div>
            </div>

            @if (!empty($settings['google_maps_url']))
              <div class="contact-directions-wrap">
                <a href="{{ $settings['google_maps_url'] }}" target="_blank" rel="noopener noreferrer"
                  class="btn-editorial btn-editorial-outline">{{ $sec['directions_cta_label'] ?? 'Open in Google Maps' }}</a>
              </div>
            @endif
          </div>
        </div>

        <!-- Minimalist Inquiry Form -->
        <div class="col-lg-7">
          <div class="contact-form-panel reveal reveal-delay-1">
            <h2 class="contact-form-title">{{ $sec['form_title'] ?? 'Send a Message' }}</h2>
            <p class="contact-form-note">{{ $sec['form_note'] ?? '' }}</p>

            <form id="contact-form" action="{{ route('contact.store') }}" method="POST" novalidate>
              @csrf
              <div class="form-field {{ $errors->has('name') ? 'has-error' : '' }}">
                <label for="contact-name" class="form-label">Name</label>
                <input type="text" id="contact-name" name="name" class="form-input" placeholder="Your full name"
                  value="{{ old('name') }}" autocomplete="name" required>
                <span class="form-error-msg" id="error-name" aria-live="polite">{{ $errors->first('name') }}</span>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-field {{ $errors->has('email') ? 'has-error' : '' }}">
                    <label for="contact-email" class="form-label">Email</label>
                    <input type="email" id="contact-email" name="email" class="form-input"
                      placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required>
                    <span class="form-error-msg" id="error-email" aria-live="polite">{{ $errors->first('email') }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-field {{ $errors->has('phone') ? 'has-error' : '' }}">
                    <label for="contact-phone" class="form-label">Phone</label>
                    <input type="tel" id="contact-phone" name="phone" class="form-input" placeholder="(925) 000-0000"
                      value="{{ old('phone') }}" autocomplete="tel">
                    <span class="form-error-msg" id="error-phone" aria-live="polite">{{ $errors->first('phone') }}</span>
                  </div>
                </div>
              </div>

              <div class="form-field {{ $errors->has('message') ? 'has-error' : '' }}">
                <label for="contact-message" class="form-label">Message</label>
                <textarea id="contact-message" name="message" class="form-textarea"
                  placeholder="How may we assist you?" required>{{ old('message') }}</textarea>
                <span class="form-error-msg" id="error-message" aria-live="polite">{{ $errors->first('message') }}</span>
              </div>

              <button type="submit" class="btn-editorial">{{ $sec['form_submit_label'] ?? 'Send Message' }}</button>

              <div class="form-status {{ session('contact_status') ? 'is-visible' : '' }}" id="form-status"
                role="status" aria-live="polite">{{ session('contact_status') }}</div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Embedded Greige-Toned Google Map -->
  <section class="contact-map-section" aria-label="Studio Location Map">
    <div class="container">
      <div class="contact-map-header reveal">
        <h2 class="section-heading">{{ $sec['map_heading'] ?? 'Find the Studio' }}</h2>
        <span class="contact-map-address">{{ $settings['address_line'] ?? '' }}@if(!empty($settings['address_sub'])) &middot; {{ $settings['address_sub'] }}@endif</span>
      </div>
      @if (!empty($settings['google_maps_embed_url']))
        <div class="contact-map-frame reveal">
          <iframe class="contact-map-iframe" title="{{ $settings['google_maps_title'] ?? 'Greige Studio Map' }}"
            src="{{ $settings['google_maps_embed_url'] }}"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      @endif
    </div>
  </section>
@endsection

