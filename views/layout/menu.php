<nav class="navbar navbar-expand-lg navbar-dark px-3">

    <a class="navbar-brand text-white" href="index.php?action=dashboard">
        🌸 Florería
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuNav">

        <ul class="navbar-nav me-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=dashboard">Dashboard</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=usuarios">Usuarios</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=clientes">Clientes</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=tipo_arreglos">Arreglos</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=pedidos">Pedidos</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=ventas">Ventas</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=seguimiento">Seguimiento</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?action=direccion">Direcciones</a>
            </li>

        </ul>

        <div class="d-flex align-items-center">

            <span class="text-white me-3">
                👤 <?= htmlspecialchars($_SESSION['user']['nombre'] ?? 'Admin') ?>
            </span>

            <a href="index.php?action=logout" class="btn btn-danger btn-sm">
                Cerrar sesión
            </a>

        </div>

    </div>

</nav>