<section class="section section-contact" id="contacto">
  <div class="container contact-layout">
    <div class="contact-info-panel reveal-item">
      <span class="eyebrow">
        <i data-lucide="headphones" aria-hidden="true"></i>
        Atención Técnica Directa
      </span>
      <h2 class="section-title">Hablemos sobre tu proyecto ambiental u ocupacional</h2>
      <p class="contact-lead">
        Nuestro equipo de ingenieros y especialistas atiende requerimientos en todo el país con respuestas claras, rápidas y alineadas a normativa boliviana.
      </p>

      <div class="contact-cards">
        <div class="contact-detail-card spotlight-card">
          <div class="contact-icon-wrap">
            <i data-lucide="map-pin" aria-hidden="true"></i>
          </div>
          <div>
            <h3>Oficina Central</h3>
            <p>{{ $brand['address'] }}</p>
            <span class="contact-meta">{{ $brand['city'] }}</span>
          </div>
        </div>

        <div class="contact-detail-card spotlight-card">
          <div class="contact-icon-wrap">
            <i data-lucide="mail" aria-hidden="true"></i>
          </div>
          <div>
            <h3>Correo Corporativo</h3>
            <p><a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a></p>
            <span class="contact-meta">Cotizaciones y consultas técnicas</span>
          </div>
        </div>

        <div class="contact-detail-card spotlight-card">
          <div class="contact-icon-wrap">
            <i data-lucide="phone-call" aria-hidden="true"></i>
          </div>
          <div>
            <h3>Línea Directa &amp; WhatsApp</h3>
            <p>
              <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">
                {{ $brand['phone_display'] }}
              </a>
            </p>
            <span class="contact-meta">{{ $brand['schedule'] }}</span>
          </div>
        </div>
      </div>

      <div class="contact-direct-links">
        <x-button :href="$brand['whatsapp_url']" :external="true" variant="emerald" size="md">
          <i data-lucide="message-circle" aria-hidden="true"></i>
          <span>Escribir por WhatsApp</span>
        </x-button>
        <x-button :href="$brand['facebook_url']" :external="true" variant="outline-dark" size="md">
          <i data-lucide="facebook" aria-hidden="true"></i>
          <span>Facebook Oficial</span>
        </x-button>
      </div>
    </div>

    <div class="contact-form-panel reveal-item">
      <div class="contact-form-card spotlight-card">
        <div class="form-card-header">
          <h3>Solicita una propuesta o consulta técnica</h3>
          <p>Completa el formulario y te derivaremos con la unidad especializada correspondiente.</p>
        </div>

        <form id="principalContactForm" action="{{ route('contactos.enviar') }}" method="POST" novalidate>
          @csrf
          <div class="form-grid">
            <div class="form-field">
              <label for="nombre">Nombre completo <span aria-hidden="true">*</span></label>
              <input type="text" id="nombre" name="nombre" required autocomplete="name" placeholder="Ej. Ing. Carlos Mamani">
            </div>

            <div class="form-field">
              <label for="empresa">Empresa o Institución</label>
              <input type="text" id="empresa" name="empresa" autocomplete="organization" placeholder="Ej. Industrias Andinas S.A.">
            </div>

            <div class="form-field">
              <label for="email">Correo electrónico <span aria-hidden="true">*</span></label>
              <input type="email" id="email" name="email" required autocomplete="email" placeholder="nombre@empresa.com">
            </div>

            <div class="form-field">
              <label for="telefono">Teléfono / WhatsApp <span aria-hidden="true">*</span></label>
              <input type="tel" id="telefono" name="telefono" required autocomplete="tel" placeholder="+591 7xxxxxxx">
            </div>

            <div class="form-field">
              <label for="unidad">Unidad de servicio <span aria-hidden="true">*</span></label>
              <select id="unidad" name="unidad" required>
                <option value="">Selecciona una unidad...</option>
                <option value="Laboratorio y Monitoreos">Laboratorio y Monitoreos (PachaLab)</option>
                <option value="Consultoría Ambiental y Ocupacional">Consultoría Ambiental y Ocupacional</option>
                <option value="Capacitaciones Profesionales">Capacitaciones Profesionales</option>
                <option value="Recursos para Ingenieros">Recursos para Ingenieros</option>
                <option value="Consulta General">Consulta General</option>
              </select>
            </div>

            <div class="form-field">
              <label for="ciudad">Ciudad / Departamento</label>
              <input type="text" id="ciudad" name="ciudad" placeholder="La Paz, Cochabamba, Santa Cruz, Oruro...">
            </div>

            <div class="form-field form-field--full">
              <label for="mensaje">Detalle de tu requerimiento <span aria-hidden="true">*</span></label>
              <textarea id="mensaje" name="mensaje" rows="4" required placeholder="Indícanos el servicio requerido (monitoreo ocupacional, PGSST, EIA, capacitación in-company, etc.) y ubicación del proyecto."></textarea>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg w-full" id="contactSubmitBtn">
              <span class="btn-label">Enviar Solicitud Técnica</span>
              <i data-lucide="send" aria-hidden="true"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
