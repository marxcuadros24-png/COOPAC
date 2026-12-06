const CURRENCY_FMT = new Intl.NumberFormat('es-PE', {
  style: 'currency',
  currency: 'PEN',
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
});

const INT_FMT = new Intl.NumberFormat('es-PE', {
  maximumFractionDigits: 0,
});

const INSTITUTIONAL_DOCS = {
  historia: {
    eyebrow: 'Conócenos',
    title: 'Nuestra Historia',
    lead: 'Desde abril de 2017 acompañamos el crecimiento económico y familiar de Coracora y la provincia de Parinacochas, Ayacucho.',
    points: [
      'Constituida formalmente en abril de 2017 por iniciativa de socios comprometidos con la inclusión financiera en el sur de Ayacucho.',
      'Inscrita en el Registro Nacional de Cooperativas de Ahorro y Crédito de la SBS (N.° 000150-2019-REG.COOPAC-SBS, Nivel Operativo 2A) bajo la Ley N.° 30822.',
      'Con sede principal en Jr. Comercio 512, Coracora, impulsamos el ahorro responsable y el crédito cercano para emprendedores, familias y estudiantes.',
    ],
    note: 'Para acceder a los productos de ahorro y crédito es necesario contar con la condición de socio activo mediante la cuenta de aportes.',
    ctaLabel: 'Quiero hacerme socio',
    ctaTarget: 'Hazte Socio / Aportes',
  },
  quienes: {
    eyebrow: 'Conócenos',
    title: '¿Quiénes somos?',
    lead: 'Somos una Cooperativa de Ahorro y Crédito autónoma, de propiedad conjunta y gestionada democráticamente por nuestros socios.',
    points: [
      'Propósito: brindar soluciones de ahorro, crédito y educación financiera accesibles, transparentes y adaptadas a la realidad de Coracora y Ayacucho.',
      'Valores cooperativos: ayuda mutua, responsabilidad, democracia, igualdad, equidad y solidaridad.',
      'Compromiso local: cada aporte y depósito fortalece proyectos productivos, educativos y comerciales dentro de nuestra propia comunidad.',
    ],
    note: 'RUC 20602061672 · Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS).',
    ctaLabel: 'Solicitar atención de un analista',
    ctaTarget: 'Consulta General',
  },
  estatuto: {
    eyebrow: 'Marco Institucional',
    title: 'Estatuto Social',
    lead: 'Nuestro estatuto regula la vida institucional de COOPANCAS, garantizando transparencia, gobernanza democrática y protección de los derechos de cada socio.',
    points: [
      'Define los requisitos de ingreso, derechos y deberes de los socios hábiles, así como el régimen de aportaciones sociales.',
      'Establece la estructura y atribuciones de los Órganos de Gobierno: Asamblea de Delegados, Consejos y Comités.',
      'Alineado a la Ley General de Cooperativas y a las disposiciones de regulación y supervisión COOPAC (Ley N.° 30822).',
    ],
    note: 'Los socios pueden solicitar copia impresa o consulta del Estatuto Social vigente directamente en nuestra oficina de Jr. Comercio 512, Coracora.',
    ctaLabel: 'Consultar en oficina',
    ctaTarget: 'Consulta Institucional',
  },
  asamblea: {
    eyebrow: 'Órganos de Gobierno',
    title: 'Asamblea de Delegados',
    lead: 'Es la autoridad suprema de la Cooperativa de Ahorro y Crédito Ancascocha y representa la voluntad democrática de todos los socios.',
    points: [
      'Aprueba la memoria anual, los estados financieros, el plan operativo y la distribución de remanentes.',
      'Elige y renueva periódicamente a los integrantes de los Consejos y Comités institucionales.',
      'Modifica el Estatuto Social y adopta las decisiones estratégicas de mayor alcance para la cooperativa.',
    ],
    note: 'Cada socio hábil participa democráticamente bajo el principio cooperativo de un socio, un voto.',
  },
  administracion: {
    eyebrow: 'Órganos de Gobierno',
    title: 'Consejo de Administración',
    lead: 'Órgano directivo responsable de conducir las políticas institucionales, el plan estratégico y la marcha administrativa de la cooperativa.',
    points: [
      'Ejecuta y hace cumplir los acuerdos de la Asamblea de Delegados y las normas del Estatuto.',
      'Aprueba políticas de créditos, ahorros, tasas, gestión de riesgos y presupuesto anual.',
      'Designa a la Gerencia General y supervisa el cumplimiento de las metas institucionales.',
    ],
    note: 'Ejerce la representación directiva con enfoque en solvencia, prudencia financiera y servicio al socio.',
  },
  vigilancia: {
    eyebrow: 'Órganos de Gobierno',
    title: 'Consejo de Vigilancia',
    lead: 'Órgano fiscalizador encargado de velar por el estricto cumplimiento de la ley, el estatuto, los reglamentos internos y los acuerdos de la Asamblea.',
    points: [
      'Supervisa la gestión económica, contable y administrativa con independencia funcional.',
      'Verifica la veracidad de los estados financieros y el correcto resguardo del patrimonio social.',
      'Atiende observaciones y presenta informes anuales de control ante la Asamblea de Delegados.',
    ],
    note: 'Garantiza transparencia y confianza en cada operación realizada por la cooperativa.',
  },
  educacion: {
    eyebrow: 'Órganos de Gobierno',
    title: 'Comité de Educación',
    lead: 'Promueve la formación cooperativa, la cultura del ahorro y la educación financiera para socios, delegados y familias de la comunidad.',
    points: [
      'Organiza charlas, talleres y jornadas de educación financiera para emprendedores y jóvenes.',
      'Difunde los principios y valores del cooperativismo entre socios nuevos y activos.',
      'Impulsa la participación informada de los asociados en la vida democrática de COOPANCAS.',
    ],
    note: 'La educación cooperativa es un pilar esencial para el desarrollo sostenible de nuestros socios.',
  },
  electoral: {
    eyebrow: 'Órganos de Gobierno',
    title: 'Comité Electoral',
    lead: 'Órgano autónomo encargado de organizar, conducir y garantizar la transparencia de los procesos electorales internos.',
    points: [
      'Elabora el padrón electoral de socios hábiles y aprueba el cronograma de elecciones.',
      'Conduce los comicios para la elección de delegados y miembros de los consejos y comités.',
      'Proclama a los representantes electos y resuelve impugnaciones conforme al reglamento electoral.',
    ],
    note: 'Asegura procesos democráticos limpios, verificables e imparciales.',
  },
  gerencia: {
    eyebrow: 'Dirección Ejecutiva',
    title: 'Gerencia',
    lead: 'Responsable de la conducción operativa diaria, la atención a los socios y la ejecución de los acuerdos del Consejo de Administración.',
    points: [
      'Lidera los equipos de negocios, créditos, operaciones, ahorros y atención al socio en Coracora.',
      'Vela por la calidad del servicio, la agilidad en la evaluación crediticia y el cumplimiento normativo SBS.',
      'Coordina reportes financieros periódicos y el desarrollo continuo de productos para los asociados.',
    ],
    note: 'Atención presencial en Jr. Comercio 512, Coracora · Teléfono fijo: +51 66 616 270.',
    ctaLabel: 'Solicitar reunión o asesoría',
    ctaTarget: 'Consulta General',
  },
  aportes: {
    eyebrow: 'Productos y Servicios',
    title: 'Aportes y Afiliación de Socios',
    lead: 'Los aportes constituyen tu participación en el capital social de COOPANCAS y te brindan acceso a todos los productos de ahorro y crédito.',
    points: [
      'Requisitos persona natural: DNI vigente original y copia, recibo de servicio (agua o luz) y cuota inicial de ingreso y aporte.',
      'Derechos del socio: acceso a tasas preferenciales en ahorros y créditos, voz y voto democrático y participación en programas educativos.',
      'Tu cuenta de aportes respalda tu historial como asociado y crece junto a tu permanencia en la cooperativa.',
    ],
    note: 'Consulta el monto mínimo vigente de aporte mensual e inscripción en nuestra oficina de Coracora.',
    ctaLabel: 'Iniciar solicitud para hacerme socio',
    ctaTarget: 'Hazte Socio / Aportes',
  },
  ahorros: {
    eyebrow: 'Productos y Servicios',
    title: 'Ahorros Personales y Plazo Fijo',
    lead: 'Haz crecer tu dinero de manera segura con alternativas diseñadas para tu liquidez diaria o tus metas de mediano y largo plazo.',
    points: [
      'Ahorro Personal / A la Vista: libre disponibilidad de tus fondos, sin comisiones ocultas y control claro de tus movimientos.',
      'Depósito a Plazo Fijo: mayor rentabilidad (TREA competitiva) eligiendo plazos desde 3 hasta 36 meses en soles.',
      'Requisitos: ser socio activo de COOPANCAS con DNI vigente y monto mínimo de apertura según tarifario.',
    ],
    note: 'Puedes proyectar tu ganancia referencial ahora mismo en nuestro Simulador de Ahorro.',
    ctaLabel: 'Simular mi ahorro',
    action: 'sim-ahorro',
  },
  creditos: {
    eyebrow: 'Productos y Servicios',
    title: 'Créditos para Estudios, Emprendedores y Consumo',
    lead: 'Financiamiento ágil y cuotas claras pensadas para impulsar tu formación profesional, tu negocio o los proyectos de tu familia.',
    points: [
      'Créditos para Estudios: financia matrículas, pensiones universitarias o técnicas, materiales y titulaciones con plazos flexibles.',
      'Créditos Emprendedor / MYPE: capital de trabajo y activo fijo para comercio, distribución de alimentos, agro y servicios locales.',
      'Requisitos referenciales: ser socio hábil, DNI vigente, sustento de ingresos o actividad económica y evaluación crediticia.',
    ],
    note: 'Un analista de COOPANCAS te orienta paso a paso sin trámites engorrosos.',
    ctaLabel: 'Simular mi crédito',
    action: 'sim-credito',
  },
};

