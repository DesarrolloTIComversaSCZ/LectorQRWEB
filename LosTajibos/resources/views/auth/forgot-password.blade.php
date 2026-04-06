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
            {{-- <img src="{{ URL::asset('img/brand/user.png') }}" alt=""> --}}
            <div class="title">Recuperar contraseña</div>
            <form method="POST" action="{{ route('password.recovery') }}">
                @csrf
                <div class="input-container">
                    <label for="email">Escriba su Email</label>
                    <input type="email" name="email" value="" autocomplete="off">
                </div>
                <div class="error-message">
                    @if ($errors->has('email'))
                        {{ $errors->first('email') }}
                    @endif
                </div>
                <div class="input-container">
                    <button>Recuperar contraseña</button>
                </div>
            </form>
        </div>
    </section>
    <div class="logo">
        {{-- <img src="{{ URL::asset('img/brand/logo-black.png') }}" alt=""> --}}
    </div>
</body>

</html>
