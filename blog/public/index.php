<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Publicaciones</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0c0c0c] min-h-screen p-6 md:p-10 flex flex-col text-stone-200 font-sans">
    <?php
session_start();
?>
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="max-w-4xl mx-auto w-full mb-6 p-4 rounded-xl text-center font-medium shadow-lg
        <?php echo $_SESSION['tipo'] == "success"
            ? 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400'
            : 'bg-rose-500/10 border border-rose-500/30 text-rose-400'; ?>">
            <?php echo $_SESSION['mensaje']; ?>
        </div>
        <?php
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo']);
    endif; ?>

    <div class="max-w-7xl w-full mx-auto mb-8 flex flex-col sm:flex-row justify-between items-center gap-4 border-b border-stone-800 pb-4">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-red-600">Gestión de Publicaciones</h1>
    <a href="../app/view/blog.php" class="bg-orange-600 hover:bg-orange-500 text-white font-bold py-2.5 px-5 rounded-xl shadow-lg transition-all text-sm flex items-center gap-2">
    Formulario de Publicaciones
</a>
    </div>

    <div class="max-w-7xl mx-auto rounded-2xl text-center w-full">
        <?php 
        $conexion = new mysqli('localhost', 'root', '', 'blog');
        $publicaciones = [];
        if (!$conexion->connect_error) {
            $resultado = $conexion->query("SELECT * FROM publicaciones ORDER BY id DESC");
            if ($resultado) {
                while ($row = $resultado->fetch_assoc()) {
                    $publicaciones[] = $row;
                }
            }
        }
        ?>

        <?php if (empty($publicaciones)): ?>
            <p class="bg-[#141414] border border-orange-600/40 p-6 rounded-xl font-medium text-orange-500 max-w-md mx-auto">No Hay Publicaciones Registradas</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
                <?php foreach ($publicaciones as $p): ?>
                    <div class="bg-[#141414] border border-stone-800 rounded-2xl p-6 shadow-xl flex flex-col justify-between hover:border-orange-500 transition-all">
                        <div>
                            <div class="flex justify-between items-start gap-2 mb-3">
                                <h3 class="font-bold text-xl text-orange-500"><?= htmlspecialchars($p['titulo']); ?></h3>
                                
                            </div>
                            
                            <p class="text-stone-300 text-sm mb-6 whitespace-pre-line leading-relaxed"><?= htmlspecialchars($p['Contenido']); ?></p>
                        </div>
                        
                        <div class="border-t border-stone-800 pt-4 flex flex-col gap-3">
                            <div class="text-xs text-stone-400 flex justify-between">
                                <span><strong class="text-orange-500">Autor:</strong> <?= htmlspecialchars($p['autor']); ?></span>
                    
                            </div>
                            
                            <div class="flex justify-end gap-2 pt-2">
                                <a href="/blog/app/view/editar.php?id=<?= $p['id'] ?>" class="inline-block bg-orange-500/10 border border-orange-500/30 text-orange-400 hover:bg-orange-500 hover:text-white px-3 py-1.5 rounded-lg font-medium transition-all text-xs">Editar</a>
                                <a href="/blog/app/controllers/eliminar.php?id=<?= $p['id'] ?>" class="inline-block bg-rose-500/10 border border-rose-500/30 text-rose-400 hover:bg-rose-500 hover:text-white px-3 py-1.5 rounded-lg font-medium transition-all text-xs" onclick="return confirm('quieres eliminar esta publicacion?')">Eliminar</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>