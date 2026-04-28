<?php
include "layout.php";
include "conexao.php";


if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
$stmt = $conexao->prepare($sql);
$stmt->execute();
$tarefas = $stmt->fetchAll();
?>

<h1 class="text-xl mb-4 font-bold">Minhas Tarefas</h1>

<a href="nova.php" 
   class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
   + Nova Tarefa
</a>

<div class="mt-6 bg-white p-4 rounded shadow-md">
    <table class="w-full text-left border-collapse">
        
        <thead>
            <tr class="border-b">
                <th class="p-2">Título</th>
                <th class="p-2">Status</th>
                <th class="p-2">Data de criação</th>
                <th class="p-2">Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($tarefas as $tarefa): ?>
                <tr class="border-b">

                    <td class="p-2"><?= $tarefa['titulo'] ?></td>

                    <td class="p-2">
                        <?php if ($tarefa['status'] == 'concluida'): ?>
                            <span class="bg-green-200 text-green-800 px-2 py-1 rounded">
                                Concluída
                            </span>
                        <?php else: ?>
                            <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">
                                Pendente
                            </span>
                        <?php endif; ?>
                    </td>

                    <td class="p-2">
                        <?= date('d/m/Y H:i', strtotime($tarefa['data_criacao'])) ?>
                    </td>

                    <td class="p-2 space-x-2">
                        <a href="editar.php?id=<?= $tarefa['id'] ?>" class="text-blue-500">Editar</a>
                        <a href="concluir.php?id=<?= $tarefa['id'] ?>" class="text-green-600">Concluir</a>
                        <a href="excluir.php?id=<?= $tarefa['id'] ?>" class="text-red-500">Excluir</a>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</div>

<?php include "footer.php"; ?>