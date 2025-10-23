<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Peluquería</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/modules/clientes/listar.php">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/modules/estilistas/listar.php">Estilistas</a></li>
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/modules/turnos/listar.php">Turnos</a></li>
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/modules/caja/listar.php">Caja y Finanzas</a></li>
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/logout.php">Logout</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarReportes" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Reportes
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarReportes">
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/reportes/diario.php">Cierre Diario</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/reportes/mensual.php">Cierre Mensual</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarProduccion" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Producción
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarProduccion">
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/produccion/diario.php">Diario</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/produccion/mensual.php">Mensual</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="/peluqueria-sistema/modules/ordenes/listar.php">Órdenes</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarInventario" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Inventario
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarInventario">
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/inventario/listar.php">Listado de Productos</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/inventario/nuevo.php">Nuevo Producto</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/inventario/entrada.php">Entrada de Productos</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/inventario/salida.php">Salida de Productos</a></li>
                        <li><a class="dropdown-item" href="/peluqueria-sistema/modules/inventario/movimientos.php">Movimientos</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>