# Xwitter

**Uma aplicação web desenvolvida com Laravel para praticar autenticação, autorização e controle de acesso.**

O Xwitter simula uma pequena rede social, com cadastro de usuários, publicação de posts, comentários, respostas e uma área administrativa para gerenciamento de contas.

<text></text>

## 🌐 Acesse o projeto

**[https://xwitter-rsiy.onrender.com](https://xwitter-rsiy.onrender.com)**

## Funcionalidades

### Autenticação e usuários
- Cadastro de usuários com perfil `user` e conta ativa por padrão.
- Login e logout utilizando autenticação por sessão do Laravel.
- Regeneração do ID da sessão após o login.
- Limite de 5 tentativas de login por minuto, considerando e-mail e IP.
- Recuperação de senha por e-mail.
- Bloqueio de contas inativas, inclusive durante sessões autenticadas.

### Posts e comentários
- Feed público com todos os posts, autores e quantidade de comentários.
- Publicação de textos com até 280 caracteres.
- Upload opcional de imagens JPG, PNG e WebP, com limite de 2 MB.
- Armazenamento das imagens diretamente no banco de dados.
- Comentários e respostas vinculados ao mesmo post.
- Exclusão de posts pelo autor ou administrador.
- Exclusão de comentários pelo autor ou administrador.
- Preservação temporária de comentários removidos que possuem respostas, utilizando a regra de 24 horas.

### Painel e administração
- Painel individual para usuários autenticados.
- Área administrativa protegida por perfil.
- Listagem e edição de usuários.
- Alteração de nome, e-mail, perfil e senha.
- Ativação e inativação de contas.
- Proteção contra a inativação da própria conta do administrador.

### Segurança e monitoramento
- Middlewares personalizados para autenticação, perfil, status da conta e manutenção.
- Policies para autorização de ações sobre os recursos.
- Modo de manutenção próprio.
- Registro de requisições HTTP, incluindo método, rota, status, duração e usuário.
- Endpoint JSON para consulta de posts.

## Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP 8.3+ | Linguagem principal |
| Laravel 13 | Framework backend |
| SQLite | Desenvolvimento e testes |
| PostgreSQL | Banco de dados em produção |
| Blade | Templates |
| Tailwind CSS 4 | Estilização |
| Vite | Compilação de assets |
| PHPUnit | Testes automatizados |
| Docker | Containerização |
| Render | Hospedagem |

## Arquitetura do projeto

O projeto utiliza uma organização em camadas para separar responsabilidades e facilitar a manutenção do código.

```text
app/
├── DTOs/
├── Enums/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
├── Repositories/
└── Services/

database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/

routes/
└── web.php

tests/
├── Feature/
└── Unit/

Dockerfile
render.yaml
```

### Organização das camadas

- **Controllers:** recebem as requisições e coordenam as operações.
- **Requests:** validam os dados recebidos.
- **DTOs:** transportam dados entre as camadas.
- **Services:** concentram as regras de negócio.
- **Repositories:** abstraem o acesso aos dados.
- **Models:** representam as entidades e seus relacionamentos.
- **Policies:** definem as permissões de acesso aos recursos.
- **Middlewares:** aplicam verificações de segurança e controle de acesso.

## Executando localmente

### Pré-requisitos

- PHP 8.3 ou superior.
- Composer.
- Node.js e npm.
- Extensões PHP `pdo_sqlite` e `fileinfo`.

### 1. Clone o repositório

```bash
git clone https://github.com/SEU-USUARIO/Xwitter.git

cd Xwitter
```

### 2. Instale as dependências

```bash
composer run setup
```

Esse comando instala as dependências PHP e JavaScript, prepara o arquivo `.env`, gera a chave da aplicação, executa as migrations e compila os assets.

### 3. Popule o banco de dados

```bash
php artisan db:seed
```

O seeder cria dois usuários de exemplo e um post inicial.

### 4. Inicie a aplicação

```bash
composer run dev
```

A aplicação estará disponível em:

`http://localhost:8000`

## Usuários de demonstração

Após executar o seeder, utilize as seguintes credenciais:

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | `admin@email.teste` | `senh@123` |
| Usuário | `user@email.teste` | `senh@123` |

> Essas credenciais são destinadas ao ambiente de demonstração. Não utilize essas senhas em outras aplicações.

## Principais rotas

| Método | Rota | Acesso | Descrição |
|---|---|---|---|
| GET | `/` | Público | Feed de publicações |
| GET | `/posts/{post}` | Público | Visualização de post |
| GET | `/posts/{post}/imagem` | Público | Exibição da imagem |
| GET | `/api/post/{post}` | Público | Dados do post em JSON |
| GET/POST | `/cadastro` | Público | Cadastro |
| GET/POST | `/login` | Público | Autenticação |
| POST | `/logout` | Autenticado | Encerrar sessão |
| GET/POST | `/esqueci-senha` | Público | Recuperação de senha |
| GET | `/redefinir-senha/{token}` | Público | Formulário de redefinição |
| POST | `/redefinir-senha` | Público | Salvar nova senha |
| GET | `/painel` | Autenticado | Painel do usuário |
| GET | `/posts/novo` | Autenticado | Formulário de publicação |
| POST | `/posts` | Autenticado | Criar publicação |
| DELETE | `/posts/{post}` | Autor/Admin | Excluir publicação |
| POST | `/posts/{post}/comentarios` | Autenticado | Criar comentário ou resposta |
| DELETE | `/comentarios/{comment}` | Autor/Admin | Remover comentário |
| GET | `/admin` | Administrador | Gerenciar usuários |
| GET | `/up` | Público | Health check |

As rotas protegidas utilizam os middlewares `auth.check` e `account.status`. As rotas administrativas também exigem `check.role:admin`, enquanto as operações sobre recursos são verificadas pelas respectivas Policies.

## Testes automatizados

O projeto utiliza PHPUnit para testar os principais fluxos da aplicação.

Os testes utilizam SQLite em memória, conforme configurado no `phpunit.xml`, evitando alterações no banco de desenvolvimento.

Para executar:

```bash
php artisan test
```

Ou:

```bash
composer test
```

### Cobertura dos testes

- Cadastro e validação de usuários.
- Login, logout e gerenciamento de sessão.
- Limite de tentativas de autenticação.
- Bloqueio de contas inativas.
- Permissões e operações administrativas.
- Criação, validação e exclusão de posts.
- Upload e recuperação de imagens armazenadas no banco.
- Criação, respostas e exclusão de comentários.
- Regras de remoção de comentários com respostas.
- Funcionamento do modo de manutenção.

Os helpers `loginAsUser()` e `loginAsAdmin()`, definidos em `tests/TestCase.php`, facilitam a autenticação nos testes.

## Objetivo do projeto

O Xwitter é um projeto de estudo desenvolvido para aprofundar conhecimentos em Laravel e desenvolvimento backend, aplicando conceitos de autenticação, autorização, segurança, persistência de dados, arquitetura em camadas e testes automatizados.

Mais do que implementar funcionalidades, o objetivo é compreender como organizar e estruturar uma aplicação web de maneira próxima à realidade de projetos profissionais.
