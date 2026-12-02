@extends('layouts.app')

@section('title', 'Contactos | Pachabol SRL')
@section('meta_description', 'Contáctate con Pachabol SRL en El Alto / La Paz para cotizaciones en monitoreo ambiental, estudios ocupacionales, consultoría y capacitaciones.')

@section('content')
  <section class="subpage-hero">
    <div class="hero-bg-media" aria-hidden="true">
      <img src="{{ asset('images/hero-bg.webp') }}" alt="" class="hero-bg-img">
      <div class="hero-overlay"></div>
    </div>
    <div class="container subpage-hero-inner">
      <span class="eyebrow eyebrow--hero">
        <i data-lucide="mail-check" aria-hidden="true"></i>
        Atención a Empresas y Profesionales
      </span>
      <h1 class="subpage-title">Contactos</h1>
      <p class="subpage-lead">
        ¿Requieres un monitoreo ocupacional, elaboración de PGSST, licencia ambiental o capacitación in-company? Escríbenos hoy mismo.
      </p>
    </div>
  </section>

  @include('partials.contact-section')
@endsection
