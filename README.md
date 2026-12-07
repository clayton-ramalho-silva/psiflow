# PsiFlow

PsiFlow é uma aplicação web para clínicas e consultórios de psicologia/psicanálise, desenvolvida em Laravel. A V1 reúne agenda, prontuário eletrônico, financeiro, documentos, carreira profissional, perfil do profissional e painel administrativo para super administradores.

## Funcionalidades da V1

- Agenda de atendimentos com conflitos, status, lembretes e integração com WhatsApp.
- Gestão de pacientes com dados sensíveis criptografados (LGPD).
- Prontuário eletrônico com evoluções, notas privativas e anexos/documentos.
- Financeiro com pagamentos, recibos e exportação Receita Saúde.
- Geração de documentos CFP (atestados, declarações, relatórios, laudos).
- Perfil público de carreira do profissional.
- Perfil do profissional com foto, dados e senha.
- Painel Super Admin para tenants, planos, auditoria, segurança e configurações.

## Stack

- PHP 8.2+
- Laravel 11
- MySQL ou SQLite
- Node.js + Vite/Tailwind
- Composer

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js 18+ e npm
- MySQL 8+ ou SQLite
- Extensões PHP usuais do Laravel (pdo, mbstring, openssl, tokenizer, xml, ctype, json, bcmath)

## Instalação local

1. Clone o repositório:

```bash
git clone https://github.com/clayton-ramalho-silva/psiflow.git
cd psiflow
```

2. Instale dependências PHP:

```bash
composer install
```

3. Instale dependências front-end:

```bash
npm install
```

4. Configure o ambiente:

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure o banco de dados.

Para uso local rápido com SQLite, mantenha no `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

E crie o arquivo:

```bash
touch database/database.sqlite
```

Para MySQL, ajuste as variáveis `DB_*` no `.env`.

6. Execute as migrations e seeds:

```bash
php artisan migrate --seed
```

Isso cria o Super Admin padrão:

- E-mail: `superadmin@psiflow.local`
- Senha: `SuperAdmin@123`

7. Crie o link de storage:

```bash
php artisan storage:link
```

8. Compile os assets:

```bash
npm run build
```

Para desenvolvimento com hot reload:

```bash
npm run dev
```

9. Inicie o servidor:

```bash
php artisan serve
```

Acesse: `http://127.0.0.1:8000`

## Executando testes

```bash
vendor/bin/phpunit
```

Formatação de código:

```bash
vendor/bin/pint
```

## Deploy em servidor

1. Aponte o document root para a pasta `public/`.
2. Configure as variáveis de ambiente no `.env` de produção (APP_ENV=production, APP_DEBUG=false, APP_URL, banco, e-mail etc.).
3. Instale dependências:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

4. Execute:

```bash
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Configure um worker para filas, se usar envio de e-mails em background:

```bash
php artisan queue:work
```

6. Garanta permissões de escrita em `storage/` e `bootstrap/cache/`.

## Contribuição

Contribuições são bem-vindas.

1. Faça um fork do projeto.
2. Crie uma branch: `git checkout -b feature/minha-mudanca`.
3. Execute os testes e o Pint antes de enviar.
4. Abra um Pull Request descrevendo a mudança.

## Licença

Este projeto está sob a licença MIT. Consulte o arquivo `LICENSE` para mais detalhes.
"