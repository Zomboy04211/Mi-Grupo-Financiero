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
  <title>Grupos — Mi Grupo Financiero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
   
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
        <div class="name">{{ session('usuario.nombre') ?? 'Usuario' }}</div>
        <div class="email">{{ session('usuario.correo') ?? '' }}</div>
      </div>
      <div class="user-avatar">{{ strtoupper(substr(session('usuario.nombre') ?? 'U',0,1)) }}</div>
      <span class="badge-role">{{ session('usuario.rol_id') ?? '' }}</span>
      <a href="/logout" class="btn-logout" title="Cerrar sesión">→</a>
    </div>
  </header>

  <!-- SIDEBAR -->
  <aside class="app-sidebar">
    <a href="/dashboard" class="nav-item">
      <span class="icon">⊙</span> Dashboard
    </a>
    <a href="/perfil" class="nav-item">
      <span class="icon">◯</span> Mi Perfil
    </a>
    <a href="/finanzas" class="nav-item">
      <span class="icon">＄</span> Finanzas
    </a>
    <a href="/grupos" class="nav-item active">
      <span class="icon">⊕</span> Grupos
    </a>
  </aside>

  <!-- MAIN -->
  <main class="app-main">

    <!-- Header -->
    <div class="section-header">
      <div>
        <div class="section-title">Fondos Compartidos</div>
        <div class="section-subtitle">Gestiona tus grupos de ahorro colectivo</div>
      </div>
      <button class="btn-primary" onclick="openModal('modal-grupo')">＋ Crear Grupo</button>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="tab-mis-grupos">Mis Grupos</button>
      <button class="tab-btn" data-tab="tab-detalle-grupo">Detalle del Grupo</button>
    </div>

    <!-- Tab Mis Grupos -->
    <div id="tab-mis-grupos" class="tab-panel active">

      <!-- Resumen rápido -->
      <div class="kpi-grid" style="margin-bottom:20px">
        <div class="kpi-card">
          <div class="kpi-label">Grupos activos <span class="kpi-icon">👥</span></div>
          <div class="kpi-value blue" id="kpi-grupos-total">0</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Total aportado <span class="kpi-icon">💵</span></div>
          <div class="kpi-value green" id="kpi-total-aportado">$0</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Objetivo total <span class="kpi-icon">🎯</span></div>
          <div class="kpi-value purple" id="kpi-objetivo-total">$0</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Progreso global <span class="kpi-icon">📊</span></div>
          <div class="kpi-value" id="kpi-progreso-global" style="color:var(--warning)">0%</div>
        </div>
      </div>

      <!-- Lista de grupos -->
      <div id="grupos-list">
        <p style="color:var(--text-muted);font-size:13px;">Cargando grupos...</p>
      </div>

    </div>

    <!-- Tab Detalle del Grupo -->
    <div id="tab-detalle-grupo" class="tab-panel">
      <div class="card" style="text-align:center;padding:48px 24px">
        <div style="font-size:48px;margin-bottom:16px">👥</div>
        <div style="font-size:16px;font-weight:600;margin-bottom:8px">Selecciona un grupo</div>
        <p style="font-size:13px;color:var(--text-muted)">
          Haz clic en "Ver Detalle" en cualquiera de tus grupos para ver la información completa.
        </p>
      </div>
    </div>

  </main>
</div>

<!-- MODAL: Crear Grupo -->
<div class="modal-overlay" id="modal-grupo">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Crear Nuevo Grupo</div>
      <button class="modal-close">✕</button>
    </div>
    <form id="form-nuevo-grupo" novalidate>
      <div class="campo">
        <label>Nombre del grupo</label>
        <input type="text" id="g-nombre" placeholder="Ej: Viaje Familia 2025">
      </div>
      <div class="campo">
        <label>Descripción</label>
        <input type="text" id="g-desc" placeholder="Objetivo del fondo compartido">
      </div>
      <div class="campo">
        <label>Monto objetivo (COP)</label>
        <input type="number" id="g-objetivo" placeholder="0" min="0">
      </div>
      <div class="campo">
        <label>Número de miembros</label>
        <input type="number" id="g-miembros" placeholder="Ej: 4" min="2" max="20">
      </div>
      <button type="submit" class="btn-primary">Crear Grupo</button>
    </form>
  </div>
</div>

<!-- MODAL: Aportar -->
<div class="modal-overlay" id="modal-aportar">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Registrar Aporte</div>
      <button class="modal-close">✕</button>
    </div>
    <div class="campo">
      <label>Monto a aportar (COP)</label>
      <input type="number" id="aporte-monto" placeholder="0" min="0">
    </div>
    <button class="btn-primary" onclick="confirmarAporte()">Confirmar Aporte</button>
  </div>
</div>

 <script src="{{ asset('js/script.js') }}"></script>
<script>
  // KPIs grupales
  function renderGruposKPIs() {
    const grupos = typeof getGruposData === 'function' ? getGruposData() : [];
    const totalAportado = grupos.reduce((s, g) => s + (g.miAporte || 0), 0);
    const totalObjetivo = grupos.reduce((s, g) => s + (g.objetivo || 0), 0);
    const totalActual = grupos.reduce((s, g) => s + (g.actual || 0), 0);
    const pctGlobal = totalObjetivo > 0 ? Math.round((totalActual / totalObjetivo) * 100) : 0;

    const fmt = n => '$' + n.toLocaleString('es-CO');
    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };

    set('kpi-grupos-total', grupos.length);
    set('kpi-total-aportado', fmt(totalAportado));
    set('kpi-objetivo-total', fmt(totalObjetivo));
    set('kpi-progreso-global', pctGlobal + '%');
  }

  document.addEventListener('DOMContentLoaded', renderGruposKPIs);
</script>
</body>
</html>
