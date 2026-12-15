# Xwitter

Aplicação web em Laravel para estudo de autenticação, autorização por perfil e controle de acesso.

O projeto simula um pequeno sistema com login por sessão, área autenticada, painel administrativo e uma página inicial com post único e comentários.

## Sobre o projeto

O **Xwitter** foi criado como projeto de prática para explorar conceitos comuns em aplicações web, como:

- autenticação manual com sessão;
- controle de acesso por perfil (papel/role);
- proteção de rotas com middlewares;
- organização em camadas (Controllers, Requests, DTOs, Services, Repositories);
- operações simples de CRUD (comentários).

## Funcionalidades

- Login e logout com autenticação baseada em sessão.
- Controle de acesso por perfil (`admin` e `user`).
- Bloqueio de acesso para contas inativas (sessão invalidada quando a conta deixa de estar ativa).
- Página inicial com um post fixo e listagem de comentários.
- Criação de comentários por usuários autenticados.
- Remoção de comentários restrita a administradores.
- Painel autenticado (`/painel`) para usuários logados.
- Área administrativa (`/admin`) restrita a administradores.
- Endpoint JSON do post em `/api/post`.
- Middlewares para log de requisições, autenticação, verificação de perfil, status da conta e modo de manutenção.

## Tecnologias

- PHP 8.3+
- Laravel 13
- SQLite (configuração padrão)
- Vite
- Tailwind CSS 4
- PHPUnit

## Estrutura do projeto

```text
app/
  DTOs/                 # Objetos de transporte de dados
  Enums/                # Enum de perfis (UserRole)
  Http/
    Controllers/        # Controllers HTTP
    Middleware/         # Autenticação, autorização, status da conta, etc.
    Requests/           # Validação de dados de entrada
  Models/               # Models Eloquent (User, Post, Comment)
  Repositories/         # Acesso a dados (com contratos/interfaces)
  Services/             # Regras de negócio (auth/comentários)
database/
  migrations/           # Estrutura do banco
  seeders/              # Dados iniciais
resources/
  views/                # Telas Blade
routes/
  web.php               # Rotas da aplicação
```

## Como executar localmente

### Pré-requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- Extensão PDO SQLite habilitada (ou outro banco configurado no `.env`)

### 1. Instalar dependências e preparar o ambiente

```bash
composer run setup
```

Esse comando instala dependências PHP/JS, cria o `.env` (se necessário), gera a chave da aplicação, executa as migrations e gera os assets.

### 2. Popular o banco com dados iniciais (opcional, recomendado)

```bash
php artisan db:seed
```

O seeder cria dois usuários de exemplo e o post inicial da página.

### 3. Iniciar a aplicação

Em um terminal:

```bash
php artisan serve
```

Em outro terminal (para desenvolvimento frontend):

```bash
npm run dev
```

Acesse: `http://localhost:8000`

## Usuários de exemplo (seeder)

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | `admin@email.teste` | `123456` |
| Usuário | `user@email.teste` | `123456` |

> Essas credenciais são apenas para ambiente local/desenvolvimento.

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

Para executar a suíte de testes:

```bash
php artisan test
```

Ou:

```bash
composer test
```

## Observações

- A autenticação deste projeto é feita manualmente via sessão (não utiliza o fluxo padrão de autenticação do Laravel com guard).
- O projeto tem finalidade educacional, com foco em controle de acesso e organização de código.
- O banco padrão é SQLite, mas pode ser adaptado para outros bancos via configuração do `.env`.
