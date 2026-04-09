<?php
include("config/database.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contacto.php");
    exit();
}

$nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
$correo = isset($_POST["correo"]) ? trim($_POST["correo"]) : "";
$asunto = isset($_POST["asunto"]) ? trim($_POST["asunto"]) : "";
$comentario = isset($_POST["comentario"]) ? trim($_POST["comentario"]) : "";

if ($nombre === "" || $correo === "" || $asunto === "" || $comentario === "") {
    header("Location: contacto.php?estado=vacio");
    exit();
}

try {
    $sql = "INSERT INTO contacto (correo, nombre, asunto, comentario)
            VALUES (:correo, :nombre, :asunto, :comentario)";

    $stmt = $conexion->prepare($sql);
    $resultado = $stmt->execute([
        ":correo" => $correo,
        ":nombre" => $nombre,
        ":asunto" => $asunto,
        ":comentario" => $comentario
    ]);

    if ($resultado) {
        header("Location: contacto.php?estado=ok");
        exit();
    } else {
        header("Location: contacto.php?estado=error");
        exit();
    }
} catch (PDOException $e) {
    header("Location: contacto.php?estado=error");
    exit();
}
?>