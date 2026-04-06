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
            <div class="title">Recuperar contraseña</div>
            <form method="POST" action="{{ route('password.update') }}" onsubmit="return validateForm()">
                @csrf
                <div class="input-container">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" id="password" autocomplete="off">
                </div>
                <div class="input-container">
                    <label for="repeat-password">Escriba su contraseña de nuevo:</label>
                    <input type="password" name="repeat_password" id="repeat-password"
                        autocomplete="current-repeat-password" autocomplete="off">
                </div>
                <div class="error-message" id="error-message"></div>
                <div class="input-container">
                    <button>Cambiar contraseña</button>
                </div>
            </form>
        </div>
    </section>

    <script>
        function validateForm() {
            const password = document.getElementById('password').value;
            const repeatPassword = document.getElementById('repeat-password').value;
            const errorMessage = document.getElementById('error-message');

            if (password.length < 8) {
                errorMessage.textContent = "La contraseña debe tener al menos 8 caracteres.";
                return false;
            }

            if (password !== repeatPassword) {
                errorMessage.textContent = "Las contraseñas no coinciden.";
                return false;
            }

            return true;
        }
    </script>
</body>

</html>
