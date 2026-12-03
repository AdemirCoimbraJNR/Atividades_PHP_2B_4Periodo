# Exercício da Noite — Cadastro de Produtos no Banco de Dados

Página em PHP que cadastra produtos de uma pequena loja em um banco MySQL, usando **PDO** e **prepared statements com parâmetros nomeados**.

Regra principal: **primeiro validar, depois gravar.** Nenhum dado inválido chega ao banco.

## Estrutura

```text
atividade-03-cadastro-produtos/
├── cadastro_produto.php    formulário + recebimento + validação + INSERT
├── config/
│   └── conexao.php         conexão PDO
├── banco.sql               criação do banco e da tabela
├── TESTES.md               registro dos testes
└── README.md
```

## Como executar

1. Inicie o **Apache** e o **MySQL** no XAMPP.
2. Importe o `banco.sql` (phpMyAdmin → aba **SQL**, ou `mysql -u root < banco.sql`). Isso cria o banco `loja` e a tabela `produtos`.
3. Copie a pasta para o `htdocs` e acesse `http://localhost/atividade-03-cadastro-produtos/cadastro_produto.php`.
4. Se o seu MySQL tiver senha ou outro usuário, ajuste `config/conexao.php`.

Para conferir os registros gravados:

```sql
SELECT * FROM loja.produtos;
```

## Análise antes do código

| Pergunta | Resposta |
|----------|----------|
| Quais dados chegam pelo formulário? | `nome`, `categoria`, `preco` e `quantidade`, todos como texto, via `$_POST` |
| Quais campos são obrigatórios? | `nome` e `categoria` (não podem ficar vazios, nem só com espaços) |
| Quais valores precisam ser convertidos? | `preco` para número decimal (aceitando vírgula, como `250,00`) e `quantidade` para inteiro |
| Quais regras são validadas antes de gravar? | nome e categoria não vazios; preço maior que zero; quantidade inteira e não negativa (e limites de tamanho dos textos, compatíveis com a tabela) |
| O que continua no formulário em caso de erro? | Todos os campos: o `value` de cada input recebe o valor digitado, escapado com `htmlspecialchars` |
| Parâmetros nomeados do `INSERT` | `:nome`, `:categoria`, `:preco`, `:quantidade` (o `id` é gerado pelo banco com `AUTO_INCREMENT`) |
| Quando o banco é acessado? | Só depois que a lista de erros está vazia. Se houver erro de validação, o arquivo de conexão nem é carregado |

## Fluxo implementado

```text
Formulário → POST → receber (trim) → converter números → validar
        → válido? ── não → mostrar todos os erros (campos preservados)
                  └─ sim → prepare → bind → execute → INSERT → redireciona com mensagem de sucesso
```

## Decisões de implementação

- **Erros acumulados:** em vez de parar no primeiro erro, a página lista todos os campos inválidos de uma vez, como o enunciado pede ("quais dados estão inválidos").
- **Preço:** `250,00`, `250.00` e `1.250,50` são aceitos. O valor é convertido com `filter_var(..., FILTER_VALIDATE_FLOAT)` e gravado com 2 casas decimais em uma coluna `DECIMAL(10,2)`, que evita os erros de arredondamento do `float`.
- **Quantidade:** `FILTER_VALIDATE_INT`, então `2.5` e `abc` são rejeitados; `0` é aceito (estoque zerado).
- **Sem concatenação no SQL:** o comando só contém `:nome`, `:categoria`, `:preco` e `:quantidade`; os valores entram por `bindValue()`.
- **Redirecionamento após o sucesso (PRG):** depois do `INSERT`, a página redireciona e mostra a mensagem uma única vez. Sem isso, atualizar a página reenviaria o POST e cadastraria o produto duplicado.
- **Erro de banco:** se a conexão ou o `INSERT` falhar (`PDOException`), o usuário vê uma mensagem genérica e o detalhe técnico vai só para o log, sem expor dados internos.
- **Exibição segura:** tudo o que volta para a tela passa por `htmlspecialchars` com `ENT_QUOTES`.
- **Validação no servidor:** o formulário tem `novalidate` para que as regras valham sempre no PHP, que é a validação confiável.

## Recursos utilizados

`$_POST`, `trim()`, `filter_var()` (`FILTER_VALIDATE_FLOAT` e `FILTER_VALIDATE_INT`), `PDO`, `prepare()`, `bindValue()`, `execute()`, `try/catch (PDOException)`, `htmlspecialchars()`, sessões e `header('Location: ...')`.
