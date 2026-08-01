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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conexion->prepare("DELETE FROM publicaciones WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['mensaje'] = "Publicación eliminada";
            $_SESSION['tipo'] = "success";
        } else {
            $_SESSION['mensaje'] = "La publicación no existe o ya fue eliminada";
            $_SESSION['tipo'] = "error";
        }
    } else {
        $_SESSION['mensaje'] = "Error al eliminar: " . $conexion->error;
        $_SESSION['tipo'] = "error";
    }

    $stmt->close();
}

$conexion->close();

header("Location: /blog/public/index.php");
exit;
?>