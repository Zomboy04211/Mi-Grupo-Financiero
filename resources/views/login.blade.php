<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Grupo Financiero — Acceso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg);
        }

        .login-card {
            background: var(--surface);
            border-radius: 20px;
            padding: 40px 36px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 48px rgba(26,61,228,0.10), 0 2px 8px rgba(15,21,32,0.06);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-brand-icon {
            width: 56px;
            height: 56px;
            background: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 16px;
            box-shadow: 0 4px 16px rgba(26,61,228,0.25);
        }

        .login-brand h1 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .login-brand p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .login-tabs {
            display: flex;
            background: var(--bg);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 24px;
            gap: 2px;
        }

        .login-tab-btn {
            flex: 1;
            padding: 9px 8px;
            border: none;
            background: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            transition: background var(--transition), color var(--transition), box-shadow var(--transition);
            cursor: pointer;
        }

        .login-tab-btn.active {
            background: var(--surface);
            color: var(--text);
            font-weight: 600;
            box-shadow: 0 1px 4px rgba(15,21,32,0.1);
        }

        .login-panel {
            display: none;
        }

        .login-panel.active {
            display: block;
        }

        .campo {
            margin-bottom: 16px;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 44px;
        }

        .toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: var(--text-muted);
        }

        .btn-full {
            width: 100%;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            background: var(--text);
            color: rgb(102, 29, 109);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background var(--transition), transform var(--transition);
            margin-top: 4px;
            letter-spacing: 0.2px;
        }

        .btn-full:hover {
            background: var(--primary);
            transform: translateY(-1px);
        }

        .demo-users {
            margin-top: 20px;
            padding: 14px;
            background: var(--bg);
            border-radius: 8px;
            font-size: 11.5px;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .demo-users strong {
            color: var(--text);
            display: block;
            margin-bottom: 4px;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="login-brand">
        <div class="login-brand-icon">🛡️</div>
        <h1>Mi Grupo Financiero</h1>
        <p>Gestiona tus finanzas personales y grupales de forma segura</p>
    </div>

    <div class="login-tabs">
        <button class="login-tab-btn active" data-panel="panel-login">Iniciar Sesión</button>
        <button class="login-tab-btn" data-panel="registro">Registro</button>
        <button class="login-tab-btn" data-panel="panel-recuperar">Recuperar</button>
    </div>

    <div id="panel-login" class="login-panel active">

        @if(session('error'))
            <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="campo">
                <label>Correo electrónico</label>
                <input
                    type="email"
                    name="correo"
                    id="email-login"
                    placeholder="tu@email.com"
                    required
                >
            </div>

            <div class="campo">
                <label>Contraseña</label>

                <div class="password-wrap">
                    <input
                        type="password"
                        name="password"
                        id="password-login"
                        placeholder="Tu contraseña"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-pass"
                        data-target="password-login"
                    >
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-full">
                Iniciar Sesión
            </button>
        </form>

    </div>


<div id="registro" class="login-panel">

    <form method="POST" action="/registro">
        @csrf

        <div class="campo">
            <label>Documento</label>
            <input
                type="number"
                name="documento"
                placeholder="Número de documento"
                required
            >
        </div>

        <div class="campo">
            <label>Nombre Completo</label>
            <input
                type="text"
                name="nombre"
                placeholder="Nombre completo"
                required
            >
        </div>

        <div class="campo">
            <label>Correo Electrónico</label>
            <input
                type="email"
                name="correo"
                placeholder="correo@ejemplo.com"
                required
            >
        </div>

        <div class="campo">
            <label>Teléfono</label>
            <input
                type="text"
                name="telefono"
                placeholder="3001234567"
            >
        </div>

        <div class="campo">
            <label>Contraseña</label>

            <div class="password-wrap">
                <input
                    type="password"
                    name="password"
                    id="password-registro"
                    placeholder="Ingrese una contraseña"
                    required
                >

                <button
                    type="button"
                    class="toggle-pass"
                    data-target="password-registro"
                >
                    👁
                </button>
            </div>
        </div>

        <button type="submit" class="btn-full">
            Crear Cuenta
        </button>

    </form>

</div>



</div>

<script src="{{ asset('js/script.js') }}"></script>

<script>

document.querySelectorAll('.login-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {

        const target = btn.dataset.panel;

        document.querySelectorAll('.login-tab-btn')
            .forEach(b => b.classList.remove('active'));

        document.querySelectorAll('.login-panel')
            .forEach(p => p.classList.remove('active'));

        btn.classList.add('active');

        document.getElementById(target)
            .classList.add('active');
    });
});

document.querySelectorAll('.toggle-pass').forEach(btn => {

    btn.addEventListener('click', () => {

        const input = document.getElementById(btn.dataset.target);

        input.type = input.type === 'password'
            ? 'text'
            : 'password';

        btn.textContent = input.type === 'password'
            ? '👁'
            : '🙈';
    });

});

// Abrir automáticamente la pestaña Registro
if (window.location.hash === '#registro') {

    document.querySelectorAll('.login-tab-btn')
        .forEach(b => b.classList.remove('active'));

    document.querySelectorAll('.login-panel')
        .forEach(p => p.classList.remove('active'));

    document.querySelector('[data-panel="panel-registro"]')
        .classList.add('active');

    document.getElementById('panel-registro')
        .classList.add('active');
}

</script>

</body>
</html>

