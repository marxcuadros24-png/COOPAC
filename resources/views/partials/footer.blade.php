<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-brand__head">
          <img src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo COOPANCAS" width="256" height="256" loading="lazy" decoding="async">
          <div>
            <p class="footer-brand__name">COOPAC Ancascocha</p>
            <p class="footer-brand__slogan">¡Somos Ancascocha... Somos Diferentes!</p>
          </div>
        </div>
        <p class="footer-brand__desc">
          Cooperativa de Ahorro y Crédito al servicio del desarrollo económico, educativo y familiar en Coracora, Parinacochas, Ayacucho.
        </p>
      </div>

      <div>
        <h2 class="footer-col__title">Servicios</h2>
        <ul class="footer-links">
          <li><a href="{{ route('aportes') }}">Aportes</a></li>
          <li><a href="{{ route('creditos') }}">Créditos</a></li>
          <li><a href="{{ route('ahorros') }}">Ahorros</a></li>
          <li><a href="{{ route('hazte-socio') }}">Hazte Socio</a></li>
        </ul>
      </div>

      <div>
        <h2 class="footer-col__title">Sobre Nosotros</h2>
        <ul class="footer-links">
          <li><a href="{{ route('historia') }}">Nuestra Historia</a></li>
          <li><a href="{{ route('quienes') }}">¿Quiénes somos?</a></li>
          <li><a href="{{ route('estatuto') }}">Estatuto</a></li>
          <li><a href="{{ route('asamblea') }}">Órganos de Gobierno</a></li>
          <li><a href="{{ route('gerencia') }}">Gerencia</a></li>
        </ul>
      </div>

      <div>
        <h2 class="footer-col__title">Atención al Socio</h2>
        <ul class="footer-links">
          <li><a href="{{ route('agencias') }}">Jr. Comercio 512, Coracora</a></li>
          <li><a class="tabular" href="tel:+5166616270">(Fijo) +51 66 616 270</a></li>
          <li><a href="{{ route('agencias') }}" class="tabular">(L-V) 08:30 - 18:30</a></li>
          <li><a href="{{ route('agencias') }}" class="tabular">(S) 09:00 - 13:00</a></li>
          <li><a href="{{ route('noticias') }}">Noticias y Comunicados</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p class="footer-legal">
        <strong>Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS)</strong> · RUC 20602061672 · Inscrita en el Registro Nacional de COOPAC de la Superintendencia de Banca, Seguros y AFP (SBS) N.° 000150-2019-REG.COOPAC-SBS (Nivel Operativo 2A, Ley N.° 30822). Realizamos operaciones únicamente con nuestros socios.
      </p>
      <p>© Cooperativa de Ahorro y Crédito Ancascocha — Coracora, Ayacucho, Perú.</p>
    </div>
  </div>
</footer>
