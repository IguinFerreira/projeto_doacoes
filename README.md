API de Doações -- PHP + MVC + JWT

Esta API permite realizar login, autenticação com token JWT e CRUD de
Doadores, Instituições e Doações.

Estrutura do Projeto

api/ - controller/ (recebe requisições) - service/ (regras de negócio) -
dao/ (acesso ao banco) - generic/ (router, jwt, conexão, respostas) -
index.php (rota principal) - config.php (configurações do banco)

Autenticação JWT

O login recebe usuário e senha, valida no banco e devolve um token JWT
válido por 1 hora. O token deve ser enviado em todas as rotas protegidas
pelo header:

Authorization: Bearer SEU_TOKEN

Exemplo de login

POST /api/login Body: { "username": "admin", "senha": "123" }

Endpoints da API

Login: POST /api/login

Doadores: GET /api/doador POST /api/doador PUT /api/doador DELETE
/api/doador?id=1

Instituições: GET /api/instituicao POST /api/instituicao PUT
/api/instituicao DELETE /api/instituicao?id=1

Doações: POST /api/doacao DELETE /api/doacoes?id=1

Exemplo de requisição com token

POST /api/doador Headers: Authorization: Bearer SEU_TOKEN Content-Type:
application/json

Body: { "nome": "João", "telefone": "11999990000", "email":
"joao@mail.com" }

Fluxo da API

1.  A rota é recebida pelo index.php.
2.  Rotas.php identifica o controller correto.
3.  O controller valida token, lê o JSON e chama o service.
4.  O service aplica regras e chama o DAO.
5.  O DAO faz a operação no banco.
6.  O controller retorna JSON padronizado.

SQL do Banco (coloque aqui o seu SQL)
