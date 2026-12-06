<x-layouts.app :title="$page['title'] . ' — COOPANCAS'" :description="$page['lead']">
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>{{ $page['eyebrow'] }}</span>
        <span aria-hidden="true">/</span>
        <span>{{ $page['title'] }}</span>
      </nav>
      <p class="eyebrow">{{ $page['eyebrow'] }}</p>
      <h1 id="page-title" class="section-title">{{ $page['title'] }}</h1>
      <p class="section-lead">{{ $page['lead'] }}</p>
    </div>
  </section>

  <section class="section">
    <div class="container institutional-grid">
      <div style="display: grid; gap: var(--space-5);">
        <ul class="info-points">
          @foreach ($page['points'] as $point)
            <li>
              <span class="modal__list-dot" aria-hidden="true"></span>
              <span>{{ $point }}</span>
            </li>
          @endforeach
        </ul>

        @if (!empty($page['note']))
          <div class="modal__note">{{ $page['note'] }}</div>
        @endif

        <div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
          <a class="btn btn--primary" href="{{ route('hazte-socio') }}">Hazte Socio</a>
          <a class="btn btn--secondary" href="{{ route('agencias') }}">Visítanos en Coracora</a>
        </div>
      </div>

      <aside class="panel" aria-label="Otros apartados institucionales">
        <h2 style="font-size: 1.05rem; font-weight: 800; margin-block-end: 1rem;">Conócenos y Órganos de Gobierno</h2>
        <div class="governance-grid" style="grid-template-columns: 1fr;">
          @foreach ($navLinks as $item)
            <a
              class="gov-card"
              href="{{ route($item['route']) }}"
              style="text-decoration: none; @if(request()->routeIs($item['route'])) border-color: var(--accent-primary); background-color: var(--accent-primary-soft); @endif"
            >
              <span>
                <span class="gov-card__title">{{ $item['label'] }}</span>
              </span>
              <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </a>
          @endforeach
        </div>
      </aside>
    </div>
  </section>
</x-layouts.app>
