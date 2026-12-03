# Registro de Testes — Portal do Aluno

**Ambiente:** PHP 8.3 (servidor embutido, `php -S localhost:8081`)
**Método:** requisições HTTP reais (curl, com cookie de sessão) seguindo os redirecionamentos.
**Resultado geral:** 9 de 9 testes aprovados.

| Nº | Ação de teste | Resultado esperado | Resultado obtido | Status |
|----|---------------|--------------------|------------------|--------|
| 1 | Abrir `index.php` | Título, links e rodapé visíveis | Título "Portal do Aluno - Senac", links (Cadastrar, Consultar, Sair) e rodapé exibidos | Aprovado |
| 2 | Enviar nome vazio | Erro de nome obrigatório | "O nome é obrigatório." | Aprovado |
| 3 | Enviar e-mail `teste` | Erro de e-mail inválido | "Informe um e-mail válido." | Aprovado |
| 4 | Enviar idade `0` | Erro de idade inválida | "A idade deve ser um número inteiro maior que zero." | Aprovado |
| 5 | Enviar `Ana`, `ana@senac.br`, `22` | Cadastro exibido em `resultado.php` | Mensagem de sucesso, Nome: Ana, E-mail: ana@senac.br, Idade: 22 | Aprovado |
| 6 | Atualizar `resultado.php` | Dados continuam, mensagem some | Dados mantidos; "Cadastro realizado com sucesso!" não reapareceu | Aprovado |
| 7 | Encerrar sessão e acessar resultado | Cadastro não encontrado | Redirecionou para a inicial; resultado mostra "Nenhum aluno cadastrado nesta sessão." | Aprovado |
| 8 | Nome `<h1>Ana</h1>` | Texto literal, sem criar título | Saída `Nome: &lt;h1&gt;Ana&lt;/h1&gt;` (escapada pelo `htmlspecialchars`) | Aprovado |
| 9 | Dados inválidos após preencher outros campos | Formulário com valores preservados | Nome "Carlos", e-mail "invalido" e idade "30" voltaram preenchidos | Aprovado |

## Testes extras

| Ação | Resultado |
|------|-----------|
| Atualizar o formulário após um erro | A mensagem de erro e os valores antigos não reaparecem (removidos da sessão com `unset`) |
| Acessar `processar_cadastro.php` direto pelo navegador (GET) | Redireciona (302) para `cadastro.php` |
| Nome contendo apenas espaços | "O nome é obrigatório." (o `trim` é aplicado antes da validação) |
