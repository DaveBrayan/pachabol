@extends('layouts.app')

@section('title', 'Quiénes Somos | Pachabol SRL')
@section('meta_description', 'Conoce la misión, visión, valores corporativos y respaldo técnico de Pachabol SRL en ingeniería ambiental, seguridad industrial y monitoreo en Bolivia.')

@section('content')
  <section class="subpage-hero">
    <div class="hero-bg-media" aria-hidden="true">
      <img src="{{ asset('images/support-bg.webp') }}" alt="" class="hero-bg-img">
      <div class="hero-overlay"></div>
    </div>
    <div class="container subpage-hero-inner">
      <span class="eyebrow eyebrow--hero">
        <i data-lucide="building-2" aria-hidden="true"></i>
        Perfil Corporativo
      </span>
      <h1 class="subpage-title">Quiénes Somos</h1>
      <p class="subpage-lead">{{ $brand['tagline'] }}</p>
    </div>
  </section>

  <section class="section section-about">
    <div class="container about-layout">
      <div class="about-media-col anim-left">
        <div class="about-photo-frame spotlight-card">
          <img
            src="{{ asset('images/mision-vision.webp') }}"
            alt="Equipo de Pachabol SRL en campo"
            class="about-main-photo"
          >
          <div class="about-floating-badge">
            <span class="counter-value" data-target="200" data-prefix="+">+200</span>
            <span>Proyectos técnicos ejecutados</span>
          </div>
        </div>
      </div>

      <div class="about-content-col anim-right">
        <x-section-heading
          :eyebrow="$about['eyebrow']"
          :title="$about['title']"
          :subtitle="$about['lead']"
          align="left"
        />
        <p class="about-extra-copy">{{ $about['description'] }}</p>

        <div class="mission-vision-grid">
          <article class="mv-card spotlight-card">
            <div class="mv-header">
              <span class="mv-icon">
                <i data-lucide="target" aria-hidden="true"></i>
              </span>
              <h3>{{ $about['mission_title'] }}</h3>
            </div>
            <p>{{ $about['mission'] }}</p>
          </article>

          <article class="mv-card spotlight-card">
            <div class="mv-header">
              <span class="mv-icon mv-icon--sky">
                <i data-lucide="eye" aria-hidden="true"></i>
              </span>
              <h3>{{ $about['vision_title'] }}</h3>
            </div>
            <p>{{ $about['vision'] }}</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-values">
    <div class="container">
      <x-section-heading
        eyebrow="Nuestros Pilares"
        title="Principios que guían cada intervención técnica"
        subtitle="Combinamos experiencia multidisciplinaria, rigor metrológico y herramientas digitales modernas."
      />

      <div class="values-grid">
        @foreach($about['values'] as $val)
          <article class="value-card anim-card spotlight-card tilt-card">
            <span class="value-icon-box">
              <i data-lucide="{{ $val['icon'] }}" aria-hidden="true"></i>
            </span>
            <h3>{{ $val['title'] }}</h3>
            <p>{{ $val['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  @include('partials.contact-section')
@endsection
