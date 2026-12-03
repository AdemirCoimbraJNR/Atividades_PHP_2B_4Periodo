<?php
/**
 * Funções reutilizáveis do Portal do Aluno.
 * Carregado com require_once para evitar redeclaração das funções.
 */

// 25 — Valida o formato de um endereço de e-mail.
// Retorna true se for válido e false se for inválido.
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 26 (bônus) — Remove espaços desnecessários do início e do fim do texto.
// Exemplo: " Maria Oliveira " => "Maria Oliveira"
function limparTexto($texto) {
    return trim((string) $texto);
}
