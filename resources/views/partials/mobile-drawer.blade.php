@php
  use App\Services\MediaService;
  $logoDark = MediaService::resolveUrl($settings['logo_dark'] ?? 'branding/logo2.svg');
  $siteName = $settings['site_name'] ?? 'GREIGE STUDIO';
  $headerNav = $navigation['header'] ?? collect();
@endphp
<div class="mobile-drawer-backdrop" id="mobile-drawer-backdrop" aria-hidden="true"></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-label="Mobile Navigation" aria-hidden="true">
  <div>
    <div class="mobile-drawer-top">
      <img src="{{ $logoDark }}" alt="{{ $siteName }}" class="mobile-drawer-logo">
      <button type="button" class="mobile-drawer-close" id="mobile-drawer-close"
        aria-label="Close navigation menu">&times;</button>
    </div>
    <ul class="mobile-nav-list">
      @foreach ($headerNav as $item)
        @php
          $pattern = ltrim($item->url, '/') ?: '/';
          $isActive = !str_starts_with($item->url, 'http') && request()->is($pattern);
        @endphp
        <li class="mobile-nav-item">
          <a href="{{ $item->url }}"
            class="mobile-nav-link {{ $isActive ? 'is-active' : '' }}"
            @if ($isActive) aria-current="page" @endif
            @if ($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $item->label }}</a>
        </li>
      @endforeach
    </ul>
  </div>
  <div class="mobile-drawer-footer">
    <span>{{ $settings['address_line'] ?? '' }}</span>
    <a href="tel:{{ $settings['phone_href'] ?? '' }}" class="mobile-drawer-contact-link">{{ $settings['phone_display'] ?? '' }}</a>
    <span>{{ $settings['hours_short'] ?? '' }}</span>
  </div>
</aside>

