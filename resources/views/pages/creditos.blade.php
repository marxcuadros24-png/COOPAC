<x-layouts.app
  title="Créditos y Simulador — COOPANCAS"
  description="Créditos para estudios, emprendedores MYPE y consumo en COOPANCAS Coracora. Calcula tu cuota mensual referencial en línea."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Créditos</span>
      </nav>
      <p class="eyebrow">Financiamiento para socios</p>
      <h1 id="page-title" class="section-title">Créditos y Simulador de Cuotas</h1>
      <p class="section-lead">
        Calcula tu cuota mensual referencial en soles para créditos de estudios, emprendimiento o consumo y solicita la evaluación de un analista.
      </p>
    </div>
  </section>

  <section id="simuladores" class="section">
    <div class="container workbench">
      <div class="panel">
        <div id="panel-credito" class="sim-panel">
          <div class="sim-grid">
            <fieldset class="sim-mode-group">
              <legend>Destino del crédito</legend>
              <div class="radio-pills radio-pills--3">
                <div class="radio-pill">
                  <input type="radio" id="loan-estudios" name="loan-type" value="estudios" checked>
                  <label for="loan-estudios">
                    <span class="radio-pill__title">Estudios</span>
                    <span class="radio-pill__rate">TEA ref. 14.50%</span>
                  </label>
                </div>
                <div class="radio-pill">
                  <input type="radio" id="loan-emprendedor" name="loan-type" value="emprendedor">
                  <label for="loan-emprendedor">
                    <span class="radio-pill__title">Emprendedor</span>
                    <span class="radio-pill__rate">TEA ref. 19.50%</span>
                  </label>
                </div>
                <div class="radio-pill">
                  <input type="radio" id="loan-personal" name="loan-type" value="personal">
                  <label for="loan-personal">
                    <span class="radio-pill__title">Personal</span>
                    <span class="radio-pill__rate">TEA ref. 22.00%</span>
                  </label>
                </div>
              </div>
            </fieldset>

            <div class="range-field">
              <div class="range-field__top">
                <label class="range-field__label" for="loan-amount-input">Monto del crédito</label>
                <div class="range-field__input-wrap">
                  <span class="range-field__prefix" aria-hidden="true">S/</span>
                  <input id="loan-amount-input" class="range-field__num" type="text" inputmode="numeric" value="8000" aria-label="Monto del crédito en soles">
                </div>
              </div>
              <input id="loan-amount-range" type="range" min="1000" max="80000" step="500" value="8000" aria-label="Control deslizante de monto del crédito">
              <div class="range-field__scale">
                <span>S/ 1,000</span>
                <span>S/ 80,000</span>
              </div>
            </div>

            <div class="range-field">
              <div class="range-field__top">
                <label class="range-field__label" for="loan-months-input">Número de cuotas</label>
                <div class="range-field__input-wrap">
                  <input id="loan-months-input" class="range-field__num" type="text" inputmode="numeric" value="18" aria-label="Número de cuotas mensuales">
                  <span class="range-field__prefix" aria-hidden="true">cuotas</span>
                </div>
              </div>
              <input id="loan-months-range" type="range" min="6" max="48" step="3" value="18" aria-label="Control deslizante de número de cuotas">
              <div class="range-field__scale">
                <span>6 cuotas</span>
                <span>48 cuotas</span>
              </div>
            </div>

            <div class="sim-result" aria-live="polite">
              <div class="sim-result__primary">
                <span class="sim-result__label">Cuota mensual referencial</span>
                <strong id="loan-quota" class="sim-result__value">S/ 493.89</strong>
              </div>
              <dl class="sim-result__stats">
                <div class="sim-stat">
                  <dt>TEA referencial</dt>
                  <dd id="loan-rate">14.50%</dd>
                </div>
                <div class="sim-stat">
                  <dt>Interés total est.</dt>
                  <dd id="loan-interest">S/ 889.94</dd>
                </div>
                <div class="sim-stat">
                  <dt>Total a pagar</dt>
                  <dd id="loan-total">S/ 8,889.94</dd>
                </div>
              </dl>
            </div>

            <button id="loan-apply-btn" class="btn btn--primary btn--full" type="button">
              <span>Solicitar analista con esta simulación</span>
            </button>

            <p class="sim-disclaimer">
              * Cuota calculada bajo sistema francés a modo referencial. No incluye seguro de desgravamen ni ITF; sujeta a evaluación crediticia y condición de socio.
            </p>
          </div>
        </div>
      </div>

      @include('partials.analyst-form', ['defaultProduct' => 'Crédito para Estudios'])
    </div>
  </section>
</x-layouts.app>
