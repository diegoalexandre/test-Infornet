# Task API (Laravel)

API simples para gerenciar tarefas internas usando Laravel 12, MySQL e Docker.

## Stack
- PHP 8.3 + Laravel 12
- MySQL 8
- Nginx
- Docker Compose

## Como rodar
1) Copie o `.env.example` para `.env` e ajuste o que precisar.  
2) Suba os serviços:
```
docker compose up -d
```
O container PHP já instala dependencias; se quiser rodar na mao:
```
docker compose exec app composer install
```
3) Gere a chave da aplicacao (uma vez):
```
docker compose exec app php artisan key:generate
```
4) Aplique as migrações:
```
docker compose exec app php artisan migrate --force
```
5) A API ficará disponível em `http://localhost:8080/api`.

## Swagger / OpenAPI
- UI: `http://localhost:8080/api/docs`
- JSON: `http://localhost:8080/api/docs-json`
- Para regenerar: `docker compose exec app php artisan l5-swagger:generate`

## Endpoints principais
- `GET /api/tasks` — Lista tarefas (paginado).
- `GET /api/tasks/{id}` — Detalha uma tarefa.
- `POST /api/tasks` — Cria tarefa (`title`, `description`, `completed` opcional).
- `PUT /api/tasks/{id}` — Atualiza tarefa (valida presença de pelo menos um campo).
- `PATCH /api/tasks/{id}/toggle` — Alterna status de conclusão.
- `DELETE /api/tasks/{id}` — Remove tarefa.

Responses usam `TaskResource` em JSON. Validacoes estao em `app/Http/Requests`.

## Testes
Ambiente de teste usa SQLite em memória (`.env.testing`). Rode:
```
docker compose exec app php artisan test
```

## Postman
Collection pronta em `postman/TaskAPI.postman_collection.json` com os endpoints acima e variáveis de ambiente (`base_url=http://localhost:8080/api`).
