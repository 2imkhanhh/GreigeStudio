@extends('layouts.app')

@php
  $sec = $page?->sections ?? [];
@endphp

@section('content')
  @include('partials.page-banner')

  <!-- Custom Interactive Accordion -->
  <section class="faq-section" aria-label="Frequently Asked Questions">
    <div class="container">
      <div class="faq-container">
        <div class="faq-list" data-accordion>
          @foreach ($faqs as $index => $faq)
            @php
              $num = $index + 1;
              $numLabel = str_pad((string) $num, 2, '0', STR_PAD_LEFT);
            @endphp
            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false"
                aria-controls="faq-panel-{{ $num }}" id="faq-btn-{{ $num }}">
                <span class="faq-question-wrap">
                  <span class="faq-number">{{ $numLabel }}</span>
                  <span class="faq-question">{{ $faq->question }}</span>
                </span>
                <span class="faq-icon" aria-hidden="true"></span>
              </button>
              <div class="faq-panel" id="faq-panel-{{ $num }}" role="region" aria-labelledby="faq-btn-{{ $num }}">
                <div class="faq-panel-inner">
                  <p class="faq-answer">{{ $faq->answer }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Closing Statement -->
  <section class="faq-closing-section">
    <div class="container reveal">
      <p class="faq-closing-statement">{!! nl2br(e($sec['closing_statement'] ?? '')) !!}</p>
      @if (!empty($sec['closing_cta_label']))
        <div class="faq-closing-cta">
          <a href="{{ $sec['closing_cta_url'] ?? route('contact') }}"
            class="btn-editorial btn-editorial-outline">{{ $sec['closing_cta_label'] }}</a>
        </div>
      @endif
    </div>
  </section>
@endsection

