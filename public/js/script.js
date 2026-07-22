// ══════════════════════════════════════════
//  Mi Grupo Financiero — script.js
// ══════════════════════════════════════════

// ─── DATOS DE SESIÓN (simulados con localStorage) ───
const USERS = [
  { email: 'juan@email.com', password: 'password123', nombre: 'Juan Pérez', rol: 'Usuario', telefono: '+573001234567' },
  { email: 'maria@email.com', password: 'password123', nombre: 'María García', rol: 'Admin', telefono: '+573009876543' }
];

// Session helpers: read server-rendered session from the DOM when available.
function getSession() {
  try {
    const nameEl = document.getElementById('header-name')
                  || document.querySelector('.header-user .user-info .name')
                  || document.querySelector('.profile-name')
                  || document.querySelector('.user-info .name');
    const emailEl = document.getElementById('header-email')
                   || document.querySelector('.header-user .user-info .email')
                   || document.querySelector('.profile-email')
                   || document.querySelector('.user-info .email');

    if (nameEl || emailEl) {
      return {
        nombre: nameEl ? nameEl.textContent.trim() : null,
        correo: emailEl ? emailEl.textContent.trim() : null,
      };
    }
  } catch (e) {
    // ignore
  }
  return null;
}

function setSession(_user) {
  // No-op: session is managed server-side via PHP sessions.
}

function clearSession() {
  // No-op client-side; logout should call server /logout which clears session.
}

function requireAuth() {
  // Allow server-side blade checks to enforce auth. Return current session if present.
  return getSession();
}

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content;
const API_HEADERS = {
  'Content-Type': 'application/json',
  'X-Requested-With': 'XMLHttpRequest',
};
if (CSRF_TOKEN) {
  API_HEADERS['X-CSRF-TOKEN'] = CSRF_TOKEN;
}

let transactions = [];
let metas = [];
let grupos = [];

async function apiFetch(path, options = {}) {
  const opts = {
    credentials: 'same-origin',
    headers: { ...API_HEADERS, ...(options.headers || {}) },
    ...options,
  };

  const response = await fetch(path, opts);
  const contentType = response.headers.get('content-type') || '';
  const body = contentType.includes('application/json') ? await response.json() : null;

  if (!response.ok) {
    const message = body?.error || body?.message || response.statusText || 'Error en la petición';
    throw new Error(message);
  }

  return body;
}

async function loadTransactions() {
  try {
    transactions = await apiFetch('/api/movimientos');
  } catch (error) {
    console.warn('No se pudo cargar movimientos:', error.message);
    transactions = [];
  }
}

async function createTransaction(transaction) {
  const result = await apiFetch('/api/movimientos', {
    method: 'POST',
    body: JSON.stringify(transaction),
  });
  transactions.unshift(result);
  return result;
}

function getTransactions() {
  return transactions;
}

// ─── TOAST ───
function showToast(msg, type = 'default') {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.className = 'toast ' + type;
  setTimeout(() => toast.classList.add('show'), 10);
  setTimeout(() => { toast.classList.remove('show'); }, 3000);
}

// ─── TABS ───
function initTabs(containerSelector) {
  const containers = document.querySelectorAll(containerSelector || '.tabs');
  containers.forEach(tabs => {
    const buttons = tabs.querySelectorAll('.tab-btn');
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const target = btn.dataset.tab;
        const panel = document.getElementById(target);
        if (!panel) return;
        const allPanels = panel.parentElement.querySelectorAll('.tab-panel');
        buttons.forEach(b => b.classList.remove('active'));
        allPanels.forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        panel.classList.add('active');
      });
    });
  });
}

// ─── MODAL ───
function openModal(id) {
  const m = document.getElementById(id);
  if (m) m.classList.add('open');
}

function closeModal(id) {
  const m = document.getElementById(id);
  if (m) m.classList.remove('open');
}

function initModals() {
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });
  document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.modal-overlay').classList.remove('open');
    });
  });
}

