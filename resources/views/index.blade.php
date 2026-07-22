<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Grupo Financiero — Tu futuro financiero comienza aquí</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gestiona tus finanzas personales y grupales. Ingresos, egresos, metas de ahorro y fondos compartidos en un solo lugar.">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

<!-- NAV -->
<nav class="landing-nav">
  <div class="header-brand">
    <div class="brand-icon">💲</div>
    Mi Grupo Financiero
  </div>
  <ul class="landing-nav-links">
    <li><a href="#caracteristicas">Características</a></li>
    <li><a href="#como-funciona">Cómo funciona</a></li>
    <li><a href="#planes">Planes</a></li>
  </ul>
  <div class="landing-nav-actions">
    <a href="/login" class="btn-secondary" style="padding:9px 18px;font-size:13px;">Iniciar Sesión</a>
    <a href="/login#registro" class="btn-primary" style="padding:9px 18px;font-size:13px;">Crear Cuenta →</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="hero-content">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      App financiera líder en Colombia 2026
    </div>
    <h1>
      Tu futuro financiero<br>
      <span class="t-cyan">comienza</span>
      <span class="t-purple"> aquí</span>
    </h1>
    <p class="hero-sub">
      Controla tus ingresos, gastos y metas de ahorro. Crea fondos compartidos con familia o amigos. Todo en un solo lugar, seguro y fácil.
    </p>
    <div class="hero-ctas">
      <a href="/login#registro" class="btn-hero-primary">Comenzar Gratis →</a>
      <a href="#caracteristicas" class="btn-hero-secondary">▷ Ver cómo funciona</a>
    </div>

    <!-- Stats bar -->
    <div class="stats-bar">
      <div class="stats-bar-item">
        <div class="s-val cyan">+5K</div>
        <div class="s-label">Usuarios activos</div>
      </div>
      <div class="stats-bar-item">
        <div class="s-val purple">$2.8B</div>
        <div class="s-label">COP gestionados</div>
      </div>
      <div class="stats-bar-item">
        <div class="s-val green">98%</div>
        <div class="s-label">Satisfacción</div>
      </div>
    </div>
  </div>
</section>

<!-- CARACTERÍSTICAS -->
<section id="caracteristicas" class="landing-section">
  <p style="text-align:center;color:var(--cyan);font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">HERRAMIENTAS</p>
  <h2 class="landing-section-title">Todo lo que necesitas para<br><span class="t-cyan">controlar tu dinero</span></h2>
  <p class="landing-section-sub">Herramientas poderosas para finanzas personales y grupales, diseñadas para familias colombianas.</p>

  <div class="features-landing">
    <div class="feature-card">
      <span class="feature-card-icon">💸</span>
      <h3>Ingresos y Egresos</h3>
      <p>Registra todas tus transacciones con categorías, fechas y etiquetas. Historial completo y filtros avanzados.</p>
    </div>
    <div class="feature-card">
      <span class="feature-card-icon">🎯</span>
      <h3>Metas de Ahorro</h3>
      <p>Crea objetivos financieros con montos y fechas. Realiza abonos y monitorea tu progreso en tiempo real.</p>
    </div>
    <div class="feature-card">
      <span class="feature-card-icon">👥</span>
      <h3>Fondos Compartidos</h3>
      <p>Organiza cadenas financieras grupales. Cada miembro aporta y todos ven el progreso del fondo común.</p>
    </div>
    <div class="feature-card">
      <span class="feature-card-icon">📊</span>
      <h3>Reportes y Gráficos</h3>
      <p>Visualiza tus gastos por categoría con gráficas de torta y líneas de tiempo del progreso de ahorro.</p>
    </div>
    <div class="feature-card">
      <span class="feature-card-icon">🔔</span>
      <h3>Alertas Inteligentes</h3>
      <p>Recibe notificaciones cuando una meta esté próxima, o cuando un miembro del grupo realice un aporte.</p>
    </div>
    <div class="feature-card">
      <span class="feature-card-icon">🛡️</span>
      <h3>Seguridad Total</h3>
      <p>Tus datos protegidos con cifrado. Control de acceso por roles: administrador y usuario estándar.</p>
    </div>
  </div>
</section>

