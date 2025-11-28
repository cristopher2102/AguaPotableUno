<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-category">Clientes</li>
        {{-- Usuarios --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('usuario.cliente') }}">
                <span class="icon-bg"><i class="mdi mdi-account-multiple"></i></span>
                <span class="menu-title">usuarios</span>
            </a>
        </li>

        {{-- contrato --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Contratos</span>
            </a>
        </li>
        {{-- contrato --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Temporal</span>
            </a>
        </li>

        <li class="nav-item nav-category">Administración</li>
        {{-- Registro de encargados --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-contacts menu-icon"></i></span>
                <span class="menu-title">Encargados</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
<<<<<<< HEAD
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Mapa geográfico</span>
=======
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Pagos</span>
            </a>
        </li>
        <li class="nav-item nav-category">UI Elements</li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-contacts menu-icon"></i></span>
                <span class="menu-title">Buttons</span>
>>>>>>> af6a0d47f91cd58b0c67ff1525dd5be087e803cd
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Pagos</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Periodo pagos</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Secciones</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Tomas</span>
            </a>
        </li>

        {{-- autentificacion--}}
        <li class="nav-item nav-category">Authentication</li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="nav-link btn btn-link" style="padding-left: 0; text-align:left;">
                    <span class="icon-bg"><i class="mdi mdi-logout menu-icon"></i></span>
                    <span class="menu-title">Salir</span>
                </button>
            </form>
        </li>
    </ul>
</nav>