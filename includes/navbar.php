<?php
$paginaActual = basename($_SERVER["PHP_SELF"]);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/img/logo.png" alt="Logo" width="40" height="40" class="me-2">
            Librería Online
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'index.php' ? 'active' : '' ?>" href="index.php">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'libros.php' || $paginaActual === 'detalle_libro.php' ? 'active' : '' ?>" href="libros.php">
                        Libros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'autores.php' || $paginaActual === 'detalle_autor.php' ? 'active' : '' ?>" href="autores.php">
                        Autores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'contacto.php' || $paginaActual === 'guardar_contacto.php' ? 'active' : '' ?>" href="contacto.php">
                        Contacto
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>