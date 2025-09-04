
Mini-Plataforma de Inscrições & Seleção (API)

API para gestão de Programas, Candidatos e Candidaturas, com autenticação, CRUDs e filtros, usando Laravel, MySQL e Sanctum.

Requisitos Técnicos
- Base de dados: MySQL
- Autenticação: Laravel Sanctum
- Documentação: Postman Collection

 Setup do Projeto

1. Clone o repositório
2. Instale as dependências
	```bash
	composer install
	```
3. Configure o arquivo `.env`
	- Ajuste as variáveis de conexão do MySQL
	- Exemplo:
	  ```env
	  DB_CONNECTION=mysql
	  DB_HOST=127.0.0.1
	  DB_PORT=3306
	  DB_DATABASE=mini_plataforma
	  DB_USERNAME=root
	  DB_PASSWORD=senha
	  ```
4. Rode as migrations e seeders
	```bash
	php artisan migrate --seed
	```
5. Inicie o servidor
	```bash
	php artisan serve
	```

 Endpoints Principais

 Autenticação
- `POST /register` — Registra candidato (idade ≥ 18, email único)
- `POST /login` — Login e emissão de token Sanctum


 Programas
- `GET /programas` — Lista programas (filtros: estado, datas)
- `GET /programas/{id}` — Mostrar programa (admin)
- `POST /programas` — Criar programa (admin)
- `PUT /programas/{id}` — Editar programa (admin)
- `DELETE /programas/{id}` — Excluir programa (admin)


 Candidaturas
- `GET /candidaturas` — Lista candidaturas do usuário logado
- `POST /candidaturas` — Submete candidatura (regras de negócio aplicadas)
- `GET /candidaturas/{id}` — Mostrar candidatura (admin)
- `PUT /candidaturas/{id}` — Editar candidatura (admin)
- `DELETE /candidaturas/{id}` — Excluir candidatura (admin)

 Regras de Negócio
- Usuário só pode se candidatar se logado e idade ≥ 18
- Programa só aceita candidaturas se: data_inicio ≤ hoje ≤ data_final e estado = ativo
- Email do candidato deve ser único
- Usuário pode se candidatar a vários programas, mas apenas uma vez por programa


 Testes e Documentação
- Utilize a coleção Postman (exemplo em `docs/postman_collection.json`) para testar todos os endpoints, inclusive os de admin.
- Os tokens devem ser enviados no header `Authorization: Bearer {token}` para rotas protegidas.
- Para endpoints de admin, utilize o usuário admin criado pelo seeder:
	- Email: admin@example.com
	- Senha: admin123

 Comandos Úteis
- Instalar dependências: `composer install`
- Rodar migrations e seeders: `php artisan migrate --seed`
- Iniciar servidor: `php artisan serve`

 Observações
- Programas são pré-cadastrados via seeder
- Usuários de exemplo são criados via seeder

