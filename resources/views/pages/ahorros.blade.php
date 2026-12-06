<x-layouts.app
  title="Ahorros y Simulador — COOPANCAS"
  description="Ahorros personales y Depósito a Plazo Fijo en COOPANCAS Coracora. Simula tu rentabilidad referencial en soles."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Ahorros</span>
      </nav>
      <p class="eyebrow">Rentabilidad y seguridad</p>
      <h1 id="page-title" class="section-title">Ahorros y Simulador de Rendimiento</h1>
      <p class="section-lead">
        Elige entre ahorro personal de libre disponibilidad o depósito a plazo fijo y proyecta tus ganancias referenciales en soles.
      </p>
    </div>
  </section>

  <section id="simuladores" class="section">
    <div class="container workbench">
      <div class="panel">
        <div id="panel-ahorro" class="sim-panel">
          <div class="sim-grid">
            <fieldset class="sim-mode-group">
              <legend>Modalidad de ahorro</legend>
              <div class="radio-pills">
                <div class="radio-pill">
                  <input type="radio" id="sav-plazo" name="sav-type" value="plazo" checked>
                  <label for="sav-plazo">
                    <span class="radio-pill__title">Plazo Fijo</span>
                    <span class="radio-pill__rate">TREA ref. 5.0% – 8.5%</span>
                  </label>
                </div>
                <div class="radio-pill">
                  <input type="radio" id="sav-personal" name="sav-type" value="personal">
                  <label for="sav-personal">
                    <span class="radio-pill__title">Ahorro Personal</span>
                    <span class="radio-pill__rate">TREA ref. 2.50%</span>
                  </label>
                </div>
              </div>
            </fieldset>

            <div class="range-field">
              <div class="range-field__top">
                <label class="range-field__label" for="sav-amount-input">Monto a depositar</label>
                <div class="range-field__input-wrap">
                  <span class="range-field__prefix" aria-hidden="true">S/</span>
                  <input id="sav-amount-input" class="range-field__num" type="text" inputmode="numeric" value="5000" aria-label="Monto a depositar en soles">
                </div>
              </div>
              <input id="sav-amount-range" type="range" min="500" max="100000" step="500" value="5000" aria-label="Control deslizante de monto a depositar">
              <div class="range-field__scale">
                <span>S/ 500</span>
                <span>S/ 100,000</span>
              </div>
            </div>

            <div class="range-field">
              <div class="range-field__top">
                <label class="range-field__label" for="sav-months-input">Plazo en meses</label>
                <div class="range-field__input-wrap">
                  <input id="sav-months-input" class="range-field__num" type="text" inputmode="numeric" value="12" aria-label="Plazo del ahorro en meses">
                  <span class="range-field__prefix" aria-hidden="true">meses</span>
                </div>
              </div>
              <input id="sav-months-range" type="range" min="3" max="36" step="3" value="12" aria-label="Control deslizante de plazo en meses">
              <div class="range-field__scale">
                <span>3 meses</span>
                <span>36 meses</span>
              </div>
            </div>

            <div class="sim-result" aria-live="polite">
              <div class="sim-result__primary">
                <span class="sim-result__label">Monto total estimado al vencimiento</span>
                <strong id="sav-total" class="sim-result__value">S/ 5,375.00</strong>
              </div>
              <dl class="sim-result__stats">
                <div class="sim-stat">
                  <dt>Capital inicial</dt>
                  <dd id="sav-principal">S/ 5,000.00</dd>
                </div>
                <div class="sim-stat">
                  <dt>Interés estimado</dt>
                  <dd id="sav-interest">+ S/ 375.00</dd>
                </div>
                <div class="sim-stat">
                  <dt>TREA referencial</dt>
                  <dd id="sav-rate">7.50%</dd>
                </div>
              </dl>
            </div>

            <button id="sav-apply-btn" class="btn btn--primary btn--full" type="button">
              <span>Solicitar analista con esta simulación</span>
            </button>

            <p class="sim-disclaimer">
              * Cálculo referencial. Las tasas finales (TREA) se rigen por el tarifario vigente de COOPANCAS y requieren condición de socio activo.
            </p>
          </div>
        </div>
      </div>

      @include('partials.analyst-form', ['defaultProduct' => 'Ahorro a Plazo Fijo'])
    </div>
  </section>
</x-layouts.app>
