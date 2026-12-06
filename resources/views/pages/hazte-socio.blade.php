<x-layouts.app
  title="Hazte Socio — COOPANCAS"
  description="Afíliate como socio de la Cooperativa de Ahorro y Crédito Ancascocha en Coracora y solicita la atención de un analista."
>
  <section class="page-hero" aria-labelledby="page-title">
    <div class="container page-hero__inner">
      <nav class="breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}">Inicio</a>
        <span aria-hidden="true">/</span>
        <span>Hazte Socio</span>
      </nav>
      <p class="eyebrow">Afiliación</p>
      <h1 id="page-title" class="section-title">Hazte Socio de COOPANCAS</h1>
      <p class="section-lead">
        Únete a nuestra cooperativa en Coracora y accede a cuentas de ahorro, depósitos a plazo fijo y créditos diseñados para tu familia o negocio.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container workbench">
      <div style="display: grid; gap: var(--space-5);">
        <h2 style="font-size: 1.35rem; font-weight: 800;">Requisitos para afiliarte</h2>
        <ul class="info-points">
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span>Documento Nacional de Identidad (DNI) vigente.</span>
          </li>
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span>Copia de recibo de agua o luz del domicilio actual.</span>
          </li>
          <li>
            <span class="modal__list-dot" aria-hidden="true"></span>
            <span>Aporte inicial y derecho de inscripción según tarifario vigente.</span>
          </li>
        </ul>

        <div class="modal__note">
          Atendemos de manera presencial en <strong>Jr. Comercio 512, Coracora</strong> (L-V 08:30 – 18:30 · Sáb 09:00 – 13:00). También puedes dejar tus datos en el formulario y un analista te contactará.
        </div>
      </div>

      @include('partials.analyst-form', ['defaultProduct' => 'Hazte Socio / Aportes'])
    </div>
  </section>
</x-layouts.app>
