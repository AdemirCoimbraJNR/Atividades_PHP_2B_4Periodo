# Missão da Noite — Sistema de Inscrição para Eventos

Formulário de inscrição para os workshops da EventTech, desenvolvido em PHP para a disciplina de **Tecnologias para Internet**.

## O que o projeto faz

- Exibe o formulário "Inscrição — Workshop EventTech" (`inscricao.php`)
- Recebe os dados via `POST` e remove espaços com `trim()`
- Valida os campos na ordem definida, usando `if / elseif / else`
- Mostra mensagem de erro ou de sucesso
- Protege a saída com `htmlspecialchars()` (`ENT_QUOTES`)
- Mantém os valores digitados mesmo quando há erro

## Recursos utilizados

`$_POST`, `trim()`, `filter_var()`, `FILTER_VALIDATE_EMAIL`, `htmlspecialchars()`, `ENT_QUOTES`, `if/elseif/else` e o operador `??`.

## Como executar

Com o PHP instalado, na pasta do projeto:

```bash
php -S localhost:8000
```

Depois acesse: http://localhost:8000/inscricao.php

(Também funciona colocando a pasta no `htdocs` do XAMPP ou no `www` do WAMP.)

## Regras de validação (nesta ordem)

| Campo | Regra | Mensagem |
|-------|-------|----------|
| Nome | Obrigatório | O nome é obrigatório. |
| E-mail | Formato válido | Informe um e-mail válido. |
| Idade | Número maior ou igual a 16 | A idade mínima é 16 anos. |
| Cidade | Obrigatória | Informe a cidade. |
| Curso | Deve ser selecionado | Selecione um curso. |

Se tudo estiver correto: **Inscrição realizada com sucesso!** (com nome, cidade e curso).

## Checklist de testes

- [x] Nome vazio → "O nome é obrigatório."
- [x] E-mail sem `@` → "Informe um e-mail válido."
- [x] Idade 15 → "A idade mínima é 16 anos."
- [x] Cidade vazia → "Informe a cidade."
- [x] Nenhum curso selecionado → "Selecione um curso."
- [x] Todos os campos corretos → "Inscrição realizada com sucesso!"
- [x] Formulário com erro → demais valores continuam preenchidos

## Observação

Os campos não usam `required` nem `min` no HTML (o formulário tem `novalidate`) para que a validação seja feita pelo PHP, permitindo testar todas as mensagens de erro.
