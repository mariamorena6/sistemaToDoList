<?php
include "layout.php";
?>
<?php
session_start();
include "conexao.php";


if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}


$id = $_GET['id'];


$stmt = $conexao->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];

    $stmt = $conexao->prepare(
        "UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ?"
    );
    $stmt->execute([$titulo, $descricao, $status, $id]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Editar Tarefa</title>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow-md w-96 text-center">

    <h1 class="text-2xl font-bold mb-6">Editar Tarefa</h1>

    <form method="post" class="space-y-4">

        Título:
        <input 
            type="text" 
            name="titulo" 
            value="<?= $tarefa['titulo'] ?>" 
            class="w-full p-2 border rounded"
        ><br>

        Descrição:
        <textarea 
            name="descricao" 
            class="w-full p-2 border rounded"
        ><?= $tarefa['descricao'] ?></textarea><br>

        Status:
        <select name="status" class="w-full p-2 border rounded">
            <option value="pendente" <?= $tarefa['status'] == 'pendente' ? 'selected' : '' ?>>
                Pendente
            </option>
            <option value="concluida" <?= $tarefa['status'] == 'concluida' ? 'selected' : '' ?>>
                Concluída
            </option>
        </select>

        <input 
            type="submit" 
            value="Salvar"
            class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 cursor-pointer"
        >
    </form>

    <a href="index.php" class="block mt-4 text-gray-600 hover:underline">
        Voltar
    </a>

</div>

</body>
</html>
<?php
include "footer.php";
?>