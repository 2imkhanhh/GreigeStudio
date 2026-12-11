@php
  use App\Services\MediaService;
  $bannerImage = MediaService::resolveUrl($page?->banner_image);
@endphp
<section class="page-intro-header">
  <div class="page-banner-media" aria-hidden="true">
    @if ($bannerImage)
      <img src="{{ $bannerImage }}" alt="" class="page-banner-image">
    @endif
    <div class="page-banner-overlay"></div>
  </div>
  <div class="container reveal">
    @if (!empty($page?->banner_eyebrow))
      <span class="eyebrow eyebrow-centered">{{ $page->banner_eyebrow }}</span>
    @endif
    <h1 class="page-intro-title">{{ $page?->banner_title ?? '' }}</h1>
  </div>
</section>

