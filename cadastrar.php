<?php
require 'conexao.php';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $nome = $_POST['nome_completo'];
    $email = $_POST['email'];
    $cpf = $_POST['cpf'];
    $contato = $_POST['contato'];
    $endereco = $_POST['endereco'];

    try {
        $stmt = $mysqli->prepare("INSERT INTO usuarios (usuario, senha, nome_completo, email, cpf, contato, endereco) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $user, $senha, $nome, $email, $cpf, $contato, $endereco);
        $stmt->execute();
        $msg = "<div class='alert alert-success'>Sucesso! <a href='index.php'>Faça login</a></div>";
    } catch (mysqli_sql_exception $e) {
        $msg = ($e->getCode() === 1062) ? "<div class='alert alert-danger'>Usuário ou E-mail já cadastrado!</div>" : "<div class='alert alert-danger'>Erro crítico no banco.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Novo Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container card shadow p-4" style="max-width: 600px;">
        <h3 class="text-center mb-4">Cadastro de Membro</h3>
        <?php echo $msg; ?>
        <form method="POST">
            <div class="row mb-3">
                <div class="col"><label>Nome Completo</label><input type="text" name="nome_completo" class="form-control" required></div>
                <div class="col"><label>E-mail</label><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="row mb-3">
                <div class="col"><label>Usuário</label><input type="text" name="usuario" class="form-control" required></div>
                <div class="col"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
            </div>
            <div class="row mb-3">
                <div class="col"><label>CPF</label><input type="text" name="cpf" class="form-control" required></div>
                <div class="col"><label>Contato</label><input type="text" name="contato" class="form-control"></div>
            </div>
            <div class="mb-3"><label>Endereço</label><textarea name="endereco" class="form-control"></textarea></div>
            <button class="btn btn-success w-100">Finalizar Cadastro</button>
            <a href="index.php" class="btn btn-link w-100 mt-2">Voltar</a>
        </form>
    </div>
</body>
</html>