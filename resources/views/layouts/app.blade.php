@php
  use App\Services\MediaService;
  $siteName = $settings['site_name'] ?? 'GREIGE STUDIO';
  $metaTitle = $page?->meta_title ?? $siteName;
  $metaDescription = $page?->meta_description ?? ($settings['tagline'] ?? '');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $metaTitle }}</title>
  <meta name="description" content="{{ $metaDescription }}">

  <!-- Google Fonts: Cormorant Garamond & DM Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:wght@400;500;600&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5 Grid / Container CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Studio Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  @if (!empty($pageCss))
    <link rel="stylesheet" href="{{ asset($pageCss) }}">
  @endif
</head>

<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  @include('partials.header')
  @include('partials.mobile-drawer')

  <main id="main-content">
    @yield('content')
  </main>

  @include('partials.footer')

  @stack('modals')

  <script src="{{ asset('js/main.js') }}" defer></script>
</body>

</html>

