<?php
require 'config.php';

$acao = $_POST['acao'] ?? '';

if ($acao == 'cadastrar_cartao') {
    $nome = $_POST['nome'];
    $limite = $_POST['limite'];
    
    $sql = "INSERT INTO cartoes (nome_cartao, limite_total, dia_vencimento) VALUES (?, ?, 10)";
    $pdo->prepare($sql)->execute([$nome, $limite]);
}

if ($acao == 'cadastrar_compra') {
    $cartao_id = $_POST['cartao_id'];
    $desc = $_POST['descricao'];
    $valor = $_POST['valor'];
    $parc = $_POST['parcelas'];
    $data = $_POST['data'];

    $sql = "INSERT INTO compras (cartao_id, descricao, valor_total, parcelas_total, data_compra) VALUES (?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$cartao_id, $desc, $valor, $parc, $data]);
}

header("Location: index.php"); // Volta para a tela principal
?>