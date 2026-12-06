@props([
    'title' => 'COOPANCAS — Cooperativa de Ahorro y Crédito Ancascocha | Coracora, Ayacucho',
    'description' => 'Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS) en Coracora, Ayacucho. Aportes, ahorros personales, créditos para estudios y emprendedores.',
])
<!doctype html>
<html lang="es-PE" data-type="service">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="page-type" content="service">
  <meta name="site-kind" content="other">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $description }}">
  <meta name="theme-color" content="#1F6B3A">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_PE">
  <meta property="og:title" content="{{ $title }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:image" content="{{ asset('assets/images/hero-coracora.jpg') }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-coopancas.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <script>document.documentElement.classList.add('m-enter');</script>
  <script type="module" src="{{ asset('assets/js/main.js') }}"></script>
</head>
<body>
  <a class="skip-link" href="#contenido-principal">Ir al contenido principal</a>

  @include('partials.header')

  <main id="contenido-principal">
    {{ $slot }}
  </main>

  @include('partials.footer')

  <!-- Barra fija inferior móvil (Thumb Zone) -->
  <nav class="mobile-bar" aria-label="Accesos rápidos móviles">
    <a class="mobile-bar__item" href="{{ route('creditos') }}">
      <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"/><line x1="8" x2="16" y1="6" y2="6"/><path d="M8 14h8"/></svg>
      <span>Simular</span>
    </a>
    <a class="mobile-bar__item" href="tel:+5166616270">
      <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      <span>Llamar</span>
    </a>
    <a class="mobile-bar__item mobile-bar__item--primary" href="{{ route('hazte-socio') }}">
      <span>Hazte Socio</span>
    </a>
  </nav>

  {{ $dialogs ?? '' }}
</body>
</html>
