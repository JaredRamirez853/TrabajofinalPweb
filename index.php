<?php
$tituloPagina = "Inicio - Librería Online";
include("includes/header.php");
include("includes/navbar.php");
?>

<main class="container py-5">
    <div class="hero-inicio p-5 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Bienvenido a la Librería Online</h1>
                <p class="fs-5 text-muted">
                    Explora el catálogo de libros disponibles, consulta autores y envíanos tus comentarios
                    desde un portal moderno.
                </p>
                <hr>
                <p class="text-muted">
                    Proyecto final de Programación Web.
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="libros.php" class="btn btn-dark btn-lg">Explorar libros</a>
                    <a href="autores.php" class="btn btn-outline-dark btn-lg">Ver autores</a>
                    <a href="contacto.php" class="btn btn-primary btn-lg">Contacto</a>
                </div>
            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <img src="assets/img/logo.png" alt="Logo Librería Online" class="img-fluid" style="max-width: 260px;">
            </div>
        </div>
    </div>
</main>

<?php include("includes/footer.php"); ?>