<?php
require_once "../bd/conexion.php";
try {
    $sql = "SELECT * FROM casas ORDER BY fecha_registro DESC";
    $stmt = $conexion->prepare($sql);
    
    $stmt->execute();
    
    $casas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al listar Propiedades: " . $e->getMessage());
}
?>