// ─── HEADER DINÁMICO ───
function renderHeader() {
  const session = getSession();
  if (!session) return;
  const nameEl = document.getElementById('header-name');
  const emailEl = document.getElementById('header-email');
  const avatarEl = document.getElementById('header-avatar');
  const roleEl = document.getElementById('header-role');
  if (nameEl) nameEl.textContent = session.nombre;
  if (emailEl) emailEl.textContent = session.email;
  if (avatarEl) avatarEl.textContent = session.nombre.charAt(0).toUpperCase();
  if (roleEl) roleEl.textContent = session.rol;
}

// ─── LOGOUT ───
function initLogout() {
  document.querySelectorAll('.btn-logout, #btn-logout').forEach(btn => {
    btn.addEventListener('click', () => {
      clearSession();
    });
  });
}

// Form bindings will be attached after DOM is ready
function initFormBindings() {
  // Perfil
  const formPerfil = document.getElementById('form-perfil');
  if (formPerfil) {
    formPerfil.addEventListener('submit', async (e) => {
      e.preventDefault();

      const nombre = document.getElementById('p-nombre').value.trim();
      const correo = document.getElementById('p-email').value.trim();
      const telefono = document.getElementById('p-telefono').value.trim();

      if (!nombre || !correo) {
        showToast('Nombre y correo son obligatorios.', 'error');
        return;
      }

      try {
        const result = await apiFetch('/api/perfil', {
          method: 'POST',
          body: JSON.stringify({ nombre, correo, telefono }),
        });

        showToast('Perfil actualizado correctamente', 'success');
        document.getElementById('p-nombre').value = result.nombre;
        document.getElementById('p-email').value = result.correo;
        document.getElementById('p-telefono').value = result.telefono || '';
      } catch (error) {
        showToast('No se pudo actualizar el perfil: ' + error.message, 'error');
      }
    });
  }

  // Nueva Transacción
  const formTx = document.getElementById('form-nueva-tx');
  if (formTx) {
    formTx.addEventListener('submit', (e) => {
      e.preventDefault();
      const concepto = document.getElementById('tx-concepto').value;
      const tipo = document.getElementById('tx-tipo').value;
      const monto = parseFloat(document.getElementById('tx-monto').value);
      const categoria = document.getElementById('tx-categoria').value;
      const fecha = document.getElementById('tx-fecha').value;

      if (!concepto || !monto || !categoria || !fecha) {
        showToast('Completa todos los campos.', 'error');
        return;
      }

      createTransaction({ concepto, tipo, monto, categoria, fecha })
        .then(() => {
          closeModal('modal-tx');
          formTx.reset();
          renderTransactions();
          renderKPIs();
          showToast('Transacción registrada', 'success');
        })
        .catch(error => {
          showToast('No se pudo guardar la transacción: ' + error.message, 'error');
        });
    });
  }

  // Nueva Meta
  const formMeta = document.getElementById('form-nueva-meta');
  if (formMeta) {
    formMeta.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombre = document.getElementById('meta-nombre').value;
      const objetivo = parseFloat(document.getElementById('meta-objetivo').value);
      const fecha = document.getElementById('meta-fecha').value;
      if (!nombre || !objetivo || !fecha) { showToast('Completa todos los campos.', 'error'); return; }
      createMeta({ nombre, objetivo, fecha })
        .then(() => {
          closeModal('modal-meta');
          formMeta.reset();
          renderMetas();
          showToast('Meta creada exitosamente', 'success');
        })
        .catch(error => {
          showToast('No se pudo guardar la meta: ' + error.message, 'error');
        });
    });
  }

  // Nuevo Grupo
  const formGrupo = document.getElementById('form-nuevo-grupo');
  if (formGrupo) {
    formGrupo.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombre = document.getElementById('g-nombre').value;
      const desc = document.getElementById('g-desc').value;
      const objetivo = parseFloat(document.getElementById('g-objetivo').value);
      const miembros = parseInt(document.getElementById('g-miembros').value);
      if (!nombre || !objetivo || !miembros) { showToast('Completa todos los campos.', 'error'); return; }
      createGrupo({ nombre, descripcion: desc, objetivo, miembros })
        .then(() => {
          closeModal('modal-grupo');
          formGrupo.reset();
          renderGrupos();
          showToast('Grupo creado exitosamente', 'success');
        })
        .catch(error => {
          showToast('No se pudo guardar el grupo: ' + error.message, 'error');
        });
    });
  }
}