function setupPopoverPolyfill() {
  if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js').catch(() => {});
  }
}

function setupNavbar() {
  const header = document.querySelector('.site-header');
  const inner = header?.querySelector('.header-inner');
  const menu = document.getElementById('site-menu');
  const dropdownLi = header?.querySelector('.nav-dropdown');
  const trigger = dropdownLi?.querySelector('.dropdown-trigger');
  const submenu = document.getElementById('conocenos-menu');
  if (!header || !inner || !menu || !dropdownLi || !trigger || !submenu) return;

  let isWide = false;
  let lastCollapsedWidth = 0;
  let hoverPreview = false;

  const positionSubmenuFallback = () => {
    if (!isWide || CSS.supports('position-area', 'block-end')) return;
    const tRect = trigger.getBoundingClientRect();
    const sRect = submenu.getBoundingClientRect();
    let top = tRect.bottom + 8;
    if (top + sRect.height > window.innerHeight - 12) {
      top = Math.max(12, tRect.top - sRect.height - 8);
    }
    const left = Math.min(Math.max(12, tRect.left), Math.max(12, window.innerWidth - sRect.width - 12));
    submenu.style.top = `${top}px`;
    submenu.style.left = `${left}px`;
  };

  const applyLayout = (wide) => {
    isWide = wide;
    header.classList.toggle('is-wide', wide);

    if (wide) {
      menu.removeAttribute('popover');
      submenu.setAttribute('popover', 'auto');
      submenu.hidden = false;
      trigger.setAttribute('popovertarget', 'conocenos-menu');
    } else {
      menu.setAttribute('popover', 'auto');
      submenu.removeAttribute('popover');
      submenu.hidden = true;
      submenu.style.top = '';
      submenu.style.left = '';
      trigger.removeAttribute('popovertarget');
    }
    trigger.setAttribute('aria-expanded', 'false');
    hoverPreview = false;
  };

  const measure = () => {
    const currentWidth = header.clientWidth;
    if (!isWide && currentWidth <= lastCollapsedWidth && lastCollapsedWidth > 0) {
      return;
    }

    const wasMenuOpen = !isWide && menu.matches(':popover-open');
    header.classList.add('is-measuring');
    header.classList.add('is-wide');
    menu.removeAttribute('popover');

    const fits = inner.scrollWidth <= inner.clientWidth + 1;
    applyLayout(fits);

    if (!fits) {
      lastCollapsedWidth = currentWidth;
      if (wasMenuOpen && typeof menu.showPopover === 'function') {
        try {
          menu.showPopover();
        } catch {
          // Ignore if polyfill has not upgraded yet
        }
      }
    } else {
      lastCollapsedWidth = 0;
    }

    requestAnimationFrame(() => {
      header.classList.remove('is-measuring');
    });
  };

  const ro = new ResizeObserver(() => measure());
  ro.observe(header);
  ro.observe(menu);
  if (document.fonts?.ready) {
    document.fonts.ready.then(() => {
      lastCollapsedWidth = 0;
      measure();
    });
  }
  measure();

  trigger.addEventListener('click', (event) => {
    if (!isWide) {
      const nextOpen = submenu.hidden;
      submenu.hidden = !nextOpen;
      trigger.setAttribute('aria-expanded', String(nextOpen));
      return;
    }
    if (hoverPreview && submenu.matches(':popover-open')) {
      hoverPreview = false;
      event.preventDefault();
    }
  });

  submenu.addEventListener('toggle', (event) => {
    if (!isWide) return;
    const opened = event.newState === 'open';
    trigger.setAttribute('aria-expanded', String(opened));
    if (opened) {
      positionSubmenuFallback();
    } else {
      hoverPreview = false;
    }
  });

  dropdownLi.addEventListener('pointerenter', (event) => {
    if (!isWide || event.pointerType === 'touch') return;
    if (!window.matchMedia('(hover: hover)').matches) return;
    if (!submenu.matches(':popover-open') && typeof submenu.showPopover === 'function') {
      try {
        hoverPreview = true;
        submenu.showPopover({ source: trigger });
      } catch {
        hoverPreview = false;
      }
    }
  });

  dropdownLi.addEventListener('pointerleave', () => {
    if (!isWide || !hoverPreview) return;
    if (submenu.matches(':popover-open') && typeof submenu.hidePopover === 'function') {
      submenu.hidePopover();
    }
    hoverPreview = false;
  });

  dropdownLi.addEventListener('focusout', (event) => {
    if (!isWide) return;
    if (event.relatedTarget && !dropdownLi.contains(event.relatedTarget)) {
      if (submenu.matches(':popover-open') && typeof submenu.hidePopover === 'function') {
        submenu.hidePopover();
      }
      hoverPreview = false;
    }
  });

  menu.addEventListener('click', (event) => {
    const actionable = event.target.closest('a, [data-doc]');
    if (!actionable) return;
    if (submenu.matches(':popover-open') && typeof submenu.hidePopover === 'function') {
      submenu.hidePopover();
    }
    if (!isWide && menu.matches(':popover-open') && typeof menu.hidePopover === 'function') {
      menu.hidePopover();
    }
  });
}

