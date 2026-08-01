<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link href="./src/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0c0c0c] min-h-screen p-6 md:p-10 flex flex-col text-stone-200 font-sans justify-center items-center">
    
    <div class="bg-[#141414] border border-stone-800 max-w-4xl w-full mx-auto p-6 md:p-8 rounded-2xl shadow-2xl flex flex-col text-stone-200">
        <form action="/blog/app/controllers/guardar.php" method="post" class="w-full space-y-5 flex flex-col">
            
            <p class="border-b border-stone-800 text-red-600 rounded-xl p-3 uppercase font-bold tracking-wide text-2xl text-center">
                Formulario
            </p>
            
            <div>
                <label for="titulo" class="block text-sm font-semibold mb-2 text-orange-500">Título:</label>
                <input type="text" class="w-full bg-[#1c1c1c] border-2 border-orange-600 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" name="titulo" id="titulo"  required>
            </div>
            
            <div>
                <label for="contenido" class="block text-sm font-semibold mb-2 text-orange-500">Contenido:</label>
                <textarea class="w-full bg-[#1c1c1c] border border-stone-700 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all resize-none h-32" name="contenido" id="contenido"  required></textarea>
            </div>
            
            <div>
                <label for="autor" class="block text-sm font-semibold mb-2 text-orange-500">Autor:</label>
                <input type="text" class="w-full bg-[#1c1c1c] border border-stone-700 rounded-xl px-4 py-2.5 text-stone-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" name="autor" id="autor"  required>
            </div>
            
            <div class="flex gap-4 pt-2">
                <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-500 text-white font-bold py-3 px-6 rounded-xl shadow-lg  transition-all cursor-pointer">
                    Guardar Publicación
                </button>
                
            </div>
        </form>
    </div>
</body>

</html>