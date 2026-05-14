<?php
require 'conexao.php';
session_start();
$erro = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $mysqli->real_escape_string(trim($_POST['usuario']));
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $dados = $stmt->get_result()->fetch_assoc();

    if ($dados && password_verify($senha, $dados['senha'])) {
        $_SESSION['usuario_id'] = $dados['id'];
        $_SESSION['usuario_nome'] = $dados['nome_completo'];
        $_SESSION['usuario_nivel'] = $dados['nivel'];
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Meu Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container card shadow p-4" style="max-width: 400px;">
        <h3 class="text-center mb-4">Acesso ao Sistema</h3>
        <?php if($erro): ?> <div class="alert alert-danger text-center small"><?php echo $erro; ?></div> <?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label>Usuário</label><input type="text" name="usuario" class="form-control" required></div>
            <div class="mb-3"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
            <button class="btn btn-primary w-100">Entrar</button>
        </form>
        <div class="text-center mt-3 small">Não tem conta? <a href="cadastrar.php">Cadastre-se</a></div>
    </div>
</body>
</html>