# Portal do Aluno (PHP)

Desafio da Noite — Tecnologias para Internet (Análise e Desenvolvimento de Sistemas).

Sistema de cadastro simples de alunos (nome, e-mail e idade) usando apenas PHP e sessões, sem banco de dados.

## Estrutura

```text
Atividade_03/
├── index.php                 página inicial
├── cadastro.php              formulário
├── processar_cadastro.php    recebe o POST e valida
├── resultado.php             exibe o aluno guardado na sessão
├── logout.php                encerra a sessão
├── TESTES.md                 registro dos testes
└── includes/
    ├── cabecalho.php         HTML inicial reutilizado
    ├── rodape.php            HTML final reutilizado
    └── funcoes.php           validarEmail() e limparTexto()
```

## Como executar

Com o PHP instalado, dentro da pasta `Atividade_03`:

```bash
php -S localhost:8000
```

Acesse http://localhost:8000/index.php. No XAMPP, copie a pasta para `htdocs` e acesse `http://localhost/Atividade_03/index.php`.

## Como os arquivos recebidos foram organizados

| Arquivo recebido | Nome final |
|------------------|------------|
| `pagina_inicial.php` | `index.php` |
| `formulario_aluno.php` | `cadastro.php` |
| `acao_cadastrar.php` | `processar_cadastro.php` |
| `visualizar_resultado.php` | `resultado.php` |
| `encerrar.php` | `logout.php` |
| `layout_topo.php` | `includes/cabecalho.php` |
| `layout_base.php` | `includes/rodape.php` |
| `utilitarios.php` | `includes/funcoes.php` |

Os includes usam `__DIR__`, então os caminhos funcionam independentemente de onde o servidor é iniciado.

## Respostas do desafio final

1. **Por que certas operações vêm antes de qualquer HTML?** `session_start()` e `header()` enviam cabeçalhos HTTP, que só podem ser enviados antes do corpo da resposta. Depois que o primeiro HTML sai, dá erro "headers already sent".
2. **Vantagem dos componentes compartilhados?** Evita duplicar código, mantém o visual padronizado e permite alterar o cabeçalho ou rodapé em um único lugar.
3. **Por que os dados continuam após um redirecionamento?** O HTTP não guarda estado. A sessão guarda os dados no servidor e o navegador envia o cookie com o ID da sessão em cada requisição.
4. **Como a mensagem de sucesso aparece só uma vez?** A página lê `$_SESSION["mensagem"]` e faz `unset` logo em seguida (flash message). Na próxima visita ela não existe mais, mas `$_SESSION["aluno"]` continua.
5. **`unset` x `session_destroy()`?** `unset($_SESSION["chave"])` remove só uma informação e a sessão continua ativa. `session_unset()` + `session_destroy()` limpa todas as variáveis e encerra a sessão no servidor.
6. **Por que não confiar nos dados do formulário?** O usuário pode enviar qualquer coisa (campos vazios, HTML, scripts). Por isso validamos no servidor e escapamos com `htmlspecialchars()` na exibição, evitando XSS.

Perguntas extras do README original:

- **Por que `require_once` em funções?** Para o arquivo ser carregado uma só vez; um segundo carregamento redeclararia as funções e causaria erro fatal.
- **E se esquecer `exit` após `header()`?** O redirecionamento é só um cabeçalho: o script continuaria executando o restante do código (por exemplo, gravando dados) antes de o navegador mudar de página.

> Observação: o enunciado pede a pasta de entrega com o nome `portal_aluno`. Aqui ela foi nomeada `Atividade_03`, e a estrutura interna (arquivos e `includes/`) é exatamente a solicitada.
