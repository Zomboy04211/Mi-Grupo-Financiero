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
    <title>Dashboard - Mi Grupo Financiero</title>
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

        <a href="/dashboard" class="nav-item active">
            <span class="icon">⊙</span> Dashboard
        </a>

        <a href="/perfil" class="nav-item">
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

        <div style="margin-bottom:24px;">
            <h1 style="font-size:22px;font-weight:700;">
                ¡Bienvenido,
                {{ session('usuario.nombre') ?? 'Usuario' }}! 👋
            </h1>

            <p style="color:var(--text-muted);font-size:14px;margin-top:4px;">
                Aquí tienes un resumen de tu actividad financiera
            </p>
        </div>

        <!-- KPIs -->
        <div class="kpi-grid">

            <div class="kpi-card">
                <div class="kpi-label">
                    Balance Total
                    <span class="kpi-icon">💲</span>
                </div>

                <div class="kpi-value green">
                    $0
                </div>

                <div class="kpi-sub">
                    Balance acumulado
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">
                    Gastos del Mes
                    <span class="kpi-icon">📉</span>
                </div>

                <div class="kpi-value red">
                    $0
                </div>

                <div class="kpi-sub">
                    Gastos registrados
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">
                    Metas Activas
                    <span class="kpi-icon">🎯</span>
                </div>

                <div class="kpi-value blue">
                    0
                </div>

                <div class="kpi-sub">
                    Metas en progreso
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">
                    Grupos
                    <span class="kpi-icon">👥</span>
                </div>

                <div class="kpi-value purple">
                    0
                </div>

                <div class="kpi-sub">
                    Fondos compartidos
                </div>
            </div>

        </div>

        <!-- ACCIONES -->
        <div class="grid-2">

            <div class="card">

                <div class="card-title">
                    Acciones Rápidas
                </div>

                <div class="card-subtitle">
                    Realiza operaciones frecuentes
                </div>

                <div class="quick-actions-grid">

                    <a href="/finanzas" class="quick-btn">
                        💵 Nuevo Ingreso
                    </a>

                    <a href="/finanzas" class="quick-btn">
                        💸 Nuevo Gasto
                    </a>

                    <a href="/finanzas" class="quick-btn">
                        🎯 Nueva Meta
                    </a>

                    <a href="/grupos" class="quick-btn">
                        👥 Crear Grupo
                    </a>

                </div>

            </div>

            <div class="card">

                <div class="card-title">
                    Actividad Reciente
                </div>

                <div class="card-subtitle">
                    Últimos movimientos
                </div>

                <div id="dashboard-activity">

                    <p style="color:var(--text-muted);font-size:13px;">
                        No hay movimientos registrados.
                    </p>

                </div>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

