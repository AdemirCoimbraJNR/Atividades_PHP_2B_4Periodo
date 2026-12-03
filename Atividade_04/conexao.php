<?php
/**
 * Conexão com o banco de dados usando PDO.
 * Ajuste os dados abaixo conforme o seu ambiente (padrão do XAMPP).
 */
$host    = 'localhost';
$banco   = 'loja';
$usuario = 'root';
$senha   = '';

$dsn = "mysql:host=$host;dbname=$banco;charset=utf8mb4";

// Lança exceções em caso de erro e usa prepared statements reais
$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// A variável $pdo é criada aqui e usada em cadastro_produto.php
$pdo = new PDO($dsn, $usuario, $senha, $opcoes);
