<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nome = trim(isset($_POST['nome']) ? $_POST['nome'] : '');
$email = trim(isset($_POST['email']) ? $_POST['email'] : '');
$idade = trim(isset($_POST['idade']) ? $_POST['idade'] : '');
$cidade = trim(isset($_POST['cidade']) ? $_POST['cidade'] : '');
$sexo = trim(isset($_POST['sexo']) ? $_POST['sexo'] : '');
$observacoes = trim(isset($_POST['observacoes']) ? $_POST['observacoes'] : '');

$erros = [];

if ($nome === '') {
    $erros[] = 'O campo Nome completo é obrigatório.';
}

if ($email === '') {
    $erros[] = 'O campo E-mail é obrigatório.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Informe um e-mail válido.';
}

if ($idade === '') {
    $erros[] = 'O campo Idade é obrigatório.';
} elseif (!is_numeric($idade) || $idade != (int)$idade) {
    $erros[] = 'O campo Idade deve conter apenas números inteiros.';
} elseif ($idade < 0 || $idade > 150) {
    $erros[] = 'Informe uma idade entre 0 e 150.';
}

if ($cidade === '') {
    $erros[] = 'O campo Cidade é obrigatório.';
}

if ($sexo === '') {
    $erros[] = 'O campo Sexo é obrigatório.';
}

if (!empty($erros)) {
    $_SESSION['erros'] = $erros;
    $_SESSION['dados'] = [
        'nome'  => $nome,
        'email'  => $email,
        'idade'  => $idade,
        'cidade' => $cidade,
        'sexo'   => $sexo,
        'observacoes' => $observacoes,
    ];
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Realizado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 540px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 6px;
            font-size: 26px;
        }
        .badge {
            display: inline-block;
            background: #27ae60;
            color: #fff;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 28px;
        }
        .wrapper { text-align: center; }
        .info {
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .linha {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        .linha:last-child { border-bottom: none; }
        .rotulo {
            font-weight: 600;
            color: #555;
            min-width: 130px;
        }
        .valor {
            color: #333;
            word-break: break-word;
        }
        .btn-voltar {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: opacity 0.3s;
        }
        .btn-voltar:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="wrapper">
            <h1>Cadastro Realizado</h1>
            <span class="badge">Confirmação</span>
        </div>

        <div class="info">
            <div class="linha">
                <span class="rotulo">Nome:</span>
                <span class="valor"><?= htmlspecialchars($nome) ?></span>
            </div>
            <div class="linha">
                <span class="rotulo">E-mail:</span>
                <span class="valor"><?= htmlspecialchars($email) ?></span>
            </div>
            <div class="linha">
                <span class="rotulo">Idade:</span>
                <span class="valor"><?= htmlspecialchars($idade) ?> anos</span>
            </div>
            <div class="linha">
                <span class="rotulo">Cidade:</span>
                <span class="valor"><?= htmlspecialchars($cidade) ?></span>
            </div>
            <div class="linha">
                <span class="rotulo">Sexo:</span>
                <span class="valor"><?= htmlspecialchars($sexo) ?></span>
            </div>
            <?php if ($observacoes !== ''): ?>
            <div class="linha">
                <span class="rotulo">Observações:</span>
                <span class="valor"><?= nl2br(htmlspecialchars($observacoes)) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="wrapper">
            <a href="index.php" class="btn-voltar">Voltar ao formulário</a>
        </div>
    </div>
</body>
</html>
