@php
  $isHome = request()->routeIs('home');
@endphp

<header class="site-header" id="mainNav">
  <div class="container nav-inner">
    <a href="{{ route('home') }}" class="nav-brand" aria-label="Pachabol SRL - Inicio">
      <img
        src="{{ asset('images/logo-pachabol-white.webp') }}"
        alt="Pachabol SRL"
        width="184"
        height="44"
        class="nav-logo"
      >
    </a>

    <nav class="nav-links" aria-label="Navegación principal">
      <a href="{{ route('home') }}" @class(['active' => $isHome])>Inicio</a>
      <a href="{{ $isHome ? '#servicios' : route('home') . '#servicios' }}">Servicios</a>
      <a href="{{ route('quienes-somos') }}" @class(['active' => request()->routeIs('quienes-somos')])>Nosotros</a>
      <a href="{{ $isHome ? '#proyectos' : route('home') . '#proyectos' }}">Proyectos</a>
      <a href="{{ route('contactos') }}" @class(['active' => request()->routeIs('contactos')])>Contacto</a>
    </nav>

    <div class="nav-actions">
      <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="nav-phone-pill">
        <i data-lucide="phone-call" aria-hidden="true"></i>
        <span>{{ $brand['phone_display'] }}</span>
      </a>
      <x-button :href="$isHome ? '#contacto' : route('contactos')" variant="lime" size="sm">
        <span>Solicitar Cotización</span>
        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
      </x-button>

      <button
        type="button"
        class="nav-toggle"
        id="mobileMenuToggle"
        aria-label="Abrir menú de navegación"
        aria-expanded="false"
        aria-controls="mobileDrawer"
      >
        <i data-lucide="menu" aria-hidden="true"></i>
      </button>
    </div>
  </div>

  <div class="mobile-drawer" id="mobileDrawer" hidden>
    <div class="container mobile-drawer-inner">
      <a href="{{ route('home') }}" class="drawer-link">Inicio</a>
      <a href="{{ $isHome ? '#servicios' : route('home') . '#servicios' }}" class="drawer-link">Unidades de Servicio</a>
      <a href="{{ route('quienes-somos') }}" class="drawer-link">Quiénes Somos</a>
      <a href="{{ $isHome ? '#proyectos' : route('home') . '#proyectos' }}" class="drawer-link">Proyectos Destacados</a>
      <a href="{{ route('contactos') }}" class="drawer-link">Contactos</a>

      <div class="drawer-footer">
        <x-button :href="$brand['whatsapp_url']" :external="true" variant="lime" size="md" class="w-full">
          <i data-lucide="message-circle" aria-hidden="true"></i>
          <span>WhatsApp {{ $brand['phone_display'] }}</span>
        </x-button>
      </div>
    </div>
  </div>
</header>
