<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Murphy'sDev">
    <meta name="designer" content="murphyisdev@gmail.com">
    <meta name="copyright" content="Murphy'sDev, 2024. Todos los derechos reservados.">
    <link rel="stylesheet" href="{{ URL::asset('css/login.css') }}">
    <title>Los Tajibos</title>
</head>

<body>
    <section>
        <div class="form-section">
            <img src="{{ URL::asset('img/brand/user.png') }}" alt="">
            <div class="title">Bienvenido</div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-container">
                    <label for="email">Correo</label>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="off">
                </div>
                <div class="input-container">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" autocomplete="current-password" autocomplete="off">
                </div>
                <div class="input-container">
                    <label for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember" class="custom-checkbox">
                        &nbsp;Recuerdame
                    </label>
                </div>

                <div class="error-message">
                    @if ($errors->has('email') || $errors->has('password'))
                        Usuario o contraseña incorrectos
                    @endif
                </div>
                <div class="input-container">
                    <button>Iniciara sesion</button>
                </div>
                <div class="forgot-password">
                    <a href="{{ route('password.email') }}">¿Olvidó su contraseña?</a>
                </div>
            </form>
        </div>
    </section>
    <div class="logo">
        {{-- <img src="{{ URL::asset('img/brand/logo-black.png') }}" alt=""> --}}
    </div>
    @if (session('message_temp'))
        <script src="{{ URL::asset('libs/sweetalert2/sweetalert2-v11.js') }}"></script>
        <script>
            Swal.fire("{{ session('message_temp') }}", "", "success");
        </script>
    @endif
</body>

</html>
