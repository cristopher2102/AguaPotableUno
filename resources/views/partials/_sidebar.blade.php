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
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Mapa geográfico</span>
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
            <a class="nav-link" href="{{ route('login') }}">
                <span class="icon-bg"><i class="mdi mdi-login menu-icon"></i></span>
                <span class="menu-title">Salir</span>
            </a>
        </li>
    </ul>
</nav>
