@extends('layouts.app')

@section('title', 'Política de Privacidad | PACHABOL S.R.L.')
@section('meta_description', 'Política de Privacidad de PACHABOL S.R.L.: tratamiento de datos personales, finalidad, consentimiento, seguridad y derechos del titular.')

@section('content')
  <section class="subpage-hero">
    <div class="hero-bg-media" aria-hidden="true">
      <img src="{{ asset('images/support-bg.webp') }}" alt="" class="hero-bg-img">
      <div class="hero-overlay"></div>
    </div>
    <div class="container subpage-hero-inner">
      <span class="eyebrow eyebrow--hero">
        <i data-lucide="shield-check" aria-hidden="true"></i>
        {{ $privacy['badge'] }}
      </span>
      <h1 class="subpage-title">{{ $privacy['title'] }}</h1>
      <p class="subpage-lead">{{ $privacy['updated_at'] }}</p>
    </div>
  </section>

  <section class="section privacy-section bg-grid-surface">
    <div class="container privacy-container">
      <article class="privacy-intro-card spotlight-card">
        <div class="privacy-intro-meta">
          <span class="privacy-date-pill">
            <i data-lucide="calendar-check-2" aria-hidden="true"></i>
            {{ $privacy['updated_at'] }}
          </span>
          <span class="privacy-entity-pill">
            <i data-lucide="building-2" aria-hidden="true"></i>
            PACHABOL S.R.L. · Bolivia
          </span>
        </div>
        <p class="privacy-intro-text">{{ $privacy['intro'] }}</p>
      </article>

      <div class="privacy-sections-stack">
        @foreach($privacy['sections'] as $section)
          <article class="privacy-doc-card spotlight-card" id="apartado-{{ $section['number'] }}">
            <h2 class="privacy-doc-title">{{ $section['title'] }}</h2>
            <div class="privacy-doc-body">
              @foreach($section['blocks'] as $block)
                @if($block['type'] === 'list')
                  <ul class="privacy-doc-list">
                    @foreach($block['items'] as $item)
                      <li>
                        <i data-lucide="check" aria-hidden="true"></i>
                        <span>{{ $item }}</span>
                      </li>
                    @endforeach
                  </ul>
                @else
                  <p>{{ $block['text'] }}</p>
                @endif
              @endforeach
            </div>
          </article>
        @endforeach
      </div>

      <aside class="privacy-contact-banner spotlight-card">
        <div>
          <h3>¿Deseas ejercer tus derechos o realizar una consulta sobre tus datos?</h3>
          <p>Escríbenos directamente a <strong>{{ $brand['email'] }}</strong> o contáctanos vía WhatsApp al <strong>{{ $brand['phone_display'] }}</strong>.</p>
        </div>
        <div class="privacy-contact-actions">
          <x-button :href="'mailto:' . $brand['email']" variant="outline" size="md">
            <i data-lucide="mail" aria-hidden="true"></i>
            <span>Enviar Correo</span>
          </x-button>
          <x-button :href="$brand['whatsapp_url']" :external="true" variant="lime" size="md">
            <i data-lucide="message-circle" aria-hidden="true"></i>
            <span>WhatsApp</span>
          </x-button>
        </div>
      </aside>
    </div>
  </section>
@endsection
