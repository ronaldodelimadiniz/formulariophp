<?php
session_start();
$erros = isset($_SESSION['erros']) ? $_SESSION['erros'] : [];
$dados = isset($_SESSION['dados']) ? $_SESSION['dados'] : [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Contato</title>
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
            max-width: 520px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 8px;
            font-size: 26px;
        }
        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 28px;
            font-size: 14px;
        }
        .campo {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 4px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        label .obrigatorio {
            color: #e74c3c;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        .erro {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 4px;
        }
        .erro-geral {
            background: #fdecea;
            color: #c0392b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #e74c3c;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        button:hover { opacity: 0.9; }
        .radio-group {
            display: flex;
            gap: 20px;
            padding-top: 4px;
        }
        .radio-group label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 400;
            cursor: pointer;
        }
        .radio-group input[type="radio"] {
            width: auto;
            accent-color: #667eea;
        }
        @media (max-width: 480px) {
            .container { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cadastro de Contato</h1>
        <p class="subtitle">Preencha os campos abaixo para se cadastrar</p>

        <?php if (!empty($erros)): ?>
            <div class="erro-geral">
                <strong>Corrija os seguintes erros:</strong><br>
                <?php foreach ($erros as $erro): ?>
                    &bull; <?= htmlspecialchars($erro) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="processar.php" method="POST" novalidate>
            <div class="campo">
                <label for="nome">Nome completo <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" placeholder="Seu nome completo" value="<?= htmlspecialchars(isset($dados['nome']) ? $dados['nome'] : '') ?>" required>
            </div>

            <div class="campo">
                <label for="email">E-mail <span class="obrigatorio">*</span></label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" value="<?= htmlspecialchars(isset($dados['email']) ? $dados['email'] : '') ?>" required>
            </div>

            <div class="campo">
                <label for="idade">Idade <span class="obrigatorio">*</span></label>
                <input type="number" id="idade" name="idade" placeholder="Sua idade" min="0" max="150" step="1" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?= htmlspecialchars(isset($dados['idade']) ? $dados['idade'] : '') ?>" required>
            </div>

            <div class="campo">
                <label for="cidade">Cidade <span class="obrigatorio">*</span></label>
                <input type="text" id="cidade" name="cidade" placeholder="Sua cidade" value="<?= htmlspecialchars(isset($dados['cidade']) ? $dados['cidade'] : '') ?>" required>
            </div>

            <div class="campo">
                <label>Sexo <span class="obrigatorio">*</span></label>
                <div class="radio-group">
                    <label><input type="radio" name="sexo" value="Masculino" <?= ((isset($dados['sexo']) ? $dados['sexo'] : '') === 'Masculino') ? 'checked' : '' ?> required> Masculino</label>
                    <label><input type="radio" name="sexo" value="Feminino" <?= ((isset($dados['sexo']) ? $dados['sexo'] : '') === 'Feminino') ? 'checked' : '' ?> required> Feminino</label>
                    <label><input type="radio" name="sexo" value="Outro" <?= ((isset($dados['sexo']) ? $dados['sexo'] : '') === 'Outro') ? 'checked' : '' ?> required> Outro</label>
                </div>
            </div>

            <div class="campo">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" placeholder="Alguma observação?"><?= htmlspecialchars(isset($dados['observacoes']) ? $dados['observacoes'] : '') ?></textarea>
            </div>

            <button type="submit">Enviar Cadastro</button>
        </form>
    </div>
</body>
</html>
