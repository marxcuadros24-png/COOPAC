@php
  $selectedProduct = $defaultProduct ?? old('product', '');
  $products = [
      'Hazte Socio / Aportes',
      'Ahorros Personales',
      'Ahorro a Plazo Fijo',
      'Crédito para Estudios',
      'Crédito Emprendedor / MYPE',
      'Crédito Personal',
      'Consulta Institucional',
      'Consulta General',
  ];
@endphp

<div id="solicitar" class="panel panel--analyst">
  <div class="section-header" style="margin-block-end: 1.5rem;">
    <p class="eyebrow">Atención personalizada</p>
    <h2 id="analyst-heading" class="section-title" style="font-size: clamp(1.375rem, 2.2vw, 1.75rem);">Solicitar analista</h2>
    <p class="section-lead" style="font-size: 0.9375rem;">
      Déjanos tus datos y un asesor de nuestra oficina en Coracora se pondrá en contacto contigo.
    </p>
  </div>

  <div id="analyst-context" class="analyst-context" hidden>
    <span id="analyst-context-text"></span>
    <button id="analyst-context-clear" class="analyst-context__clear" type="button">Quitar</button>
  </div>

  <form id="analyst-form" class="analyst-form" aria-labelledby="analyst-heading" action="{{ route('analyst.store') }}" method="POST">
    @csrf
    <div class="field">
      <label class="field__label" for="analyst-name">
        Nombres y apellidos <span class="field__required" aria-hidden="true">*</span>
      </label>
      <input
        id="analyst-name"
        class="field__control"
        name="full_name"
        type="text"
        value="{{ old('full_name') }}"
        required
        minlength="4"
        maxlength="100"
        autocomplete="name"
        enterkeyhint="next"
        data-error="err-name"
      >
      <div id="err-name" class="field__error">
        <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
        <span>Error: ingresa tu nombre completo (mínimo 4 caracteres).</span>
      </div>
    </div>

    <div class="form-row">
      <div class="field">
        <label class="field__label" for="analyst-dni">
          DNI <span class="field__required" aria-hidden="true">*</span>
        </label>
        <span id="hint-dni" class="field__hint">8 dígitos sin espacios</span>
        <input
          id="analyst-dni"
          class="field__control tabular"
          name="dni"
          type="text"
          value="{{ old('dni') }}"
          inputmode="numeric"
          pattern="\d{8}"
          maxlength="8"
          required
          autocorrect="off"
          autocapitalize="none"
          spellcheck="false"
          enterkeyhint="next"
          aria-describedby="hint-dni"
          data-error="err-dni"
        >
        <div id="err-dni" class="field__error">
          <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
          <span>Error: escribe los 8 dígitos de tu DNI.</span>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="analyst-phone">
          Celular o teléfono <span class="field__required" aria-hidden="true">*</span>
        </label>
        <span id="hint-phone" class="field__hint">Ej. 987654321</span>
        <input
          id="analyst-phone"
          class="field__control tabular"
          name="phone"
          type="tel"
          value="{{ old('phone') }}"
          inputmode="tel"
          pattern="[\d\s\+\-]{7,15}"
          required
          autocomplete="tel"
          enterkeyhint="next"
          aria-describedby="hint-phone"
          data-error="err-phone"
        >
        <div id="err-phone" class="field__error">
          <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
          <span>Error: ingresa un número telefónico válido.</span>
        </div>
      </div>
    </div>

    <div class="field">
      <label class="field__label" for="analyst-product">
        Producto o consulta <span class="field__required" aria-hidden="true">*</span>
      </label>
      <select id="analyst-product" class="field__control" name="product" required data-error="err-product">
        <option value="">Selecciona una opción</option>
        @foreach ($products as $prod)
          <option value="{{ $prod }}" @selected($selectedProduct === $prod)>{{ $prod }}</option>
        @endforeach
      </select>
      <div id="err-product" class="field__error">
        <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
        <span>Error: elige el producto sobre el que deseas información.</span>
      </div>
    </div>

    <div class="field">
      <label class="field__label" for="analyst-notes">Detalle o consulta (opcional)</label>
      <textarea
        id="analyst-notes"
        class="field__control"
        name="notes"
        rows="3"
        maxlength="400"
        placeholder="Cuéntanos el horario en el que prefieres recibir la llamada o tu meta."
      >{{ old('notes') }}</textarea>
    </div>

    <div class="field">
      <div class="check-field">
        <input id="analyst-consent" name="consent" type="checkbox" value="1" required data-error="err-consent">
        <label for="analyst-consent">
          Autorizo que un analista de COOPANCAS se comunique conmigo para brindarme orientación sobre los productos consultados.
        </label>
      </div>
      <div id="err-consent" class="field__error">
        <svg class="icon icon--sm" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
        <span>Error: confirma tu autorización para poder contactarte.</span>
      </div>
    </div>

    <button id="analyst-submit" class="btn btn--primary btn--full" type="submit">
      <span>Enviar solicitud de analista</span>
    </button>

    @if (session('analyst_success'))
      <div id="analyst-status" class="form-status form-status--success" role="status" tabindex="-1">{{ session('analyst_success') }}</div>
    @else
      <div id="analyst-status" class="form-status form-status--success" role="status" tabindex="-1" hidden></div>
    @endif
  </form>
</div>