function setupModal({ onSelectProduct, onSwitchSimulator }) {
  const dialog = document.getElementById('info-dialog');
  const eyebrowEl = document.getElementById('dialog-eyebrow');
  const titleEl = document.getElementById('dialog-title');
  const bodyEl = document.getElementById('dialog-body');
  const ctaBtn = document.getElementById('dialog-cta');
  if (!dialog || !eyebrowEl || !titleEl || !bodyEl || !ctaBtn) return;

  let activeDoc = null;

  if (!('closedBy' in HTMLDialogElement.prototype)) {
    const isOutside = (e) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    let pressedOutside = false;
    dialog.addEventListener('pointerdown', (e) => {
      pressedOutside = isOutside(e);
    });
    dialog.addEventListener('pointerup', (e) => {
      if (pressedOutside && isOutside(e)) dialog.close();
    });
  }

  const openDoc = (key) => {
    const doc = INSTITUTIONAL_DOCS[key];
    if (!doc) return;
    activeDoc = doc;

    eyebrowEl.textContent = doc.eyebrow;
    titleEl.textContent = doc.title;

    bodyEl.replaceChildren();

    const leadP = document.createElement('p');
    leadP.textContent = doc.lead;
    bodyEl.append(leadP);

    if (Array.isArray(doc.points) && doc.points.length > 0) {
      const ul = document.createElement('ul');
      ul.className = 'modal__list';
      for (const point of doc.points) {
        const li = document.createElement('li');
        const dot = document.createElement('span');
        dot.className = 'modal__list-dot';
        dot.setAttribute('aria-hidden', 'true');
        const text = document.createElement('span');
        text.textContent = point;
        li.append(dot, text);
        ul.append(li);
      }
      bodyEl.append(ul);
    }

    if (doc.note) {
      const note = document.createElement('div');
      note.className = 'modal__note';
      note.textContent = doc.note;
      bodyEl.append(note);
    }

    if (doc.ctaLabel) {
      ctaBtn.textContent = doc.ctaLabel;
      ctaBtn.hidden = false;
    } else {
      ctaBtn.hidden = true;
    }

    dialog.showModal();
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-doc]');
    if (!trigger) return;
    event.preventDefault();
    openDoc(trigger.dataset.doc);
  });

  ctaBtn.addEventListener('click', () => {
    const current = activeDoc;
    dialog.close();
    if (!current) return;
    if (current.action === 'sim-ahorro') {
      onSwitchSimulator('ahorro', true);
    } else if (current.action === 'sim-credito') {
      onSwitchSimulator('credito', true);
    } else if (current.ctaTarget) {
      onSelectProduct(current.ctaTarget, '');
    }
  });

  dialog.addEventListener('close', () => {
    dialog.returnValue = '';
  });
}

