<x-layouts.app
  title="Convocatorias — COOPANCAS"
  description="Convocatorias vigentes en la Cooperativa de Ahorro y Crédito Ancascocha en Coracora, Ayacucho."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Actualidad</span>
        <span aria-hidden="true">/</span>
        <span>Convocatorias</span>
      </nav>
      <p class="eyebrow">Oportunidades y procesos</p>
      <h1 id="page-title" class="section-title">Convocatorias Vigentes</h1>
      <p class="section-lead">
        Haz clic en cualquier afiche para ampliarlo y descarga las bases de la convocatoria en PDF.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="display: grid; gap: var(--space-5);">
      <div id="comunicados-grid" class="flyers-grid" style="grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); gap: var(--space-5);">
        @forelse ($convocatorias as $item)
          <div style="display: grid; gap: 0.65rem; align-content: start;">
            <button
              class="flyer-card"
              type="button"
              data-flyer-src="{{ $item['src'] }}"
              data-flyer-alt="{{ $item['alt'] }}"
            >
              <img
                src="{{ $item['src'] }}"
                alt="{{ $item['alt'] }}"
                width="600"
                height="800"
                loading="lazy"
                decoding="async"
              >
            </button>
            @if (!empty($item['pdf']))
              <a class="btn btn--primary btn--full" href="{{ $item['pdf'] }}" download target="_blank" rel="noopener">
                <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                <span>Descargar bases (PDF)</span>
              </a>
            @endif
          </div>
        @empty
          <p class="flyers-empty">
            No hay convocatorias abiertas en este momento. Puedes enviar tu CV a
            <a href="mailto:informes@coopancascocha.com" style="color: var(--accent-primary); font-weight: 600;">informes@coopancascocha.com</a>.
          </p>
        @endforelse
      </div>

      <div class="modal__note">
        <strong>Recepción de expedientes:</strong> Jr. Comercio 512, Coracora (L-V 08:30 – 18:30 · Sáb 09:00 – 13:00) o al correo
        <a href="mailto:informes@coopancascocha.com" style="color: var(--accent-primary); font-weight: 600;">informes@coopancascocha.com</a>.
        Consultas al <a class="tabular" href="tel:+51947381376" style="color: var(--accent-primary); font-weight: 600;">947 381 376</a>.
      </div>
    </div>
  </section>

  <x-slot:dialogs>
    @include('partials.flyer-dialog')
  </x-slot:dialogs>
</x-layouts.app>