<!-- CÓMO FUNCIONA -->
<section id="como-funciona" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:80px 0;">
  <div style="max-width:1200px;margin:0 auto;padding:0 48px;">
    <p style="text-align:center;color:var(--purple);font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">PROCESO</p>
    <h2 class="landing-section-title" style="margin-bottom:10px;">Empieza en <span class="t-purple">3 pasos</span></h2>
    <p class="landing-section-sub">Sin complicaciones. Sin tarjeta de crédito. Comienza hoy mismo.</p>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:900px;margin:0 auto;">
      <div style="text-align:center;padding:32px 24px;">
        <div style="width:56px;height:56px;border-radius:50%;background:var(--cyan-dim);border:2px solid rgba(0,229,255,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:22px;font-weight:900;color:var(--cyan);font-family:var(--mono);">01</div>
        <h3 style="font-size:16px;font-weight:800;margin-bottom:8px;">Crea tu cuenta</h3>
        <p style="font-size:13px;color:var(--text-muted);line-height:1.6;">Regístrate gratis en menos de un minuto. Solo necesitas tu correo y una contraseña.</p>
      </div>
      <div style="text-align:center;padding:32px 24px;position:relative;">
        <div style="position:absolute;top:50px;left:-12px;right:-12px;height:1px;background:linear-gradient(90deg,transparent,var(--border-2),transparent);"></div>
        <div style="width:56px;height:56px;border-radius:50%;background:var(--purple-dim);border:2px solid rgba(180,77,255,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:22px;font-weight:900;color:var(--purple);font-family:var(--mono);position:relative;z-index:1;">02</div>
        <h3 style="font-size:16px;font-weight:800;margin-bottom:8px;">Registra tus finanzas</h3>
        <p style="font-size:13px;color:var(--text-muted);line-height:1.6;">Añade tus ingresos, gastos y crea metas de ahorro personalizadas con fechas límite.</p>
      </div>
      <div style="text-align:center;padding:32px 24px;">
        <div style="width:56px;height:56px;border-radius:50%;background:var(--green-dim);border:2px solid rgba(0,255,136,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:22px;font-weight:900;color:var(--green);font-family:var(--mono);">03</div>
        <h3 style="font-size:16px;font-weight:800;margin-bottom:8px;">Ahorra en grupo</h3>
        <p style="font-size:13px;color:var(--text-muted);line-height:1.6;">Invita a tu familia o amigos a un fondo compartido y alcancen sus metas juntos.</p>
      </div>
    </div>
  </div>
</section>

<!-- PREVIEW DASHBOARD (decorativo) -->
<div class="landing-section" style="padding-top:60px;padding-bottom:60px;">
  <div style="background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:24px;box-shadow:var(--shadow-lg),0 0 80px rgba(0,229,255,0.04);overflow:hidden;position:relative;">
    <!-- Mini header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:16px;border-bottom:1px solid var(--border);margin-bottom:20px;">
      <div style="display:flex;align-items:center;gap:8px;">
        <div class="brand-icon" style="width:28px;height:28px;font-size:13px;">💲</div>
        <span style="font-weight:700;font-size:13px;">Mi Grupo Financiero</span>
      </div>
      <div style="display:flex;gap:6px;">
        <div style="width:10px;height:10px;border-radius:50%;background:var(--danger-dim);border:1px solid var(--danger);"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:var(--warning-dim);border:1px solid var(--warning);"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:var(--green-dim);border:1px solid var(--green);"></div>
      </div>
    </div>
    <!-- Mini KPIs -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;">
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;margin-bottom:8px;">Balance</div>
        <div style="font-size:20px;font-weight:800;font-family:var(--mono);color:var(--green);">$4.8M</div>
      </div>
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;margin-bottom:8px;">Gastos</div>
        <div style="font-size:20px;font-weight:800;font-family:var(--mono);color:var(--danger);">$1.2M</div>
      </div>
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;margin-bottom:8px;">Metas</div>
        <div style="font-size:20px;font-weight:800;font-family:var(--mono);color:var(--cyan);">3</div>
      </div>
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;margin-bottom:8px;">Grupos</div>
        <div style="font-size:20px;font-weight:800;font-family:var(--mono);color:var(--purple);">2</div>
      </div>
    </div>
    <!-- Mini progress bars -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:10px;">
          <span style="font-weight:600;">Vacaciones 2026</span><span style="color:var(--cyan);font-family:var(--mono);font-weight:700;">68%</span>
        </div>
        <div class="progress-bar"><div class="progress-fill" style="width:68%"></div></div>
        <div style="font-size:10px;color:var(--text-muted);margin-top:6px;">$3.4M / $5M</div>
      </div>
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px;">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:10px;">
          <span style="font-weight:600;">Fondo Familia</span><span style="color:var(--purple);font-family:var(--mono);font-weight:700;">35%</span>
        </div>
        <div class="progress-bar"><div class="progress-fill purple" style="width:35%"></div></div>
        <div style="font-size:10px;color:var(--text-muted);margin-top:6px;">$7M / $20M</div>
      </div>
    </div>
  </div>
