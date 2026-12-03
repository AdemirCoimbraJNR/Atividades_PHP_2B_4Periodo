<?php
// Exercício 3 — Simulador de Pedido

$tiposPermitidos = ['comum', 'premium'];

$cliente    = '';
$produto    = '';
$preco      = '';
$quantidade = '';
$tipo       = 'comum';
$erros = [];
$valido = false;

// Converte o preço digitado em número (aceita 250,00 / 250.00 / 1.250,50)
function lerPreco($texto)
{
    $texto = trim($texto);
    if (strpos($texto, ',') !== false) {
        $texto = str_replace('.', '', $texto);   // remove separador de milhar
        $texto = str_replace(',', '.', $texto);  // vírgula vira ponto decimal
    }
    return filter_var($texto, FILTER_VALIDATE_FLOAT);
}

function moeda($valor)
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Receber
    $cliente    = trim($_POST['cliente']    ?? '');
    $produto    = trim($_POST['produto']    ?? '');
    $preco      = trim($_POST['preco']      ?? '');
    $quantidade = trim($_POST['quantidade'] ?? '');
    $tipo       = trim($_POST['tipo']       ?? '');

    // 2) Converter
    $precoNumero      = lerPreco($preco);
    $quantidadeNumero = filter_var($quantidade, FILTER_VALIDATE_INT);

    // 3) Validar ANTES de qualquer cálculo
    if ($cliente === '') {
        $erros[] = 'O nome do cliente é obrigatório.';
    }
    if ($produto === '') {
        $erros[] = 'O produto é obrigatório.';
    }
    if ($precoNumero === false || $precoNumero <= 0) {
        $erros[] = 'O preço unitário deve ser um número maior que zero.';
    }
    if ($quantidadeNumero === false || $quantidadeNumero <= 0) {
        $erros[] = 'A quantidade deve ser um número inteiro maior que zero.';
    }
    if (!in_array($tipo, $tiposPermitidos, true)) {
        $erros[] = 'Selecione um tipo de cliente válido (comum ou premium).';
    }

    // 4) Calcular (somente com dados válidos)
    if (empty($erros)) {
        $valido = true;

        // Subtotal = preço unitário x quantidade
        $subtotal = round($precoNumero * $quantidadeNumero, 2);

        // 5) Decisão: desconto por valor da compra (da maior faixa para a menor)
        if ($subtotal >= 500) {
            $percentual = 10;
        } elseif ($subtotal >= 200) {
            $percentual = 5;
        } else {
            $percentual = 0;
        }

        // Cliente premium recebe mais 2%, somados ao percentual já obtido
        if ($tipo === 'premium') {
            $percentual += 2;
        }

        $desconto   = round($subtotal * $percentual / 100, 2);
        $valorFinal = $subtotal - $desconto;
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
    <title>Simulador de Pedido</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
    <h1>Simulador de Pedido</h1>

    <!-- novalidate: a validação oficial é feita no PHP -->
    <form method="POST" action="" novalidate>
        <label for="cliente">Nome do cliente</label>
        <input type="text" id="cliente" name="cliente" value="<?= e($cliente) ?>">

        <label for="produto">Produto</label>
        <input type="text" id="produto" name="produto" value="<?= e($produto) ?>">

        <label for="preco">Preço unitário (R$)</label>
        <input type="text" inputmode="decimal" id="preco" name="preco" placeholder="100,00" value="<?= e($preco) ?>">

        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade" value="<?= e($quantidade) ?>">

        <label for="tipo">Tipo de cliente</label>
        <select id="tipo" name="tipo">
            <?php foreach ($tiposPermitidos as $opcao): ?>
                <option value="<?= e($opcao) ?>" <?= ($tipo === $opcao) ? 'selected' : '' ?>>
                    <?= e(ucfirst($opcao)) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Simular pedido</button>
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
            <strong>Resumo do pedido</strong>
            <p>Cliente: <?= e($cliente) ?> (<?= e($tipo) ?>)</p>
            <p>Produto: <?= e($produto) ?></p>
            <p>Preço unitário: <?= moeda($precoNumero) ?></p>
            <p>Quantidade: <?= (int) $quantidadeNumero ?></p>
            <p>Subtotal: <?= moeda($subtotal) ?></p>
            <p>Desconto total: <?= (int) $percentual ?>%</p>
            <p>Valor do desconto: <?= moeda($desconto) ?></p>
            <p><strong>Valor final a pagar: <?= moeda($valorFinal) ?></strong></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