function setupSimulators({ onSendToAnalyst }) {
  const tabs = [...document.querySelectorAll('[role="tab"][data-sim-tab]')];
  const panels = {
    ahorro: document.getElementById('panel-ahorro'),
    credito: document.getElementById('panel-credito'),
  };

  const switchTab = (target, scrollIntoView = false) => {
    tabs.forEach((tab) => {
      const isSelected = tab.dataset.simTab === target;
      tab.setAttribute('aria-selected', String(isSelected));
      tab.tabIndex = isSelected ? 0 : -1;
    });
    Object.entries(panels).forEach(([key, panel]) => {
      if (panel) panel.hidden = key !== target;
    });
    if (scrollIntoView) {
      document.getElementById('simuladores')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => switchTab(tab.dataset.simTab));
    tab.addEventListener('keydown', (event) => {
      let nextIndex = null;
      if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
      else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
      else if (event.key === 'Home') nextIndex = 0;
      else if (event.key === 'End') nextIndex = tabs.length - 1;
      if (nextIndex !== null) {
        event.preventDefault();
        tabs[nextIndex].focus();
        switchTab(tabs[nextIndex].dataset.simTab);
      }
    });
  });

  // Savings simulator
  const savAmountRange = document.getElementById('sav-amount-range');
  const savAmountInput = document.getElementById('sav-amount-input');
  const savMonthsRange = document.getElementById('sav-months-range');
  const savMonthsInput = document.getElementById('sav-months-input');
  const savTypeRadios = [...document.querySelectorAll('input[name="sav-type"]')];
  const savTotalEl = document.getElementById('sav-total');
  const savInterestEl = document.getElementById('sav-interest');
  const savRateEl = document.getElementById('sav-rate');
  const savPrincipalEl = document.getElementById('sav-principal');
  const savApplyBtn = document.getElementById('sav-apply-btn');

  const getSavingsTrea = (type, months) => {
    if (type === 'personal') return 0.025;
    if (months >= 24) return 0.085;
    if (months >= 12) return 0.075;
    if (months >= 6) return 0.062;
    return 0.05;
  };

  const clampNum = (val, min, max, fallback) => {
    const parsed = Number(val);
    if (!Number.isFinite(parsed)) return fallback;
    return Math.min(max, Math.max(min, parsed));
  };

  const updateSavings = () => {
    const type = savTypeRadios.find((r) => r.checked)?.value || 'plazo';
    const principal = clampNum(savAmountRange.value, 500, 100000, 5000);
    const months = clampNum(savMonthsRange.value, 3, 36, 12);
    const trea = getSavingsTrea(type, months);
    const total = principal * Math.pow(1 + trea, months / 12);
    const interest = total - principal;

    savTotalEl.textContent = CURRENCY_FMT.format(total);
    savInterestEl.textContent = `+ ${CURRENCY_FMT.format(interest)}`;
    savRateEl.textContent = `${(trea * 100).toFixed(2)}%`;
    savPrincipalEl.textContent = CURRENCY_FMT.format(principal);

    return { type, principal, months, trea, total, interest };
  };

  const bindSyncPair = (rangeEl, numEl, min, max, fallback, onUpdate) => {
    if (!rangeEl || !numEl) return;
    rangeEl.addEventListener('input', () => {
      numEl.value = rangeEl.value;
      onUpdate();
    });
    numEl.addEventListener('input', () => {
      const num = Number(numEl.value);
      if (Number.isFinite(num) && num >= min && num <= max) {
        rangeEl.value = String(num);
        onUpdate();
      }
    });
    numEl.addEventListener('blur', () => {
      const clamped = clampNum(numEl.value, min, max, fallback);
      numEl.value = String(clamped);
      rangeEl.value = String(clamped);
      onUpdate();
    });
  };

  if (savAmountRange && savAmountInput && savMonthsRange && savMonthsInput && savTotalEl) {
    bindSyncPair(savAmountRange, savAmountInput, 500, 100000, 5000, updateSavings);
    bindSyncPair(savMonthsRange, savMonthsInput, 3, 36, 12, updateSavings);
    savTypeRadios.forEach((r) => r.addEventListener('change', updateSavings));

    savApplyBtn?.addEventListener('click', () => {
      const s = updateSavings();
      const label = s.type === 'plazo' ? 'Ahorro a Plazo Fijo' : 'Ahorros Personales';
      const summary = `${label} · Monto: ${CURRENCY_FMT.format(s.principal)} a ${s.months} meses (TREA ref. ${(s.trea * 100).toFixed(2)}%)`;
      onSendToAnalyst(label, summary);
    });

    updateSavings();
  }

  // Loan simulator
  const loanAmountRange = document.getElementById('loan-amount-range');
  const loanAmountInput = document.getElementById('loan-amount-input');
  const loanMonthsRange = document.getElementById('loan-months-range');
  const loanMonthsInput = document.getElementById('loan-months-input');
  const loanTypeRadios = [...document.querySelectorAll('input[name="loan-type"]')];
  const loanQuotaEl = document.getElementById('loan-quota');
  const loanTotalEl = document.getElementById('loan-total');
  const loanInterestEl = document.getElementById('loan-interest');
  const loanRateEl = document.getElementById('loan-rate');
  const loanApplyBtn = document.getElementById('loan-apply-btn');

  const LOAN_RATES = {
    estudios: { tea: 0.145, label: 'Crédito para Estudios' },
    emprendedor: { tea: 0.195, label: 'Crédito Emprendedor / MYPE' },
    personal: { tea: 0.22, label: 'Crédito Personal' },
  };

  const updateLoan = () => {
    const typeKey = loanTypeRadios.find((r) => r.checked)?.value || 'estudios';
    const cfg = LOAN_RATES[typeKey] || LOAN_RATES.estudios;
    const principal = clampNum(loanAmountRange.value, 1000, 80000, 8000);
    const months = clampNum(loanMonthsRange.value, 6, 48, 18);
    const tem = Math.pow(1 + cfg.tea, 1 / 12) - 1;
    const factor = Math.pow(1 + tem, months);
    const quota = (principal * tem * factor) / (factor - 1);
    const totalPay = quota * months;
    const totalInterest = totalPay - principal;

    loanQuotaEl.textContent = CURRENCY_FMT.format(quota);
    loanTotalEl.textContent = CURRENCY_FMT.format(totalPay);
    loanInterestEl.textContent = CURRENCY_FMT.format(totalInterest);
    loanRateEl.textContent = `${(cfg.tea * 100).toFixed(2)}%`;

    return { cfg, principal, months, quota, totalPay, totalInterest };
  };

  if (loanAmountRange && loanAmountInput && loanMonthsRange && loanMonthsInput && loanQuotaEl) {
    bindSyncPair(loanAmountRange, loanAmountInput, 1000, 80000, 8000, updateLoan);
    bindSyncPair(loanMonthsRange, loanMonthsInput, 6, 48, 18, updateLoan);
    loanTypeRadios.forEach((r) => r.addEventListener('change', updateLoan));

    loanApplyBtn?.addEventListener('click', () => {
      const l = updateLoan();
      const summary = `${l.cfg.label} · Monto: ${CURRENCY_FMT.format(l.principal)} en ${INT_FMT.format(l.months)} cuotas · Cuota ref.: ${CURRENCY_FMT.format(l.quota)}/mes`;
      onSendToAnalyst(l.cfg.label, summary);
    });

    updateLoan();
  }

  document.addEventListener('click', (event) => {
    const simTrigger = event.target.closest('[data-open-sim]');
    if (!simTrigger) return;
    event.preventDefault();
    const mode = simTrigger.dataset.openSim;
    const preset = simTrigger.dataset.simPreset;
    switchTab(mode, true);
    if (mode === 'credito' && preset && loanQuotaEl) {
      const radio = loanTypeRadios.find((r) => r.value === preset);
      if (radio) {
        radio.checked = true;
        updateLoan();
      }
    } else if (mode === 'ahorro' && preset && savTotalEl) {
      const radio = savTypeRadios.find((r) => r.value === preset);
      if (radio) {
        radio.checked = true;
        updateSavings();
      }
    }
  });

  return { switchTab };
}

