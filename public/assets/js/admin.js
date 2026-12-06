const STORAGE_KEY = 'coopancas_comunicados_v1';

const DEFAULT_ITEMS = [
  {
    id: 'com-1',
    image: 'assets/comunicados/comunicado-ahorro.jpg',
    alt: 'Comunicado COOPANCAS: Campaña de Ahorro 2026 en Coracora',
    active: true,
    createdAt: '2026-12-05',
  },
  {
    id: 'com-2',
    image: 'assets/comunicados/comunicado-estudios.jpg',
    alt: 'Comunicado COOPANCAS: Créditos para Estudios — Horario de atención',
    active: true,
    createdAt: '2026-12-05',
  },
];

let items = [];
let dirHandle = null;

const statusEl = document.getElementById('admin-status');
const gridEl = document.getElementById('admin-grid');
const countEl = document.getElementById('items-count');
const fileInput = document.getElementById('file-input');
const dropzone = document.getElementById('dropzone');
const connectFolderBtn = document.getElementById('connect-folder-btn');
const resetBtn = document.getElementById('reset-btn');

function setStatus(message, tone = 'neutral') {
  if (!statusEl) return;
  statusEl.textContent = message;
  statusEl.className = 'status-banner';
  if (tone === 'ok') statusEl.classList.add('status-banner--ok');
  if (tone === 'warn') statusEl.classList.add('status-banner--warn');
}

function saveToLocalStorage() {
  const payload = {
    updatedAt: new Date().toISOString(),
    items,
  };
  localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
}

async function compressImageToDataUrl(file, maxWidth = 1080) {
  const bitmap = await createImageBitmap(file);
  const scale = Math.min(1, maxWidth / bitmap.width);
  const width = Math.max(1, Math.round(bitmap.width * scale));
  const height = Math.max(1, Math.round(bitmap.height * scale));

  const canvas = document.createElement('canvas');
  canvas.width = width;
  canvas.height = height;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(bitmap, 0, 0, width, height);
  bitmap.close();

  const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));
  const dataUrl = await new Promise((resolve) => {
    const reader = new FileReader();
    reader.onload = () => resolve(String(reader.result));
    reader.readAsDataURL(blob);
  });

  return { blob, dataUrl };
}

async function writeToProjectFolder() {
  if (!dirHandle) return false;
  try {
    const assetsDir = await dirHandle.getDirectoryHandle('assets', { create: true });
    const comunicadosDir = await assetsDir.getDirectoryHandle('comunicados', { create: true });
    const dataDir = await assetsDir.getDirectoryHandle('data', { create: true });

    const exportItems = [];
    for (let i = 0; i < items.length; i += 1) {
      const item = items[i];
      let imagePath = item.image;

      if (imagePath.startsWith('data:image/')) {
        const res = await fetch(imagePath);
        const blob = await res.blob();
        const fileName = `${item.id}.jpg`;
        const fileHandle = await comunicadosDir.getFileHandle(fileName, { create: true });
        const writable = await fileHandle.createWritable();
        await writable.write(blob);
        await writable.close();
        imagePath = `assets/comunicados/${fileName}`;
      }

      exportItems.push({
        id: item.id,
        image: imagePath,
        alt: item.alt,
        active: item.active !== false,
        createdAt: item.createdAt || new Date().toISOString().slice(0, 10),
      });
    }

    const jsonHandle = await dataDir.getFileHandle('comunicados.json', { create: true });
    const jsonWritable = await jsonHandle.createWritable();
    await jsonWritable.write(
      JSON.stringify(
        {
          updatedAt: new Date().toISOString(),
          items: exportItems,
        },
        null,
        2,
      ),
    );
    await jsonWritable.close();
    return true;
  } catch (err) {
    setStatus(`No se pudo escribir en la carpeta seleccionada: ${err.message}`, 'warn');
    return false;
  }
}

async function persistAll(feedbackMessage) {
  saveToLocalStorage();
  if (dirHandle) {
    const wroteDisk = await writeToProjectFolder();
    if (wroteDisk) {
      setStatus(`${feedbackMessage} Guardado en navegador y en la carpeta del proyecto.`, 'ok');
      return;
    }
  }
  setStatus(`${feedbackMessage} Guardado localmente en este navegador.`, 'ok');
}

