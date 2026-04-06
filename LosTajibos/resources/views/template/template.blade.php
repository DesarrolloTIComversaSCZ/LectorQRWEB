<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Murphy'sDev">
    <meta name="designer" content="murphyisdev@gmail.com">
    <meta name="copyright" content="Murphy'sDev, 2024. Todos los derechos reservados.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ URL::asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/grid.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/fontAwesome.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('libs/select2/select2.min.css') }}">
    @yield('css')
    <title>Los tajibos</title>
</head>

<body>
    <div id="bloqueoPantalla">
        <div class="spinner"></div>
        <div id="mensaje">Cargando...</div>
    </div>
    <section class="" id="profile-section">
        <div class="button-profile-close" id="button-profile-close">
            <button>
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="container-profile-image">
            <img src="{{ URL::asset('img\interface\user.webp') }}" alt="">
        </div>
        <div class="action-bars">
            <!-- <i class="fal fa-bell"></i>
            <i class="fal fa-envelope"></i>
            <i class="fal fa-moon"></i> -->
            <!-- <i class="fal fa-sign-out"></i> -->
             
        </div>
        <div class="container-profile-name">
        {{ Auth::user()->name }}
        </div>
        <div class="container-profile-role">
        {{ Auth::user()->email }}
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="button-profile-logout">
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </div>
        </form>
    </section>
    <section class="" id="menu-section">
        <div class="header">
            <div class="logo">
                {{-- <img src="{{ URL::asset('img\brand\logo-without-bg.png') }}" alt=""> --}}
            </div>
            <div class="button-menu-close" id="button-menu-close">
                <button>
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
        </div>
        <div class="menu">
            <a href="{{ route('dashboard.index') }}">
                <div class="simple  @if (session('view') == 'dashboard') active @endif">
                    <i class="fal fa-analytics"></i> Dashboard
                </div>
            </a>
            <div class="multiply">
                <div class="item">
                    <i class="fal fa-clipboard-list-check"></i> Facturas <i class="fal fa-chevron-left arrow"></i>
                </div>
                <ul class="sub-menu">
                    <a href="{{ route('provider.invoice.create') }}">
                        <li class="@if (session('view') == 'provider.invoice.create') active @endif">
                            <i class="fas fa-circle"></i> Escanear
                        </li>
                    </a>
                    <a href="{{ route('provider.invoice.index') }}">
                        <li class="@if (session('view') == 'provider.invoice.index') active @endif">
                            <i class="fas fa-circle"></i> Pendientes
                        </li>
                    </a>
                    <a href="{{ route('provider.invoice.synchronized') }}">
                        <li class="@if (session('view') == 'provider.invoice.synchronized') active @endif">
                            <i class="fas fa-circle"></i> Sincronizadas
                        </li>
                    </a>
                    <a href="{{ route('provider.invoice.failed') }}">
                        <li class="@if (session('view') == 'provider.invoice.failed') active @endif">
                            <i class="fas fa-circle"></i> Eliminadas
                        </li>
                    </a>
                </ul>
            </div>
            @if (Auth::user()->role->name == 'Admin' || Auth::user()->role->name == 'SuperAdmin')
                <div class="multiply">
                    <div class="item">
                        <i class="fal fa-user"></i> Usuarios <i class="fal fa-chevron-left arrow"></i>
                    </div>
                    <ul class="sub-menu">
                        <a href="{{ route('user.create') }}">
                            <li class="@if (session('view') == 'user.create') active @endif">
                                <i class="fas fa-circle"></i> Nuevo
                            </li>
                        </a>
                        <a href="{{ route('user.index') }}">
                            <li class="@if (session('view') == 'user.index') active @endif">
                                <i class="fas fa-circle"></i> Usuarios
                            </li>
                        </a>
                    </ul>
                </div>
                <a href="{{ route('homologation.index') }}">
                    <div class="simple @if (session('view') == 'homologations') active @endif">
                        <i class="fal fa-list"></i> Homologaciones
                    </div>
                </a>
            @endif

        </div>
    </section>
    <section class="" id="body-section">
        <div class="navbar">
            <nav id="navbar">
                <i class="far fa-bars" id="button-menu-open"></i>
                <!-- <i class="far fa-search"></i>
                <input type="text" class="input-search" placeholder="Search..."> -->
                <div class="action-bars">
                    <div class="label-name">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="profile-picture-container" id="profile-picture-container">
                        <img src="{{ URL::asset('img\interface\user.webp') }}" alt="">
                    </div>
                </div>
            </nav>
        </div>
        <div class="body">
            @yield('content')
        </div>
    </section>
    <script src="{{ URL::asset('js/BloquearPantalla.js') }}"></script>
    <script src="{{ URL::asset('libs/jquery/jquery.3.7.js') }}"></script>
    <script src="{{ URL::asset('js/script.js') }}"></script>
    <script src="{{ URL::asset('js/helpers.js') }}"></script>
    <script src="{{ URL::asset('libs/sweetalert2/sweetalert2-v11.js') }}"></script>
    <script src="{{ URL::asset('libs/select2/select2.min.js') }}"></script>
    @yield('js')
</body>

</html>
