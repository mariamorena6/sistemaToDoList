<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <!-- Framework utilizado: Tailwind CSS - Importado via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Sistema To Do List</title>
</head>

<body class="bg-gray-100">


<nav class="bg-white shadow-md p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">To Do List</h1>

    <div>
        <?php if (isset($_SESSION["usuario"])): ?>
            <span class="mr-4">👤 <?= $_SESSION["usuario"] ?></span>
            <a href="logout.php" class="bg-red-500 text-white px-3 py-1 rounded">
                Sair
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="p-6">

</div>
</body>
</html>