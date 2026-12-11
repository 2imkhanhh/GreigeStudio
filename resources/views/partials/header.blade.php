@php
  use App\Services\MediaService;
  $logoDark = MediaService::resolveUrl($settings['logo_dark'] ?? 'branding/logo2.svg');
  $siteName = $settings['site_name'] ?? 'GREIGE STUDIO';
  $headerNav = $navigation['header'] ?? collect();
@endphp
<header class="site-header" id="site-header">
  <div class="container header-inner">
    <a href="{{ route('home') }}" class="brand-link" aria-label="{{ $siteName }} Home">
      <img src="{{ $logoDark }}" alt="{{ $siteName }}" class="brand-logo">
    </a>

    <nav class="primary-nav" aria-label="Primary Navigation">
      <ul class="nav-list">
        @foreach ($headerNav as $item)
          @php
            $pattern = ltrim($item->url, '/') ?: '/';
            $isActive = !str_starts_with($item->url, 'http') && request()->is($pattern);
          @endphp
          <li>
            <a href="{{ $item->url }}"
              class="nav-link-item {{ $isActive ? 'is-active' : '' }}"
              @if ($isActive) aria-current="page" @endif
              @if ($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $item->label }}</a>
          </li>
        @endforeach
      </ul>
    </nav>

    <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Open navigation menu"
      aria-controls="mobile-drawer" aria-expanded="false">
      <span class="menu-toggle-line"></span>
      <span class="menu-toggle-line"></span>
      <span class="menu-toggle-line"></span>
    </button>
  </div>
</header>

