# QUIELSTYLE

Projeto de loja virtual com PHP, SQLite e fluxo de login/cadastro.

## Como rodar localmente

1. Instale o PHP 8.x com a extensão SQLite habilitada.
2. Na pasta do projeto, execute `start-site.bat`.
3. Acesse http://127.0.0.1:8080/

Também é possível iniciar manualmente:

`php -S 127.0.0.1:8080 -t "C:\Riot Games\LOJA"`

## Banco de dados

O projeto agora utiliza SQLite automaticamente. O arquivo de banco é criado em [data/loja.sqlite](data/loja.sqlite) na primeira execução.

## Funcionalidades corrigidas

- Login e cadastro funcionando com senha criptografada.
- Catálogo carregando via API interna.
- Carrinho e checkout com atualização via localStorage.
- Painel administrativo para inserir e remover produtos.
