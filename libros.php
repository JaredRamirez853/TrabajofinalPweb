<?php
$tituloPagina = "Libros - Librería Online";
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");

$busqueda = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";

if ($busqueda !== "") {
    $sql = "SELECT id_titulo, titulo, tipo, precio, fecha_pub, notas
            FROM titulos
            WHERE titulo LIKE :busqueda OR tipo LIKE :busqueda
            ORDER BY titulo ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ":busqueda" => "%" . $busqueda . "%"
    ]);
} else {
    $sql = "SELECT id_titulo, titulo, tipo, precio, fecha_pub, notas
            FROM titulos
            ORDER BY titulo ASC";
    $stmt = $conexion->query($sql);
}

$libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalLibros = count($libros);
?>

<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold mb-1">Listado de Libros</h1>
            <p class="text-muted mb-0">
                Consulta los libros disponibles en la librería online.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="libros.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label for="buscar" class="form-label">Buscar por título o tipo</label>
                    <input
                        type="text"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        placeholder="Ej: cooking, psychology, business..."
                        value="<?= htmlspecialchars($busqueda) ?>"
                    >
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark">Buscar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-4">
        <span class="badge text-bg-dark fs-6">
            Resultados: <?= $totalLibros ?>
        </span>

        <?php if ($busqueda !== ""): ?>
            <a href="libros.php" class="btn btn-outline-secondary btn-sm ms-2">Limpiar búsqueda</a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if ($totalLibros > 0): ?>
            <?php foreach ($libros as $libro): ?>
                    <?php
                        $tipoTraducido = ucfirst(str_replace("_", " ", $libro["tipo"]));
                    ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 tarjeta-libro position-relative">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge text-bg-secondary">
                                    <?= htmlspecialchars($libro["id_titulo"]) ?>
                                </span>
                            </div>

                            <h5 class="card-title fw-bold">
                                <a href="detalle_libro.php?id=<?= urlencode($libro["id_titulo"]) ?>" class="text-decoration-none text-dark stretched-link">
                                    <?= htmlspecialchars($libro["titulo"]) ?>
                                </a>
                            </h5>

                            <p class="card-text mb-2">
                                <strong>Tipo:</strong>
                                <?= htmlspecialchars($libro["tipo"]) ?>
                            </p>

                            <p class="card-text mb-2">
                                <strong>Precio:</strong>
                                <?= $libro["precio"] !== null ? "$" . number_format($libro["precio"], 2) : "No disponible" ?>
                            </p>

                            <p class="card-text mb-3">
                                <strong>Fecha de publicación:</strong>
                                <?= date("d/m/Y", strtotime($libro["fecha_pub"])) ?>
                            </p>

                            <p class="card-text text-muted flex-grow-1">
                                <?= !empty(trim($libro["notas"])) ? htmlspecialchars($libro["notas"]) : "Sin descripción disponible." ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning shadow-sm">
                    No se encontraron libros con ese criterio de búsqueda.
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include("includes/footer.php"); ?>