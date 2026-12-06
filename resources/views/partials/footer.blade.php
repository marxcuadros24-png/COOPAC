<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="footer-brand__head" href="{{ route('home') }}">
          <img src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo COOPANCAS" width="256" height="256" loading="lazy" decoding="async">
          <div>
            <p class="footer-brand__name">COOPAC Ancascocha</p>
            <p class="footer-brand__slogan">¡Somos Ancascocha... Somos Diferentes!</p>
          </div>
        </a>
        <p class="footer-brand__desc">
          Cooperativa de Ahorro y Crédito al servicio del desarrollo económico, educativo y familiar en Coracora, Parinacochas, Ayacucho.
        </p>
        <div class="footer-social" aria-label="Redes sociales oficiales">
          <a
            class="footer-social__link"
            href="https://www.facebook.com/coopancas"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Síguenos en Facebook (@coopancas)"
          >
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            <span>Facebook · @coopancas</span>
          </a>
        </div>
        <div class="footer-seals" aria-label="Respaldo regulatorio y atención al usuario">
          <a
            class="footer-seal footer-seal--link"
            href="https://www.sbs.gob.pe/"
            target="_blank"
            rel="noopener noreferrer"
            title="Regulada por la Superintendencia de Banca, Seguros y AFP (SBS) — ir a sbs.gob.pe"
          >
            <img src="{{ asset('assets/images/Superintendecia.png') }}" alt="Superintendencia de Banca, Seguros y AFP (SBS)" width="320" height="170" loading="lazy" decoding="async">
          </a>
          <a
            class="footer-seal footer-seal--link"
            href="{{ route('libro-reclamaciones') }}"
            title="Libro de Reclamaciones Virtual — Ley N.° 29571"
          >
            <img src="{{ asset('assets/images/libro-de-reclamaciones-37735.svg') }}" alt="Libro de Reclamaciones" width="241" height="164" loading="lazy" decoding="async">
            <span>Libro de Reclamaciones</span>
          </a>
        </div>
      </div>

      <div>
        <p class="footer-col__title">Servicios</p>
        <ul class="footer-links">
          <li><a href="{{ route('aportes') }}">Aportes</a></li>
          <li><a href="{{ route('creditos') }}">Créditos</a></li>
          <li><a href="{{ route('ahorros') }}">Ahorros</a></li>
          <li><a href="{{ route('hazte-socio') }}">Hazte Socio</a></li>
        </ul>
      </div>

      <div>
        <p class="footer-col__title">Sobre Nosotros</p>
        <ul class="footer-links">
          <li><a href="{{ route('historia') }}">Nuestra Historia</a></li>
          <li><a href="{{ route('quienes') }}">¿Quiénes somos?</a></li>
          <li><a href="{{ route('estatuto') }}">Estatuto</a></li>
          <li><a href="{{ route('asamblea') }}">Órganos de Gobierno</a></li>
          <li><a href="{{ route('gerencia') }}">Gerencia</a></li>
        </ul>
      </div>

      <div>
        <p class="footer-col__title">Atención al Socio</p>
        <ul class="footer-contact">
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <a href="{{ route('agencias') }}">Jr. Comercio 512, Coracora</a>
          </li>
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div style="display: grid; gap: 0.15rem;">
              <a class="tabular" href="tel:+51947381376">947 381 376</a>
              <a class="tabular" href="tel:+5166616270">(Fijo) +51 66 616 270</a>
            </div>
          </li>
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <a href="mailto:informes@coopancascocha.com">informes@coopancascocha.com</a>
          </li>
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span class="tabular">(L-V) 08:30 – 18:30 · (S) 09:00 – 13:00</span>
          </li>
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/></svg>
            <a href="{{ route('noticias') }}">Noticias y Comunicados</a>
          </li>
          <li>
            <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            <a href="{{ route('convocatorias') }}">Convocatorias</a>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p class="footer-legal">
        <strong>COOPAC Ancascocha (COOPANCAS)</strong> · RUC 20602061672 · Nivel Operativo 2A (Ley N.° 30822) · Registro SBS N.° 000150-2019-REG.COOPAC-SBS · coopancascocha.com. Realizamos operaciones únicamente con nuestros socios.
      </p>
      <p class="footer-copy">© {{ date('Y') }} Cooperativa de Ahorro y Crédito Ancascocha — Coracora, Ayacucho.</p>
    </div>
  </div>
</footer>
