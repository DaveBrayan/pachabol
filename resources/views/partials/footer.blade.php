<footer class="site-footer">
  <div id="footer-particles" class="particles-layer" aria-hidden="true"></div>

  <div class="container footer-grid">
    <div class="footer-brand-col">
      <a href="{{ route('home') }}" class="footer-logo-link" aria-label="Pachabol SRL">
        <img src="{{ asset('images/logo-pachabol-white.webp') }}" alt="Pachabol SRL" width="180" height="43">
      </a>
      <p class="footer-tagline">{{ $brand['tagline'] }}</p>
      <div class="footer-social">
        <a href="{{ $brand['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Pachabol SRL" class="social-pill">
          <i data-lucide="facebook" aria-hidden="true"></i>
          <span>Facebook</span>
        </a>
        <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp de Pachabol SRL" class="social-pill">
          <i data-lucide="message-circle" aria-hidden="true"></i>
          <span>WhatsApp</span>
        </a>
      </div>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Unidades de Negocio</h3>
      <ul class="footer-links">
        @foreach($units as $unit)
          <li>
            <a
              href="{{ $unit['cta_url'] }}"
              @if($unit['external']) target="_blank" rel="noopener noreferrer" @endif
            >
              <span>{{ $unit['title'] }}</span>
              @if($unit['external'])
                <i data-lucide="external-link" aria-hidden="true"></i>
              @endif
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Navegación</h3>
      <ul class="footer-links">
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('home') }}#servicios">Nuestros Servicios</a></li>
        <li><a href="{{ route('quienes-somos') }}">Quiénes Somos</a></li>
        <li><a href="{{ route('home') }}#proyectos">Proyectos Ejecutados</a></li>
        <li><a href="{{ route('contactos') }}">Contacto y Ubicación</a></li>
        <li><a href="{{ route('politica-privacidad') }}">Política de Privacidad</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Contacto Directo</h3>
      <ul class="footer-contact-list">
        <li>
          <i data-lucide="map-pin" aria-hidden="true"></i>
          <span>{{ $brand['address'] }} ({{ $brand['city'] }})</span>
        </li>
        <li>
          <i data-lucide="mail" aria-hidden="true"></i>
          <a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a>
        </li>
        <li>
          <i data-lucide="phone" aria-hidden="true"></i>
          <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">{{ $brand['phone_display'] }}</a>
        </li>
        <li>
          <i data-lucide="clock" aria-hidden="true"></i>
          <span>{{ $brand['schedule'] }}</span>
        </li>
      </ul>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>&copy; {{ date('Y') }} {{ $brand['name'] }}. Todos los derechos reservados.</p>
    <p class="footer-standards">
      Ingeniería Ambiental &bull; Seguridad Industrial &bull; Normas NB &bull; NTS &bull; RASIM &bull;
      <a href="{{ route('politica-privacidad') }}" class="footer-legal-link">Política de Privacidad</a>
    </p>
  </div>
</footer>
