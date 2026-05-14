<?php
ob_start(); 
require 'conexao.php';
session_start();

if (isset($_GET['sair'])) { session_destroy(); header("Location: index.php"); exit; }
if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$isAdmin = ($_SESSION['usuario_nivel'] == 1);
$pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 'inicio';

// Função auxiliar para manter o mês e ano na URL ao recarregar a página
function redirecionarAtual() {
    $params = $_GET;
    $url = "painel.php?" . http_build_query($params);
    header("Location: $url");
    exit;
}

// --- PROCESSAMENTOS (ADMIN) ---
if ($isAdmin) {
    // -----------------------------------------
    // USUÁRIOS
    // -----------------------------------------
    if (isset($_POST['salvar_edicao'])) {
        $id_u = $_POST['id_usuario'];
        $u_login = $_POST['usuario'];
        $u_nome = $_POST['nome_completo'];
        $u_email = $_POST['email'];
        $u_cpf = $_POST['cpf'];
        $u_nivel = $_POST['novo_nivel'];
        if (!empty($_POST['nova_senha'])) {
            $pass = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE usuarios SET usuario=?, nome_completo=?, email=?, cpf=?, nivel=?, senha=? WHERE id=?");
            $stmt->bind_param("ssssisi", $u_login, $u_nome, $u_email, $u_cpf, $u_nivel, $pass, $id_u);
        } else {
            $stmt = $mysqli->prepare("UPDATE usuarios SET usuario=?, nome_completo=?, email=?, cpf=?, nivel=? WHERE id=?");
            $stmt->bind_param("ssssii", $u_login, $u_nome, $u_email, $u_cpf, $u_nivel, $id_u);
        }
        $stmt->execute(); redirecionarAtual();
    }

    if (isset($_POST['confirmar_exclusao'])) {
        if ($_POST['id_usuario'] != $_SESSION['usuario_id']) {
            $stmt = $mysqli->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $_POST['id_usuario']);
            $stmt->execute();
        }
        redirecionarAtual();
    }

    // -----------------------------------------
    // FINANCEIRO: CARTÕES
    // -----------------------------------------
    if (isset($_POST['salvar_cartao'])) {
        $id_cartao = $_POST['id_cartao'] ?? '';
        if (!empty($id_cartao)) {
            $stmt = $mysqli->prepare("UPDATE cartoes SET nome_cartao=?, limite_total=?, dia_vencimento=?, saldo_inicial=? WHERE id=?");
            $stmt->bind_param("sdidi", $_POST['nome_cartao'], $_POST['limite'], $_POST['vencimento'], $_POST['saldo_inicial'], $id_cartao);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO cartoes (nome_cartao, limite_total, dia_vencimento, saldo_inicial) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdid", $_POST['nome_cartao'], $_POST['limite'], $_POST['vencimento'], $_POST['saldo_inicial']);
        }
        $stmt->execute(); redirecionarAtual();
    }

    if (isset($_POST['excluir_cartao'])) {
        $stmt = $mysqli->prepare("DELETE FROM cartoes WHERE id = ?");
        $stmt->bind_param("i", $_POST['id_cartao']);
        $stmt->execute(); redirecionarAtual();
    }

    // -----------------------------------------
    // FINANCEIRO: GASTOS (COMPRAS)
    // -----------------------------------------
    if (isset($_POST['salvar_gasto'])) {
        $id_gasto = $_POST['id_gasto'] ?? '';
        if (!empty($id_gasto)) {
            $stmt = $mysqli->prepare("UPDATE compras SET cartao_id=?, descricao=?, valor_total=?, parcelas_total=?, data_compra=? WHERE id=?");
            $stmt->bind_param("isdisi", $_POST['cartao_id'], $_POST['descricao'], $_POST['valor'], $_POST['parcelas'], $_POST['data_compra'], $id_gasto);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO compras (cartao_id, descricao, valor_total, parcelas_total, data_compra) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isdis", $_POST['cartao_id'], $_POST['descricao'], $_POST['valor'], $_POST['parcelas'], $_POST['data_compra']);
        }
        $stmt->execute(); redirecionarAtual();
    }

    if (isset($_POST['excluir_gasto_acao'])) {
        $stmt = $mysqli->prepare("DELETE FROM compras WHERE id = ?");
        $stmt->bind_param("i", $_POST['id_gasto']);
        $stmt->execute(); redirecionarAtual();
    }

    // -----------------------------------------
    // FINANCEIRO: GANHOS (ENTRADAS)
    // -----------------------------------------
    if (isset($_POST['salvar_ganho'])) {
        $id_ganho = $_POST['id_ganho'] ?? '';
        if (!empty($id_ganho)) {
            $stmt = $mysqli->prepare("UPDATE ganhos SET descricao=?, valor=?, data_ganho=? WHERE id=?");
            $stmt->bind_param("sdsi", $_POST['descricao'], $_POST['valor'], $_POST['data_ganho'], $id_ganho);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO ganhos (descricao, valor, data_ganho) VALUES (?, ?, ?)");
            $stmt->bind_param("sds", $_POST['descricao'], $_POST['valor'], $_POST['data_ganho']);
        }
        $stmt->execute(); redirecionarAtual();
    }

    if (isset($_POST['excluir_ganho_acao'])) {
        $stmt = $mysqli->prepare("DELETE FROM ganhos WHERE id = ?");
        $stmt->bind_param("i", $_POST['id_ganho']);
        $stmt->execute(); redirecionarAtual();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>DLY - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background-color: #212529; color: white; z-index: 1000; }
        .sidebar-header { padding: 25px; text-align: center; background: #1a1d20; border-bottom: 1px solid #333; }
        .sidebar a { padding: 15px 25px; text-decoration: none; color: #adb5bd; display: block; transition: 0.3s; }
        .sidebar a:hover { background-color: #343a40; color: white; }
        .sidebar a.active { background-color: #0d6efd; color: white; border-radius: 0 30px 30px 0; margin-right: 15px; }
        .main-content { margin-left: 250px; padding: 40px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .sidebar-card { border-left: 5px solid; }
        @media (max-width: 768px) { .sidebar { width: 70px; } .sidebar span, .sidebar-header h4 { display: none; } .main-content { margin-left: 70px; padding: 20px; } }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="sidebar-header"><h4><strong>DLY</strong> Admin</h4></div>
    <div class="mt-4">
        <a href="?pagina=inicio" class="<?= $pagina == 'inicio' ? 'active' : '' ?>"><i class="bi bi-house-door me-2"></i> <span>Início</span></a>
        <a href="?pagina=financeiro" class="<?= $pagina == 'financeiro' ? 'active' : '' ?>"><i class="bi bi-wallet2 me-2"></i> <span>Financeiro</span></a>
        <?php if($isAdmin): ?>
            <a href="?pagina=usuarios" class="<?= $pagina == 'usuarios' ? 'active' : '' ?>"><i class="bi bi-people me-2"></i> <span>Usuários</span></a>
        <?php endif; ?>
        <hr class="mx-3 opacity-25">
        <a href="?sair=1" class="text-danger mt-5"><i class="bi bi-box-arrow-left me-2"></i> <span>Sair</span></a>
    </div>
</div>

<div class="main-content">
    
    <?php if ($pagina == 'inicio'): ?>
        <div class="container-fluid">
            <h2>Bem-vindo, <?= $_SESSION['usuario_nome'] ?? 'Usuário' ?>!</h2>
            <div class="card p-5 mt-4 text-center">
                <i class="bi bi-graph-up-arrow text-primary mb-3" style="font-size: 3rem;"></i>
                <h3>Pronto para organizar hoje?</h3>
                <p class="text-muted">Utilize o menu lateral para gerenciar usuários ou suas finanças.</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($pagina == 'usuarios' && $isAdmin): ?>
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0"><i class="bi bi-person-gear"></i> Administração de Membros</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Usuário / Nome</th><th>E-mail / CPF</th><th>Nível</th><th class="text-center">Ações</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $res = $mysqli->query("SELECT * FROM usuarios"); 
                            $modais_usuarios = ''; 
                            while($u = $res->fetch_assoc()): 
                            ?>
                            <tr>
                                <td class="ps-3"><strong><?= $u['usuario'] ?></strong><br><small class="text-muted"><?= $u['nome_completo'] ?></small></td>
                                <td><small><?= $u['email'] ?></small><br><small class="text-muted"><?= $u['cpf'] ?></small></td>
                                <td><?= ($u['nivel'] == 1) ? '<span class="badge bg-danger">Admin</span>' : '<span class="badge bg-secondary">Comum</span>' ?></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUser<?= $u['id'] ?>"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delUser<?= $u['id'] ?>"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            
                            <?php ob_start(); ?>
                            <div class="modal fade" id="editUser<?= $u['id'] ?>" tabindex="-1"><div class="modal-dialog modal-lg"><form method="POST" class="modal-content"><div class="modal-header"><h5>Editar #<?= $u['id'] ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body row g-3"><input type="hidden" name="id_usuario" value="<?= $u['id'] ?>"><div class="col-md-6"><label>Login</label><input type="text" name="usuario" class="form-control" value="<?= $u['usuario'] ?>" required></div><div class="col-md-6"><label>Nova Senha</label><input type="password" name="nova_senha" class="form-control" placeholder="Deixe em branco para manter"></div><div class="col-12"><label>Nome</label><input type="text" name="nome_completo" class="form-control" value="<?= $u['nome_completo'] ?>" required></div><div class="col-md-6"><label>E-mail</label><input type="email" name="email" class="form-control" value="<?= $u['email'] ?>" required></div><div class="col-md-6"><label>CPF</label><input type="text" name="cpf" class="form-control" value="<?= $u['cpf'] ?>" required></div><div class="col-md-6"><label>Nível</label><select name="novo_nivel" class="form-select"><option value="0" <?= $u['nivel']==0?'selected':'' ?>>Comum</option><option value="1" <?= $u['nivel']==1?'selected':'' ?>>Admin</option></select></div></div><div class="modal-footer"><button type="submit" name="salvar_edicao" class="btn btn-success w-100">Salvar Alterações</button></div></form></div></div>
                            <div class="modal fade" id="delUser<?= $u['id'] ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content"><div class="modal-header bg-danger text-white"><h5>Excluir</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body text-center"><input type="hidden" name="id_usuario" value="<?= $u['id'] ?>"><p>Excluir <strong><?= $u['usuario'] ?></strong>?</p></div><div class="modal-footer"><button type="submit" name="confirmar_exclusao" class="btn btn-danger w-100">Confirmar</button></div></form></div></div>
                            <?php $modais_usuarios .= ob_get_clean(); endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?= $modais_usuarios ?>
    <?php endif; ?>

    <?php if ($pagina == 'financeiro' && $isAdmin): 
        $mesA = $_GET['ver_mes'] ?? date('m');
        $anoA = $_GET['ver_ano'] ?? date('Y');
        $dataFiltro = new DateTime("$anoA-$mesA-01");
        $dataFiltro->modify('last day of this month');
        $strLimite = $dataFiltro->format('Y-m-d');

        // Pré-carrega todos os cartões para os menus dropdown (Melhora performance)
        $cartoesArray = [];
        $resCartoes = $mysqli->query("SELECT * FROM cartoes");
        while ($c = $resCartoes->fetch_assoc()) { $cartoesArray[] = $c; }

        $totalFaturaMesSolicitado = 0; $totalGastoHistoricoAteHoje = 0; $totalFaturasFuturas = 0; 
        $compras_lista = [];

        // LÓGICA MANTIDA: Fechamento de Fatura 7 dias antes.
        $res = $mysqli->query("SELECT c.*, car.nome_cartao, car.dia_vencimento FROM compras c JOIN cartoes car ON c.cartao_id = car.id");
        while($g = $res->fetch_assoc()) {
            $dataCompra = new DateTime($g['data_compra']);
            $diaCompra = (int)$dataCompra->format('d');
            $vencimento = (int)$g['dia_vencimento'];
            
            $diaFechamento = $vencimento - 7;
            if ($diaFechamento <= 0) { $diaFechamento += 30; } 

            $primeiroMesGasto = new DateTime($dataCompra->format('Y-m-01'));
            if ($diaCompra >= $diaFechamento) {
                $primeiroMesGasto->modify('+1 month');
            }
            
            for ($i = 0; $i < $g['parcelas_total']; $i++) {
                $dataParcela = clone $primeiroMesGasto;
                $dataParcela->modify("+$i month");
                $valorP = $g['valor_total'] / $g['parcelas_total'];
                
                if ($dataParcela <= $dataFiltro) { $totalGastoHistoricoAteHoje += $valorP; }
                if ($dataParcela->format('Y-m') == "$anoA-$mesA") {
                    $totalFaturaMesSolicitado += $valorP;
                    $g['n_p'] = ($i + 1); $g['v_p'] = $valorP; $compras_lista[] = $g;
                } elseif ($dataParcela > $dataFiltro) { $totalFaturasFuturas += $valorP; }
            }
        }

        $resG = $mysqli->query("SELECT * FROM ganhos WHERE data_ganho <= '$strLimite'");
        $totalGanhosH = 0; while($gn = $resG->fetch_assoc()) { $totalGanhosH += $gn['valor']; }
        
        $saldoIni = 0; foreach ($cartoesArray as $c) { $saldoIni += $c['saldo_inicial']; }
        $saldoProjetado = ($saldoIni + $totalGanhosH) - $totalGastoHistoricoAteHoje;
        
        $modaisFinanceiros = ''; // Guarda modais únicos de edição
    ?>
        
        <div class="card p-3 mb-4 shadow-sm">
            <form method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="pagina" value="financeiro">
                <div class="col-auto"><strong>Visualizar Período:</strong></div>
                <div class="col-auto">
                    <select name="ver_mes" class="form-select">
                        <?php for($m=1;$m<=12;$m++){$mv=str_pad($m,2,'0',STR_PAD_LEFT); echo "<option value='$mv' ".($mv==$mesA?'selected':'').">Mês $mv</option>";} ?>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="ver_ano" class="form-select">
                        <?php for($a=2023;$a<=2035;$a++){echo "<option value='$a' ".($a==$anoA?'selected':'').">$a</option>";} ?>
                    </select>
                </div>
                <div class="col-auto"><button type="submit" class="btn btn-dark px-4">Filtrar</button></div>
            </form>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card p-3 sidebar-card border-primary text-center"><h6>SALDO ACUMULADO</h6><h3 class="text-primary">R$ <?= number_format($saldoProjetado, 2, ',', '.') ?></h3></div></div>
            <div class="col-md-4"><div class="card p-3 sidebar-card border-danger text-center"><h6>FATURA <?= "$mesA/$anoA" ?></h6><h3 class="text-danger">R$ <?= number_format($totalFaturaMesSolicitado, 2, ',', '.') ?></h3></div></div>
            <div class="col-md-4"><div class="card p-3 sidebar-card border-warning text-center"><h6>DÍVIDAS FUTURAS</h6><h3 class="text-warning">R$ <?= number_format($totalFaturasFuturas, 2, ',', '.') ?></h3></div></div>
        </div>

        <div class="row">
            <div class="col-md-4">
                
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span>Minhas Contas</span>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCartao"><i class="bi bi-plus-lg"></i></button>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach($cartoesArray as $c): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center small">
                            <div><b><?= $c['nome_cartao'] ?></b><br><span class="text-muted">R$ <?= number_format($c['saldo_inicial'], 2, ',', '.') ?></span></div>
                            <div class="d-flex gap-1">
                                <button class="btn btn-outline-secondary btn-sm border-0" data-bs-toggle="modal" data-bs-target="#editCartao<?= $c['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este cartão/conta? Todos os gastos vinculados a ela serão apagados.')">
                                    <input type="hidden" name="id_cartao" value="<?= $c['id'] ?>">
                                    <button name="excluir_cartao" class="btn btn-outline-danger btn-sm border-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        <?php ob_start(); ?>
                        <div class="modal fade" id="editCartao<?= $c['id'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Editar Conta</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_cartao" value="<?= $c['id'] ?>"><label>Nome</label><input type="text" name="nome_cartao" class="form-control mb-2" value="<?= htmlspecialchars($c['nome_cartao']) ?>" required><label>Limite</label><input type="number" step="0.01" name="limite" class="form-control mb-2" value="<?= $c['limite_total'] ?>" required><label>Dia Vencimento</label><input type="number" name="vencimento" class="form-control mb-2" value="<?= $c['dia_vencimento'] ?>" required><label>Saldo Inicial</label><input type="number" step="0.01" name="saldo_inicial" class="form-control" value="<?= $c['saldo_inicial'] ?>"></div><div class="modal-footer"><button type="submit" name="salvar_cartao" class="btn btn-primary w-100">Salvar Alterações</button></div></form></div></div>
                        <?php $modaisFinanceiros .= ob_get_clean(); endforeach; ?>
                    </div>
                </div>
                
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <span>Ganhos</span>
                        <button class="btn btn-light btn-sm text-success" data-bs-toggle="modal" data-bs-target="#modalGanho"><i class="bi bi-plus-lg"></i></button>
                    </div>
                    <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                        <?php $resG2 = $mysqli->query("SELECT * FROM ganhos ORDER BY data_ganho DESC"); while($g=$resG2->fetch_assoc()): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center small">
                            <div><span><?= htmlspecialchars($g['descricao']) ?></span><br><b class="text-success">R$ <?= number_format($g['valor'], 2, ',', '.') ?></b></div>
                            <div class="d-flex gap-1">
                                <button class="btn btn-outline-secondary btn-sm border-0" data-bs-toggle="modal" data-bs-target="#editGanho<?= $g['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este ganho?')"><input type="hidden" name="id_ganho" value="<?= $g['id'] ?>"><button name="excluir_ganho_acao" class="btn btn-outline-danger btn-sm border-0"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </div>
                        <?php ob_start(); ?>
                        <div class="modal fade" id="editGanho<?= $g['id'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Editar Ganho</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_ganho" value="<?= $g['id'] ?>"><label>Descrição</label><input type="text" name="descricao" class="form-control mb-2" value="<?= htmlspecialchars($g['descricao']) ?>" required><label>Valor</label><input type="number" step="0.01" name="valor" class="form-control mb-2" value="<?= $g['valor'] ?>" required><label>Data</label><input type="date" name="data_ganho" class="form-control" value="<?= date('Y-m-d', strtotime($g['data_ganho'])) ?>"></div><div class="modal-footer"><button type="submit" name="salvar_ganho" class="btn btn-success w-100">Salvar Alterações</button></div></form></div></div>
                        <?php $modaisFinanceiros .= ob_get_clean(); endwhile; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0">Lançamentos da Fatura</h5>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalGasto"><i class="bi bi-cart-plus me-1"></i> Novo Gasto</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover small mb-0">
                            <thead class="table-light"><tr><th>Descrição</th><th>Cartão</th><th>Parc.</th><th class="text-end">Valor</th><th class="text-center">Ações</th></tr></thead>
                            <tbody>
                                <?php 
                                $modaisGastosUnicos = []; 
                                foreach($compras_lista as $it): ?>
                                <tr>
                                    <td><?= htmlspecialchars($it['descricao']) ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($it['nome_cartao']) ?></span></td>
                                    <td><?= $it['n_p'] ?>/<?= $it['parcelas_total'] ?></td>
                                    <td class="text-end fw-bold">R$ <?= number_format($it['v_p'], 2, ',', '.') ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary border-0" data-bs-toggle="modal" data-bs-target="#editGasto<?= $it['id'] ?>"><i class="bi bi-pencil-square"></i></button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este gasto? (Isto apaga todas as parcelas desta compra)')"><input type="hidden" name="id_gasto" value="<?= $it['id'] ?>"><button name="excluir_gasto_acao" class="btn btn-sm text-danger border-0 bg-transparent"><i class="bi bi-trash"></i></button></form>
                                    </td>
                                </tr>
                                <?php 
                                if (!in_array($it['id'], $modaisGastosUnicos)): 
                                    $modaisGastosUnicos[] = $it['id'];
                                    ob_start(); ?>
                                    <div class="modal fade" id="editGasto<?= $it['id'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Editar Gasto Completo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_gasto" value="<?= $it['id'] ?>">
                                    <label>Cartão / Conta</label>
                                    <select name="cartao_id" class="form-select mb-2">
                                        <?php foreach($cartoesArray as $r){ $sel = ($r['id']==$it['cartao_id'])?'selected':''; echo "<option value='{$r['id']}' $sel>{$r['nome_cartao']}</option>"; } ?>
                                    </select>
                                    <label>Descrição</label><input type="text" name="descricao" class="form-control mb-2" value="<?= htmlspecialchars($it['descricao']) ?>" required>
                                    <div class="row"><div class="col-6"><label>Valor Total da Compra</label><input type="number" step="0.01" name="valor" class="form-control" value="<?= $it['valor_total'] ?>" required></div><div class="col-6"><label>Parcelas Totais</label><input type="number" name="parcelas" class="form-control" value="<?= $it['parcelas_total'] ?>" min="1"></div></div><label class="mt-2">Data da Compra Original</label><input type="date" name="data_compra" class="form-control" value="<?= date('Y-m-d', strtotime($it['data_compra'])) ?>">
                                    <div class="alert alert-warning mt-3 small"><i class="bi bi-info-circle"></i> Atenção: Alterar o valor/parcelas aqui recalculará todas as faturas do sistema.</div>
                                    </div><div class="modal-footer"><button type="submit" name="salvar_gasto" class="btn btn-danger w-100">Salvar Alterações</button></div></form></div></div>
                                <?php $modaisFinanceiros .= ob_get_clean(); endif; endforeach; ?>
                                <?php if(empty($compras_lista)) echo "<tr><td colspan='5' class='text-center p-4 text-muted'>Nenhum lançamento encontrado para esta fatura.</td></tr>"; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?= $modaisFinanceiros ?>

        <div class="modal fade" id="modalCartao" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Nova Conta / Cartão</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_cartao" value=""><label>Nome</label><input type="text" name="nome_cartao" class="form-control mb-2" required><label>Limite Total</label><input type="number" step="0.01" name="limite" class="form-control mb-2" required><label>Dia Vencimento</label><input type="number" name="vencimento" class="form-control mb-2" min="1" max="31" required><label>Saldo Inicial (Conta / Dinheiro)</label><input type="number" step="0.01" name="saldo_inicial" class="form-control" value="0.00"></div><div class="modal-footer"><button type="submit" name="salvar_cartao" class="btn btn-primary w-100">Cadastrar</button></div></form></div></div>
        
        <div class="modal fade" id="modalGasto" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Lançar Nova Despesa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_gasto" value=""><label>Cartão / Forma de Pagamento</label><select name="cartao_id" class="form-select mb-2"><?php foreach($cartoesArray as $r) echo "<option value='{$r['id']}'>{$r['nome_cartao']}</option>"; ?></select><label>Descrição da Compra</label><input type="text" name="descricao" class="form-control mb-2" required><div class="row"><div class="col-6"><label>Valor Total (R$)</label><input type="number" step="0.01" name="valor" class="form-control" required></div><div class="col-6"><label>Parcelas</label><input type="number" name="parcelas" class="form-control" value="1" min="1"></div></div><label class="mt-2">Data da Compra</label><input type="date" name="data_compra" class="form-control" value="<?= date('Y-m-d') ?>"></div><div class="modal-footer"><button type="submit" name="salvar_gasto" class="btn btn-danger w-100">Registrar Despesa</button></div></form></div></div>
        
        <div class="modal fade" id="modalGanho" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content"><div class="modal-header"><h5>Nova Entrada de Dinheiro</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id_ganho" value=""><label>Descrição (Ex: Salário, PIX, Freelance)</label><input type="text" name="descricao" class="form-control mb-2" required><label>Valor (R$)</label><input type="number" step="0.01" name="valor" class="form-control mb-2" required><label>Data do Recebimento</label><input type="date" name="data_ganho" class="form-control" value="<?= date('Y-m-d') ?>"></div><div class="modal-footer"><button type="submit" name="salvar_ganho" class="btn btn-success w-100">Salvar Entrada</button></div></form></div></div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>