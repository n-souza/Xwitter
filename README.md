# AccessControl

Aplicação web em Laravel para estudo de autenticação, autorização por perfil e controle de acesso.

O projeto simula um pequeno sistema com login por sessão, área autenticada, painel administrativo e um post único com comentários (estilo "Xwitter").

## Funcionalidades

- Login e logout com autenticação baseada em sessão.
- Controle de acesso por perfil (`admin` e `user`).
- Bloqueio de acesso para contas inativas.
- Painel autenticado (`/painel`) para usuários logados.
- Área administrativa (`/admin`) restrita a administradores.
- Post único na página inicial com listagem de comentários.
- Criação de comentários por usuários autenticados.
- Remoção de comentários restrita a administradores.
- Endpoint JSON do post em `/api/post`.
- Middlewares para log de requisições, verificação de autenticação, verificação de perfil, status da conta e modo de manutenção.

## Stack

- PHP 8.3+
- Laravel 13
- SQLite (padrão)
- Vite
- Tailwind CSS 4
- PHPUnit

## Estrutura (visão geral)

- `app/Http/Controllers` — controllers HTTP.
- `app/Http/Middleware` — regras de acesso, status da conta, manutenção e log.
- `app/Http/Requests` — validação de entrada (login/comentário).
- `app/DTOs` — objetos de transporte de dados.
- `app/Services` — regras de autenticação/comentários.
- `app/Repositories` — acesso a dados (com interfaces/contratos).
- `app/Enums` — enum de perfis (`UserRole`).
- `routes/web.php` — rotas da aplicação.
- `resources/views` — telas Blade.
- `database/migrations` / `database/seeders` — estrutura e dados iniciais.

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- Extensão PDO SQLite habilitada (ou outro banco configurado no `.env`)

## Instalação

### Opção 1: script de setup

```bash
composer run setup
```

Esse script instala dependências PHP/JS, cria o `.env` (se necessário), gera a chave da aplicação, executa migrations e faz o build dos assets.

### Opção 2: passo a passo

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

No Windows PowerShell, se precisar criar o `.env` manualmente:

```powershell
Copy-Item .env.example .env
```

## Banco de dados e seed

O projeto usa SQLite por padrão (`DB_CONNECTION=sqlite`).

Após as migrations, popule os dados iniciais:

```bash
php artisan db:seed
```

Usuários criados pelo seeder:

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | `admin@email.teste` | `senh@123` |
| Usuário | `user@email.teste` | `senh@123` |

O seeder também cria o post inicial exibido na home.

## Executando o projeto

Em ambiente de desenvolvimento:

```bash
php artisan serve
npm run dev
```

Acesse: `http://localhost:8000`

> Observação: o `composer.json` também possui o script `composer run dev`, que executa o comando de desenvolvimento configurado no projeto.

## Rotas principais

| Método | Rota | Acesso | Descrição |
|---|---|---|---|
| GET | `/` | Público | Exibe o post e comentários |
| GET | `/api/post` | Público | Retorna o post em JSON |
| GET | `/login` | Público | Tela de login |
| POST | `/login` | Público | Autentica o usuário |
| POST | `/logout` | Autenticado | Encerra a sessão |
| GET | `/painel` | Autenticado | Painel do usuário |
| GET | `/admin` | Admin | Área administrativa |
| POST | `/comentarios` | Autenticado | Cria comentário |
| DELETE | `/comentarios/{comment}` | Admin | Remove comentário |

## Testes

Execute:

```bash
php artisan test
```

Ou:

```bash
composer test
```

## Deploy no Render (Docker)

O repositório inclui um `Dockerfile` e um `.dockerignore` para deploy no Render.

1. Crie um **Web Service** no Render apontando para este repositório (ambiente Docker).
2. Configure as variáveis de ambiente no Render:

   - `APP_NAME=AccessControl`
   - `APP_ENV=production`
   - `APP_KEY=` (gere localmente com `php artisan key:generate --show` e cole o valor)
   - `APP_DEBUG=false`
   - `APP_URL=https://<seu-servico>.onrender.com`
   - `DB_CONNECTION=sqlite`
   - `SESSION_DRIVER=database`
   - `CACHE_STORE=database`
   - `QUEUE_CONNECTION=database`
   - `LOG_CHANNEL=stderr`
   - `LOG_LEVEL=info`

3. Faça o deploy.

**Observações importantes:**
- O container executa `php artisan migrate --force` e `php artisan db:seed --force` ao iniciar.
- Como o projeto usa SQLite em arquivo local no container, **os dados são perdidos** a cada deploy/restart (filesystem efêmero do Render), a menos que você use um disco persistente e ajuste o caminho do banco.
- O comando de inicialização usa a porta definida pelo Render (`$PORT`).

## Observações

- A autenticação deste projeto é feita manualmente via sessão (não usa o guard padrão do Laravel para login).
- O projeto está em formato de estudo/prática, com foco em conceitos de controle de acesso e organização em camadas.
