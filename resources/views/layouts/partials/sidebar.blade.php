<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">

            <div class="sb-sidenav-menu-heading">Core</div>
            <a class="nav-link" href="{{ route('dashboard.dashboardCharts') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>

            <div class="sb-sidenav-menu-heading">Tablas</div>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUserRoles" aria-expanded="false" aria-controls="collapseUserRoles">
                <div class="sb-nav-link-icon"><i class="fas fa-user-cog"></i></div>
                Usuario/Roles
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseUserRoles" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link" href="{{ route('users.index') }}">Usuarios</a>
                    <a class="nav-link" href="{{ route('roles.index') }}">Roles</a>
                </nav>
            </div>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="false" aria-controls="collapseProducts">
                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                Productos
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseProducts" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <!-- @auth
                        @if (auth()->user()->role_id === 1 || auth()->user()->role_id === 2 || auth()->user()->role_id === 3) -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Productos</a></li>
                        <!-- @endif
                    @endauth -->
                    <a class="nav-link" href="{{route('recipes.index')}}">Recetas</a>
                </nav>
            </div>
            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseOrders" aria-expanded="false" aria-controls="collapseOrders">
                <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                Ordenes
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseOrders" aria-labelledby="headingThree" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link" href="{{ route('orders.index') }}">Órdenes</a>
                    <a class="nav-link" href="{{ route('invoices.index') }}">Factura</a>
                </nav>
            </div>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSuppliers" aria-expanded="false" aria-controls="collapseSuppliers">
                <div class="sb-nav-link-icon"><i class="fas fa-truck"></i></div>
                Proveedores/Insumos
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseSuppliers" aria-labelledby="headingFour" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link" href="{{ route('providers.index') }}">Proveedores</a>
                    <a class="nav-link" href="{{ route('supplies.index') }}">Insumos</a>
                </nav>
            </div>

            <div class="sb-sidenav-menu-heading">Otros</div>
            <a class="nav-link" href="#">
                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                Gráficos
            </a>
            <a class="nav-link" href="#">
                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                Reportes
            </a>

            <div class="sb-sidenav-menu-heading">Configuración</div>
            <a class="nav-link" href="#">
                <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                Configuración
            </a>
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        {{ Auth::user()->name ?? 'Administrador' }}
    </div>
</nav>