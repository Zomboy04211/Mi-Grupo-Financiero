<?php
if (!session()->has('usuario')) {
    header("Location: /");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Finanzas — Mi Grupo Financiero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
<script src="{{ asset('js/script.js') }}"></script>
</head>
<body>
<div class="app-layout">

  <!-- HEADER -->
  <header class="app-header">
    <div class="header-brand">
      <div class="brand-icon">💲</div>
      Mi Grupo Financiero
    </div>
    <div class="header-user">
      <div class="user-info">
    <div class="name">
        {{ session('usuario.nombre') ?? 'Usuario' }}
    </div>

    <div class="email">
        {{ session('usuario.correo') ?? '' }}
    </div>
</div>

<div class="user-avatar">
    {{ strtoupper(substr(session('usuario.nombre') ?? 'U',0,1)) }}
</div>

<span class="badge-role">
    {{ session('usuario.rol_id') ?? '' }}
</span>
      <a href="/logout" class="btn-logout" title="Cerrar sesión">
    →
</a>
    </div>
  </header>

  <!-- SIDEBAR -->
  <aside class="app-sidebar">
    <a href="/dashboard" class="nav-item"><span class="icon">⊙</span> Dashboard</a>
    <a href="/perfil"    class="nav-item"><span class="icon">◯</span> Mi Perfil</a>
    <a href="/finanzas"  class="nav-item active"><span class="icon">＄</span> Finanzas</a>
    <a href="/grupos"    class="nav-item"><span class="icon">⊕</span> Grupos</a>
  </aside>

  <!-- MAIN -->
  <main class="app-main">

    <div class="section-header">
      <div>
        <div class="section-title">Finanzas Personales</div>
      </div>
      <div class="btn-group">
        <button class="btn-primary"  onclick="openModal('modal-tx')">＋ Nueva Transacción</button>
        <button class="btn-secondary" onclick="openModal('modal-meta')">🎯 Nueva Meta</button>
      </div>
    </div>

    <!-- KPIs -->
    <div class="kpi-grid">
      <div class="kpi-card green">
        <div class="kpi-label">Ingresos <span class="kpi-icon">📈</span></div>
        <div class="kpi-value green" id="kpi-ingresos">$0</div>
      </div>
      <div class="kpi-card" style="--accent:linear-gradient(90deg,transparent,var(--danger),transparent)">
        <div class="kpi-label">Gastos <span class="kpi-icon">📉</span></div>
        <div class="kpi-value red" id="kpi-egresos">$0</div>
      </div>
      <div class="kpi-card cyan">
        <div class="kpi-label">Balance <span class="kpi-icon">💲</span></div>
        <div class="kpi-value blue" id="kpi-balance">$0</div>
      </div>
      <div class="kpi-card purple">
        <div class="kpi-label">Metas Activas <span class="kpi-icon">🎯</span></div>
        <div class="kpi-value purple" id="kpi-metas">0</div>
      </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="tab-transacciones">Transacciones</button>
      <button class="tab-btn" data-tab="tab-metas">Metas de Ahorro</button>
      <button class="tab-btn" data-tab="tab-reportes">Reportes</button>
    </div>

    <!-- TAB: Transacciones -->
    <div id="tab-transacciones" class="tab-panel active">
      <div class="filters-bar">
        <div class="campo">
          <label>Categoría</label>
          <select id="fil-categoria">
            <option value="todas">Todas las categorías</option>
            <option value="Salario">Salario</option>
            <option value="Alimentación">Alimentación</option>
            <option value="Vivienda">Vivienda</option>
            <option value="Transporte">Transporte</option>
            <option value="Salud">Salud</option>
            <option value="Entretenimiento">Entretenimiento</option>
            <option value="Otros">Otros</option>
          </select>
        </div>
        <div class="campo">
          <label>Tipo</label>
          <select id="fil-tipo">
            <option value="todos">Todos</option>
            <option value="ingreso">Ingresos</option>
            <option value="egreso">Egresos</option>
          </select>
        </div>
      </div>

      <div class="card" style="padding:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
          <div class="card-title" style="margin-bottom:0">Historial de Transacciones</div>
          <div style="font-size:12px;color:var(--text-muted)" id="tx-count">0 transacciones</div>
        </div>
        <div id="tx-list"></div>
      </div>
    </div>

    <!-- TAB: Metas -->
    <div id="tab-metas" class="tab-panel">
      <div id="metas-list"></div>
    </div>

    <!-- TAB: Reportes -->
    <div id="tab-reportes" class="tab-panel">

      <!-- Stat boxes -->
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px">
        <div class="stat-box cyan">
          <div class="s-label">Ingresos Totales</div>
          <div class="s-val" id="rep-ingresos">$0</div>
        </div>
        <div class="stat-box danger">
          <div class="s-label">Gastos Totales</div>
          <div class="s-val" id="rep-gastos">$0</div>
        </div>
        <div class="stat-box green">
          <div class="s-label">Ahorro Neto</div>
          <div class="s-val" id="rep-ahorro">$0</div>
        </div>
        <div class="stat-box purple">
          <div class="s-label">Tasa de Ahorro</div>
          <div class="s-val" id="rep-tasa">0%</div>
        </div>
      </div>

      <!-- Gráficas -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

        <!-- Pie: gastos por categoría -->
        <div class="card">
          <div class="card-title">Gastos por Categoría</div>
          <div class="card-subtitle">Distribución de tus egresos</div>
          <div style="position:relative;height:280px;display:flex;align-items:center;justify-content:center;">
            <canvas id="chartPie"></canvas>
            <div id="pie-empty" style="display:none;text-align:center;color:var(--text-muted);font-size:13px;">
              <div style="font-size:36px;margin-bottom:8px;">📊</div>
              Sin egresos registrados
            </div>
          </div>
        </div>

        <!-- Line: progreso de ahorro mensual -->
        <div class="card">
          <div class="card-title">Progreso de Ahorro Mensual</div>
          <div class="card-subtitle">Evolución de tu ahorro a lo largo del tiempo</div>
          <div style="position:relative;height:280px;">
            <canvas id="chartLine"></canvas>
          </div>
        </div>

      </div>

      <!-- Barras por categoría -->
      <div class="card" style="margin-top:16px;">
        <div class="card-title">Detalle por Categoría</div>
        <div class="card-subtitle">Monto gastado en cada categoría</div>
        <div id="grafico-categorias" style="display:flex;flex-direction:column;gap:12px;margin-top:4px;"></div>
      </div>

    </div>

  </main>
</div>

<!-- MODAL: Nueva Transacción -->
<div class="modal-overlay" id="modal-tx">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Nueva Transacción</div>
      <button class="modal-close">✕</button>
    </div>
    <form id="form-nueva-tx" novalidate>
      <div class="campo"><label>Tipo</label>
        <select id="tx-tipo">
          <option value="ingreso">Ingreso</option>
          <option value="egreso">Egreso</option>
        </select>
      </div>
      <div class="campo"><label>Concepto</label>
        <input type="text" id="tx-concepto" placeholder="Ej: Salario mensual">
      </div>
      <div class="campo"><label>Monto (COP)</label>
        <input type="number" id="tx-monto" placeholder="0" min="0">
      </div>
      <div class="campo"><label>Categoría</label>
        <select id="tx-categoria">
          <option value="">Selecciona una categoría</option>
          <option value="Salario">Salario</option>
          <option value="Alimentación">Alimentación</option>
          <option value="Vivienda">Vivienda</option>
          <option value="Transporte">Transporte</option>
          <option value="Salud">Salud</option>
          <option value="Entretenimiento">Entretenimiento</option>
          <option value="Otros">Otros</option>
        </select>
      </div>
      <div class="campo"><label>Fecha</label>
        <input type="date" id="tx-fecha">
      </div>
      <button type="submit" class="btn-primary">Registrar Transacción</button>
    </form>
  </div>
</div>

<!-- MODAL: Nueva Meta -->
<div class="modal-overlay" id="modal-meta">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Nueva Meta de Ahorro</div>
      <button class="modal-close">✕</button>
    </div>
    <form id="form-nueva-meta" novalidate>
      <div class="campo"><label>Nombre de la meta</label>
        <input type="text" id="meta-nombre" placeholder="Ej: Vacaciones">
      </div>
      <div class="campo"><label>Monto objetivo (COP)</label>
        <input type="number" id="meta-objetivo" placeholder="0" min="0">
      </div>
      <div class="campo"><label>Fecha límite</label>
        <input type="date" id="meta-fecha">
      </div>
      <button type="submit" class="btn-primary">Crear Meta</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  


  document.getElementById('tx-fecha').valueAsDate = new Date();

  // Chart.js global defaults dark
  Chart.defaults.color = '#7a89a8';
  Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
  Chart.defaults.font.family = "'Outfit', sans-serif";

  const JOKER_COLORS = [
    '#00e5ff', '#b44dff', '#00ff88', '#4d79ff',
    '#ff4d6d', '#ffb800', '#7c3aed', '#06b6d4'
  ];

  let pieChart = null;
  let lineChart = null;

  function renderReportes() {
    const txs = typeof getTransactions === 'function' ? getTransactions() : [];
    const ingresos = txs.filter(t => t.tipo === 'ingreso').reduce((s, t) => s + t.monto, 0);
    const egresos  = txs.filter(t => t.tipo === 'egreso').reduce((s, t) => s + t.monto, 0);
    const ahorro   = ingresos - egresos;
    const tasa     = ingresos > 0 ? Math.round((ahorro / ingresos) * 100) : 0;

    const fmt = n => '$' + n.toLocaleString('es-CO');
    const set = (id, val) => { const el = document.getElementById(id); if(el) el.textContent = val; };
    set('rep-ingresos', fmt(ingresos));
    set('rep-gastos',   fmt(egresos));
    set('rep-ahorro',   fmt(ahorro));
    set('rep-tasa',     tasa + '%');

    // Agrupar egresos por categoría
    const cats = {};
    txs.filter(t => t.tipo === 'egreso').forEach(t => {
      cats[t.categoria] = (cats[t.categoria] || 0) + t.monto;
    });
    const catKeys = Object.keys(cats);
    const catVals = Object.values(cats);

    // ── PIE CHART ──
    const pieCanvas = document.getElementById('chartPie');
    const pieEmpty  = document.getElementById('pie-empty');
    if (catKeys.length === 0) {
      pieCanvas.style.display = 'none';
      pieEmpty.style.display  = 'block';
    } else {
      pieCanvas.style.display = 'block';
      pieEmpty.style.display  = 'none';
      if (pieChart) pieChart.destroy();
      pieChart = new Chart(pieCanvas, {
        type: 'doughnut',
        data: {
          labels: catKeys,
          datasets: [{
            data: catVals,
            backgroundColor: JOKER_COLORS.slice(0, catKeys.length),
            borderColor: '#131929',
            borderWidth: 3,
            hoverOffset: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '62%',
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                padding: 14,
                color: '#7a89a8',
                font: { size: 12, weight: '600' },
                boxWidth: 12, boxHeight: 12,
                usePointStyle: true
              }
            },
            tooltip: {
              backgroundColor: '#1a2236',
              borderColor: 'rgba(255,255,255,0.1)',
              borderWidth: 1,
              titleColor: '#f0f4ff',
              bodyColor: '#7a89a8',
              padding: 12,
              callbacks: {
                label: ctx => ` ${ctx.label}: $${ctx.raw.toLocaleString('es-CO')}`
              }
            }
          }
        }
      });
    }

    // ── LINE CHART ──
    const lineCanvas = document.getElementById('chartLine');
    const meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    // Agrupar ahorro real por mes o usar datos demo si hay pocos
    const ahorroMensual = [820000, 1050000, 480000, 1200000, 850000, 1350000, 920000, 1100000];
    const mesesLabel = meses.slice(0, ahorroMensual.length);

    if (lineChart) lineChart.destroy();
    lineChart = new Chart(lineCanvas, {
      type: 'line',
      data: {
        labels: mesesLabel,
        datasets: [{
          label: 'Ahorro Mensual',
          data: ahorroMensual,
          borderColor: '#00e5ff',
          backgroundColor: 'rgba(0,229,255,0.06)',
          borderWidth: 2.5,
          pointBackgroundColor: '#00e5ff',
          pointBorderColor: '#131929',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7,
          tension: 0.35,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {
              color: '#7a89a8',
              font: { size: 12, weight: '600' },
              usePointStyle: true, boxWidth: 12
            }
          },
          tooltip: {
            backgroundColor: '#1a2236',
            borderColor: 'rgba(0,229,255,0.2)',
            borderWidth: 1,
            titleColor: '#f0f4ff',
            bodyColor: '#00e5ff',
            padding: 12,
            callbacks: {
              label: ctx => ` $${ctx.raw.toLocaleString('es-CO')}`
            }
          }
        },
        scales: {
          x: {
            grid: { color: 'rgba(255,255,255,0.04)' },
            ticks: { color: '#7a89a8', font: { size: 11 } }
          },
          y: {
            grid: { color: 'rgba(255,255,255,0.04)' },
            ticks: {
              color: '#7a89a8', font: { size: 11 },
              callback: v => '$' + (v/1000).toFixed(0) + 'K'
            }
          }
        }
      }
    });

    // ── BARRAS CATEGORÍAS ──
    const maxVal = Math.max(...catVals, 1);
    const grafico = document.getElementById('grafico-categorias');
    if (grafico) {
      grafico.innerHTML = catKeys.length === 0
        ? '<p style="color:var(--text-muted);font-size:13px;">Sin egresos registrados.</p>'
        : catKeys.map((cat, i) => `
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;margin-bottom:6px;">
              <span style="font-weight:600;color:var(--text)">${cat}</span>
              <span style="font-family:var(--mono);font-weight:700;color:${JOKER_COLORS[i % JOKER_COLORS.length]}">$${catVals[i].toLocaleString('es-CO')}</span>
            </div>
            <div class="progress-bar">
              <div style="height:100%;width:${Math.round((catVals[i]/maxVal)*100)}%;background:${JOKER_COLORS[i % JOKER_COLORS.length]};border-radius:99px;box-shadow:0 0 10px ${JOKER_COLORS[i % JOKER_COLORS.length]}55;transition:width 0.7s cubic-bezier(0.4,0,0.2,1)"></div>
            </div>
          </div>
        `).join('');
    }
  }

  document.addEventListener('DOMContentLoaded', renderReportes);
  document.querySelector('[data-tab="tab-reportes"]')?.addEventListener('click', () => {
    setTimeout(renderReportes, 50);
  });
</script>
</body>
</html>
