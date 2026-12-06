<!doctype html>
<html lang="es-PE">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestor de Comunicados — COOPANCAS</title>
  <meta name="theme-color" content="#1F6B3A">
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-coopancas.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <style>
    .admin-shell {
      padding-block: clamp(2rem, 4vw, 3.25rem) 4rem;
      display: grid;
      gap: var(--space-6);
    }

    .admin-topbar {
      background-color: var(--bg-surface);
      border-block-end: 1px solid var(--border-subtle);
      padding-block: 0.9rem;
    }

    .admin-topbar__inner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: var(--space-3);
    }

    .dropzone {
      display: grid;
      place-items: center;
      text-align: center;
      gap: var(--space-3);
      padding: clamp(2rem, 5vw, 3rem) var(--space-5);
      border: 2px dashed var(--border-strong);
      border-radius: var(--radius-lg);
      background-color: var(--bg-surface);
      cursor: pointer;
      transition: border-color var(--duration-fast) var(--ease-out), background-color var(--duration-fast) var(--ease-out);
    }

    .dropzone.is-dragover {
      border-color: var(--accent-primary);
      background-color: var(--accent-primary-soft);
    }

    .dropzone__icon {
      display: inline-grid;
      place-items: center;
      inline-size: 3.25rem;
      block-size: 3.25rem;
      border-radius: 50%;
      background-color: var(--accent-primary-soft);
      color: var(--accent-primary);
    }

    .admin-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: var(--space-4);
    }

    @media (min-width: 48rem) {
      .admin-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (min-width: 68rem) {
      .admin-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }

    .admin-card {
      display: grid;
      grid-template-rows: auto 1fr;
      border-radius: var(--radius-lg);
      background-color: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      overflow: hidden;
    }

    .admin-card.is-hidden-item {
      opacity: 0.72;
    }

    .admin-card__media {
      position: relative;
      aspect-ratio: 3 / 4;
      background-color: var(--bg-elevated);
      overflow: hidden;
    }

    .admin-card__media img {
      inline-size: 100%;
      block-size: 100%;
      object-fit: cover;
    }

    .admin-card__badge {
      position: absolute;
      inset-block-start: 0.75rem;
      inset-inline-start: 0.75rem;
    }

    .admin-card__body {
      display: grid;
      gap: var(--space-3);
      padding: var(--space-4);
    }

    .admin-card__controls {
      display: flex;
      flex-wrap: wrap;
      gap: 0.4rem;
      padding-block-start: var(--space-2);
      border-block-start: 1px solid var(--border-subtle);
    }

    .btn--sm {
      min-block-size: 2.5rem;
      padding: 0.4rem 0.75rem;
      font-size: 0.8125rem;
    }

    .btn--danger {
      background-color: var(--status-danger-bg);
      color: var(--status-danger);
      border-color: #f4bebe;
    }

    @media (hover: hover) and (pointer: fine) {
      .btn--danger:hover:not(:disabled) {
        background-color: #fad8d8;
      }
    }

    .status-banner {
      padding: 0.9rem 1.1rem;
      border-radius: var(--radius-md);
      font-size: 0.9rem;
      font-weight: 500;
      border: 1px solid #b5dec2;
      background-color: var(--status-success-bg);
      color: var(--text-primary);
    }

    .status-banner--error {
      background-color: var(--status-danger-bg);
      border-color: #f4bebe;
      color: var(--status-danger);
    }

    .requests-table-wrap {
      overflow-x: auto;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      background-color: var(--bg-surface);
    }

    .requests-table {
      inline-size: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
      text-align: start;
    }

    .requests-table th,
    .requests-table td {
      padding: 0.85rem 1rem;
      border-block-end: 1px solid var(--border-subtle);
    }

    .requests-table th {
      background-color: var(--bg-elevated);
      font-family: var(--font-display);
      font-weight: 700;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--text-secondary);
    }

    .requests-table tr:last-child td {
      border-block-end: 0;
    }
  </style>
