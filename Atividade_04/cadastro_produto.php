<?php
session_start();

// Valores iniciais do formulário
$nome       = '';
$categoria  = '';
$preco      = '';
$quantidade = '';
$erros      = [];

// Mensagem de sucesso (guardada na sessão para aparecer só uma vez)
$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);

// ------------------------------------------------------------
// 1) Chegou um POST? Então recebe os dados.
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Textos: remove espaços do início e do fim
    $nome       = trim($_POST['nome']       ?? '');
    $categoria  = trim($_POST['categoria']  ?? '');
    $preco      = trim($_POST['preco']      ?? '');
    $quantidade = trim($_POST['quantidade'] ?? '');

    // --------------------------------------------------------
    // 2) Converte os valores numéricos
    // --------------------------------------------------------
    // Preço: aceita "250,00", "250.00" e "1.250,50"
    $precoTexto = $preco;
    if (strpos($precoTexto, ',') !== false) {
        $precoTexto = str_replace('.', '', $precoTexto);   // remove separador de milhar
        $precoTexto = str_replace(',', '.', $precoTexto);  // vírgula vira ponto decimal
    }
    $precoNumero = filter_var($precoTexto, FILTER_VALIDATE_FLOAT);

    // Quantidade: precisa ser um número inteiro
    $quantidadeNumero = filter_var($quantidade, FILTER_VALIDATE_INT);

    // --------------------------------------------------------
    // 3) Valida (todos os erros são coletados para o usuário)
    // --------------------------------------------------------
    if ($nome === '') {
        $erros[] = 'O nome do produto é obrigatório.';
    } elseif (tamanhoTexto($nome) > 100) {
        $erros[] = 'O nome deve ter no máximo 100 caracteres.';
    }

    if ($categoria === '') {
        $erros[] = 'A categoria é obrigatória.';
    } elseif (tamanhoTexto($categoria) > 50) {
        $erros[] = 'A categoria deve ter no máximo 50 caracteres.';
    }

    if ($precoNumero === false || $precoNumero <= 0) {
        $erros[] = 'O preço deve ser um número maior que zero.';
    } elseif ($precoNumero > 99999999.99) {
        $erros[] = 'O preço informado é muito alto.';
    }

    if ($quantidadeNumero === false || $quantidadeNumero < 0) {
        $erros[] = 'A quantidade em estoque deve ser um número inteiro igual ou maior que zero.';
    }

    // --------------------------------------------------------
    // 4) Dados válidos? Só então acessa o banco de dados.
    // --------------------------------------------------------
    if (empty($erros)) {
        try {
            require __DIR__ . '/config/conexao.php';

            // PREPARE: o SQL tem apenas parâmetros nomeados, sem valores
            $sql = 'INSERT INTO produtos (nome, categoria, preco, quantidade)
                    VALUES (:nome, :categoria, :preco, :quantidade)';
            $stmt = $pdo->prepare($sql);

            // BIND
            $stmt->bindValue(':nome',       $nome,                   PDO::PARAM_STR);
            $stmt->bindValue(':categoria',  $categoria,              PDO::PARAM_STR);
            $stmt->bindValue(':preco',      number_format($precoNumero, 2, '.', ''), PDO::PARAM_STR);
            $stmt->bindValue(':quantidade', $quantidadeNumero,       PDO::PARAM_INT);

            // EXECUTE
            $stmt->execute();

            // Redireciona para evitar reenvio do formulário ao atualizar a página
            $_SESSION['sucesso'] = 'Produto cadastrado com sucesso!';
            header('Location: cadastro_produto.php');
            exit;

        } catch (PDOException $e) {
            // O detalhe técnico vai para o log; o usuário vê uma mensagem genérica
            error_log('Erro ao cadastrar produto: ' . $e->getMessage());
            $erros[] = 'Não foi possível salvar o produto no momento. Tente novamente.';
        }
    }
}

// Função auxiliar para exibir valores com segurança
function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Conta caracteres (e não bytes), para que acentos não contem em dobro.
// Usa mbstring quando disponível; caso contrário, usa uma expressão regular.
function tamanhoTexto($texto)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texto, 'UTF-8');
    }
    return (int) preg_match_all('/./us', $texto);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background: #f2f4f8; margin: 0; padding: 24px; color: #1f2933; }
        .container { max-width: 480px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h1 { font-size: 1.4rem; margin-top: 0; }
        label { display: block; margin: 14px 0 4px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd2d9; border-radius: 6px; font-size: 1rem; }
        button { margin-top: 20px; width: 100%; padding: 12px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; font-size: 1rem; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .msg { padding: 12px; border-radius: 6px; margin-bottom: 12px; }
        .erro { background: #fee2e2; color: #991b1b; }
        .erro ul { margin: 6px 0 0; padding-left: 20px; }
        .sucesso { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
<div class="container">
    <h1>Cadastro de Produtos</h1>

    <?php if ($sucesso !== ''): ?>
        <div class="msg sucesso"><?= e($sucesso) ?></div>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <div class="msg erro">
            <strong>Corrija os dados abaixo:</strong>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- novalidate: a validação oficial é feita no PHP -->
    <form method="POST" action="" novalidate>
        <label for="nome">Nome do produto</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">

        <label for="categoria">Categoria</label>
        <input type="text" id="categoria" name="categoria" value="<?= e($categoria) ?>">

        <label for="preco">Preço (R$)</label>
        <input type="text" inputmode="decimal" id="preco" name="preco" placeholder="250,00" value="<?= e($preco) ?>">

        <label for="quantidade">Quantidade em estoque</label>
        <input type="number" id="quantidade" name="quantidade" value="<?= e($quantidade) ?>">

        <button type="submit">Cadastrar produto</button>
    </form>
</div>
</body>
</html>
