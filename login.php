<?php
include "layout.php";
include "conexao.php";

$erro = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST['login'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM usuarios 
            WHERE usuario = :login AND senha = :senha";

    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':login', $login);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch();

     
        $_SESSION["usuario_id"] = $usuario['id'];
        $_SESSION["usuario"] = $usuario['usuario'];

        header("Location: index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos";
    }
}
?>

<div class="flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
        
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

        
        <?php if (!empty($erro)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
                <?= $erro ?>
            </div>
        <?php endif; ?>

       
        <form method="POST" class="space-y-4">
            <input 
                type="text" 
                name="login" 
                placeholder="Usuário"
                class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                required
            >

            <input 
                type="password" 
                name="senha" 
                placeholder="Senha"
                class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                required
            >

            <button 
                type="submit"
                class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600"
            >
                Entrar
            </button>
        </form>

    </div>
</div>

<?php include "footer.php"; ?>