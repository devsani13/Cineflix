# Cineflix

Cineflix é um projeto web simples para cadastro, exibição e votação de filmes e séries.  
Usuários podem adicionar novos títulos, votar em "Gostei" ou "Não Gostei" e alternar entre abas de filmes e séries.

## Funcionalidades

- Adicionar filmes ou séries via pop-up
- Votar em "Gostei" ou "Não Gostei" (apenas um voto por vez)
- Contadores individuais e gerais de votos
- Alternância entre abas de filmes e séries
- Interface responsiva e moderna

## Estrutura

- **index.php**: Página principal, exibe filmes/séries, trata votos e adições.
- **config.js**: Lógica do frontend (votos, pop-up, alternância de abas).
- **styles.css**: Estilos visuais do site.
- **imagens/**: Pasta para imagens dos botões de gostei e não gostei.
- **connect.php**: Conexão com o banco de dados MySQL.

## Como usar

1. **Instale o XAMPP** e coloque a pasta `Cineflix` em `htdocs`.
2. **Importe as tabelas do arquivo cineflix.sql** para um banco de dados chamado "cineflix":
3. **Configure o arquivo `connect.php`** com seus dados de acesso ao MySQL.

4. **Acesse `//localhost:(porta do Apache)/Cineflix/index.php`** no navegador.

## Observações

- Os votos são salvos por usuário usando cookies.
- O pop-up de adição respeita a aba ativa (filmes ou séries).
- O site é totalmente dinâmico, sem recarregar para votos.
- Imagens dos botões devem estar na pasta `imagens` (`like.png`, `likem.png`, `dislike.png`, `dislikem.png`).

## Créditos

Samuel Martins