function setupAnalystForm() {
  const form = document.getElementById('analyst-form');
  const productSelect = document.getElementById('analyst-product');
  const notesInput = document.getElementById('analyst-notes');
  const contextBox = document.getElementById('analyst-context');
  const contextText = document.getElementById('analyst-context-text');
  const clearContextBtn = document.getElementById('analyst-context-clear');
  const submitBtn = document.getElementById('analyst-submit');
  const statusEl = document.getElementById('analyst-status');
  if (!form || !productSelect || !submitBtn || !statusEl) return { prefill: () => {} };

  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.className = 'visually-hidden';
  document.body.append(announcer);

  let announceTimer;
  let announcedField;
  const flagged = new WeakSet();
  const announced = new WeakSet();
  const dirtyFallback = new WeakMap();
  const supportsUserInvalid = CSS.supports('selector(:user-invalid)');

  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const announceError = (el) => {
    const errorEl = document.getElementById(el.dataset.error);
    if (!errorEl) return;
    const labelText = el.labels?.[0]?.textContent?.replace('*', '').trim() || '';
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announcedField = el;
    announceTimer = setTimeout(() => {
      announcer.textContent = `${labelText ? `${labelText}: ` : ''}${errorEl.textContent.trim()}`;
    }, 450);
  };

  const syncField = (el, announce = false) => {
    if (!el.matches?.('input, select, textarea')) return;
    const isInvalid = supportsUserInvalid
      ? el.matches(':user-invalid')
      : el.classList.contains('user-invalid-fallback');

    if (isInvalid) {
      if (announce && !announced.has(el)) {
        announceError(el);
        announced.add(el);
      }
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
      announced.delete(el);
      if (announcedField === el) {
        clearTimeout(announceTimer);
        announcer.textContent = '';
      }
    }
  };

  const applyFallbackState = (el) => {
    const valid = el.validity.valid;
    el.classList.toggle('user-invalid-fallback', !valid);
    el.classList.toggle('user-valid-fallback', valid);
    syncField(el, !valid);
  };

  form.querySelectorAll('input, select, textarea').forEach((el) => {
    el.setAttribute('aria-invalid', 'false');
  });

  form.addEventListener(
    'blur',
    (e) => {
      const el = e.target;
      if (!supportsUserInvalid && el.checkValidity) {
        const st = dirtyFallback.get(el) || { interacted: false, blurred: false };
        st.blurred = true;
        dirtyFallback.set(el, st);
        if (st.interacted) applyFallbackState(el);
      } else {
        syncField(el, true);
      }
    },
    true,
  );

  form.addEventListener('input', (e) => {
    const el = e.target;
    if (!supportsUserInvalid && el.checkValidity) {
      const st = dirtyFallback.get(el) || { interacted: false, blurred: false };
      st.interacted = true;
      dirtyFallback.set(el, st);
      if (st.blurred) applyFallbackState(el);
    } else {
      syncField(el, false);
    }
  });

  form.addEventListener(
    'change',
    (e) => {
      const el = e.target;
      if (!supportsUserInvalid && el.checkValidity) {
        dirtyFallback.set(el, { interacted: true, blurred: true });
        applyFallbackState(el);
      } else {
        syncField(el, true);
      }
    },
    true,
  );

  form.addEventListener(
    'invalid',
    (e) => {
      const el = e.target;
      announced.add(el);
      if (!supportsUserInvalid) {
        dirtyFallback.set(el, { interacted: true, blurred: true });
        applyFallbackState(el);
      } else {
        syncField(el, false);
      }
    },
    true,
  );

  clearContextBtn?.addEventListener('click', () => {
    contextBox.hidden = true;
    contextText.textContent = '';
    if (notesInput) notesInput.value = '';
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!form.checkValidity()) {
      const firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    const formData = new FormData(form);
    const fullName = String(formData.get('full_name') || '').trim();
    const product = String(formData.get('product') || '').trim();
    const phone = String(formData.get('phone') || '').trim();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    submitBtn.disabled = true;
    submitBtn.textContent = 'Registrando solicitud...';

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
        body: formData,
      });

      const payload = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(payload.message || 'No se pudo registrar la solicitud. Verifica tus datos e intenta nuevamente.');
      }

      statusEl.hidden = false;
      statusEl.textContent =
        payload.message ||
        `Gracias, ${fullName}. Tu solicitud sobre "${product}" quedó registrada. Un analista se comunicará al ${phone} dentro de nuestro horario (L-V 08:30–18:30 · Sáb 09:00–13:00).`;
      form.reset();
      if (contextBox) contextBox.hidden = true;
      form.querySelectorAll('input, select, textarea').forEach((el) => {
        el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
        el.setAttribute('aria-invalid', 'false');
        linkError(el, false);
      });
      submitBtn.textContent = 'Enviar nueva solicitud';
      statusEl.focus?.();
    } catch (err) {
      statusEl.hidden = false;
      statusEl.textContent = err.message || 'Ocurrió un error al enviar. También puedes llamarnos al +51 66 616 270.';
      submitBtn.textContent = 'Enviar solicitud de analista';
    } finally {
      submitBtn.disabled = false;
    }
  });

  const prefill = (productLabel, summaryText) => {
    const matching = [...productSelect.options].find((opt) => opt.value === productLabel);
    if (matching) productSelect.value = productLabel;
    if (summaryText && contextBox && contextText) {
      contextText.textContent = summaryText;
      contextBox.hidden = false;
      if (notesInput) notesInput.value = summaryText;
    }
    const section = document.getElementById('solicitar');
    section?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    const nameField = document.getElementById('analyst-name');
    window.setTimeout(() => nameField?.focus({ preventScroll: true }), 300);
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-prefill-product]');
    if (!trigger) return;
    event.preventDefault();
    prefill(trigger.dataset.prefillProduct, '');
  });

  return { prefill };
}

