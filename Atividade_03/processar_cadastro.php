<?php
// 09 — Inicia ou recupera a sessão.
session_start();

// 10 — Importa UMA VEZ o arquivo com as funções reutilizáveis.
require_once __DIR__ . '/includes/funcoes.php';

// 11 — Só processa se o método for POST; caso contrário, volta ao formulário.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

// 12 — Recebe os campos enviados pelo formulário.
//      filter_input devolve null se o campo não foi enviado
//      e false se o filtro de validação falhar.
$nome  = limparTexto(filter_input(INPUT_POST, "nome") ?? "");
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);

// 13 — Validações, na ordem definida.
$erro = "";

if ($nome === "") {
    $erro = "O nome é obrigatório.";
} elseif ($email === false || $email === null) {
    $erro = "Informe um e-mail válido.";
} elseif ($idade === false || $idade === null || $idade <= 0) {
    $erro = "A idade deve ser um número inteiro maior que zero.";
}

// 14 — Cadastro inválido: guarda erro e dados digitados e volta ao formulário.
if ($erro !== "") {
    $_SESSION["erro"] = $erro;
    $_SESSION["dados_anteriores"] = [
        "nome"  => $nome,
        "email" => $_POST["email"] ?? "",   // valor bruto, pois $email pode ser false/null
        "idade" => $_POST["idade"] ?? "",
    ];
    header("Location: cadastro.php");
    exit;
}

// 15 — Cadastro válido: guarda o aluno na sessão e segue para o resultado.
$_SESSION["aluno"] = [
    "nome"  => $nome,
    "email" => $email,
    "idade" => $idade,
];
$_SESSION["mensagem"] = "Cadastro realizado com sucesso!";
header("Location: resultado.php");
exit;
