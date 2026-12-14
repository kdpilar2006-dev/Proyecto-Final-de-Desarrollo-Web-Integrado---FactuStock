<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · FactuStock</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body class="login">
<main class="login-app">
    {{-- ================= Panel de marca (izquierda) ================= --}}
    <section class="login-marca" aria-hidden="true">
        <span class="burbuja b1"></span><span class="burbuja b2"></span><span class="burbuja b3"></span>
        <img src="{{ asset('img/logo-blanco.png') }}" alt="" class="login-logo-grande">
        <h2>Factura y controla tu inventario en un solo lugar</h2>
        <ul class="login-beneficios">
            <li style="--i:1">@include('partials.icono', ['n' => 'receipt']) <span><b>Facturación automática</b>Subtotal, IGV y total al instante</span></li>
            <li style="--i:2">@include('partials.icono', ['n' => 'box']) <span><b>Stock siempre al día</b>Cada venta y devolución lo actualiza</span></li>
            <li style="--i:3">@include('partials.icono', ['n' => 'chart']) <span><b>Reportes y gráficas</b>Exporta a PDF y Excel</span></li>
        </ul>
        <small class="login-pie">{{ config('facturacion.empresa.nombre') }} · Proyecto Aplicativo Integrador</small>
    </section>

    {{-- ================= Formulario (derecha) ================= --}}
    <section class="login-lado-form">
        <div @class(['login-tarjeta', 'sacudir' => $errors->any()])>
            <img src="{{ asset('img/logo-icono.png') }}" alt="Logo de FactuStock" class="login-logo">
            <h1>¡Bienvenido de nuevo!</h1>
            <p class="login-sub">Ingresa tus credenciales para continuar</p>

            @if (session('ok'))
                <div class="login-alerta exito" role="status">@include('partials.icono', ['n' => 'check']) <span>{{ session('ok') }}</span></div>
            @endif
            @if ($errors->any())
                <div class="login-alerta error" role="alert">@include('partials.icono', ['n' => 'alert']) <span>{{ $errors->first() }}</span></div>
            @endif

            <form method="POST" action="{{ route('login.ingresar') }}" id="form-login" novalidate>
                @csrf
                <label class="campo" style="--i:1">
                    <span class="campo-etiqueta">Correo electrónico</span>
                    <span @class(['campo-caja', 'invalido' => $errors->has('email')])>
                        @include('partials.icono', ['n' => 'mail', 'clase' => 'ico campo-ico'])
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="usuario@factustock.pe" autocomplete="username" required autofocus>
                    </span>
                </label>

                <label class="campo" style="--i:2">
                    <span class="campo-etiqueta">Contraseña</span>
                    <span @class(['campo-caja', 'invalido' => $errors->has('password')])>
                        @include('partials.icono', ['n' => 'lock', 'clase' => 'ico campo-ico'])
                        <input type="password" name="password" id="password" placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" class="ver-clave" id="ver-clave" title="Mostrar contraseña" aria-label="Mostrar contraseña">
                            @include('partials.icono', ['n' => 'eye', 'clase' => 'ico ojo-abierto'])
                            @include('partials.icono', ['n' => 'eye-off', 'clase' => 'ico ojo-cerrado'])
                        </button>
                    </span>
                    <span class="aviso-mayus" id="aviso-mayus">@include('partials.icono', ['n' => 'caps']) Bloq Mayús está activado</span>
                </label>

                <div class="login-opciones" style="--i:3">
                    <label class="recordar"><input type="checkbox" name="recordar" value="1" @checked(old('recordar'))> <span>Recordarme</span></label>
                    <span class="seguro">@include('partials.icono', ['n' => 'shield']) Conexión segura</span>
                </div>

                <button type="submit" class="login-boton" id="boton-login" style="--i:4">
                    <span class="texto">@include('partials.icono', ['n' => 'log-in']) Iniciar sesión</span>
                    <span class="cargando"><span class="spinner"></span> Ingresando…</span>
                </button>
            </form>

            <div class="login-demo" style="--i:5">
                @include('partials.icono', ['n' => 'user'])
                <span>Usuario de prueba: <b>admin@factustock.pe</b> · contraseña <b>admin123</b></span>
            </div>
        </div>
        <small class="login-copy">© {{ date('Y') }} FactuStock · Sistema de Facturación y Control de Inventarios</small>
    </section>
</main>

<script>
(function () {
    const clave = document.getElementById('password');
    const ver = document.getElementById('ver-clave');
    const mayus = document.getElementById('aviso-mayus');
    const form = document.getElementById('form-login');
    const boton = document.getElementById('boton-login');

    // Mostrar / ocultar contraseña
    ver.addEventListener('click', () => {
        const visible = clave.type === 'text';
        clave.type = visible ? 'password' : 'text';
        ver.classList.toggle('activo', !visible);
        ver.title = visible ? 'Mostrar contraseña' : 'Ocultar contraseña';
        clave.focus();
    });

    // Aviso de Bloq Mayús
    ['keydown', 'keyup'].forEach(ev => clave.addEventListener(ev, e => {
        if (e.getModifierState) mayus.classList.toggle('visible', e.getModifierState('CapsLock'));
    }));
    clave.addEventListener('blur', () => mayus.classList.remove('visible'));

    // Validación rápida y estado "cargando"
    form.addEventListener('submit', e => {
        let valido = true;
        form.querySelectorAll('input[required]').forEach(input => {
            const caja = input.closest('.campo-caja');
            const ok = input.value.trim() !== '' && (input.type !== 'email' || input.checkValidity());
            caja.classList.toggle('invalido', !ok);
            if (!ok) valido = false;
        });
        if (!valido) {
            e.preventDefault();
            const tarjeta = document.querySelector('.login-tarjeta');
            tarjeta.classList.remove('sacudir'); void tarjeta.offsetWidth; tarjeta.classList.add('sacudir');
            return;
        }
        boton.classList.add('enviando');
        boton.disabled = true;
    });
    form.querySelectorAll('input').forEach(i => i.addEventListener('input', () => i.closest('.campo-caja')?.classList.remove('invalido')));
})();
</script>
</body>
</html>
