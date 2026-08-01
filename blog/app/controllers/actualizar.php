<?php
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'blog';

$conexion = new mysqli($host, $user, $password, $dbname);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = intval($_POST['id'] ?? 0);
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $autor     = trim($_POST['autor'] ?? '');

    if ($id > 0 && !empty($titulo) && !empty($contenido) && !empty($autor)) {
        $stmt = $conexion->prepare("UPDATE publicaciones SET titulo = ?, Contenido = ?, autor = ? WHERE id = ?");
        $stmt->bind_param("sssi", $titulo, $contenido, $autor, $id);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Publicación actualizada";
            $_SESSION['tipo'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al actualizar: " . $conexion->error;
            $_SESSION['tipo'] = "error";
        }

        $stmt->close();
    } else {
        $_SESSION['mensaje'] = "Todos los campos son obligatorios";
        $_SESSION['tipo'] = "error";
    }

    $conexion->close();

    header("Location: /blog/public/index.php");
    exit;
} else {
    $conexion->close();
    header("Location: /blog/public/index.php");
    exit;
}
?>