function setupFlyers() {
  const grid = document.getElementById('comunicados-grid');
  const dialog = document.getElementById('flyer-dialog');
  const dialogImg = document.getElementById('flyer-dialog-img');
  if (!grid || !dialog || !dialogImg) return;

  if (!('closedBy' in HTMLDialogElement.prototype)) {
    const isOutside = (e) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    let pressedOutside = false;
    dialog.addEventListener('pointerdown', (e) => {
      pressedOutside = isOutside(e);
    });
    dialog.addEventListener('pointerup', (e) => {
      if (pressedOutside && isOutside(e)) dialog.close();
    });
  }

  grid.addEventListener('click', (event) => {
    const card = event.target.closest('.flyer-card');
    if (!card) return;
    dialogImg.src = card.dataset.flyerSrc || '';
    dialogImg.alt = card.dataset.flyerAlt || 'Comunicado COOPANCAS';
    dialog.showModal();
  });

  dialog.addEventListener('close', () => {
    dialog.returnValue = '';
    dialogImg.src = '';
  });
}

function setupPromoCarousel() {
  const carousel = document.querySelector('.promo-carousel');
  const track = document.getElementById('promo-track');
  const prevBtn = document.getElementById('promo-prev');
  const nextBtn = document.getElementById('promo-next');
  const dots = [...document.querySelectorAll('.promo-dot[data-slide]')];
  if (!carousel || !track || dots.length === 0) return;

  let index = 0;
  let timerId = null;
  const total = dots.length;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const goTo = (nextIndex) => {
    index = ((nextIndex % total) + total) % total;
    track.style.transform = `translate3d(-${index * 100}%, 0, 0)`;
    dots.forEach((dot, i) => {
      dot.setAttribute('aria-selected', String(i === index));
    });
  };

  const stopAuto = () => {
    if (timerId !== null) {
      window.clearInterval(timerId);
      timerId = null;
    }
  };

  const startAuto = () => {
    if (reducedMotion || timerId !== null) return;
    timerId = window.setInterval(() => goTo(index + 1), 5500);
  };

  prevBtn?.addEventListener('click', () => {
    stopAuto();
    goTo(index - 1);
  });

  nextBtn?.addEventListener('click', () => {
    stopAuto();
    goTo(index + 1);
  });

  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      stopAuto();
      goTo(Number(dot.dataset.slide || 0));
    });
  });

  carousel.addEventListener('pointerenter', stopAuto);
  carousel.addEventListener('pointerleave', startAuto);
  carousel.addEventListener('focusin', stopAuto);
  carousel.addEventListener('focusout', (e) => {
    if (!carousel.contains(e.relatedTarget)) startAuto();
  });

  let touchStartX = 0;
  track.addEventListener(
    'touchstart',
    (e) => {
      touchStartX = e.touches[0]?.clientX || 0;
      stopAuto();
    },
    { passive: true },
  );
  track.addEventListener(
    'touchend',
    (e) => {
      const endX = e.changedTouches[0]?.clientX || 0;
      const diff = touchStartX - endX;
      if (Math.abs(diff) > 40) {
        goTo(diff > 0 ? index + 1 : index - 1);
      }
      startAuto();
    },
    { passive: true },
  );

  goTo(0);
  startAuto();
}

function init() {
  setupPopoverPolyfill();
  setupNavbar();
  setupPromoCarousel();
  setupFlyers();
  const analyst = setupAnalystForm();
  const sims = setupSimulators({
    onSendToAnalyst: (product, summary) => analyst.prefill(product, summary),
  });
  setupModal({
    onSelectProduct: (product, summary) => analyst.prefill(product, summary),
    onSwitchSimulator: (tab, scroll) => sims.switchTab(tab, scroll),
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
