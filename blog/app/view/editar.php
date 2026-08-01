<?php
// Conexión y sesión
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'blog';

// Usamos barra invertida para la clase mysqli por estar dentro de subcarpetas
$conexion = new \mysqli($host, $user, $password, $dbname);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: /blog/public/index.php");
    exit;
}

$id_limpio = intval($id);
$resultado = $conexion->query("SELECT * FROM publicaciones WHERE id = $id_limpio");
$publicacion = $resultado->fetch_assoc();

if (!$publicacion) {
    header("Location: /blog/public/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Publicación</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0c0c0c] min-h-screen p-6 md:p-10 flex flex-col text-stone-200 font-sans justify-center items-center">
    <div class="bg-[#141414] border border-stone-800 max-w-4xl w-full mx-auto p-6 md:p-8 rounded-2xl shadow-2xl flex flex-col text-stone-200">
        
        <form action="/blog/app/controllers/actualizar.php" method="post" class="w-full space-y-5 flex flex-col">
            <input type="hidden" name="id" value="<?php echo $publicacion['id']; ?>">

            <p class="border-b border-stone-800 text-red-600 rounded-xl p-3 uppercase font-bold text-center tracking-wide text-2xl">
                Editar Publicación
            </p>

            <div>
                <label for="titulo" class="block text-sm font-semibold mb-2 text-orange-500">Título:</label>
                <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($publicacion['titulo'] ?? ''); ?>" class="w-full bg-[#1c1c1c] border-2 border-orange-600 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" required>
            </div>

            <div>
                <label for="contenido" class="block text-sm font-semibold mb-2 text-orange-500">Contenido:</label>
                <textarea name="contenido" id="contenido" class="w-full bg-[#1c1c1c] border border-stone-700 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all resize-none h-32" required><?php echo htmlspecialchars($publicacion['Contenido'] ?? $publicacion['contenido'] ?? ''); ?></textarea>
            </div>

            <div>
                <label for="autor" class="block text-sm font-semibold mb-2 text-orange-500">Autor:</label>
                <input type="text" name="autor" id="autor" value="<?php echo htmlspecialchars($publicacion['autor'] ?? ''); ?>" class="w-full bg-[#1c1c1c] border border-stone-700 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" required>
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-500 text-white font-bold py-3 px-6 rounded-xl shadow-lg s transition-all cursor-pointer">Guardar Cambios</button>
                
            </div>
        </form>
    </div>
</body>
</html>