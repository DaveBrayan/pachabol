@extends('layouts.app')

@section('title', 'Pachabol SRL | Ingeniería Ambiental, Seguridad Industrial y Monitoreos')

@section('content')
  {{-- 1. CINEMATIC EMERALD GLASS HERO WITH ANIMATED TELEMETRY HUD --}}
  <section class="hero-cinema" id="inicio">
    <div class="hero-cinema-media" aria-hidden="true">
      <img src="{{ asset('images/hero-bg.webp') }}" alt="" class="hero-cinema-bg">
      <div class="hero-cinema-scrim"></div>
      <div class="hero-cinema-grid-overlay"></div>
    </div>

    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow eyebrow--hero">
          <span class="eyebrow-dot" aria-hidden="true"></span>
          {{ $hero['eyebrow'] ?? 'Ingeniería Ambiental • Seguridad Industrial • Bolivia' }}
        </span>

        <h1 class="hero-title hero-title--cinema">
          {{ $hero['title_prefix'] ?? 'Transformamos conocimiento técnico en' }} <span class="text-gradient-lime">{{ $hero['title_accent'] ?? 'soluciones reales' }}</span>
        </h1>

        <p class="hero-subtitle hero-subtitle--cinema">
          {{ $hero['subtitle'] ?? 'Ingeniería ambiental, seguridad industrial, laboratorio metrológico y formación especializada para un entorno más seguro y sostenible en todo el país.' }}
        </p>

        <div class="hero-actions">
          <x-button href="#servicios" variant="lime" size="lg">
            <span>Explorar Unidades</span>
            <i data-lucide="arrow-down-right" aria-hidden="true"></i>
          </x-button>

          <x-button :href="route('quienes-somos')" variant="glass" size="lg">
            <span>Conócenos más</span>
            <i data-lucide="compass" aria-hidden="true"></i>
          </x-button>
        </div>

        <div class="hero-cinema-trust">
          <span><i data-lucide="shield-check" aria-hidden="true"></i> Normas NB, NTS &amp; RASIM</span>
          <span><i data-lucide="map-pin" aria-hidden="true"></i> 9 Departamentos</span>
          <span><i data-lucide="award" aria-hidden="true"></i> +200 Proyectos</span>
        </div>
      </div>

      <div class="hero-hud-stage" id="heroFloatStage">
        <div class="hero-orbit-badge hero-orbit-badge--top hero-float-animate" data-depth="18" aria-hidden="true">
          <span class="orbit-dot"></span>
          <span>Cobertura Nacional Bolivia</span>
        </div>

        <div class="hero-hud-card hero-widget" data-depth="12">
          <div class="hud-header">
            <div class="hud-title-group">
              <span class="hud-live-dot" aria-hidden="true"></span>
              <span>Ecosistema Técnico Pachabol</span>
            </div>
            <span class="hud-status-pill">Activo</span>
          </div>

          <div class="hud-metric-row">
            <div class="hud-kpi">
              <strong class="counter-value" data-target="200" data-prefix="+">+200</strong>
              <span>Proyectos ejecutados</span>
            </div>

            <div class="hud-wave-box" aria-hidden="true">
              <svg viewBox="0 0 180 48" fill="none" class="hud-wave-svg">
                <path
                  d="M2 28 C18 10, 32 42, 48 24 C64 6, 78 40, 94 22 C110 8, 126 38, 142 18 C156 4, 168 30, 178 20"
                  stroke="url(#hudWaveGrad)"
                  stroke-width="3"
                  stroke-linecap="round"
                  class="hud-wave-path"
                />
                <defs>
                  <linearGradient id="hudWaveGrad" x1="0" y1="0" x2="180" y2="0" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#c2f32c" />
                  </linearGradient>
                </defs>
              </svg>
              <small>Monitoreo &amp; Trazabilidad</small>
            </div>
          </div>

          <div class="hud-units-list">
            @foreach($units as $unit)
              <a
                href="{{ $unit['cta_url'] }}"
                @if($unit['external']) target="_blank" rel="noopener noreferrer" @endif
                class="hud-unit-link"
              >
                <span class="hud-unit-icon">
                  <i data-lucide="{{ $unit['icon'] }}" aria-hidden="true"></i>
                </span>
                <span class="hud-unit-meta">
                  <strong>{{ $unit['title'] }}</strong>
                  <small>{{ $unit['badge'] }}</small>
                </span>
                <i data-lucide="{{ $unit['external'] ? 'external-link' : 'arrow-right' }}" class="hud-unit-arrow" aria-hidden="true"></i>
              </a>
            @endforeach
          </div>
        </div>

        <div class="hero-orbit-badge hero-orbit-badge--bottom hero-float-animate-alt" data-depth="22" aria-hidden="true">
          <i data-lucide="check-circle-2"></i>
          <span>Informes bajo NB &bull; NTS &bull; RASIM</span>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. FLOATING BENTO STATS BAR --}}
  <section class="stats-strip" aria-label="Indicadores de trayectoria">
    <div class="container stats-grid">
      @foreach($stats as $idx => $stat)
        @php
          $statIcons = ['layers', 'compass', 'building-2'];
        @endphp
        <div class="stat-card reveal-item spotlight-card">
          <div class="stat-card-top">
            <span class="stat-number">
              <span class="counter-value" data-target="{{ $stat['value'] }}" data-prefix="{{ $stat['prefix'] }}">{{ $stat['prefix'] }}{{ $stat['value'] }}</span>
            </span>
            <span class="stat-icon-orb" aria-hidden="true">
              <i data-lucide="{{ $statIcons[$idx] ?? 'award' }}"></i>
            </span>
          </div>
          <h2 class="stat-label">{{ $stat['label'] }}</h2>
          <p class="stat-detail">{{ $stat['detail'] }}</p>
        </div>
      @endforeach
    </div>
  </section>

  {{-- 3. UNITS COVERFLOW CAROUSEL (MATCHING PROJECTS DESIGN ON LIGHT SURFACE) (#servicios) --}}
  <section class="section section-services bg-grid-surface" id="servicios">
    <div class="container">
      <div class="units-header-row">
        <x-section-heading
          eyebrow="Áreas de Especialización"
          title="Cuatro unidades diseñadas para tu cumplimiento técnico"
          subtitle="Desliza o selecciona cualquiera de nuestras áreas especializadas para conocer su alcance y acceder de inmediato."
          align="left"
        />

        <div class="unit-quick-tabs" id="unitTabsBar" role="tablist" aria-label="Seleccionar área de especialización">
          @foreach($units as $idx => $unit)
            <button
              type="button"
              class="unit-tab-chip {{ $idx === 0 ? 'is-active' : '' }}"
              data-unit-index="{{ $idx }}"
              role="tab"
              aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
            >
              <span class="chip-num">{{ $unit['number'] }}</span>
              <span>{{ $unit['title'] }}</span>
            </button>
          @endforeach
        </div>
      </div>

      <div class="units-swiper-stage">
        <div class="swiper units-swiper" id="unitsSwiper">
          <div class="swiper-wrapper">
            @foreach($units as $unit)
              <div class="swiper-slide">
                <article class="unit-coverflow-card">
                  <div class="unit-coverflow-media">
                    <img src="{{ asset($unit['image']) }}" alt="{{ $unit['title'] }}">
                    <div class="unit-coverflow-gradient" aria-hidden="true"></div>
                  </div>

                  <div class="unit-coverflow-top">
                    <span class="unit-coverflow-badge">
                      <i data-lucide="{{ $unit['icon'] }}" aria-hidden="true"></i>
                      {{ $unit['badge'] }}
                    </span>
                    <span class="unit-coverflow-num">{{ $unit['number'] }}</span>
                  </div>

                  <div class="unit-coverflow-content">
                    <p class="unit-coverflow-subtitle">{{ $unit['subtitle'] }}</p>
                    <h3 class="unit-coverflow-title">{{ $unit['title'] }}</h3>
                    <p class="unit-coverflow-desc">{{ $unit['description'] }}</p>

                    <div class="unit-hover-reveal">
                      <ul class="unit-coverflow-highlights">
                        @foreach($unit['highlights'] as $item)
                          <li>
                            <i data-lucide="check-circle-2" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                          </li>
                        @endforeach
                      </ul>
                    </div>

                    <div class="unit-coverflow-actions">
                      <x-button
                        :href="$unit['cta_url']"
                        :external="$unit['external']"
                        variant="lime"
                        size="sm"
                      >
                        <span>{{ $unit['cta_label'] }}</span>
                        <i data-lucide="{{ $unit['external'] ? 'external-link' : 'arrow-right' }}" aria-hidden="true"></i>
                      </x-button>

                      <a
                        href="{{ $unit['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="unit-coverflow-wa"
                        aria-label="Consultar {{ $unit['title'] }} por WhatsApp"
                      >
                        <i data-lucide="message-circle" aria-hidden="true"></i>
                        <span>WhatsApp</span>
                      </a>
                    </div>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>

        <div class="units-controls-dock">
          <button type="button" class="unit-carousel-btn" id="unitPrevBtn" aria-label="Área anterior">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
          </button>

          <div class="unit-progress-meta">
            <span class="unit-fraction" id="unitFraction">01 / 04</span>
            <div class="swiper-pagination units-pagination"></div>
          </div>

          <button type="button" class="unit-carousel-btn" id="unitPlayToggle" aria-label="Pausar rotación automática" aria-pressed="false">
            <i data-lucide="pause" aria-hidden="true"></i>
          </button>

          <button type="button" class="unit-carousel-btn" id="unitNextBtn" aria-label="Siguiente área">
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  {{-- 4. QUIENES SOMOS / INTERACTIVE MISION Y VISION (#nosotros) --}}
  <section class="section section-about" id="nosotros">
    <div class="container about-layout">
      <div class="about-media-col reveal-item">
        <div class="about-photo-frame spotlight-card">
          <img
            src="{{ asset('images/mision-vision.webp') }}"
            alt="Equipo técnico de Pachabol SRL ejecutando asesoría e inspecciones en planta"
            class="about-main-photo"
          >
          <img
            src="{{ asset('images/accent-pattern.webp') }}"
            alt=""
            aria-hidden="true"
            class="about-pattern-accent"
          >
          <div class="about-floating-badge">
            <span class="counter-value" data-target="200" data-prefix="+">+200</span>
            <span>Proyectos ejecutados en Bolivia</span>
          </div>
        </div>
      </div>

      <div class="about-content-col reveal-item">
        <x-section-heading
          :eyebrow="$about['eyebrow']"
          :title="$about['title']"
          :subtitle="$about['lead']"
          align="left"
        />

        <p class="about-extra-copy">{{ $about['description'] }}</p>

        <div class="about-tabs-shell spotlight-card">
          <div class="about-tab-buttons" role="tablist" aria-label="Misión y Visión de Pachabol SRL">
            <button type="button" class="about-tab-btn is-active" data-about-tab="mision" role="tab" aria-selected="true">
              <i data-lucide="target" aria-hidden="true"></i>
              <span>{{ $about['mission_title'] }}</span>
            </button>
            <button type="button" class="about-tab-btn" data-about-tab="vision" role="tab" aria-selected="false">
              <i data-lucide="eye" aria-hidden="true"></i>
              <span>{{ $about['vision_title'] }}</span>
            </button>
          </div>

          <div class="about-tab-panels">
            <div class="about-tab-panel is-active" data-about-panel="mision" role="tabpanel">
              <p>{{ $about['mission'] }}</p>
            </div>
            <div class="about-tab-panel" data-about-panel="vision" role="tabpanel" hidden>
              <p>{{ $about['vision'] }}</p>
            </div>
          </div>
        </div>

        <div class="mission-vision-grid">
          <article class="mv-card spotlight-card">
            <div class="mv-header">
              <span class="mv-icon">
                <i data-lucide="target" aria-hidden="true"></i>
              </span>
              <h3>{{ $about['mission_title'] }}</h3>
            </div>
            <p>Soluciones confiables, eficientes y orientadas al progreso continuo de empresas y profesionales.</p>
          </article>

          <article class="mv-card spotlight-card">
            <div class="mv-header">
              <span class="mv-icon mv-icon--sky">
                <i data-lucide="eye" aria-hidden="true"></i>
              </span>
              <h3>{{ $about['vision_title'] }}</h3>
            </div>
            <p>Referente nacional reconocido por innovación, rigor técnico y ecosistema digital integrado.</p>
          </article>
        </div>

        <div class="about-cta-row">
          <x-button :href="route('quienes-somos')" variant="emerald" size="md">
            <span>Conoce nuestra trayectoria y valores</span>
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </x-button>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. DARK SUPPORT BANNER --}}
  <section class="section-banner-dark">
    <div class="banner-dark-bg" aria-hidden="true">
      <img src="{{ asset('images/support-bg.webp') }}" alt="">
      <div class="banner-dark-overlay"></div>
    </div>

    <div class="container banner-dark-inner">
      <div class="banner-dark-copy reveal-item">
        <span class="eyebrow eyebrow--hero">
          <i data-lucide="activity" aria-hidden="true"></i>
          Soporte Técnico Nacional
        </span>
        <h2 class="banner-title">
          Resultados medibles, trazabilidad metrológica y respaldo normativo en cada departamento de Bolivia
        </h2>
        <p class="banner-desc">
          Acompañamos operaciones industriales, mineras, manufactureras y corporativas en La Paz, El Alto, Oruro, Potosí, Cochabamba y Santa Cruz con informes auditables ante las autoridades competentes.
        </p>
      </div>

      <div class="banner-dark-pillars reveal-item">
        @foreach($about['values'] as $val)
          <div class="dark-pillar-card spotlight-card">
            <span class="dark-pillar-icon">
              <i data-lucide="{{ $val['icon'] }}" aria-hidden="true"></i>
            </span>
            <div>
              <h3>{{ $val['title'] }}</h3>
              <p>{{ $val['text'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. PROYECTOS DESTACADOS — INTERACTIVE 3D COVERFLOW CAROUSEL (#proyectos) --}}
  <section class="section section-projects-carousel" id="proyectos">
    <div class="container">
      <div class="projects-header-row">
        <x-section-heading
          eyebrow="Casos Ejecutados"
          title="Proyectos destacados con respaldo real en planta y campo"
          subtitle="Desliza, explora o selecciona un proyecto para revisar el alcance técnico ejecutado en distintos sectores productivos de Bolivia."
          align="left"
        />

        <div class="project-quick-tabs" id="projectQuickTabs" role="tablist" aria-label="Seleccionar proyecto destacado">
          @foreach($projects as $idx => $project)
            <button
              type="button"
              class="project-tab-chip {{ $idx === 0 ? 'is-active' : '' }}"
              data-slide-index="{{ $idx }}"
              role="tab"
              aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
            >
              <span class="chip-num">{{ $project['code'] }}</span>
              <span>{{ $project['short_name'] }}</span>
            </button>
          @endforeach
        </div>
      </div>

      <div class="projects-swiper-stage">
        <div class="swiper projects-swiper" id="projectsSwiper">
          <div class="swiper-wrapper">
            @foreach($projects as $project)
              <div class="swiper-slide">
                <article class="project-slide-card">
                  <div class="project-slide-media">
                    <img src="{{ asset($project['image']) }}" alt="{{ $project['client'] }}">
                    <div class="project-slide-gradient" aria-hidden="true"></div>
                  </div>

                  <div class="project-slide-top">
                    <span class="project-category">{{ $project['category'] }}</span>
                    <span class="project-norm-pill">{{ $project['norm'] }}</span>
                  </div>

                  <div class="project-slide-content">
                    <div class="project-location">
                      <i data-lucide="map-pin" aria-hidden="true"></i>
                      <span>{{ $project['location'] }}</span>
                    </div>

                    <h3 class="project-client">{{ $project['client'] }}</h3>
                    <p class="project-service">{{ $project['service'] }}</p>

                    <div class="project-hover-reveal">
                      <p class="project-summary">{{ $project['summary'] }}</p>
                      <button
                        type="button"
                        class="btn btn-lime btn-sm project-quote-btn"
                        data-project-unit="{{ $project['unit_target'] }}"
                        data-project-name="{{ $project['client'] }}"
                      >
                        <span>Solicitar servicio similar</span>
                        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                      </button>
                    </div>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>

        <div class="projects-controls-dock">
          <button type="button" class="carousel-nav-btn" id="projPrevBtn" aria-label="Proyecto anterior">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
          </button>

          <div class="carousel-progress-meta">
            <span class="carousel-fraction" id="projFraction">01 / 04</span>
            <div class="swiper-pagination projects-pagination"></div>
          </div>

          <button type="button" class="carousel-play-btn" id="projPlayToggle" aria-label="Pausar rotación automática" aria-pressed="false">
            <i data-lucide="pause" aria-hidden="true"></i>
          </button>

          <button type="button" class="carousel-nav-btn" id="projNextBtn" aria-label="Siguiente proyecto">
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. CLIENTES — DUAL-ROW COUNTER-SCROLLING MARQUEE (#clientes) --}}
  <section class="section section-clients" id="clientes">
    <div class="container">
      <x-section-heading
        eyebrow="Alianzas &amp; Trayectoria"
        title="Empresas e instituciones que confían en Pachabol"
        subtitle="Organizaciones líderes de los sectores industrial, minero, alimentario, energético y de servicios respaldan nuestro trabajo."
      />
    </div>

    @php
      $firstRow = array_slice($clients, 0, 12);
      $secondRow = array_slice($clients, 12);
    @endphp

    <div class="clients-marquee-stack" role="region" aria-label="Logotipos de empresas clientes">
      <div class="clients-marquee-wrapper">
        <div class="clients-track clients-track--left">
          @foreach($firstRow as $client)
            <div class="client-logo-card">
              <img src="{{ asset($client['image']) }}" alt="{{ $client['name'] }}">
            </div>
          @endforeach
          @foreach($firstRow as $client)
            <div class="client-logo-card" aria-hidden="true">
              <img src="{{ asset($client['image']) }}" alt="">
            </div>
          @endforeach
        </div>
      </div>

      <div class="clients-marquee-wrapper">
        <div class="clients-track clients-track--right">
          @foreach($secondRow as $client)
            <div class="client-logo-card">
              <img src="{{ asset($client['image']) }}" alt="{{ $client['name'] }}">
            </div>
          @endforeach
          @foreach($secondRow as $client)
            <div class="client-logo-card" aria-hidden="true">
              <img src="{{ asset($client['image']) }}" alt="">
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 8. CONTACTO & FORMULARIO AJAX --}}
  @include('partials.contact-section')
@endsection