// ─── FINANZAS — NUEVA TRANSACCIÓN ───
const formTx = document.getElementById('form-nueva-tx');
if (formTx) {
  formTx.addEventListener('submit', (e) => {
    e.preventDefault();
    const concepto = document.getElementById('tx-concepto').value;
    const tipo = document.getElementById('tx-tipo').value;
    const monto = parseFloat(document.getElementById('tx-monto').value);
    const categoria = document.getElementById('tx-categoria').value;
    const fecha = document.getElementById('tx-fecha').value;

    if (!concepto || !monto || !categoria || !fecha) {
      showToast('Completa todos los campos.', 'error');
      return;
    }

    createTransaction({ concepto, tipo, monto, categoria, fecha })
      .then(() => {
        closeModal('modal-tx');
        formTx.reset();
        renderTransactions();
        renderKPIs();
        showToast('Transacción registrada', 'success');
      })
      .catch(error => {
        showToast('No se pudo guardar la transacción: ' + error.message, 'error');
      });
  });
}

// ─── STORAGE TRANSACCIONES ───
function getTransactionsData() {
  return getTransactions();
}

async function loadDefaultTransactions() {
  await loadTransactions();
}

// ─── RENDER TRANSACCIONES ───
function renderTransactions(filter = {}) {
  const list = document.getElementById('tx-list');
  if (!list) return;
  let txs = getTransactions();

  if (filter.categoria && filter.categoria !== 'todas') {
    txs = txs.filter(t => t.categoria === filter.categoria);
  }
  if (filter.tipo && filter.tipo !== 'todos') {
    txs = txs.filter(t => t.tipo === filter.tipo);
  }

  const countEl = document.getElementById('tx-count');
  if (countEl) countEl.textContent = `${txs.length} transacciones encontradas`;

  list.innerHTML = txs.map(tx => `
    <div class="transaction-item">
      <div class="tx-icon ${tx.tipo === 'ingreso' ? 'income' : 'expense'}">
        ${tx.tipo === 'ingreso' ? '📈' : '💸'}
      </div>
      <div class="tx-info">
        <div class="tx-name">
          ${tx.concepto}
          ${tx.recurrente ? '<span class="tag">Recurrente</span>' : ''}
        </div>
        <div class="tx-cat">${tx.categoria}</div>
        <div class="tx-date">${tx.fecha}</div>
      </div>
      <div class="tx-amount ${tx.tipo === 'ingreso' ? 'pos' : 'neg'}">
        ${tx.tipo === 'ingreso' ? '+' : '-'}$${tx.monto.toLocaleString('es-CO')}
      </div>
    </div>
  `).join('');
}

// ─── RENDER KPIs FINANZAS ───
function renderKPIs() {
  const txs = getTransactions();
  const ingresos = txs.filter(t => t.tipo === 'ingreso').reduce((s, t) => s + t.monto, 0);
  const egresos = txs.filter(t => t.tipo === 'egreso').reduce((s, t) => s + t.monto, 0);
  const balance = ingresos - egresos;

  const fmt = n => '$' + n.toLocaleString('es-CO');
  const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };

  set('kpi-ingresos', fmt(ingresos));
  set('kpi-egresos', fmt(egresos));
  set('kpi-balance', fmt(balance));
}

