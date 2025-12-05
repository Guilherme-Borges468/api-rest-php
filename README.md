# API REST em PHP (Portfólio)

API REST simples em **PHP puro** usando um "banco de dados" em arquivo JSON.
Perfeita para mostrar em portfólio quando você for vender serviços de API.

## Endpoints

- `GET /?resource=users` → lista todos os usuários
- `GET /?resource=users&id=1` → busca um usuário específico
- `POST /?resource=users` → cria novo usuário (JSON no body)

### Exemplo de requisição POST

```bash
curl -X POST "http://localhost/api-rest-php/?resource=users" \
  -H "Content-Type: application/json" \
  -d '{"name": "Novo Usuário", "email": "novo@example.com"}'
```

## Como rodar localmente

Dentro da pasta do projeto:

```bash
php -S localhost:8000
```

Depois acesse:

- `http://localhost:8000/?resource=users`