<x-layouts.app
  title="Noticias y Comunicados — COOPANCAS"
  description="Comunicados oficiales, campañas de ahorro y avisos para los socios de COOPANCAS."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Noticias y Comunicados</span>
      </nav>
      <p class="eyebrow">Información oficial</p>
      <h1 id="page-title" class="section-title">Noticias y Comunicados</h1>
      <p class="section-lead">
        Haz clic en cualquier comunicado para verlo en tamaño completo.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="display: grid; gap: var(--space-5);">
      <div id="comunicados-grid" class="flyers-grid" style="grid-template-columns: repeat(auto-fill, minmax(15rem, 1fr)); gap: var(--space-5);">
        @forelse ($comunicados as $item)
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
        @empty
          <p class="flyers-empty">No hay comunicados publicados en este momento.</p>
        @endforelse
      </div>
    </div>
  </section>
  <x-slot:dialogs>
    @include('partials.flyer-dialog')
  </x-slot:dialogs>
</x-layouts.app>
