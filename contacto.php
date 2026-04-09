<?php
$tituloPagina = "Contacto - Librería Online";
include("includes/header.php");
include("includes/navbar.php");

$mensaje = "";
$tipoAlerta = "";

if (isset($_GET["estado"])) {
    if ($_GET["estado"] === "ok") {
        $mensaje = "Tu mensaje fue enviado y guardado correctamente.";
        $tipoAlerta = "success";
    } elseif ($_GET["estado"] === "error") {
        $mensaje = "Ocurrió un error al guardar el mensaje. Inténtalo nuevamente.";
        $tipoAlerta = "danger";
    } elseif ($_GET["estado"] === "vacio") {
        $mensaje = "Todos los campos son obligatorios.";
        $tipoAlerta = "warning";
    }
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0">Formulario de Contacto</h3>
                </div>
                <div class="card-body p-4">

                    <?php if ($mensaje !== ""): ?>
                        <div class="alert alert-<?= $tipoAlerta ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($mensaje) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    <?php endif; ?>

                    <form action="guardar_contacto.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input
                                type="email"
                                name="correo"
                                id="correo"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto</label>
                            <input
                                type="text"
                                name="asunto"
                                id="asunto"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="comentario" class="form-label">Comentario</label>
                            <textarea
                                name="comentario"
                                id="comentario"
                                rows="5"
                                class="form-control"
                                required
                            ></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-dark">Enviar</button>
                            <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include("includes/footer.php"); ?>