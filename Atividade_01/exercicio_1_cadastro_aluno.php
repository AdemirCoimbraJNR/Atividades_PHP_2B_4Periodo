<?php
// Exercício 1 — Cadastro de Aluno

// Valores iniciais do formulário
$nome  = '';
$curso = '';
$idade = '';
$erros = [];
$valido = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Receber (trim remove espaços do início e do fim)
    $nome  = trim($_POST['nome']  ?? '');
    $curso = trim($_POST['curso'] ?? '');
    $idade = trim($_POST['idade'] ?? '');

    // 2) Converter: a idade chega como texto e precisa virar inteiro
    $idadeNumero = filter_var($idade, FILTER_VALIDATE_INT);

    // 3) Validar
    if ($nome === '') {
        $erros[] = 'O nome do aluno é obrigatório.';
    }
    if ($idadeNumero === false || $idadeNumero <= 0) {
        $erros[] = 'A idade deve ser um número inteiro maior que zero.';
    }

    $valido = empty($erros);
}

function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
    <h1>Cadastro de Aluno</h1>

    <!-- novalidate: a validação oficial é feita no PHP -->
    <form method="POST" action="" novalidate>
        <label for="nome">Nome do aluno</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">

        <label for="curso">Curso</label>
        <input type="text" id="curso" name="curso" value="<?= e($curso) ?>">

        <label for="idade">Idade</label>
        <input type="number" id="idade" name="idade" value="<?= e($idade) ?>">

        <button type="submit">Enviar</button>
    </form>

    <?php if (!empty($erros)): ?>
        <div class="msg erro">
            <strong>Existem dados inválidos:</strong>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($valido): ?>
        <div class="msg resumo">
            <strong>Resumo do cadastro</strong>
            <p>Nome: <?= e($nome) ?></p>
            <p>Curso: <?= e($curso !== '' ? $curso : 'Não informado') ?></p>
            <p>Idade: <?= (int) $idadeNumero ?> anos</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
