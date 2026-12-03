<?php
// ---------------------------------------------------------------
// Missão da Noite — Sistema de Inscrição para Eventos (EventTech)
// ---------------------------------------------------------------

// Cursos disponíveis (usados no select e na validação)
$cursos = [
    'Desenvolvimento Web',
    'Banco de Dados',
    'Inteligência Artificial',
];

// Valores iniciais (formulário aberto pela primeira vez)
$nome   = '';
$email  = '';
$idade  = '';
$cidade = '';
$curso  = '';

$erro    = '';
$sucesso = false;

// Missão 2 — Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recebe os valores (operador ??) e remove espaços do início e do fim (trim)
    // Os nomes abaixo correspondem exatamente aos atributos name do HTML
    $nome   = trim($_POST['nome']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $idade  = trim($_POST['idade']  ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $curso  = trim($_POST['curso']  ?? '');

    // Missão 3 — Validações, respeitando a ordem pedida
    if ($nome === '') {
        $erro = 'O nome é obrigatório.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erro = 'Informe um e-mail válido.';
    } elseif (filter_var($idade, FILTER_VALIDATE_INT) === false || (int) $idade < 16) {
        $erro = 'A idade mínima é 16 anos.';
    } elseif ($cidade === '') {
        $erro = 'Informe a cidade.';
    } elseif (!in_array($curso, $cursos, true)) {
        $erro = 'Selecione um curso.';
    } else {
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição — Workshop EventTech</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 24px;
            color: #1f2933;
        }
        .container {
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        h1 { font-size: 1.4rem; margin-top: 0; }
        label { display: block; margin: 14px 0 4px; font-weight: bold; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd2d9;
            border-radius: 6px;
            font-size: 1rem;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .mensagem { padding: 12px; border-radius: 6px; margin-bottom: 8px; }
        .erro    { background: #fee2e2; color: #991b1b; }
        .sucesso { background: #dcfce7; color: #166534; }
        .dados p { margin: 4px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inscrição — Workshop EventTech</h1>

        <?php if ($erro !== ''): ?>
            <div class="mensagem erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="mensagem sucesso">
                <strong>Inscrição realizada com sucesso!</strong>
                <div class="dados">
                    <p>Nome: <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Cidade: <?= htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Curso: <?= htmlspecialchars($curso, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- novalidate: a validação é feita no servidor (PHP) -->
        <form method="POST" action="" novalidate>
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome"
                   value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">

            <label for="email">E-mail</label>
            <input type="text" id="email" name="email"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

            <label for="idade">Idade</label>
            <input type="number" id="idade" name="idade"
                   value="<?= htmlspecialchars($idade, ENT_QUOTES, 'UTF-8') ?>">

            <label for="cidade">Cidade</label>
            <input type="text" id="cidade" name="cidade"
                   value="<?= htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8') ?>">

            <label for="curso">Curso desejado</label>
            <select id="curso" name="curso">
                <option value="">-- Selecione um curso --</option>
                <?php foreach ($cursos as $opcao): ?>
                    <option value="<?= htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8') ?>"
                        <?= ($curso === $opcao) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Inscrever-se</button>
        </form>
    </div>
</body>
</html>
