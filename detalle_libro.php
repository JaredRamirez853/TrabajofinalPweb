<?php
$tituloPagina = "Detalle del libro - Librería Online";
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");

$idLibro = isset($_GET["id"]) ? trim($_GET["id"]) : "";

if ($idLibro === "") {
    header("Location: libros.php");
    exit();
}

$sqlLibro = "SELECT 
                t.id_titulo,
                t.titulo,
                t.tipo,
                t.precio,
                t.avance,
                t.total_ventas,
                t.notas,
                t.fecha_pub,
                t.contrato,
                p.nombre_pub,
                p.ciudad AS ciudad_publicadora,
                p.estado AS estado_publicadora
             FROM titulos t
             LEFT JOIN publicadores p ON t.id_pub = p.id_pub
             WHERE t.id_titulo = :id_titulo";

$stmtLibro = $conexion->prepare($sqlLibro);
$stmtLibro->execute([":id_titulo" => $idLibro]);
$libro = $stmtLibro->fetch(PDO::FETCH_ASSOC);

if (!$libro) {
    header("Location: libros.php");
    exit();
}

$sqlAutores = "SELECT 
                    a.id_autor,
                    a.nombre,
                    a.apellido,
                    a.telefono,
                    a.ciudad,
                    a.pais,
                    ta.ord_au,
                    ta.derechos
               FROM titulo_autor ta
               INNER JOIN autores a ON ta.id_autor = a.id_autor
               WHERE ta.id_titulo = :id_titulo
               ORDER BY ta.ord_au ASC";

$stmtAutores = $conexion->prepare($sqlAutores);
$stmtAutores->execute([":id_titulo" => $idLibro]);
$autores = $stmtAutores->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container py-5">
    <div class="mb-4">
        <a href="libros.php" class="btn btn-outline-secondary btn-sm">← Volver al listado</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <span class="badge text-bg-dark"><?= htmlspecialchars($libro["id_titulo"]) ?></span>
                        <span class="badge text-bg-secondary"><?= htmlspecialchars($libro["tipo"]) ?></span>
                    </div>

                    <h1 class="fw-bold mb-3"><?= htmlspecialchars($libro["titulo"]) ?></h1>

                    <p class="mb-2">
                        <strong>Precio:</strong>
                        <?= $libro["precio"] !== null ? "$" . number_format($libro["precio"], 2) : "No disponible" ?>
                    </p>

                    <p class="mb-2">
                        <strong>Fecha de publicación:</strong>
                        <?= date("d/m/Y", strtotime($libro["fecha_pub"])) ?>
                    </p>

                    <p class="mb-2">
                        <strong>Avance:</strong>
                        <?= $libro["avance"] !== null ? "$" . number_format($libro["avance"], 2) : "No disponible" ?>
                    </p>

                    <p class="mb-2">
                        <strong>Total de ventas:</strong>
                        <?= $libro["total_ventas"] !== null ? number_format($libro["total_ventas"]) : "No disponible" ?>
                    </p>

                    <p class="mb-4">
                        <strong>Contrato:</strong>
                        <?= $libro["contrato"] == "1" ? "Sí" : "No" ?>
                    </p>

                    <hr>

                    <h4 class="fw-bold mb-3">Descripción</h4>
                    <p class="text-muted mb-0">
                        <?= !empty(trim($libro["notas"])) ? htmlspecialchars($libro["notas"]) : "Sin descripción disponible." ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Publicadora</h4>
                    <p class="mb-2"><strong>Nombre:</strong> <?= htmlspecialchars($libro["nombre_pub"] ?? "No disponible") ?></p>
                    <p class="mb-2"><strong>Ciudad:</strong> <?= htmlspecialchars($libro["ciudad_publicadora"] ?? "No disponible") ?></p>
                    <p class="mb-0"><strong>Estado:</strong> <?= htmlspecialchars($libro["estado_publicadora"] ?? "No disponible") ?></p>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Autores</h4>

                    <?php if (count($autores) > 0): ?>
                        <?php foreach ($autores as $autor): ?>
                            <div class="autor-item mb-3 pb-3 border-bottom">
                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars(trim($autor["nombre"])) . " " . htmlspecialchars(trim($autor["apellido"])) ?>
                                </h6>
                                <p class="mb-1"><strong>ID:</strong> <?= htmlspecialchars($autor["id_autor"]) ?></p>
                                <p class="mb-1"><strong>Teléfono:</strong> <?= htmlspecialchars($autor["telefono"]) ?></p>
                                <p class="mb-1"><strong>Ciudad:</strong> <?= htmlspecialchars($autor["ciudad"]) ?></p>
                                <p class="mb-1"><strong>País:</strong> <?= htmlspecialchars($autor["pais"]) ?></p>
                                <p class="mb-0"><strong>Derechos:</strong> <?= htmlspecialchars($autor["derechos"]) ?>%</p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            Este libro no tiene autores asociados.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include("includes/footer.php"); ?>