</div>

<!-- PLANES -->
<section id="planes" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:80px 0;">
  <div style="max-width:1200px;margin:0 auto;padding:0 48px;">
    <p style="text-align:center;color:var(--green);font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">ACCESO</p>
    <h2 class="landing-section-title" style="margin-bottom:10px;">Comienza <span class="t-green">gratis</span> hoy</h2>
    <p class="landing-section-sub">Sin costo. Sin compromisos. Acceso completo a todas las funcionalidades.</p>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;max-width:900px;margin:0 auto;">
      <!-- Básico -->
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);padding:28px;">
        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:6px;">BÁSICO</div>
        <div style="font-size:28px;font-weight:900;margin-bottom:4px;">Personal</div>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid var(--border);">Para gestión individual</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Ingresos y egresos</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Metas de ahorro</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Reportes básicos</li>
        </ul>
        <a href="/login#registro" class="btn-secondary" style="width:100%;justify-content:center;padding:11px;">Comenzar Gratis</a>
      </div>
      <!-- Familiar (Popular) -->
      <div style="background:var(--surface-2);border:1px solid var(--cyan);border-radius:var(--radius);padding:28px;box-shadow:var(--glow-cyan);position:relative;">
        <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,var(--cyan),var(--blue));color:#080b14;font-size:10px;font-weight:800;padding:4px 14px;border-radius:20px;white-space:nowrap;">MÁS POPULAR</div>
        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--cyan);margin-bottom:6px;">FAMILIAR</div>
        <div style="font-size:28px;font-weight:900;margin-bottom:4px;">Grupal</div>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid var(--border);">Para grupos y familias</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Todo lo del plan Personal</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Fondos compartidos</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Hasta 10 miembros</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--cyan);font-size:10px;">✦</span>Gráficos avanzados</li>
        </ul>
        <a href="/login#registro" class="btn-primary" style="width:100%;justify-content:center;padding:11px;">Crear Cuenta →</a>
      </div>
      <!-- Empresarial -->
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);padding:28px;">
        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--purple);margin-bottom:6px;">EMPRESARIAL</div>
        <div style="font-size:28px;font-weight:900;margin-bottom:4px;">Admin</div>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid var(--border);">Gestión completa multi-grupo</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--purple);font-size:10px;">✦</span>Todo lo anterior</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--purple);font-size:10px;">✦</span>Panel de administración</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--purple);font-size:10px;">✦</span>Grupos ilimitados</li>
          <li style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;"><span style="color:var(--purple);font-size:10px;">✦</span>Exportar reportes</li>
        </ul>
        <a href="/login" class="btn-purple" style="width:100%;justify-content:center;padding:11px;">Solicitar Acceso</a>
      </div>
    </div>
  </div>
</section>



<!-- CTA FINAL -->
<div class="cta-section">
  <h2>¿Listo para tomar el <span class="t-cyan">control</span><br>de tus finanzas?</h2>
  <p>Únete a miles de colombianos que ya gestionan su dinero de forma inteligente.</p>
  <a href="/login#registro" class="btn-hero-primary" style="display:inline-flex;">Crear mi cuenta gratis →</a>
</div>

<!-- FOOTER -->
<footer class="landing-footer">
  <div style="display:flex;align-items:center;gap:8px;">
    <div class="brand-icon" style="width:24px;height:24px;font-size:12px;">💲</div>
    <span style="font-weight:700;">Mi Grupo Financiero</span>
  </div>
  <span>© 2026 Mi Grupo Financiero. Todos los derechos reservados.</span>
  <div style="display:flex;gap:20px;">
    <a href="#" style="color:var(--text-muted);font-size:12px;transition:color 0.18s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text-muted)'">Privacidad</a>
    <a href="#" style="color:var(--text-muted);font-size:12px;transition:color 0.18s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text-muted)'">Términos</a>
    <a href="/login" style="color:var(--cyan);font-size:12px;font-weight:600;">Ingresar →</a>
  </div>
</footer>

</body>
</html>
