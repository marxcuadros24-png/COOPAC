<!-- Cabecera principal organizada por jerarquía -->
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="COOPANCAS — Cooperativa de Ahorro y Crédito Ancascocha, ir al inicio">
      <img class="brand__logo" src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo oficial de COOPANCAS" width="256" height="256">
      <span class="brand__text">
        <span class="brand__name">COOPANCAS</span>
        <span class="brand__sub">Cooperativa de Ahorro y Crédito Ancascocha</span>
      </span>
    </a>

    <nav class="site-nav" aria-label="Navegación principal">
      <button
        class="menu-button"
        type="button"
        popovertarget="site-menu"
        popovertargetaction="toggle"
        aria-controls="site-menu"
      >
        <svg class="icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
        <span>Menú</span>
      </button>

      <ul id="site-menu" class="site-menu" popover="auto">
        <li>
          <a class="nav-link" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
        </li>

        <li class="nav-dropdown">
          <button
            class="dropdown-trigger"
            type="button"
            aria-expanded="false"
            aria-controls="nosotros-menu"
          >
            <span>Nosotros</span>
            <svg class="icon icon--sm chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <ul id="nosotros-menu" class="dropdown-list">
            <li class="dropdown-group-label" role="presentation">Institucional</li>
            <li><a class="dropdown-item" href="{{ route('historia') }}" @if(request()->routeIs('historia')) aria-current="page" @endif>Nuestra Historia</a></li>
            <li><a class="dropdown-item" href="{{ route('quienes') }}" @if(request()->routeIs('quienes')) aria-current="page" @endif>¿Quiénes somos?</a></li>
            <li><a class="dropdown-item" href="{{ route('estatuto') }}" @if(request()->routeIs('estatuto')) aria-current="page" @endif>Estatuto</a></li>
            <li class="dropdown-group-label" role="presentation">Órganos de Gobierno</li>
            <li><a class="dropdown-item" href="{{ route('asamblea') }}" @if(request()->routeIs('asamblea')) aria-current="page" @endif>Asamblea de Delegados</a></li>
            <li><a class="dropdown-item" href="{{ route('administracion') }}" @if(request()->routeIs('administracion')) aria-current="page" @endif>Consejo de Administración</a></li>
            <li><a class="dropdown-item" href="{{ route('vigilancia') }}" @if(request()->routeIs('vigilancia')) aria-current="page" @endif>Consejo de Vigilancia</a></li>
            <li><a class="dropdown-item" href="{{ route('educacion') }}" @if(request()->routeIs('educacion')) aria-current="page" @endif>Comité de Educación</a></li>
            <li><a class="dropdown-item" href="{{ route('electoral') }}" @if(request()->routeIs('electoral')) aria-current="page" @endif>Comité Electoral</a></li>
            <li><a class="dropdown-item" href="{{ route('gerencia') }}" @if(request()->routeIs('gerencia')) aria-current="page" @endif>Gerencia</a></li>
          </ul>
        </li>

        <li class="nav-dropdown">
          <button
            class="dropdown-trigger"
            type="button"
            aria-expanded="false"
            aria-controls="productos-menu"
          >
            <span>Productos</span>
            <svg class="icon icon--sm chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <ul id="productos-menu" class="dropdown-list">
            <li class="dropdown-group-label" role="presentation">Servicios Financieros</li>
            <li><a class="dropdown-item" href="{{ route('ahorros') }}" @if(request()->routeIs('ahorros')) aria-current="page" @endif>Ahorros</a></li>
            <li><a class="dropdown-item" href="{{ route('creditos') }}" @if(request()->routeIs('creditos')) aria-current="page" @endif>Créditos</a></li>
            <li><a class="dropdown-item" href="{{ route('aportes') }}" @if(request()->routeIs('aportes')) aria-current="page" @endif>Aportes</a></li>
          </ul>
        </li>

        <li class="nav-dropdown">
          <button
            class="dropdown-trigger"
            type="button"
            aria-expanded="false"
            aria-controls="actualidad-menu"
          >
            <span>Actualidad</span>
            <svg class="icon icon--sm chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <ul id="actualidad-menu" class="dropdown-list">
            <li><a class="dropdown-item" href="{{ route('noticias') }}" @if(request()->routeIs('noticias')) aria-current="page" @endif>Noticias y Comunicados</a></li>
            <li><a class="dropdown-item" href="{{ route('convocatorias') }}" @if(request()->routeIs('convocatorias')) aria-current="page" @endif>Convocatorias</a></li>
          </ul>
        </li>

        <li>
          <a class="nav-link" href="{{ route('agencias') }}" @if(request()->routeIs('agencias')) aria-current="page" @endif>Agencias</a>
        </li>

        <li class="nav-cta-item">
          <a class="btn btn--primary" href="{{ route('hazte-socio') }}">Hazte Socio</a>
        </li>
      </ul>
    </nav>
  </div>
</header>
