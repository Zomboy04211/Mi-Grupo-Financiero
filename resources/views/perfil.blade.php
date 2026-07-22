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
  <title>Mi Perfil — Mi Grupo Financiero</title>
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
        <div id="header-name" class="name">{{ session('usuario.nombre') ?? 'Usuario' }}</div>
        <div id="header-email" class="email">{{ session('usuario.correo') ?? '' }}</div>
      </div>
      <div id="header-avatar" class="user-avatar">{{ strtoupper(substr(session('usuario.nombre') ?? 'U',0,1)) }}</div>
      <span id="header-role" class="badge-role">{{ session('usuario.rol_id') ?? '' }}</span>
      <a href="/logout" class="btn-logout" title="Cerrar sesión">→</a>
    </div>
  </header>

  <!-- SIDEBAR -->
  <aside class="app-sidebar">
    <a href="/dashboard" class="nav-item">
      <span class="icon">⊙</span> Dashboard
    </a>
    <a href="/perfil" class="nav-item active">
      <span class="icon">◯</span> Mi Perfil
    </a>
    <a href="/finanzas" class="nav-item">
      <span class="icon">＄</span> Finanzas
    </a>
    <a href="/grupos" class="nav-item">
      <span class="icon">⊕</span> Grupos
    </a>
  </aside>

  <!-- MAIN -->
  <main class="app-main">

    <!-- Avatar y nombre -->
    <div class="profile-avatar-wrap">
      <div class="avatar-lg">{{ strtoupper(substr(session('usuario.nombre') ?? 'U',0,1)) }}</div>
      <div class="profile-info">
        <div class="profile-name">{{ session('usuario.nombre') ?? 'Usuario' }}</div>
        <div class="profile-email">{{ session('usuario.correo') ?? '' }}</div>
        <span class="badge-role">{{ session('usuario.rol_id') ?? '' }}</span>
      </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="tab-perfil">Perfil</button>
      <button class="tab-btn" data-tab="tab-notificaciones">Notificaciones</button>
      <button class="tab-btn" data-tab="tab-seguridad">Seguridad</button>
      <button class="tab-btn" data-tab="tab-accesibilidad">Accesibilidad</button>
    </div>

    <!-- Panel Perfil -->
    <div id="tab-perfil" class="tab-panel active">
      <div class="card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px">
          <span style="font-size:16px">◯</span>
          <div>
            <div class="card-title" style="margin-bottom:0">Información Personal</div>
            <div class="card-subtitle" style="margin-bottom:0">Actualiza tu información personal y de contacto</div>
          </div>
        </div>
        <hr style="border:none;border-top:1px solid var(--border);margin:16px 0 20px">
        <form id="form-perfil" novalidate>
          <div class="form-grid">
            <div class="campo">
              <label>Nombre Completo</label>
              <input type="text" id="p-nombre" placeholder="Tu nombre" value="{{ session('usuario.nombre') ?? '' }}">
            </div>
            <div class="campo">
              <label>Email</label>
              <input type="email" id="p-email" placeholder="tu@email.com" value="{{ session('usuario.correo') ?? '' }}">
            </div>
            <div class="campo">
              <label>Teléfono</label>
              <input type="tel" id="p-telefono" placeholder="+573001234567" value="{{ session('usuario.telefono') ?? '' }}">
            </div>
            <div class="campo">
              <label>Rol</label>
              <input type="text" id="p-rol" disabled value="{{ session('usuario.rol_id') ?? '' }}">
            </div>
          </div>
          <div style="margin-top:20px">
            <button type="submit" class="btn-primary">Guardar Cambios</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Panel Notificaciones -->
    <div id="tab-notificaciones" class="tab-panel">
      <div class="card">
        <div class="card-title">Notificaciones</div>
        <div class="card-subtitle">Configura cómo y cuándo recibirás alertas</div>
        <div style="display:flex;flex-direction:column;gap:16px;margin-top:8px">
          <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--bg);border-radius:var(--radius-sm);cursor:pointer">
            <div>
              <div style="font-weight:600;font-size:16px">Alertas de transacciones</div>
              <div style="font-size:14px;color:var(--text-muted)">Recibe una notificación al registrar ingresos o egresos</div>
            </div>
            <input type="checkbox" checked style="width:18px;height:18px;accent-color:var(--primary)">
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--bg);border-radius:var(--radius-sm);cursor:pointer">
            <div>
              <div style="font-weight:600;font-size:16px">Recordatorios de metas</div>
              <div style="font-size:14px;color:var(--text-muted)">Avisos cuando una meta esté próxima a su fecha límite</div>
            </div>
            <input type="checkbox" checked style="width:18px;height:18px;accent-color:var(--primary)">
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--bg);border-radius:var(--radius-sm);cursor:pointer">
            <div>
              <div style="font-weight:600;font-size:16px">Aportes grupales</div>
              <div style="font-size:14px;color:var(--text-muted)">Notificación cuando un miembro realice un aporte</div>
            </div>
            <input type="checkbox" style="width:18px;height:18px;accent-color:var(--primary)">
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--bg);border-radius:var(--radius-sm);cursor:pointer">
            <div>
              <div style="font-weight:600;font-size:16px">Resumen mensual</div>
              <div style="font-size:14px;color:var(--text-muted)">Recibe un resumen de tus finanzas cada mes</div>
            </div>
            <input type="checkbox" checked style="width:18px;height:18px;accent-color:var(--primary)">
          </label>
        </div>
        <button class="btn-primary" style="margin-top:20px" onclick="showToast('Preferencias guardadas','success')">Guardar preferencias</button>
      </div>
    </div>

    <!-- Panel Seguridad -->
    <div id="tab-seguridad" class="tab-panel">
      <div class="card">
        <div class="card-title">Seguridad</div>
        <div class="card-subtitle">Actualiza tu contraseña y opciones de seguridad</div>
        <hr style="border:none;border-top:1px solid var(--border);margin:16px 0 20px">
        <form id="form-seguridad" novalidate>
          <div style="display:flex;flex-direction:column;gap:14px;max-width:400px">
            <div class="campo">
              <label>Contraseña actual</label>
              <div class="password-wrap" style="position:relative">
                <input type="password" id="pass-actual" placeholder="••••••••" style="width:100%;padding-right:44px">
                <button type="button" class="toggle-pass" data-target="pass-actual" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;font-size:16px;cursor:pointer;color:var(--text-muted)">👁</button>
              </div>
            </div>
            <div class="campo">
              <label>Nueva contraseña</label>
              <div class="password-wrap" style="position:relative">
                <input type="password" id="pass-nueva" placeholder="Mínimo 6 caracteres" style="width:100%;padding-right:44px">
                <button type="button" class="toggle-pass" data-target="pass-nueva" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;font-size:16px;cursor:pointer;color:var(--text-muted)">👁</button>
              </div>
            </div>
            <div class="campo">
              <label>Confirmar nueva contraseña</label>
              <input type="password" id="pass-confirm" placeholder="Repite la nueva contraseña">
            </div>
            <button type="submit" class="btn-primary">Cambiar contraseña</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Panel Accesibilidad -->
    <div id="tab-accesibilidad" class="tab-panel">
      <div class="card">
        <div class="card-title">Accesibilidad</div>
        <div class="card-subtitle">Personaliza la experiencia de la aplicación</div>
        <div style="display:flex;flex-direction:column;gap:16px;margin-top:16px">
          <div style="padding:16px;background:var(--bg);border-radius:var(--radius-sm)">
            <div style="font-weight:600;font-size:13px;margin-bottom:8px">Tamaño de fuente</div>
            <div style="display:flex;gap:8px">
              <button onclick="document.body.style.fontSize='13px'" class="btn-secondary" style="font-size:12px;padding:7px 14px">Pequeño</button>
              <button onclick="document.body.style.fontSize='14px'" class="btn-primary" style="font-size:12px;padding:7px 14px">Normal</button>
              <button onclick="document.body.style.fontSize='16px'" class="btn-secondary" style="font-size:12px;padding:7px 14px">Grande</button>
            </div>
          </div>
          <div style="padding:16px;background:var(--bg);border-radius:var(--radius-sm)">
            <div style="font-weight:600;font-size:13px;margin-bottom:8px">Moneda de visualización</div>
            <select style="padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:var(--font);font-size:13px;background:white;outline:none">
              <option>COP — Peso colombiano ($)</option>
              <option>USD — Dólar americano (US$)</option>
              <option>EUR — Euro (€)</option>
            </select>
          </div>
          <button class="btn-primary" onclick="showToast('Configuración guardada','success')">Guardar cambios</button>
        </div>
      </div>
    </div>

  </main>
</div>

<script src="{{ asset('js/script.js') }}"></script>
<script>
  // Seguridad
  document.getElementById('form-seguridad').addEventListener('submit', e => {
    e.preventDefault();
    const nueva = document.getElementById('pass-nueva').value;
    const confirm = document.getElementById('pass-confirm').value;
    if (nueva.length < 6) { showToast('La contraseña debe tener mínimo 6 caracteres.', 'error'); return; }
    if (nueva !== confirm) { showToast('Las contraseñas no coinciden.', 'error'); return; }
    showToast('Contraseña actualizada correctamente', 'success');
    document.getElementById('form-seguridad').reset();
  });
</script>
</body>
</html>
