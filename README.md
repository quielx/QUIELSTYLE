# QUIELSTYLE

Projeto de loja virtual com PHP, SQLite e fluxo de login/cadastro.

## Como rodar localmente

1. Instale o PHP 8.x e o Apache/XAMPP.
2. Coloque a pasta do projeto na pasta htdocs do XAMPP.
3. Inicie o Apache.
4. Acesse:
   - http://localhost/LOJA/index.php
   - http://localhost/LOJA/login.php
   - http://localhost/LOJA/checkout.php

## Banco de dados

O projeto agora utiliza SQLite automaticamente. O arquivo de banco é criado em [data/loja.sqlite](data/loja.sqlite) na primeira execução.

## Funcionalidades corrigidas

- Login e cadastro funcionando com senha criptografada.
- Catálogo carregando via API interna.
- Carrinho e checkout com atualização via localStorage.
- Painel administrativo para inserir e remover produtos.
