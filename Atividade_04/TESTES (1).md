# Registro de Testes — Cadastro de Produtos

**Ambiente:** PHP 8.3 (servidor embutido) + MariaDB 10.11 (compatível com MySQL), conexão via PDO.
**Método:** requisições HTTP reais (curl) e conferência da tabela `produtos` com `SELECT` após cada teste.
**Resultado geral:** todos os testes aprovados.

| Nº | Ação | Resultado esperado | Resultado obtido | Status |
|----|------|--------------------|------------------|--------|
| 1 | Abrir a página (GET) | Formulário vazio, nada gravado | Quatro campos exibidos; tabela com 0 registros | Aprovado |
| 2 | Nome `  Teclado Mecânico  `, categoria ` Informática `, preço `250,00`, quantidade `10` | Grava sem espaços extras e mostra mensagem | "Produto cadastrado com sucesso!"; registro: `Teclado Mecânico / Informática / 250.00 / 10` (sem espaços) | Aprovado |
| 3 | Atualizar a página após o sucesso | Mensagem some e não duplica | Mensagem não reapareceu; continuou 1 registro | Aprovado |
| 4 | Nome só com espaços | Erro de nome, nada gravado | "O nome do produto é obrigatório."; demais campos preservados; contagem inalterada | Aprovado |
| 5 | Categoria vazia | Erro de categoria, nada gravado | "A categoria é obrigatória."; contagem inalterada | Aprovado |
| 6 | Preço `0` | Erro de preço, nada gravado | "O preço deve ser um número maior que zero."; contagem inalterada | Aprovado |
| 7 | Preço `-5` e preço `abc` | Erro de preço, nada gravado | Mesmo erro nos dois casos; contagem inalterada | Aprovado |
| 8 | Quantidade `-1`, `2.5` e `abc` | Erro de quantidade, nada gravado | Erro de quantidade nos três casos; contagem inalterada | Aprovado |
| 9 | Nome `Cabo`, categoria vazia, preço `0`, quantidade `-3` | Todos os erros listados e valores preservados | Três erros exibidos de uma vez; campos continuaram com `Cabo`, `0` e `-3` | Aprovado |
| 10 | Preço `1.250,50` e quantidade `0` | Aceitos e gravados corretamente | Gravado `1250.50` e `0` | Aprovado |
| 11 | Nome `x'); DROP TABLE produtos;--` | Tratado como texto; tabela intacta | Gravado literalmente como texto; a tabela continuou existindo | Aprovado |
| 12 | Nome `<script>alert(1)</script>` com outro erro | Reexibido escapado | Valor voltou como `&lt;script&gt;alert(1)&lt;/script&gt;` | Aprovado |
| 13 | Nome com 101 caracteres | Erro de tamanho, nada gravado | "O nome deve ter no máximo 100 caracteres."; contagem inalterada | Aprovado |
| 14 | Banco inexistente | Mensagem genérica, sem vazar detalhes | "Não foi possível salvar o produto no momento."; detalhe (`Unknown database`) só no log | Aprovado |
| 15 | Servidor de banco fora do ar | Mensagem genérica, sem erro fatal | Mesma mensagem genérica; detalhe (`Connection refused`) só no log | Aprovado |

**Observação:** nos testes de validação (4 a 9, 13) a quantidade de registros na tabela permaneceu a mesma, confirmando que nenhum dado inválido chegou ao banco.