</head>
<body>
  <header class="admin-topbar">
    <div class="container admin-topbar__inner">
      <a class="brand" href="{{ route('home') }}">
        <img class="brand__logo" src="{{ asset('assets/images/logo-coopancas.jpg') }}" alt="Escudo COOPANCAS" width="256" height="256">
        <span class="brand__text">
          <span class="brand__name">COOPANCAS</span>
          <span class="brand__sub">Gestor de Comunicados (Laravel)</span>
        </span>
      </a>

      <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
        <a class="btn btn--secondary btn--sm" href="{{ route('home') }}#noticias">
          <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
          <span>Ver en la página</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button class="btn btn--secondary btn--sm" type="submit">Cerrar sesión</button>
        </form>
      </div>
    </div>
  </header>

  <main class="container admin-shell">
    <div>
      <p class="eyebrow">Edición visual sin código</p>
      <h1 class="section-title" style="margin-block-start: 0.25rem;">Comunicados por imágenes</h1>
      <p class="section-lead" style="margin-block-start: 0.35rem;">
        Sube los afiches de tus campañas o comunicados, ordénalos y publícalos directamente en la base de datos MySQL.
      </p>
    </div>

    @if (session('status'))
      <div class="status-banner" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
      <div class="status-banner status-banner--error" role="alert">{{ $errors->first() }}</div>
    @endif

    <form id="upload-form" method="POST" action="{{ route('admin.comunicados.store') }}" enctype="multipart/form-data">
      @csrf
      <label id="dropzone" class="dropzone" for="images-input">
        <span class="dropzone__icon" aria-hidden="true">
          <svg class="icon icon--lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
        </span>
        <span style="display: grid; gap: 0.25rem;">
          <strong style="font-family: var(--font-display); font-size: 1.05rem;">Haz clic aquí o arrastra las imágenes de tus comunicados</strong>
          <span style="font-size: 0.875rem; color: var(--text-secondary);">Formatos JPG, PNG o WebP (máx. 5 MB por afiche) · Se publican automáticamente</span>
        </span>
        <input id="images-input" class="visually-hidden" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
      </label>
    </form>

    <section aria-labelledby="lista-heading">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-block-end: 1rem;">
        <h2 id="lista-heading" style="font-size: 1.2rem; font-weight: 800;">Comunicados publicados</h2>
        <span class="badge badge--pine tabular">
          {{ $comunicados->where('is_active', true)->count() }} visibles / {{ $comunicados->count() }} total
        </span>
      </div>

      @if ($comunicados->isEmpty())
        <p class="flyers-empty">No hay comunicados aún. Sube una imagen arriba para publicarla.</p>
      @else
        <div class="admin-grid">
          @foreach ($comunicados as $index => $item)
            <article class="admin-card {{ $item->is_active ? '' : 'is-hidden-item' }}">
              <div class="admin-card__media">
                <img src="{{ $item->image_url }}" alt="{{ $item->alt }}" loading="lazy">
                <span class="badge admin-card__badge {{ $item->is_active ? 'badge--pine' : 'badge--sun' }}">
                  {{ $item->is_active ? 'Visible' : 'Oculto' }}
                </span>
              </div>

              <div class="admin-card__body">
                <form method="POST" action="{{ route('admin.comunicados.update', $item) }}" style="display: grid; gap: 0.5rem;">
                  @csrf
                  @method('PATCH')
                  <div class="field">
                    <label class="field__label" for="alt-{{ $item->id }}">Descripción breve (opcional)</label>
                    <div style="display: flex; gap: 0.4rem;">
                      <input id="alt-{{ $item->id }}" class="field__control" type="text" name="alt" value="{{ $item->alt }}" maxlength="180">
                      <button class="btn btn--secondary btn--sm" type="submit">Guardar</button>
                    </div>
                  </div>
                </form>

                <div class="admin-card__controls">
                  <form method="POST" action="{{ route('admin.comunicados.move', $item) }}">
                    @csrf
                    <input type="hidden" name="direction" value="up">
                    <button class="btn btn--secondary btn--sm" type="submit" @disabled($loop->first)>Subir</button>
                  </form>

                  <form method="POST" action="{{ route('admin.comunicados.move', $item) }}">
                    @csrf
                    <input type="hidden" name="direction" value="down">
                    <button class="btn btn--secondary btn--sm" type="submit" @disabled($loop->last)>Bajar</button>
                  </form>

                  <form method="POST" action="{{ route('admin.comunicados.update', $item) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="toggle_active" value="1">
                    <button class="btn btn--secondary btn--sm" type="submit">
                      {{ $item->is_active ? 'Ocultar' : 'Mostrar' }}
                    </button>
                  </form>

                  <form method="POST" action="{{ route('admin.comunicados.destroy', $item) }}" data-confirm="¿Eliminar este comunicado permanentemente?">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn--danger btn--sm" type="submit">Eliminar</button>
                  </form>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section aria-labelledby="convocatorias-admin-heading">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-block-end: 1rem;">
        <h2 id="convocatorias-admin-heading" style="font-size: 1.2rem; font-weight: 800;">Convocatorias (solo imágenes)</h2>
        <span class="badge badge--sun tabular">
          {{ $convocatorias->where('is_active', true)->count() }} visibles / {{ $convocatorias->count() }} total
        </span>
      </div>

      <form method="POST" action="{{ route('admin.convocatorias.store') }}" enctype="multipart/form-data" class="panel" style="display: grid; gap: 1rem; margin-block-end: 1.25rem;">
        @csrf
        <div class="form-row">
          <div class="field">
            <label class="field__label" for="conv-images-input">Afiche de convocatoria (imagen) <span class="field__required">*</span></label>
            <input id="conv-images-input" class="field__control" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
          </div>
          <div class="field">
            <label class="field__label" for="conv-pdf-input">Bases de la convocatoria (PDF opcional)</label>
            <input id="conv-pdf-input" class="field__control" type="file" name="bases_pdf" accept="application/pdf">
          </div>
        </div>
        <div>
          <button class="btn btn--primary btn--sm" type="submit">Publicar convocatoria</button>
        </div>
      </form>

      @if ($convocatorias->isEmpty())
        <p class="flyers-empty">No hay convocatorias publicadas aún.</p>
      @else
        <div class="admin-grid">
          @foreach ($convocatorias as $conv)
            <article class="admin-card {{ $conv->is_active ? '' : 'is-hidden-item' }}">
              <div class="admin-card__media">
                <img src="{{ $conv->image_url }}" alt="{{ $conv->alt }}" loading="lazy">
                <span class="badge admin-card__badge {{ $conv->is_active ? 'badge--pine' : 'badge--sun' }}">
                  {{ $conv->is_active ? 'Visible' : 'Oculto' }}
                </span>
              </div>
              <div class="admin-card__body">
                <p style="font-size: 0.875rem; font-weight: 600;">{{ $conv->alt }}</p>
                <div class="admin-card__controls">
                  <form method="POST" action="{{ route('admin.convocatorias.toggle', $conv) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn--secondary btn--sm" type="submit">{{ $conv->is_active ? 'Ocultar' : 'Mostrar' }}</button>
                  </form>
                  <form method="POST" action="{{ route('admin.convocatorias.destroy', $conv) }}" data-confirm="¿Eliminar esta convocatoria?">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn--danger btn--sm" type="submit">Eliminar</button>
                  </form>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section aria-labelledby="reclamos-heading">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-block-end: 1rem;">
        <h2 id="reclamos-heading" style="font-size: 1.2rem; font-weight: 800;">Libro de Reclamaciones</h2>
        <span class="badge badge--pine tabular">{{ $complaints->count() }} registros</span>
      </div>

      @if ($complaints->isEmpty())
        <p class="flyers-empty">No hay reclamos ni quejas registradas.</p>
      @else
        <div class="requests-table-wrap">
          <table class="requests-table">
            <thead>
              <tr>
                <th>Código</th>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Consumidor</th>
                <th>Documento</th>
                <th>Bien</th>
                <th>Detalle</th>
                <th>Pruebas</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($complaints as $comp)
                <tr>
                  <td class="tabular"><strong>{{ $comp->ticket_code }}</strong></td>
                  <td class="tabular">{{ $comp->created_at?->format('d/m/Y H:i') }}</td>
                  <td>{{ $comp->claim_type }}</td>
                  <td>{{ $comp->full_name }}</td>
                  <td class="tabular">{{ $comp->document_type }} {{ $comp->document_number }}</td>
                  <td>{{ $comp->item_type }}: {{ $comp->item_description }}</td>
                  <td>{{ $comp->detail }}</td>
                  <td>
                    @if (!empty($comp->attachments))
                      @foreach ($comp->attachments as $att)
                        <div>
                          <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($att['path']) }}" target="_blank" rel="noopener">
                            {{ $att['name'] }}
                          </a>
                        </div>
                      @endforeach
                    @else
                      —
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <section aria-labelledby="solicitudes-heading">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-block-end: 1rem;">
        <h2 id="solicitudes-heading" style="font-size: 1.2rem; font-weight: 800;">Últimas solicitudes de analista</h2>
        <span class="badge badge--sun tabular">{{ $requests->count() }} recientes</span>
      </div>

      @if ($requests->isEmpty())
        <p class="flyers-empty">Aún no se han recibido solicitudes desde el formulario de la página.</p>
      @else
        <div class="requests-table-wrap">
          <table class="requests-table">
            <thead>
              <tr>
                <th>Fecha</th>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Teléfono</th>
                <th>Producto / Consulta</th>
                <th>Detalle</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($requests as $req)
                <tr>
                  <td class="tabular">{{ $req->created_at?->format('d/m/Y H:i') }}</td>
                  <td><strong>{{ $req->full_name }}</strong></td>
                  <td class="tabular">{{ $req->dni }}</td>
                  <td class="tabular"><a href="tel:{{ $req->phone }}">{{ $req->phone }}</a></td>
                  <td>{{ $req->product }}</td>
                  <td>{{ $req->notes ?: '—' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </main>

  <script>
    const uploadForm = document.getElementById('upload-form');
    const imagesInput = document.getElementById('images-input');
    const dropzone = document.getElementById('dropzone');

    imagesInput?.addEventListener('change', () => {
      if (imagesInput.files?.length) uploadForm.submit();
    });

    dropzone?.addEventListener('dragover', (e) => {
      e.preventDefault();
      dropzone.classList.add('is-dragover');
    });

    dropzone?.addEventListener('dragleave', () => {
      dropzone.classList.remove('is-dragover');
    });

    dropzone?.addEventListener('drop', (e) => {
      e.preventDefault();
      dropzone.classList.remove('is-dragover');
      if (e.dataTransfer?.files?.length && imagesInput) {
        imagesInput.files = e.dataTransfer.files;
        uploadForm.submit();
      }
    });

    document.addEventListener('submit', (e) => {
      const form = e.target.closest('form[data-confirm]');
      if (form && !window.confirm(form.dataset.confirm || '¿Confirmar acción?')) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
