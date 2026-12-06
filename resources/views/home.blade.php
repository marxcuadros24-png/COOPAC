<x-layouts.app title="COOPANCAS — Cooperativa de Ahorro y Crédito Ancascocha | Coracora, Ayacucho">
  <!-- Hero -->
  <section class="hero" data-enter aria-labelledby="hero-heading">
    <div class="container hero__grid">
      <div class="hero__content">
        <div>
          <span class="badge badge--pine">
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
            <span>Registro SBS N.° 000150-2019 · Coracora, Ayacucho</span>
          </span>
        </div>

        <p class="hero__coop-name">
          <strong>COOPANCAS</strong> — Cooperativa de Ahorro y Crédito Ancascocha
        </p>

        <h1 id="hero-heading" class="hero__title">
          Ahorros y créditos para las familias de <span class="hero__title-accent">Coracora</span>.
        </h1>

        <p class="hero__lead">
          Acompañamos tus metas personales, tus estudios y el crecimiento de tu emprendimiento con atención directa en nuestra oficina principal.
        </p>

        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ route('hazte-socio') }}">
            <span>Hazte Socio</span>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a class="btn btn--secondary" href="{{ route('creditos') }}">
            <span>Simular crédito</span>
          </a>
        </div>

        <div class="hero__meta">
          <span class="hero__meta-item">
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>Jr. Comercio 512, Coracora</span>
          </span>
          <span class="hero__meta-item tabular">
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>(L-V) 08:30 - 18:30 · (S) 09:00 - 13:00</span>
          </span>
        </div>
      </div>

      <div class="hero__visual">
        <div class="promo-carousel" role="region" aria-roledescription="carrusel" aria-label="Noticias, comunicados y convocatorias">
          <div class="promo-carousel__viewport">
            <div id="promo-track" class="promo-carousel__track">
              @foreach ($carouselSlides as $slideIndex => $slide)
                <div class="promo-slide" aria-label="Publicación {{ $slideIndex + 1 }} de {{ count($carouselSlides) }}">
                  <a class="promo-slide__link" href="{{ $slide['route'] }}" aria-label="{{ $slide['alt'] }} — ir a {{ $slide['type'] }}">
                    <img
                      src="{{ $slide['src'] }}"
                      alt="{{ $slide['alt'] }}"
                      width="720"
                      height="964"
                      @if ($slideIndex === 0) fetchpriority="high" @else loading="lazy" decoding="async" @endif
                    >
                  </a>
                </div>
              @endforeach
            </div>
          </div>

          <div class="promo-carousel__controls">
            <div class="promo-carousel__dots" role="tablist" aria-label="Seleccionar publicación">
              @foreach ($carouselSlides as $slideIndex => $slide)
                <button
                  class="promo-dot"
                  type="button"
                  role="tab"
                  aria-selected="{{ $slideIndex === 0 ? 'true' : 'false' }}"
                  aria-label="Ver {{ $slide['type'] }} {{ $slideIndex + 1 }}"
                  data-slide="{{ $slideIndex }}"
                ></button>
              @endforeach
            </div>
            <div class="promo-carousel__arrows">
              <button id="promo-prev" class="promo-arrow" type="button" aria-label="Publicación anterior">
                <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
              </button>
              <button id="promo-next" class="promo-arrow" type="button" aria-label="Siguiente publicación">
                <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Nuestros Productos -->
  <section class="section section--surface" aria-labelledby="productos-heading">
    <div class="container">
      <div class="section-header section-header--split">
        <div>
          <p class="eyebrow">Nuestros Productos</p>
          <h2 id="productos-heading" class="section-title">Ahorros, créditos y aportes para socios</h2>
        </div>
        <p class="section-lead">
          Explora cada línea en su sección dedicada, calcula tu simulación en soles o inicia tu afiliación en minutos.
        </p>
      </div>

      <div class="products-grid">
        <article class="product-card">
          <div class="product-card__media">
            <img
              src="{{ asset('assets/images/ahorros-familia.jpg') }}"
              alt="Familia peruana planificando sus ahorros juntos alrededor de una mesa iluminada"
              width="960"
              height="717"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="product-card__body">
            <p class="product-card__kicker">Ahorros</p>
            <h3 class="product-card__title">Ahorros Personales y Plazo Fijo</h3>
            <p class="product-card__desc">
              Resguarda y multiplica el esfuerzo de tu familia con libre disponibilidad o plazos fijos de mayor rendimiento en soles.
            </p>
            <div class="product-card__actions">
              <a class="btn btn--primary" href="{{ route('ahorros') }}">Ir a Ahorros y Simulador</a>
            </div>
          </div>
        </article>

        <article class="product-card">
          <div class="product-card__media">
            <img
              src="{{ asset('assets/images/creditos-estudios.jpg') }}"
              alt="Estudiante universitaria peruana revisando apuntes y computadora portátil junto a una ventana soleada"
              width="960"
              height="717"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="product-card__body">
            <p class="product-card__kicker">Créditos</p>
            <h3 class="product-card__title">Créditos para Estudios y Emprendedores</h3>
            <p class="product-card__desc">
              Impulsa tu formación superior, capital de trabajo o negocio comercial con cuotas mensuales estables y evaluación cercana.
            </p>
            <div class="product-card__actions">
              <a class="btn btn--primary" href="{{ route('creditos') }}">Ir a Créditos y Simulador</a>
            </div>
          </div>
        </article>

        <article class="product-card">
          <div class="product-card__media">
            <img
              src="{{ asset('assets/images/emprendedora-coracora.jpg') }}"
              alt="Emprendedora peruana atendiendo su tienda ordenada de granos, papas andinas y alimentos de primera necesidad"
              width="960"
              height="717"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="product-card__body">
            <p class="product-card__kicker">Asociatividad</p>
            <h3 class="product-card__title">Aportes y Hazte Socio</h3>
            <p class="product-card__desc">
              Al incorporarte con tu cuenta de aportes pasas a ser copropietario de la cooperativa y accedes a toda nuestra oferta financiera.
            </p>
            <div class="product-card__actions">
              <a class="btn btn--primary" href="{{ route('hazte-socio') }}">Hacerme socio</a>
              <a class="btn btn--secondary" href="{{ route('aportes') }}">Ver aportes</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Banda de Respaldo Institucional -->
  <section class="section section--dark" aria-labelledby="respaldo-heading">
    <div class="container">
      <div class="section-header section-header--split">
        <div>
          <p class="eyebrow eyebrow--sun">¡Somos Ancascocha... Somos Diferentes!</p>
          <h2 id="respaldo-heading" class="section-title">Respaldo cooperativo formal en el sur de Ayacucho</h2>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
          <img src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo oficial COOPANCAS" width="88" height="88" style="border-radius: 50%; border: 2px solid var(--accent-sun-bright); flex-shrink: 0;">
          <p class="section-lead">
            Una empresa de propiedad conjunta y democráticamente controlada. Conoce nuestra historia y órganos de gobierno.
          </p>
        </div>
      </div>

      <div class="metrics-grid">
        <div class="metric-card">
          <svg class="icon icon--lg" style="color: var(--accent-sun-bright);" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          <span class="metric-card__value">2017</span>
          <span class="metric-card__label">Inicio de actividades</span>
          <span class="metric-card__note">Constituida en Coracora al servicio de la comunidad.</span>
        </div>
        <div class="metric-card">
          <svg class="icon icon--lg" style="color: var(--accent-sun-bright);" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
          <span class="metric-card__value">Nivel 2A</span>
          <span class="metric-card__label">Registro SBS COOPAC</span>
          <span class="metric-card__note">N.° 000150-2019-REG.COOPAC-SBS · Ley N.° 30822.</span>
        </div>
        <div class="metric-card">
          <svg class="icon icon--lg" style="color: var(--accent-sun-bright);" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="metric-card__value">100%</span>
          <span class="metric-card__label">Propiedad de socios</span>
          <span class="metric-card__note">Modelo democrático enfocado en socios felices y activos.</span>
        </div>
        <div class="metric-card">
          <svg class="icon icon--lg" style="color: var(--accent-sun-bright);" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span class="metric-card__value">6 días</span>
          <span class="metric-card__label">Atención en agencia</span>
          <span class="metric-card__note">Lunes a viernes y sábados en Jr. Comercio 512.</span>
        </div>
      </div>

      <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-block-start: 2rem;">
        <a class="btn btn--primary" href="{{ route('historia') }}">Nuestra Historia</a>
        <a class="btn btn--secondary" href="{{ route('quienes') }}">¿Quiénes somos?</a>
        <a class="btn btn--secondary" href="{{ route('asamblea') }}">Órganos de Gobierno</a>
      </div>
    </div>
  </section>

  <!-- Testimonios -->
  <section class="section section--surface" aria-labelledby="testimonios-heading">
    <div class="container">
      <div class="section-header">
        <p class="eyebrow">Testimonios</p>
        <h2 id="testimonios-heading" class="section-title">¿Qué dicen nuestros socios?</h2>
        <p class="section-lead">
          Emprendedoras y socios de Coracora que confían en el acompañamiento financiero de la Cooperativa Ancascocha.
        </p>
      </div>

      <div class="testimonials-grid">
        <article class="quote-card">
          <div style="display: grid; gap: 1rem;">
            <span class="quote-card__mark" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
            </span>
            <blockquote class="quote-card__text">
              “La Cooperativa Ancascocha fue una solución exitosa para mi desarrollo empresarial, estoy muy agradecida.”
            </blockquote>
          </div>
          <div class="quote-card__author">
            <span class="quote-card__initials" aria-hidden="true">JR</span>
            <div>
              <p class="quote-card__name">Julia Ramos Pérez</p>
              <p class="quote-card__role">Emprendedora · Socia COOPANCAS</p>
            </div>
          </div>
        </article>

        <article class="quote-card">
          <div style="display: grid; gap: 1rem;">
            <span class="quote-card__mark" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
            </span>
            <blockquote class="quote-card__text">
              “El respaldo oportuno de la cooperativa me permitió sostener y ampliar mi emprendimiento dedicado a la distribución de alimentos de primera necesidad.”
            </blockquote>
          </div>
          <div class="quote-card__author">
            <span class="quote-card__initials" aria-hidden="true">TJ</span>
            <div>
              <p class="quote-card__name">Tania Juárez</p>
              <p class="quote-card__role">Emprendedora · Distribución de alimentos</p>
            </div>
          </div>
        </article>

        <article class="quote-card">
          <div style="display: grid; gap: 1rem;">
            <span class="quote-card__mark" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
            </span>
            <blockquote class="quote-card__text">
              “Contar con una cooperativa cercana en Coracora y condiciones claras ha sido clave para abastecer mi negocio de distribución de alimentos de primera necesidad.”
            </blockquote>
          </div>
          <div class="quote-card__author">
            <span class="quote-card__initials" aria-hidden="true">CL</span>
            <div>
              <p class="quote-card__name">Carmen López</p>
              <p class="quote-card__role">Emprendedora · Distribución de alimentos</p>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Comunicados recientes + Sede -->
  <section class="section" aria-labelledby="comunicados-home-heading">
    <div class="container agency-layout">
      <div class="news-card">
        <div class="news-card__head">
          <div>
            <p class="eyebrow">Noticias y comunicados</p>
            <h2 id="comunicados-home-heading" class="section-title" style="margin-block-start: 0.35rem;">Comunicados vigentes</h2>
          </div>
          <a class="btn btn--secondary" href="{{ route('noticias') }}">Ver comunicados</a>
        </div>

        <div id="comunicados-grid" class="flyers-grid">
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

      <div class="agency-card">
        <div>
          <p class="eyebrow">Oficina principal</p>
          <h3 class="section-title" style="margin-block-start: 0.35rem;">Atención en Coracora</h3>
        </div>

        <dl class="agency-details">
          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div>
              <dt>Dirección</dt>
              <dd>Jr. Comercio 512, Coracora — Ayacucho</dd>
            </div>
          </div>

          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
            <div>
              <dt>Horario</dt>
              <dd class="tabular">(L-V) 08:30 – 18:30 · (S) 09:00 – 13:00</dd>
            </div>
          </div>

          <div class="agency-detail">
            <span class="agency-detail__icon" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <div>
              <dt>Teléfonos y correo</dt>
              <dd>
                <a class="tabular" href="tel:+51947381376" style="color: var(--accent-primary); text-decoration: none;">947 381 376</a> ·
                <a class="tabular" href="tel:+5166616270" style="color: var(--accent-primary); text-decoration: none;">+51 66 616 270</a><br>
                <a href="mailto:informes@coopancascocha.com" style="color: var(--accent-primary); text-decoration: none;">informes@coopancascocha.com</a>
              </dd>
            </div>
          </div>
        </dl>

        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
          <a class="btn btn--primary" href="{{ route('hazte-socio') }}">Hazte Socio</a>
          <a class="btn btn--secondary" href="{{ route('agencias') }}">Ver agencia y mapa</a>
        </div>
      </div>
    </div>
  </section>
  <x-slot:dialogs>
    @include('partials.flyer-dialog')
  </x-slot:dialogs>
</x-layouts.app>
