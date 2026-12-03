# Registro de Testes — Atividade 01

**Ambiente:** PHP 8.3 (servidor embutido). **Método:** requisições HTTP reais (curl) lendo o resultado exibido na página.
**Resultado geral:** todos os testes aprovados e nenhum erro ou aviso no log do PHP.

## Exercício 1 — Cadastro de Aluno

| Ação | Resultado esperado | Resultado obtido | Status |
|------|--------------------|------------------|--------|
| Abrir a página | Formulário sem mensagens | Sem erro nem resumo | Aprovado |
| Ana Souza / ADS / 20 (com espaços extras no nome) | Resumo com os três dados | Nome: Ana Souza, Curso: ADS, Idade: 20 anos | Aprovado |
| Nome vazio | Dados inválidos | "O nome do aluno é obrigatório." | Aprovado |
| Idade `0`, `-3`, `abc` e vazia | Dados inválidos | "A idade deve ser um número inteiro maior que zero." nos quatro casos | Aprovado |
| Nome vazio + idade `0` | Dois erros e campos preservados | Ambos listados; curso `Redes` e idade `0` continuaram nos campos | Aprovado |
| Nome `<h1>Ana</h1>` | Exibido como texto | Saída `&lt;h1&gt;Ana&lt;/h1&gt;` | Aprovado |
| Curso vazio com dados válidos | Aceita | Resumo com "Curso: Não informado" | Aprovado |

## Exercício 2 — Calculadora de Média

| Notas | Média esperada | Situação esperada | Obtido | Status |
|-------|----------------|-------------------|--------|--------|
| 8 e 6 | 7,00 | APROVADO | 7,00 / APROVADO | Aprovado |
| 7 e 7 | 7,00 | APROVADO (limite) | 7,00 / APROVADO | Aprovado |
| 6,5 e 7,5 (vírgula) | 7,00 | APROVADO | 7,00 / APROVADO | Aprovado |
| 5 e 4 | 4,50 | RECUPERAÇÃO | 4,50 / RECUPERAÇÃO | Aprovado |
| 4 e 4 | 4,00 | RECUPERAÇÃO (limite) | 4,00 / RECUPERAÇÃO | Aprovado |
| 3,9 e 4 | 3,95 | REPROVADO | 3,95 / REPROVADO | Aprovado |
| 3 e 4 | 3,50 | REPROVADO | 3,50 / REPROVADO | Aprovado |
| 0 e 0 | 0,00 | REPROVADO | 0,00 / REPROVADO | Aprovado |
| 10 e 10 | 10,00 | APROVADO | 10,00 / APROVADO | Aprovado |

| Ação | Resultado esperado | Resultado obtido | Status |
|------|--------------------|------------------|--------|
| Nota 1 = `11` | Nota inválida, sem situação | Mensagem de nota inválida; nenhuma média ou situação exibida | Aprovado |
| Nota `-1`, texto (`abc`) e nota vazia | Nota inválida | Mensagem para a nota correspondente em cada caso | Aprovado |
| Notas `12` e `-4` | Duas mensagens e campos preservados | Duas mensagens; nome e notas continuaram nos campos | Aprovado |
| Nome vazio | Dados inválidos | "O nome do aluno é obrigatório." | Aprovado |

## Exercício 3 — Simulador de Pedido

| Cliente | Preço x Qtd | Subtotal | Desconto | Valor desconto | Valor final | Status |
|---------|-------------|----------|----------|----------------|-------------|--------|
| Comum | 100,00 x 1 | R$ 100,00 | 0% | R$ 0,00 | R$ 100,00 | Aprovado |
| Comum | 199,99 x 1 | R$ 199,99 | 0% | R$ 0,00 | R$ 199,99 | Aprovado |
| Comum | 100,00 x 2 | R$ 200,00 | 5% | R$ 10,00 | R$ 190,00 | Aprovado |
| Comum | 499,99 x 1 | R$ 499,99 | 5% | R$ 25,00 | R$ 474,99 | Aprovado |
| Comum | 250,00 x 2 | R$ 500,00 | 10% | R$ 50,00 | R$ 450,00 | Aprovado |
| Comum | 33,33 x 3 | R$ 99,99 | 0% | R$ 0,00 | R$ 99,99 | Aprovado |
| Premium | 100,00 x 1 | R$ 100,00 | 2% | R$ 2,00 | R$ 98,00 | Aprovado |
| Premium | 100,00 x 3 | R$ 300,00 | 7% | R$ 21,00 | R$ 279,00 | Aprovado |
| Premium | 1.250,50 x 1 | R$ 1.250,50 | 12% | R$ 150,06 | R$ 1.100,44 | Aprovado |

| Ação | Resultado esperado | Resultado obtido | Status |
|------|--------------------|------------------|--------|
| Cliente e produto vazios, preço `0`, quantidade `-1` | Quatro erros e campos preservados | Os quatro erros listados; valores e tipo `premium` continuaram no formulário | Aprovado |
| Preço `abc` | Erro de preço | "O preço unitário deve ser um número maior que zero." | Aprovado |
| Quantidade `1.5` | Erro de quantidade | "A quantidade deve ser um número inteiro maior que zero." | Aprovado |
| Tipo `vip` | Erro de tipo | "Selecione um tipo de cliente válido (comum ou premium)." | Aprovado |
| Produto `<b>Mouse</b>` | Exibido como texto | Saída `&lt;b&gt;Mouse&lt;/b&gt;` | Aprovado |
