<?php
include "conexao.php";

$id = $_GET['id'];

$stmt = $conexao->prepare("UPDATE tarefas SET status='concluida' WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>