<?php
// Exercício 2 — Calculadora de Média

$nome  = '';
$nota1 = '';
$nota2 = '';
$erros = [];
$valido = false;
$media = 0;
$situacao = '';
$classe = '';

// Converte o texto digitado em número (aceita 7,5 e 7.5).
// Retorna false se não for um número válido.
function lerNota($texto)
{
    return filter_var(str_replace(',', '.', trim($texto)), FILTER_VALIDATE_FLOAT);
}

// Uma nota só é válida se for número e estiver entre 0 e 10
function notaValida($nota)
{
    return $nota !== false && $nota >= 0 && $nota <= 10;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Receber
    $nome  = trim($_POST['nome']  ?? '');
    $nota1 = trim($_POST['nota1'] ?? '');
    $nota2 = trim($_POST['nota2'] ?? '');

    // 2) Converter para número
    $n1 = lerNota($nota1);
    $n2 = lerNota($nota2);

    // 3) Validar ANTES de calcular
    if ($nome === '') {
        $erros[] = 'O nome do aluno é obrigatório.';
    }
    if (!notaValida($n1)) {
        $erros[] = 'A nota 1 é inválida: informe um valor entre 0 e 10.';
    }
    if (!notaValida($n2)) {
        $erros[] = 'A nota 2 é inválida: informe um valor entre 0 e 10.';
    }

    // 4) Só calcula se tudo estiver válido
    if (empty($erros)) {
        $valido = true;
        $media = ($n1 + $n2) / 2;
        $mediaComparacao = round($media, 6); // evita ruído de ponto flutuante

        // 5) Decisão: a ordem das condições importa (da maior faixa para a menor)
        if ($mediaComparacao >= 7) {
            $situacao = 'APROVADO';
            $classe = 'aprovado';
        } elseif ($mediaComparacao >= 4) {
            $situacao = 'RECUPERAÇÃO';
            $classe = 'recuperacao';
        } else {
            $situacao = 'REPROVADO';
            $classe = 'reprovado';
        }
    }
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
    <title>Calculadora de Média</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
    <h1>Calculadora de Média</h1>

    <!-- novalidate: a validação oficial é feita no PHP -->
    <form method="POST" action="" novalidate>
        <label for="nome">Nome do aluno</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">

        <label for="nota1">Nota 1</label>
        <input type="text" inputmode="decimal" id="nota1" name="nota1" value="<?= e($nota1) ?>">

        <label for="nota2">Nota 2</label>
        <input type="text" inputmode="decimal" id="nota2" name="nota2" value="<?= e($nota2) ?>">

        <button type="submit">Calcular</button>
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
            <strong>Resultado</strong>
            <p>Aluno: <?= e($nome) ?></p>
            <p>Média: <?= number_format($media, 2, ',', '.') ?></p>
            <p>Situação: <span class="<?= e($classe) ?>"><?= e($situacao) ?></span></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
