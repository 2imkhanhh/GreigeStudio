@extends('layouts.app')

@php
  $sec = $page?->sections ?? [];
@endphp

@section('content')
  @include('partials.page-banner')

  <!-- Numbered Policy Sections -->
  <section class="policy-section" aria-label="Studio Policies">
    <div class="container">
      <div class="policy-column">
        @if (!empty($sec['intro_text']))
          <p class="policy-intro reveal">{{ $sec['intro_text'] }}</p>
        @endif

        <ol class="policy-list">
          @foreach ($policies as $index => $policy)
            @php
              $numLabel = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
              $paragraphs = is_array($policy->paragraphs) ? $policy->paragraphs : [];
            @endphp
            <li class="policy-block reveal">
              <span class="policy-number">{{ $numLabel }}</span>
              <div>
                <h2 class="policy-title">{{ $policy->title }}</h2>
                @foreach ($paragraphs as $paragraph)
                  <p class="policy-text">{{ $paragraph }}</p>
                @endforeach
              </div>
            </li>
          @endforeach
        </ol>
      </div>
    </div>
  </section>

  <!-- Closing Statement -->
  @if (!empty($sec['closing_statement']))
    <section class="policy-closing-section">
      <div class="container reveal">
        <p class="policy-closing-statement">{{ $sec['closing_statement'] }}</p>
      </div>
    </section>
  @endif
@endsection

