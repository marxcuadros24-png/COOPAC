<x-layouts.app
  title="Libro de Reclamaciones Virtual — COOPANCAS"
  description="Libro de Reclamaciones Virtual de la Cooperativa de Ahorro y Crédito Ancascocha conforme a la Ley N.° 29571 (Código de Protección y Defensa del Consumidor)."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Libro de Reclamaciones</span>
      </nav>
      <p class="eyebrow">Ley N.° 29571 · D.S. N.° 011-2011-PCM</p>
      <h1 id="page-title" class="section-title">Libro de Reclamaciones Virtual</h1>
      <p class="section-lead">
        Conforme al Código de Protección y Defensa del Consumidor, ponemos a tu disposición nuestra hoja de reclamación virtual para registrar reclamos o quejas y adjuntar pruebas.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-inline-size: 56rem; display: grid; gap: var(--space-6);">
      <div class="panel" style="display: grid; gap: 0.35rem; background-color: var(--bg-elevated);">
        <p style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--accent-primary);">
          Datos del proveedor
        </p>
        <p><strong>Razón Social:</strong> Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS)</p>
        <p class="tabular"><strong>RUC:</strong> 20602061672 · <strong>Fecha:</strong> {{ now()->format('d/m/Y') }}</p>
        <p><strong>Dirección:</strong> Jr. Comercio 512, Coracora, Parinacochas, Ayacucho</p>
      </div>

      @if (session('complaint_ticket'))
        @php($ticket = session('complaint_ticket'))
        <div class="form-status form-status--success" role="status" style="display: grid; gap: 0.75rem;">
          <p style="font-size: 1.05rem; font-weight: 800;">
            Hoja de Reclamación registrada: <span class="tabular">{{ $ticket['code'] }}</span>
          </p>
          <p>
            Estimado(a) <strong>{{ $ticket['name'] }}</strong>, tu <strong>{{ $ticket['type'] }}</strong> fue registrado el {{ $ticket['date'] }}
            @if (!empty($ticket['attachments_count']))
              con <strong>{{ $ticket['attachments_count'] }} archivo(s) de prueba adjunto(s)</strong>
            @endif
            . COOPANCAS emitirá respuesta en un plazo máximo de <strong>15 días hábiles improrrogables</strong> conforme a la Ley N.° 31435.
          </p>
          <div>
            <button id="print-ticket-btn" class="btn btn--secondary" type="button">Imprimir constancia</button>
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="modal__note" role="alert" style="background-color: var(--status-danger-bg); border-color: #f4bebe; color: var(--status-danger);">
          <strong>Revisa los siguientes campos:</strong> {{ $errors->first() }}
        </div>
      @endif

      <form class="panel" method="POST" action="{{ route('libro-reclamaciones.store') }}" enctype="multipart/form-data" style="display: grid; gap: var(--space-6);">
        @csrf

        <fieldset style="border: 0; padding: 0; margin: 0; display: grid; gap: var(--space-4);">
          <legend style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 800; margin-block-end: 0.5rem;">
            1. Identificación del consumidor reclamante
          </legend>

          <div class="field">
            <label class="field__label" for="lr-name">Nombres y apellidos o razón social <span class="field__required">*</span></label>
            <input id="lr-name" class="field__control" type="text" name="full_name" value="{{ old('full_name') }}" required minlength="4" maxlength="120" autocomplete="name">
          </div>

          <div class="form-row">
            <div class="field">
              <label class="field__label" for="lr-doc-type">Tipo de documento <span class="field__required">*</span></label>
              <select id="lr-doc-type" class="field__control" name="document_type" required>
                @foreach (['DNI', 'CE', 'RUC', 'Pasaporte'] as $docType)
                  <option value="{{ $docType }}" @selected(old('document_type', 'DNI') === $docType)>{{ $docType }}</option>
                @endforeach
              </select>
            </div>

            <div class="field">
              <label class="field__label" for="lr-doc-num">Número de documento <span class="field__required">*</span></label>
              <input id="lr-doc-num" class="field__control tabular" type="text" name="document_number" value="{{ old('document_number') }}" required minlength="8" maxlength="20">
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label class="field__label" for="lr-address">Domicilio <span class="field__required">*</span></label>
              <input id="lr-address" class="field__control" type="text" name="address" value="{{ old('address') }}" required minlength="5" maxlength="200" autocomplete="street-address">
            </div>

            <div class="field">
              <label class="field__label" for="lr-district">Distrito / Provincia / Departamento</label>
              <input id="lr-district" class="field__control" type="text" name="district" value="{{ old('district') }}" maxlength="120" placeholder="Ej. Coracora, Parinacochas, Ayacucho">
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label class="field__label" for="lr-phone">Teléfono / Celular <span class="field__required">*</span></label>
              <input id="lr-phone" class="field__control tabular" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
            </div>

            <div class="field">
              <label class="field__label" for="lr-email">Correo electrónico <span class="field__required">*</span></label>
              <input id="lr-email" class="field__control" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>
          </div>

          <div class="check-field">
            <input id="lr-minor" type="checkbox" name="is_minor" value="1" @checked(old('is_minor'))>
            <label for="lr-minor">Soy menor de edad (indicar datos del padre, madre o tutor)</label>
          </div>

          <div id="lr-guardian-wrap" class="field" @if(!old('is_minor')) hidden @endif>
            <label class="field__label" for="lr-guardian">Nombre de padre, madre o tutor <span class="field__required">*</span></label>
            <input id="lr-guardian" class="field__control" type="text" name="guardian_name" value="{{ old('guardian_name') }}" maxlength="120" @if(old('is_minor')) required @endif>
          </div>
        </fieldset>

        <fieldset style="border: 0; padding: 0; margin: 0; display: grid; gap: var(--space-4); padding-block-start: var(--space-4); border-block-start: 1px solid var(--border-subtle);">
          <legend style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 800; margin-block-end: 0.5rem;">
            2. Identificación del bien contratado
          </legend>

          <div class="form-row">
            <div class="field">
              <label class="field__label" for="lr-branch">Sede o canal de atención <span class="field__required">*</span></label>
              <select id="lr-branch" class="field__control" name="branch" required>
                @foreach (['Oficina Principal Coracora (Jr. Comercio 512)', 'Atención telefónica / WhatsApp', 'Sitio web coopancascocha.com'] as $br)
                  <option value="{{ $br }}" @selected(old('branch') === $br)>{{ $br }}</option>
                @endforeach
              </select>
            </div>

            <div class="field">
              <label class="field__label" for="lr-incident-date">Fecha del incidente (opcional)</label>
              <input id="lr-incident-date" class="field__control tabular" type="date" name="incident_date" value="{{ old('incident_date') }}" max="{{ now()->toDateString() }}">
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label class="field__label" for="lr-item-type">Tipo <span class="field__required">*</span></label>
              <select id="lr-item-type" class="field__control" name="item_type" required>
                <option value="Servicio" @selected(old('item_type', 'Servicio') === 'Servicio')>Servicio</option>
                <option value="Producto" @selected(old('item_type') === 'Producto')>Producto</option>
              </select>
            </div>

            <div class="field">
              <label class="field__label" for="lr-amount">Monto reclamado en S/ (opcional)</label>
              <input id="lr-amount" class="field__control tabular" type="number" step="0.01" min="0" name="claimed_amount" value="{{ old('claimed_amount') }}">
            </div>
          </div>

          <div class="field">
            <label class="field__label" for="lr-item-desc">Descripción del producto o servicio <span class="field__required">*</span></label>
            <input id="lr-item-desc" class="field__control" type="text" name="item_description" value="{{ old('item_description') }}" required maxlength="200" placeholder="Ej. Cuenta de Ahorro Personal, Crédito para Estudios, Atención en ventanilla">
          </div>
        </fieldset>

        <fieldset style="border: 0; padding: 0; margin: 0; display: grid; gap: var(--space-4); padding-block-start: var(--space-4); border-block-start: 1px solid var(--border-subtle);">
          <legend style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 800; margin-block-end: 0.5rem;">
            3. Detalle de la reclamación, pedido y pruebas
          </legend>

          <div class="radio-pills">
            <div class="radio-pill">
              <input id="lr-reclamo" type="radio" name="claim_type" value="Reclamo" @checked(old('claim_type', 'Reclamo') === 'Reclamo')>
              <label for="lr-reclamo">
                <span class="radio-pill__title">Reclamo</span>
                <span class="radio-pill__rate">Disconformidad relacionada a los productos o servicios.</span>
              </label>
            </div>
            <div class="radio-pill">
              <input id="lr-queja" type="radio" name="claim_type" value="Queja" @checked(old('claim_type') === 'Queja')>
              <label for="lr-queja">
                <span class="radio-pill__title">Queja</span>
                <span class="radio-pill__rate">Malestar o descontento respecto a la atención al público.</span>
              </label>
            </div>
          </div>

          <div class="field">
            <label class="field__label" for="lr-detail">Detalle del reclamo o queja <span class="field__required">*</span></label>
            <textarea id="lr-detail" class="field__control" name="detail" rows="4" required minlength="10" maxlength="2000">{{ old('detail') }}</textarea>
          </div>

          <div class="field">
            <label class="field__label" for="lr-request">Pedido concreto del consumidor <span class="field__required">*</span></label>
            <textarea id="lr-request" class="field__control" name="request_detail" rows="3" required minlength="5" maxlength="1000">{{ old('request_detail') }}</textarea>
          </div>

          <div class="field">
            <label class="field__label" for="lr-attachments">Adjuntar pruebas: fotos, videos o PDF (opcional)</label>
            <span id="hint-attachments" class="field__hint">Hasta 3 archivos (JPG, PNG, WebP, MP4, MOV, WebM o PDF, máx. 15 MB c/u).</span>
            <input
              id="lr-attachments"
              class="field__control"
              type="file"
              name="attachments[]"
              accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,application/pdf"
              multiple
              aria-describedby="hint-attachments"
            >
          </div>

          <div class="check-field">
            <input id="lr-consent" type="checkbox" name="consent" value="1" required>
            <label for="lr-consent">
              Declaro que los datos consignados son verídicos y autorizo recibir la respuesta al correo electrónico indicado.
            </label>
          </div>
        </fieldset>

        <button class="btn btn--primary btn--full" type="submit">Registrar Hoja de Reclamación</button>

        <p style="font-size: 0.8125rem; color: var(--text-secondary);">
          La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI. El proveedor deberá dar respuesta en un plazo no mayor a quince (15) días hábiles improrrogables (Ley N.° 31435).
        </p>
      </form>
    </div>
  </section>

  <script>
    const minorCheckbox = document.getElementById('lr-minor');
    const guardianWrap = document.getElementById('lr-guardian-wrap');
    const guardianInput = document.getElementById('lr-guardian');
    const printBtn = document.getElementById('print-ticket-btn');

    minorCheckbox?.addEventListener('change', () => {
      const checked = minorCheckbox.checked;
      if (guardianWrap) guardianWrap.hidden = !checked;
      if (guardianInput) guardianInput.required = checked;
    });

    printBtn?.addEventListener('click', () => window.print());
  </script>
</x-layouts.app>
