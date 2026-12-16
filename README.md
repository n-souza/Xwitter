# Xwitter

Aplicação web em Laravel para estudo de autenticação, autorização por perfil e controle de acesso.

O projeto simula uma pequena rede social: cadastro e login por sessão, feed de posts (com imagem opcional), comentários com respostas, painel do usuário e área administrativa para gerenciar contas.

## Sobre o projeto

O **Xwitter** foi criado como projeto de prática para explorar conceitos comuns em aplicações web, como:

- autenticação por sessão com o guard `web` do Laravel (`Auth::login` / `Auth::user()`);
- controle de acesso por perfil (`admin` e `user`) com middleware e Policies;
- proteção de rotas com middlewares próprios;
- organização em camadas (Controllers, Requests, DTOs, Services, Repositories);
- upload de imagens guardadas no banco (funciona em hospedagens com disco efêmero);
- testes automatizados de ponta a ponta com PHPUnit.

## Funcionalidades

- **Cadastro** de novos usuários (sempre com perfil `user` e conta ativa).
- **Login e logout** por sessão, com regeneração do ID da sessão no login e limite de tentativas (5/min por e-mail + IP).
- **Recuperação de senha** por e-mail (link de redefinição).
- **Bloqueio de contas inativas**: não conseguem entrar e, se forem inativadas durante a sessão, são deslogadas na próxima requisição.
- **Feed público** com todos os posts, autor e contagem de comentários.
- **Posts**: usuários logados publicam textos de até 280 caracteres, com imagem opcional (JPG, PNG ou WebP, até 2 MB). A imagem fica salva no próprio banco e é servida por `/posts/{post}/imagem`. O autor ou um admin pode apagar o post (a imagem vai junto).
- **Comentários e respostas**: usuários logados comentam e respondem comentários do mesmo post.
- **Remoção de comentários** pelo autor ou por um admin:
  - sem respostas → o comentário é apagado;
  - com respostas → vira `[comentário removido]` por 24 horas, mantendo as respostas visíveis;
  - quando a última resposta de um comentário removido é apagada, o comentário removido também some.
- **Painel** (`/painel`) para usuários logados.
- **Área administrativa** (`/admin`): listar usuários, editar nome/e-mail/perfil/senha e ativar/inativar contas (o admin não pode inativar a própria conta).
- **Modo de manutenção** próprio: com o arquivo `storage/framework/maintenance.flag` presente, apenas o login e os administradores acessam o site.
- **Endpoint JSON** de um post em `/api/post/{post}`.
- Log de todas as requisições (método, rota, status, tempo e usuário).

## Tecnologias

- PHP 8.3+
- Laravel 13
- SQLite (desenvolvimento e testes) / PostgreSQL (produção)
- Vite + Tailwind CSS 4
- PHPUnit
- Docker + Render (deploy)

## Estrutura do projeto

```text
app/
  DTOs/                 # Objetos de transporte de dados
  Enums/                # Enum de perfis (UserRole)
  Http/
    Controllers/        # Controllers HTTP
    Middleware/         # Autenticação, perfil, status da conta, manutenção, log
    Requests/           # Validação de dados de entrada
  Models/               # Models Eloquent (User, Post, Comment)
  Policies/             # Regras de autorização (Post, Comment, User)
  Repositories/         # Acesso a dados (com contratos/interfaces)
  Services/             # Regras de negócio
database/
  factories/            # Factories usadas nos testes
  migrations/           # Estrutura do banco
  seeders/              # Dados iniciais
resources/views/        # Telas Blade
routes/web.php          # Rotas da aplicação
tests/
  Feature/              # Testes por fluxo (cadastro, login, admin, posts, comentários, manutenção)
  Unit/                 # Testes de regras isoladas
Dockerfile              # Imagem usada no Render
render.yaml             # Blueprint do Render (web service + Postgres)
```

## Como executar localmente

### Pré-requisitos

- PHP 8.3 ou superior (extensões `pdo_sqlite` e `fileinfo`)
- Composer
- Node.js e npm

### 1. Instalar dependências e preparar o ambiente

```bash
composer run setup
```

Esse comando instala dependências PHP/JS, cria o `.env` (se necessário), gera a chave da aplicação, executa as migrations e gera os assets.

### 2. Popular o banco com dados iniciais (recomendado)

```bash
php artisan db:seed
```

O seeder cria dois usuários de exemplo e um post inicial.

### 3. Iniciar a aplicação

```bash
composer run dev
```

Ou, em terminais separados, `php artisan serve` e `npm run dev`.

Acesse: `http://localhost:8000`

## Usuários de exemplo (seeder)

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | `admin@email.teste` | `senh@123` |
| Usuário | `user@email.teste` | `senh@123` |

> Essas credenciais são apenas para desenvolvimento. Em produção o seeder também roda a cada deploy: troque as senhas desses usuários (pela área admin) logo após o primeiro deploy.

## Rotas

