<?php
$tituloPagina = "Detalle del autor - Librería Online";
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");

$idAutor = isset($_GET["id"]) ? trim($_GET["id"]) : "";

if ($idAutor === "") {
    header("Location: autores.php");
    exit();
}

$sqlAutor = "SELECT 
                a.id_autor,
                a.nombre,
                a.apellido,
                a.telefono,
                a.direccion,
                a.ciudad,
                a.estado,
                a.pais,
                a.cod_postal,
                b.biografia
             FROM autores a
             LEFT JOIN biografias b ON a.id_autor = b.id_autor
             WHERE a.id_autor = :id_autor";

$stmtAutor = $conexion->prepare($sqlAutor);
$stmtAutor->execute([
    ":id_autor" => $idAutor
]);
$autor = $stmtAutor->fetch(PDO::FETCH_ASSOC);

if (!$autor) {
    header("Location: autores.php");
    exit();
}

$sqlLibros = "SELECT 
                t.id_titulo,
                t.titulo,
                t.tipo,
                t.precio,
                t.fecha_pub,
                ta.ord_au,
                ta.derechos
              FROM titulo_autor ta
              INNER JOIN titulos t ON ta.id_titulo = t.id_titulo
              WHERE ta.id_autor = :id_autor
              ORDER BY t.titulo ASC";

$stmtLibros = $conexion->prepare($sqlLibros);
$stmtLibros->execute([
    ":id_autor" => $idAutor
]);
$libros = $stmtLibros->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container py-5">
    <div class="mb-4">
        <a href="autores.php" class="btn btn-outline-secondary btn-sm">← Volver al listado</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <span class="badge text-bg-dark"><?= htmlspecialchars($autor["id_autor"]) ?></span>
                    </div>

                    <h1 class="fw-bold mb-3">
                        <?= htmlspecialchars(trim($autor["nombre"])) . " " . htmlspecialchars(trim($autor["apellido"])) ?>
                    </h1>

                    <p class="mb-2"><strong>Teléfono:</strong> <?= htmlspecialchars($autor["telefono"]) ?></p>
                    <p class="mb-2"><strong>Dirección:</strong> <?= htmlspecialchars($autor["direccion"]) ?></p>
                    <p class="mb-2"><strong>Ciudad:</strong> <?= htmlspecialchars($autor["ciudad"]) ?></p>
                    <p class="mb-2"><strong>Estado:</strong> <?= htmlspecialchars($autor["estado"]) ?></p>
                    <p class="mb-2"><strong>País:</strong> <?= htmlspecialchars($autor["pais"]) ?></p>
                    <p class="mb-0"><strong>Código postal:</strong> <?= htmlspecialchars($autor["cod_postal"]) ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Biografía</h3>
                    <p class="text-muted mb-0">
                        <?= !empty(trim($autor["biografia"] ?? "")) ? htmlspecialchars($autor["biografia"]) : "No hay biografía disponible para este autor." ?>
                    </p>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Libros del autor</h3>

                    <?php if (count($libros) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Título</th>
                                        <th>Tipo</th>
                                        <th>Precio</th>
                                        <th>Fecha</th>
                                        <th>Derechos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($libros as $libro): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($libro["id_titulo"]) ?></td>
                                            <td>
                                                <a href="detalle_libro.php?id=<?= urlencode($libro["id_titulo"]) ?>" class="text-decoration-none">
                                                    <?= htmlspecialchars($libro["titulo"]) ?>
                                                </a>
                                            </td>
                                            <td><?= htmlspecialchars($libro["tipo"]) ?></td>
                                            <td>
                                                <?= $libro["precio"] !== null ? "$" . number_format($libro["precio"], 2) : "No disponible" ?>
                                            </td>
                                            <td><?= date("d/m/Y", strtotime($libro["fecha_pub"])) ?></td>
                                            <td><?= htmlspecialchars($libro["derechos"]) ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            Este autor no tiene libros asociados en la base de datos.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include("includes/footer.php"); ?>