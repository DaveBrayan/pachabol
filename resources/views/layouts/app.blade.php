<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#047857">
  <meta name="description" content="@yield('meta_description', 'Pachabol SRL: Soluciones técnicas en ingeniería ambiental, seguridad industrial, monitoreo ocupacional PachaLab y capacitaciones especializadas en Bolivia.')">
  <title>@yield('title', 'Pachabol SRL | Ingeniería Ambiental, Seguridad Industrial y Monitoreos')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
  @stack('styles')
</head>
<body class="@yield('body_class', 'theme-corporate')">
  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  @include('partials.navbar')

  <main id="mainContent">
    @yield('content')
  </main>

  @include('partials.footer')
  @include('partials.whatsapp-bubble')

  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js" defer></script>
  <script src="{{ asset('js/principal.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