function renderList() {
  if (!gridEl || !countEl) return;
  gridEl.replaceChildren();
  const visibleCount = items.filter((i) => i.active !== false).length;
  countEl.textContent = `${visibleCount} visibles / ${items.length} total`;

  if (items.length === 0) {
    const empty = document.createElement('p');
    empty.className = 'flyers-empty';
    empty.textContent = 'No hay comunicados aún. Sube una imagen arriba para publicarla.';
    gridEl.append(empty);
    return;
  }

  items.forEach((item, index) => {
    const card = document.createElement('article');
    card.className = `admin-card${item.active === false ? ' is-hidden-item' : ''}`;

    const media = document.createElement('div');
    media.className = 'admin-card__media';

    const img = document.createElement('img');
    img.src = item.image;
    img.alt = item.alt || 'Comunicado COOPANCAS';

    const badge = document.createElement('span');
    badge.className = `badge admin-card__badge ${item.active === false ? 'badge--sun' : 'badge--pine'}`;
    badge.textContent = item.active === false ? 'Oculto' : 'Visible';

    media.append(img, badge);

    const body = document.createElement('div');
    body.className = 'admin-card__body';

    const field = document.createElement('div');
    field.className = 'field';
    const label = document.createElement('label');
    label.className = 'field__label';
    const inputId = `alt-${item.id}`;
    label.setAttribute('for', inputId);
    label.textContent = 'Descripción breve (opcional)';

    const input = document.createElement('input');
    input.id = inputId;
    input.type = 'text';
    input.className = 'field__control';
    input.value = item.alt || '';
    input.placeholder = 'Ej. Campaña de ahorro';
    input.addEventListener('change', async () => {
      items[index].alt = input.value.trim() || 'Comunicado COOPANCAS';
      await persistAll('Descripción actualizada.');
    });

    field.append(label, input);

    const controls = document.createElement('div');
    controls.className = 'admin-card__controls';

    const upBtn = document.createElement('button');
    upBtn.type = 'button';
    upBtn.className = 'btn btn--secondary btn--sm';
    upBtn.textContent = 'Subir';
    upBtn.disabled = index === 0;
    upBtn.addEventListener('click', async () => {
      if (index === 0) return;
      [items[index - 1], items[index]] = [items[index], items[index - 1]];
      renderList();
      await persistAll('Orden actualizado.');
    });

    const downBtn = document.createElement('button');
    downBtn.type = 'button';
    downBtn.className = 'btn btn--secondary btn--sm';
    downBtn.textContent = 'Bajar';
    downBtn.disabled = index === items.length - 1;
    downBtn.addEventListener('click', async () => {
      if (index >= items.length - 1) return;
      [items[index + 1], items[index]] = [items[index], items[index + 1]];
      renderList();
      await persistAll('Orden actualizado.');
    });

    const toggleBtn = document.createElement('button');
    toggleBtn.type = 'button';
    toggleBtn.className = 'btn btn--secondary btn--sm';
    toggleBtn.textContent = item.active === false ? 'Mostrar' : 'Ocultar';
    toggleBtn.addEventListener('click', async () => {
      items[index].active = item.active === false;
      renderList();
      await persistAll(items[index].active ? 'Comunicado visible.' : 'Comunicado ocultado.');
    });

    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.className = 'btn btn--danger btn--sm';
    delBtn.textContent = 'Eliminar';
    delBtn.addEventListener('click', async () => {
      items.splice(index, 1);
      renderList();
      await persistAll('Comunicado eliminado.');
    });

    controls.append(upBtn, downBtn, toggleBtn, delBtn);
    body.append(field, controls);
    card.append(media, body);
    gridEl.append(card);
  });
}

async function handleFiles(fileList) {
  const files = [...fileList].filter((f) => f.type.startsWith('image/'));
  if (files.length === 0) {
    setStatus('Selecciona al menos una imagen JPG, PNG o WebP.', 'warn');
    return;
  }

  setStatus(`Procesando ${files.length} imagen(es)...`);
  for (const file of files) {
    try {
      const { dataUrl } = await compressImageToDataUrl(file);
      const baseName = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ').trim();
      items.unshift({
        id: `com-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
        image: dataUrl,
        alt: baseName ? `Comunicado COOPANCAS: ${baseName}` : 'Comunicado COOPANCAS',
        active: true,
        createdAt: new Date().toISOString().slice(0, 10),
      });
    } catch {
      setStatus(`No se pudo leer la imagen "${file.name}".`, 'warn');
    }
  }

  renderList();
  await persistAll(`${files.length} comunicado(s) agregado(s).`);
  if (fileInput) fileInput.value = '';
}

async function loadInitial() {
  try {
    const localRaw = localStorage.getItem(STORAGE_KEY);
    if (localRaw) {
      const parsed = JSON.parse(localRaw);
      if (parsed && Array.isArray(parsed.items)) {
        items = parsed.items;
        renderList();
        setStatus('Listo. Editando tus comunicados guardados localmente.', 'ok');
        return;
      }
    }
  } catch {
    // Ignore invalid local storage
  }

  try {
    const res = await fetch(`assets/data/comunicados.json?v=${Date.now()}`, { cache: 'no-store' });
    if (res.ok) {
      const data = await res.json();
      if (data && Array.isArray(data.items)) {
        items = data.items;
        renderList();
        setStatus('Listo. Comunicados cargados desde assets/data/comunicados.json.', 'ok');
        return;
      }
    }
  } catch {
    // Fallback to defaults if opened via file://
  }

  items = structuredClone(DEFAULT_ITEMS);
  renderList();
  setStatus('Listo. Sube imágenes arriba y se guardarán localmente.', 'ok');
}

fileInput?.addEventListener('change', (e) => {
  if (e.target.files?.length) handleFiles(e.target.files);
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
  if (e.dataTransfer?.files?.length) handleFiles(e.dataTransfer.files);
});

connectFolderBtn?.addEventListener('click', async () => {
  if (!('showDirectoryPicker' in window)) {
    setStatus('Tu navegador no permite escribir directo en carpetas. Usa Chrome o Edge, o mantén el guardado local en este navegador.', 'warn');
    return;
  }
  try {
    dirHandle = await window.showDirectoryPicker({ mode: 'readwrite' });
    const ok = await writeToProjectFolder();
    if (ok) {
      setStatus('Carpeta conectada y comunicados guardados en assets/comunicados y assets/data/comunicados.json.', 'ok');
    }
  } catch (err) {
    if (err.name !== 'AbortError') {
      setStatus('No se pudo conectar la carpeta del proyecto.', 'warn');
    }
  }
});

resetBtn?.addEventListener('click', async () => {
  localStorage.removeItem(STORAGE_KEY);
  items = structuredClone(DEFAULT_ITEMS);
  renderList();
  await persistAll('Se restauraron los comunicados de ejemplo.');
});

loadInitial();
