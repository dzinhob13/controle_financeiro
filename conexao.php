<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bd_sistema_dly";

// 1. ESTA LINHA É A CHAVE: Ela desativa os avisos automáticos do driver MySQLi
mysqli_report(MYSQLI_REPORT_OFF);

// 2. O "@" antes do new mysqli também ajuda a silenciar erros imediatos
$mysqli = @new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    // Se houver erro, exibe a interface de falha
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ops! Algo deu errado</title>
        <style>
            body {
                background-color: #f4f7f6;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .container {
                text-align: center;
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                max-width: 400px;
            }
            .icon {
                font-size: 50px;
                color: #e74c3c;
                margin-bottom: 20px;
            }
            h1 {
                color: #2c3e50;
                font-size: 24px;
                margin-bottom: 10px;
            }
            p {
                color: #7f8c8d;
                line-height: 1.6;
            }
            .btn {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #3498db;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                transition: background 0.3s;
            }
            .btn:hover {
                background-color: #2980b9;
            }
            .error-code {
                font-size: 11px;
                color: #bdc3c7;
                margin-top: 25px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="icon">⚠️</div>
            <h1>Conexão Indisponível</h1>
            <p>Não conseguimos conectar ao sistema de gastos no momento. Estamos trabalhando para estabilizar o banco de dados <b>bd_sistema_dly</b>.</p>
            
            <a href="javascript:location.reload();" class="btn">Tentar Novamente</a>
            
            <div class="error-code">
                Código do erro: <?php echo $mysqli->connect_errno; ?>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>