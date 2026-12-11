@php
  use App\Services\MediaService;
  $logoLight = MediaService::resolveUrl($settings['logo_light'] ?? 'branding/logo1.svg');
  $siteName = $settings['site_name'] ?? 'GREIGE STUDIO';
  $footerNav = $navigation['footer'] ?? collect();
@endphp
<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="row">
        <div class="col-lg-5">
          <div class="footer-brand-block">
            <a href="{{ route('home') }}" aria-label="{{ $siteName }} Home">
              <img src="{{ $logoLight }}" alt="{{ $siteName }}" class="footer-logo">
            </a>
            <p class="footer-tagline">{{ $settings['tagline'] ?? '' }}</p>
            <p class="footer-subnote">{{ $settings['footer_subnote'] ?? '' }}</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3 footer-col-group">
          <h3 class="footer-col-title">{{ $settings['footer_nav_title'] ?? 'Navigation' }}</h3>
          <ul class="footer-nav-list">
            @foreach ($footerNav as $item)
              <li>
                <a href="{{ $item->url }}" class="footer-nav-link"
                  @if ($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $item->label }}</a>
              </li>
            @endforeach
          </ul>
        </div>

        <div class="col-sm-6 col-lg-4 footer-col-group">
          <h3 class="footer-col-title">{{ $settings['footer_info_title'] ?? 'Studio Info' }}</h3>
          <div class="footer-info-list">
            <span>{{ $settings['address_line'] ?? '' }}@if(!empty($settings['address_sub']))<br>{{ $settings['address_sub'] }}@endif</span>
            <span>{{ $settings['hours_line_1'] ?? '' }}@if(!empty($settings['hours_line_2']))<br>{{ $settings['hours_line_2'] }}@endif</span>
            @if (!empty($settings['phone_display']))
              <a href="tel:{{ $settings['phone_href'] ?? '' }}" class="footer-info-link">{{ $settings['phone_display'] }}</a>
            @endif
            @if (!empty($settings['email']))
              <a href="mailto:{{ $settings['email'] }}" class="footer-info-link">{{ $settings['email'] }}</a>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>{{ $settings['copyright_text'] ?? '' }}</span>
      <span>{{ $settings['location_short'] ?? '' }}</span>
    </div>
  </div>
</footer>

