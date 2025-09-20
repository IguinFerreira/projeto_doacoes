# Projeto Doações de Alimentos

Este projeto foi desenvolvido como trabalho acadêmico com o objetivo de aplicar o padrão de arquitetura MVC (Model-View-Controller) em conjunto com os padrões DAO (Data Access Object) e Service.  
O sistema permite gerenciar doadores, doações e instituições de forma prática e organizada.

------------------------------------------------------------

## Tecnologias utilizadas
- PHP
- MySQL (via XAMPP)
- HTML / CSS
- Padrões de Projeto: MVC, DAO, Service
- Apache (servidor local do XAMPP)

------------------------------------------------------------

## Estrutura do projeto
```
projeto_doacoes/
 ┣ controller/         Controllers (DoacaoController, DoadorController, InstituicaoController)
 ┣ dao/                DAOs responsáveis pelo acesso ao banco
 ┣ generic/            Autoload, conexão e classes utilitárias
 ┣ service/            Services com regras de negócio
 ┣ views/ (ou public/) Views (formulários e listas)
 ┣ css/                Estilos da aplicação
 ┣ index.php           Front Controller (entrada principal)
 ┗ .htaccess           Regras para URLs amigáveis
 
```

------------------------------------------------------------

## Banco de Dados
- Banco: doacoes_bd
- Tabelas:
  - doadores → cadastro dos doadores de alimentos
  - instituicoes → cadastro das instituições beneficiadas
  - doacoes → registro das doações feitas

O arquivo doacoes_bd.sql deve ser importado no phpMyAdmin para criar a estrutura do banco.

------------------------------------------------------------

## Funcionalidades
- CRUD completo de Doadores, Doações e Instituições
- Interface responsiva com HTML + CSS
- Dashboard inicial com cards de navegação
- URLs amigáveis com .htaccess
- Separação de responsabilidades com MVC, DAO e Service

------------------------------------------------------------

## Autor
- Igor Alexandrino Fereira - 5158097
