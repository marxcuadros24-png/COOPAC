<x-layouts.app
  title="Agencias — COOPANCAS"
  description="Oficina principal de COOPANCAS en Jr. Comercio 512, Coracora, Parinacochas, Ayacucho. Horarios y teléfono de atención."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Agencias</span>
      </nav>
      <p class="eyebrow">Atención presencial</p>
      <h1 id="page-title" class="section-title">Nuestras Agencias</h1>
      <p class="section-lead">
        Visítanos en nuestra oficina principal en Coracora para realizar tus aportes, aperturar cuentas de ahorro o evaluar tu crédito.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container agency-layout">
      <div class="agency-card">
        <h2 style="font-size: 1.35rem; font-weight: 800;">Sede Principal — Coracora</h2>

        <dl class="agency-details">
          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div>
              <dt>Dirección</dt>
              <dd>Jr. Comercio 512, Coracora — Parinacochas, Ayacucho</dd>
            </div>
          </div>

          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
            <div>
              <dt>Horario de atención</dt>
              <dd class="tabular">Lunes a Viernes: 08:30 – 18:30 · Sábados: 09:00 – 13:00</dd>
            </div>
          </div>

          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <div>
              <dt>Teléfonos de atención</dt>
              <dd>
                <a class="tabular" href="tel:+51947381376" style="color: var(--accent-primary); text-decoration: none;">947 381 376</a> ·
                <a class="tabular" href="tel:+5166616270" style="color: var(--accent-primary); text-decoration: none;">(Fijo) +51 66 616 270</a>
              </dd>
            </div>
          </div>

          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <div>
              <dt>Correo electrónico</dt>
              <dd><a href="mailto:informes@coopancascocha.com" style="color: var(--accent-primary); text-decoration: none;">informes@coopancascocha.com</a></dd>
            </div>
          </div>
        </dl>

        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
          <a class="btn btn--primary" href="tel:+51947381376">Llamar al 947 381 376</a>
          <a
            class="btn btn--secondary"
            href="https://www.google.com/maps/search/?api=1&query=-15.017391,-73.778519"
            target="_blank"
            rel="noopener noreferrer"
          >
            <span>Abrir en Google Maps</span>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
          </a>
        </div>
      </div>

      <div class="product-card">
        <div class="agency-map">
          <iframe
            title="Mapa de ubicación de COOPANCAS en Coracora (-15.017391, -73.778519)"
            src="https://maps.google.com/maps?q=-15.017391,-73.778519&z=17&output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>
        <div class="product-card__body">
          <h2 class="product-card__title" style="font-size: 1.15rem;">Ubicación en Coracora</h2>
          <p class="product-card__desc">
            Jr. Comercio 512, Coracora — Parinacochas, Ayacucho. Coordenadas: <span class="tabular">-15.017391, -73.778519</span>.
          </p>
        </div>
      </div>
    </div>
  </section>
</x-layouts.app>