| Método | Rota | Acesso | Descrição |
|---|---|---|---|
| GET | `/` | Público | Feed com todos os posts |
| GET | `/posts/{post}` | Público | Post com comentários e respostas |
| GET | `/posts/{post}/imagem` | Público | Imagem do post (lida do banco) |
| GET | `/api/post/{post}` | Público | Post em JSON |
| GET | `/cadastro` | Público | Tela de cadastro |
| POST | `/cadastro` | Público | Cria a conta |
| GET | `/login` | Público | Tela de login |
| POST | `/login` | Público | Autentica o usuário |
| POST | `/logout` | Autenticado | Encerra a sessão |
| GET | `/esqueci-senha` | Público | Pedir link de redefinição |
| POST | `/esqueci-senha` | Público | Envia o link por e-mail |
| GET | `/redefinir-senha/{token}` | Público | Tela de nova senha |
| POST | `/redefinir-senha` | Público | Salva a nova senha |
| GET | `/painel` | Autenticado | Painel do usuário |
| GET | `/posts/novo` | Autenticado | Formulário de novo post |
| POST | `/posts` | Autenticado | Publica um post |
| DELETE | `/posts/{post}` | Autor ou admin | Apaga um post |
| POST | `/posts/{post}/comentarios` | Autenticado | Cria comentário ou resposta |
| DELETE | `/comentarios/{comment}` | Autor ou admin | Remove um comentário |
| GET | `/admin` | Admin | Lista de usuários |
| GET | `/admin/usuarios/{user}/editar` | Admin | Edição de usuário |
| PUT | `/admin/usuarios/{user}` | Admin | Salva a edição |
| POST | `/admin/usuarios/{user}/status` | Admin | Ativa/inativa a conta |
| GET | `/up` | Público | Health check |

As rotas autenticadas passam pelos middlewares `auth.check` e `account.status`; as rotas de admin também por `check.role:admin`. As ações sobre recursos são conferidas pelas Policies.

## Testes

A suíte usa SQLite em memória (`phpunit.xml`), então não mexe no seu banco local.

```bash
php artisan test
```

Ou:

```bash
composer test
```

O que é coberto:

- **Cadastro**: criação da conta, e-mail único, confirmação e tamanho da senha.
- **Login**: credenciais válidas/inválidas, conta inativa, regeneração da sessão, limite de tentativas, logout, redirecionamento de visitantes e conta inativada no meio da sessão.
- **Admin**: acesso negado a usuários comuns, edição de usuário, troca de senha opcional, ativar/inativar e proteção da própria conta.
- **Posts**: feed, JSON, criação, validação, imagem salva no banco (e nada gravado em disco), rota que serve a imagem e exclusão por autor/admin.
- **Comentários**: criação, respostas, validação do `parent_id`, permissões de exclusão, remoção com respostas e a regra das 24 horas (`Carbon::setTestNow()`).
- **Manutenção**: bloqueio para visitantes e usuários, acesso liberado ao login e aos admins.

Os helpers `loginAsUser()` e `loginAsAdmin()` em `tests/TestCase.php` criam e autenticam um usuário em uma linha.

## Deploy (Docker + Render)

A imagem do `Dockerfile` compila os assets com Node, instala as dependências PHP (com `pdo_pgsql`) e, ao iniciar, executa:

1. `php artisan storage:link --force`
2. `php artisan config:cache`
3. `php artisan migrate --force`
4. `php artisan db:seed --force`
5. `php artisan serve` na porta `$PORT` (padrão `10000`)

### Usando o Blueprint (`render.yaml`)

1. No Render, crie um **Blueprint** apontando para este repositório. Ele cria o web service (Docker) e o banco Postgres `xwitter-db`.
2. Preencha as variáveis marcadas como manuais:
   - `APP_KEY`: gere localmente com `php artisan key:generate --show`;
   - `APP_URL`: a URL pública do serviço (ex.: `https://xwitter.onrender.com`).
3. Faça o deploy.

### Variáveis de ambiente em produção

| Variável | Valor |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | chave gerada (`base64:...`) |
| `APP_URL` | URL pública |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | connection string do Postgres (o Blueprint preenche sozinho) |
| `LOG_CHANNEL` | `stderr` (logs aparecem no painel do Render) |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |

O disco do container no Render é **efêmero**: tudo o que é gravado em arquivo some a cada deploy ou reinício. Por isso nada importante fica em disco:

- sessão e cache ficam no banco;
- logs vão para `stderr`;
- **as imagens dos posts ficam no Postgres** (colunas `image_data`, em base64, e `image_mime`), então continuam aparecendo depois de cada deploy.

Limites do plano free do Render: o Postgres tem 1 GB, e cada imagem ocupa até ~2,7 MB em base64. Além disso, o banco free expira depois de 30 dias, o que apaga **todos** os dados, não só as imagens.

### Rodando a imagem localmente

```bash
docker build -t xwitter .
docker run -p 10000:10000 -e APP_KEY=base64:... -e DB_CONNECTION=sqlite xwitter
```

## Observações

- A autenticação usa o guard `web` padrão do Laravel; o login é feito manualmente no `AuthService` (sem starter kit).
- O projeto tem finalidade educacional, com foco em controle de acesso e organização de código.
