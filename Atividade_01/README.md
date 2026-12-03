# Atividade 01 — Formulários em PHP

Três exercícios de formulário com PHP: cadastro de aluno, calculadora de média e simulador de pedido.

Sequência seguida em todos: **receber → preservar → validar → processar → decidir → apresentar.**

## Estrutura

```text
Atividade_01/
├── exercicio_1_cadastro_aluno.php
├── exercicio_2_calculadora_media.php
├── exercicio_3_simulador_pedido.php
├── estilo.css                  estilo compartilhado
├── TESTES.md                   registro dos testes
└── README.md
```

## Como executar

Com o PHP instalado, dentro da pasta `Atividade_01`:

```bash
php -S localhost:8000
```

Depois acesse, por exemplo, http://localhost:8000/exercicio_1_cadastro_aluno.php. No XAMPP, copie a pasta para o `htdocs` e acesse `http://localhost/Atividade_01/exercicio_1_cadastro_aluno.php`.

Mantenha o `estilo.css` na mesma pasta dos arquivos PHP.

## Análise antes do código

### Exercício 1 — Cadastro de Aluno

| Pergunta | Resposta |
|----------|----------|
| Informações que chegam pelo formulário | `nome`, `curso` e `idade` (todas como texto) |
| O que precisa ser validado | Nome preenchido; idade maior que zero |
| O que precisa ser convertido | `idade` para inteiro |
| O que permanece preenchido após o envio | Nome, curso e idade (inclusive quando há erro) |

### Exercício 2 — Calculadora de Média

| Pergunta | Resposta |
|----------|----------|
| Valores convertidos para número | `nota1` e `nota2` (aceita `7,5` e `7.5`) |
| Quando validar | Depois de converter e **antes** de calcular a média |
| Regra de validação | Cada nota deve ser número entre 0 e 10 |
| Ordem das condições | Da maior faixa para a menor: `>= 7` aprovado, `>= 4` recuperação, senão reprovado |
| O que permanece preenchido | Nome e as duas notas |

### Exercício 3 — Simulador de Pedido

| Pergunta | Resposta |
|----------|----------|
| Dados do formulário | `cliente`, `produto`, `preco`, `quantidade`, `tipo` |
| O que é convertido | `preco` para decimal (aceita `100,00` e `1.250,50`) e `quantidade` para inteiro |
| Regras que dependem de condições | Faixa de desconto pelo subtotal (`>= 500` → 10%, `>= 200` → 5%, senão 0%) e adicional de 2% se o cliente for premium |
| Valores que são resultado de cálculo | subtotal, percentual total, valor do desconto e valor final |
| O que permanece preenchido | Todos os campos, inclusive o tipo de cliente |

## Decisões de implementação

- **Validação no servidor:** os formulários têm `novalidate` para que as regras sejam sempre verificadas pelo PHP.
- **Todos os erros de uma vez:** a página lista cada dado inválido, em vez de parar no primeiro.
- **Sem resultado incorreto:** com dados inválidos, nenhum resumo, média ou situação é exibido.
- **Exercício 1:** o curso não tem regra de validação no enunciado; se vier vazio, o resumo mostra "Não informado".
- **Exercício 2:** além das notas, o nome do aluno também é exigido, já que aparece no resultado. A média é comparada com as faixas antes de ser formatada, e exibida com duas casas decimais (`7,00`).
- **Exercício 3:** o tipo de cliente só aceita `comum` ou `premium`. O desconto premium é somado ao percentual da faixa (por exemplo, compra de R$ 300,00 premium = 5% + 2% = 7%). O valor do desconto é arredondado para centavos e o valor final é subtotal menos desconto.
- **Exibição segura:** tudo que volta para a tela passa por `htmlspecialchars()` com `ENT_QUOTES`.

## Recursos utilizados

`$_POST`, `$_SERVER['REQUEST_METHOD']`, `trim()`, `filter_var()` (`FILTER_VALIDATE_INT` e `FILTER_VALIDATE_FLOAT`), `if/elseif/else`, `in_array()`, `number_format()`, `round()`, operador `??` e `htmlspecialchars()`.
