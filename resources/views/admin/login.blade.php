<!doctype html>
<html lang="es-PE">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ingreso Administrador — COOPANCAS</title>
  <meta name="theme-color" content="#1F6B3A">
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-coopancas.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <style>
    .login-wrap {
      min-block-size: 100dvh;
      display: grid;
      place-items: center;
      padding: var(--space-6) var(--container-pad);
      background: linear-gradient(180deg, var(--bg-elevated) 0%, var(--bg-canvas) 60%);
    }

    .login-card {
      inline-size: min(100%, 27rem);
      padding: clamp(1.5rem, 4vw, 2.25rem);
      border-radius: var(--radius-lg);
      background-color: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      box-shadow: var(--shadow-md);
      display: grid;
      gap: var(--space-5);
    }

    .login-brand {
      display: flex;
      align-items: center;
      gap: 0.85rem;
    }

    .login-brand img {
      inline-size: 3.25rem;
      block-size: 3.25rem;
      border-radius: 50%;
      border: 1px solid var(--border-subtle);
    }

    .alert-error {
      padding: 0.85rem 1rem;
      border-radius: var(--radius-sm);
      background-color: var(--status-danger-bg);
      border: 1px solid #f4bebe;
      color: var(--status-danger);
      font-size: 0.875rem;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <main class="login-wrap">
    <section class="login-card" aria-labelledby="login-title">
      <div class="login-brand">
        <img src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo COOPANCAS" width="256" height="256">
        <div>
          <p class="eyebrow">Panel Administrativo</p>
          <h1 id="login-title" style="font-size: 1.35rem; font-weight: 800;">Gestor COOPANCAS</h1>
        </div>
      </div>

      @if ($errors->any())
        <div class="alert-error" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}" style="display: grid; gap: var(--space-4);">
        @csrf
        <div class="field">
          <label class="field__label" for="email">Correo electrónico</label>
          <input
            id="email"
            class="field__control"
            type="email"
            name="email"
            value="{{ old('email', 'admin@coopancascocha.com') }}"
            required
            autocomplete="username"
            autofocus
          >
        </div>

        <div class="field">
          <label class="field__label" for="password">Contraseña</label>
          <input
            id="password"
            class="field__control"
            type="password"
            name="password"
            required
            autocomplete="current-password"
          >
        </div>

        <div class="check-field">
          <input id="remember" type="checkbox" name="remember" value="1">
          <label for="remember">Mantener sesión iniciada</label>
        </div>

        <button class="btn btn--primary btn--full" type="submit">Ingresar al panel</button>
      </form>

      <div style="text-align: center;">
        <a class="btn btn--link" href="{{ route('home') }}">Volver al sitio web</a>
      </div>
    </section>
  </main>
</body>
</html>
