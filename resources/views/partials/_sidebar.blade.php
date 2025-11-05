<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-category">Clientes</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('clientes.create') }}">
                <span class="icon-bg"><i class="mdi mdi-file-document-box menu-icon"></i></span>
                <span class="menu-title">Registro de usuarios</span>
            </a>
        </li>
        {{-- Usuarios --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-airplane-off menu-icon"></i></span>
                <span class="menu-title">Usuarios</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Charts</span>
            </a>
        </li>
        <li class="nav-item nav-category">UI Elements</li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-contacts menu-icon"></i></span>
                <span class="menu-title">Buttons</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-checkbox-blank-circle menu-icon"></i></span>
                <span class="menu-title">Wendoly</span>
            </a>
        </li>
        <li class="nav-item nav-category">Authentication</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">
                <span class="icon-bg"><i class="mdi mdi-login menu-icon"></i></span>
                <span class="menu-title">Login</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-account-plus menu-icon"></i></span>
                <span class="menu-title">Register</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="icon-bg"><i class="mdi mdi-alert-circle menu-icon"></i></span>
                <span class="menu-title">Error Pages</span>
            </a>
        </li>
    </ul>
</nav>
