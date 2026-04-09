<?php
$tituloPagina = "Autores - Librería Online";
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");

$busqueda = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";

if ($busqueda !== "") {
    $sql = "SELECT id_autor, nombre, apellido, telefono, ciudad, pais
            FROM autores
            WHERE nombre LIKE :busqueda
               OR apellido LIKE :busqueda
               OR ciudad LIKE :busqueda
               OR pais LIKE :busqueda
            ORDER BY apellido ASC, nombre ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ":busqueda" => "%" . $busqueda . "%"
    ]);
} else {
    $sql = "SELECT id_autor, nombre, apellido, telefono, ciudad, pais
            FROM autores
            ORDER BY apellido ASC, nombre ASC";

    $stmt = $conexion->query($sql);
}

$autores = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalAutores = count($autores);
?>

<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold mb-1">Listado de Autores</h1>
            <p class="text-muted mb-0">
                Consulta los autores registrados en la librería.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="autores.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label for="buscar" class="form-label">Buscar por nombre, apellido, ciudad o país</label>
                    <input
                        type="text"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        placeholder="Ej: Anne, Ringer, Oakland, USA..."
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
            Resultados: <?= $totalAutores ?>
        </span>

        <?php if ($busqueda !== ""): ?>
            <a href="autores.php" class="btn btn-outline-secondary btn-sm ms-2">Limpiar búsqueda</a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if ($totalAutores > 0): ?>
            <?php foreach ($autores as $autor): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 tarjeta-libro position-relative">
                        <div class="card-body">
                            <span class="badge text-bg-secondary mb-2">
                                <?= htmlspecialchars($autor["id_autor"]) ?>
                            </span>

                            <h5 class="fw-bold mb-3">
                                <a href="detalle_autor.php?id=<?= urlencode($autor["id_autor"]) ?>" class="text-decoration-none text-dark stretched-link">
                                    <?= htmlspecialchars(trim($autor["nombre"])) . " " . htmlspecialchars(trim($autor["apellido"])) ?>
                                </a>
                            </h5>

                            <p class="mb-2"><strong>Teléfono:</strong> <?= htmlspecialchars($autor["telefono"]) ?></p>
                            <p class="mb-2"><strong>Ciudad:</strong> <?= htmlspecialchars($autor["ciudad"]) ?></p>
                            <p class="mb-0"><strong>País:</strong> <?= htmlspecialchars($autor["pais"]) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning shadow-sm">
                    No se encontraron autores con ese criterio de búsqueda.
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include("includes/footer.php"); ?>