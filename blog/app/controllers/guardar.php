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

$titulo = $_POST['titulo'] ?? '';
$contenido = $_POST['contenido'] ?? '';
$autor = $_POST['autor'] ?? '';

if (!empty($titulo) && !empty($contenido) && !empty($autor)) {
    $stmt = $conexion->prepare("INSERT INTO publicaciones (titulo, Contenido, fecha_publicacion, autor) VALUES (?, ?, CURDATE(), ?)");
    $stmt->bind_param("sss", $titulo, $contenido, $autor);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Publicacion guardada";
        $_SESSION['tipo'] = "success";
    } else {
        $_SESSION['mensaje'] = "Error al guardar" . $stmt->error;
        $_SESSION['tipo'] = "error";
    }
    
    $stmt->close();
} else {
    $_SESSION['mensaje'] = "Todos los campos son obligatorios ";
    $_SESSION['tipo'] = "error";
}

$conexion->close();


header("Location: ../../public/index.php");
exit;
?>