// ─── STORAGE METAS ───
async function loadMetas() {
  try {
    metas = (await apiFetch('/api/metas')).map(meta => ({
      ...meta,
      actual: 0,
    }));
  } catch (error) {
    console.warn('No se pudo cargar metas:', error.message);
    metas = [];
  }
}

async function createMeta(payload) {
  const result = await apiFetch('/api/metas', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
  metas.unshift({
    ...result,
    actual: 0,
  });
  return result;
}

function getMetasData() {
  return metas;
}

// ─── RENDER METAS ───
function renderMetas() {
  const list = document.getElementById('metas-list');
  if (!list) return;
  const metasData = getMetasData();
  const metasCount = document.getElementById('kpi-metas');
  if (metasCount) metasCount.textContent = metasData.length;

  list.innerHTML = metasData.map(meta => {
    const pct = Math.min(100, Math.round((meta.actual / meta.objetivo) * 100));
    return `
      <div class="meta-card">
        <div class="meta-header">
          <div>
            <div class="meta-name">${meta.nombre}</div>
            <div class="meta-target">Meta: $${meta.objetivo.toLocaleString('es-CO')} · Fecha: ${meta.fecha}</div>
          </div>
          <div class="meta-percent">${pct}%</div>
        </div>
        <div class="progress-wrap">
          <div class="progress-labels">
            <span>$${meta.actual.toLocaleString('es-CO')}</span>
            <span>$${meta.objetivo.toLocaleString('es-CO')}</span>
          </div>
          <div class="progress-bar"><div class="progress-fill green" style="width:${pct}%"></div></div>
        </div>
        <div style="margin-top:14px; display:flex; gap:8px;">
          <button class="btn-primary" style="font-size:12px;padding:8px 14px;" onclick="abonarMeta(${meta.id})">💰 Abonar</button>
          <button class="btn-secondary" style="font-size:12px;padding:8px 14px;" onclick="eliminarMeta(${meta.id})">🗑 Eliminar</button>
        </div>
      </div>
    `;
  }).join('');
}

function abonarMeta(id) {
  const monto = prompt('¿Cuánto deseas abonar? (en pesos)');
  if (!monto || isNaN(monto)) return;
  const metasData = getMetasData();
  const meta = metasData.find(m => m.id === id);
  if (meta) {
    meta.actual = Math.min(meta.objetivo, (meta.actual || 0) + parseFloat(monto));
    renderMetas();
    showToast('Abono registrado exitosamente', 'success');
  }
}

function eliminarMeta(id) {
  if (!confirm('¿Eliminar esta meta?')) return;
  metas = getMetasData().filter(m => m.id !== id);
  renderMetas();
  showToast('Meta eliminada', 'default');
}



// ─── GRUPOS ───
async function loadGrupos() {
  try {
    grupos = (await apiFetch('/api/grupos')).map(g => ({
      id: g.id,
      nombre: g.nombre,
      descripcion: g.descripcion || '',
      objetivo: g.objetivo || 0,
      actual: g.actual || 0,
      miAporte: g.miAporte || 0,
      miembros: g.miembros || 0,
    }));
  } catch (error) {
    console.warn('No se pudo cargar grupos:', error.message);
    grupos = [];
  }
}

async function createGrupo(payload) {
  const result = await apiFetch('/api/grupos', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
  grupos.unshift({
    id: result.id,
    nombre: result.nombre,
    descripcion: result.descripcion || '',
    objetivo: result.objetivo || 0,
    actual: result.actual || 0,
    miAporte: result.miAporte || 0,
    miembros: result.miembros || 0,
  });
  return result;
}

function getGruposData() {
  return grupos;
}

function renderGrupos() {
  const list = document.getElementById('grupos-list');
  if (!list) return;
  const gruposData = getGruposData();
  const kpiGrupos = document.getElementById('kpi-grupos');
  if (kpiGrupos) kpiGrupos.textContent = gruposData.length;

  list.innerHTML = gruposData.map(g => {
    const pct = Math.min(100, Math.round((g.actual / g.objetivo) * 100));
    return `
      <div class="group-card">
        <div class="group-header">
          <div class="group-name">${g.nombre}</div>
          <span class="group-members">${g.miembros} miembros</span>
        </div>
        <div class="group-desc">${g.descripcion}</div>
        <div class="progress-wrap">
          <div class="progress-labels">
            <span>Progreso <strong>${pct}%</strong></span>
            <span>$${g.objetivo.toLocaleString('es-CO')}</span>
          </div>
          <div class="progress-bar"><div class="progress-fill" style="width:${pct}%"></div></div>
          <div class="progress-labels" style="margin-top:4px">
            <span>$${g.actual.toLocaleString('es-CO')}</span>
          </div>
        </div>
        <div class="group-aporte">Mi aporte: <span>$${g.miAporte.toLocaleString('es-CO')}</span></div>
        <div class="btn-group">
          <button class="btn-primary" style="font-size:12px;padding:8px 14px;" onclick="aportar(${g.id})">💵 Aportar</button>
          <button class="btn-secondary" style="font-size:12px;padding:8px 14px;" onclick="verDetalle(${g.id})">Ver Detalle</button>
        </div>
      </div>
    `;
  }).join('');
}

async function createAporte(id_grupo, monto) {
  const result = await apiFetch('/api/grupos/aportes', {
    method: 'POST',
    body: JSON.stringify({ id_grupo, monto }),
  });
  return result;
}

function aportar(id) {
  const monto = prompt('¿Cuánto deseas aportar? (en pesos)');
  if (!monto || isNaN(monto)) return;
  const gruposData = getGruposData();
  const g = gruposData.find(x => x.id === id);
  if (!g) return;

  createAporte(id, parseFloat(monto))
    .then(() => {
      g.actual = Math.min(g.objetivo, (g.actual || 0) + parseFloat(monto));
      g.miAporte = (g.miAporte || 0) + parseFloat(monto);
      renderGrupos();
      showToast('Aporte registrado exitosamente', 'success');
    })
    .catch(error => {
      showToast('No se pudo guardar el aporte: ' + error.message, 'error');
    });
}

function verDetalle(id) {
  const gruposData = getGruposData();
  const g = gruposData.find(x => x.id === id);
  if (!g) return;
  const panel = document.getElementById('tab-detalle-grupo');
  if (panel) {
    panel.innerHTML = `
      <div class="card">
        <h3 style="font-size:18px;font-weight:700;margin-bottom:4px">${g.nombre}</h3>
        <p style="color:var(--text-muted);font-size:13px;margin-bottom:20px">${g.descripcion}</p>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px">
          <div style="text-align:center;padding:16px;background:var(--bg);border-radius:10px">
            <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px">OBJETIVO</div>
            <div style="font-weight:700;font-size:18px;font-family:var(--mono)">$${g.objetivo.toLocaleString('es-CO')}</div>
          </div>
          <div style="text-align:center;padding:16px;background:var(--success-light);border-radius:10px">
            <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px">RECAUDADO</div>
            <div style="font-weight:700;font-size:18px;font-family:var(--mono);color:var(--success)">$${g.actual.toLocaleString('es-CO')}</div>
          </div>
          <div style="text-align:center;padding:16px;background:var(--primary-light);border-radius:10px">
            <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px">MI APORTE</div>
            <div style="font-weight:700;font-size:18px;font-family:var(--mono);color:var(--primary)">$${g.miAporte.toLocaleString('es-CO')}</div>
          </div>
        </div>
        <div class="progress-wrap">
          <div class="progress-labels"><span>Progreso del grupo</span><span>${Math.round((g.actual/g.objetivo)*100)}%</span></div>
          <div class="progress-bar"><div class="progress-fill" style="width:${Math.min(100,Math.round((g.actual/g.objetivo)*100))}%"></div></div>
        </div>
        <div style="margin-top:16px">
          <p style="font-size:13px;color:var(--text-muted)">👥 ${g.miembros} miembros participando</p>
          <p style="font-size:13px;color:var(--text-muted);margin-top:4px">💰 Cuota sugerida por miembro: $${Math.round(g.objetivo/g.miembros).toLocaleString('es-CO')}</p>
        </div>
      </div>
    `;
    // activar tab detalle
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelector('[data-tab="tab-detalle-grupo"]')?.classList.add('active');
    panel.classList.add('active');
  }
}



// ─── FILTROS FINANZAS ───
function initFiltros() {
  const filCat = document.getElementById('fil-categoria');
  const filTipo = document.getElementById('fil-tipo');
  const applyFilter = () => renderTransactions({
    categoria: filCat ? filCat.value : 'todas',
    tipo: filTipo ? filTipo.value : 'todos'
  });
  if (filCat) filCat.addEventListener('change', applyFilter);
  if (filTipo) filTipo.addEventListener('change', applyFilter);
}

// ─── DASHBOARD ACTIVIDAD RECIENTE ───
function renderDashboardActivity() {
  const list = document.getElementById('dashboard-activity');
  if (!list) return;
  const txs = getTransactions().slice(0, 4);
  list.innerHTML = txs.map(tx => `
    <div class="activity-item">
      <div class="activity-icon ${tx.tipo === 'ingreso' ? 'income' : 'expense'}">
        ${tx.tipo === 'ingreso' ? '📈' : '💸'}
      </div>
      <div class="activity-info">
        <div class="activity-name">${tx.concepto}</div>
        <div class="activity-date">${tx.fecha}</div>
      </div>
      <div class="activity-amount ${tx.tipo === 'ingreso' ? 'pos' : 'neg'}">
        ${tx.tipo === 'ingreso' ? '+' : '-'}$${tx.monto.toLocaleString('es-CO')}
      </div>
    </div>
  `).join('');
}

function renderDashboardKPIs() {
  const txs = getTransactions();
  const ingresos = txs.filter(t => t.tipo === 'ingreso').reduce((s, t) => s + t.monto, 0);
  const egresos = txs.filter(t => t.tipo === 'egreso').reduce((s, t) => s + t.monto, 0);
  const balance = ingresos - egresos;
  const metasData = getMetasData();
  const gruposData = getGruposData();

  const fmt = n => '$' + n.toLocaleString('es-CO');
  const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };

  set('dash-balance', fmt(balance));
  set('dash-gastos', fmt(egresos));
  set('dash-metas', metasData.length);
  set('dash-grupos', gruposData.length);
}

// ─── INIT GENERAL ───
document.addEventListener('DOMContentLoaded', async () => {
  renderHeader();
  initLogout();
  initTabs();
  initModals();
  initFormBindings();
  await loadTransactions();
  await loadMetas();
  await loadGrupos();
  renderTransactions();
  renderKPIs();
  renderMetas();
  renderGrupos();
  renderDashboardActivity();
  renderDashboardKPIs();
  initFiltros();

  // Nombre de bienvenida en dashboard
  const session = getSession();
  const bienvenido = document.getElementById('bienvenido-nombre');
  if (bienvenido && session) bienvenido.textContent = session.nombre;

  // Avatar perfil
  if (session) {
    const avatarPerfil = document.getElementById('avatar-perfil');
    const nombrePerfil = document.getElementById('nombre-perfil');
    const emailPerfil = document.getElementById('email-perfil');
    const rolPerfil = document.getElementById('rol-perfil');
    if (avatarPerfil) avatarPerfil.textContent = session.nombre.charAt(0);
    if (nombrePerfil) nombrePerfil.textContent = session.nombre;
    if (emailPerfil) emailPerfil.textContent = session.email;
    if (rolPerfil) rolPerfil.textContent = session.rol;
  }

  // Toggle password
  document.querySelectorAll('.toggle-pass').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.target);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      btn.textContent = input.type === 'password' ? '👁' : '🙈';
    });
  });
});
