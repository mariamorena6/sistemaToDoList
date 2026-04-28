<?php
include "layout.php";
include "conexao.php";


if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $stmt = $conexao->prepare(
        "INSERT INTO tarefas (titulo, descricao, status, data_criacao) 
         VALUES (?, ?, 'pendente', NOW())"
    );
    $stmt->execute([$titulo, $descricao]);

    header("Location: index.php");
    exit;
}
?>

<h1 class="text-xl mb-4 font-bold">Nova Tarefa</h1>

<form method="post" class="bg-white p-6 rounded shadow-md w-96">

    <label class="block mb-2">Título:</label>
    <input 
        type="text" 
        name="titulo" 
        required 
        class="w-full p-2 border rounded mb-4"
    >

    <label class="block mb-2">Descrição:</label>
    <textarea 
        name="descricao" 
        class="w-full p-2 border rounded mb-4"
    ></textarea>

    <input 
        type="submit" 
        value="Salvar"
        class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 cursor-pointer"
    >

</form>

<a href="index.php" class="block mt-4 text-gray-600 hover:underline">
    Voltar
</a>

<?php include "footer.php"; ?>