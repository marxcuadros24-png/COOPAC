<x-layouts.app
  title="Aportes — COOPANCAS"
  description="Aportes sociales en la Cooperativa de Ahorro y Crédito Ancascocha. Tu participación como socio copropietario."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Aportes</span>
      </nav>
      <p class="eyebrow">Asociatividad</p>
      <h1 id="page-title" class="section-title">Aportes y Capital Social</h1>
      <p class="section-lead">
        Los aportes constituyen tu participación en el capital social de COOPANCAS y te brindan la condición de socio hábil para acceder a todos nuestros productos de ahorro y crédito.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container institutional-grid">
      <div style="display: grid; gap: var(--space-5);">
        <ul class="info-points">
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span><strong>Propiedad conjunta:</strong> Cada socio aporta al patrimonio cooperativo bajo igualdad de derechos y voto democrático.</span>
          </li>
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span><strong>Acceso completo:</strong> Mantener tu cuenta de aportes al día te habilita para solicitar créditos y abrir cuentas de ahorro personal o a plazo fijo.</span>
          </li>
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span><strong>Requisitos de ingreso:</strong> DNI vigente original y copia, recibo de servicio (agua o luz) y cuota inicial de ingreso y aporte en oficina.</span>
          </li>
        </ul>

        <div class="modal__note">
          Consulta el monto mínimo vigente de aporte mensual e inscripción en Jr. Comercio 512, Coracora o llamando al +51 66 616 270.
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
          <a class="btn btn--primary" href="{{ route('hazte-socio') }}">Quiero hacerme socio</a>
          <a class="btn btn--secondary" href="{{ route('creditos') }}">Simular crédito</a>
        </div>
      </div>

      <div class="product-card">
        <div class="product-card__media">
          <img src="{{ asset('assets/images/emprendedora-coracora.jpg') }}" alt="Socia emprendedora de COOPANCAS en Coracora" width="960" height="717">
        </div>
        <div class="product-card__body">
          <h2 class="product-card__title" style="font-size: 1.15rem;">¡Somos Ancascocha... Somos Diferentes!</h2>
          <p class="product-card__desc">
            Tu cooperativa en Coracora, regulada por la SBS bajo la Ley N.° 30822 (Registro N.° 000150-2019).
          </p>
        </div>
      </div>
    </div>
  </section>
</x-layouts.app>
