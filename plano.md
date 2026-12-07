# Plano — Primeira versão do PsiFlow

## Status geral
- Testes: 35 passando (108 assertions)
- View cache: OK
- Migrations: todas aplicadas
- Bloqueadores corrigidos: erro de sintaxe em recibo de pagamento e rotas `show` inexistentes

## 1. MFA (autenticação em duas etapas)
- [ ] Registrar rotas `mfa.setup`, `mfa.confirm`, `mfa.verify`, `mfa.verify.submit`
- [ ] Adicionar em `User`: `requiresMfa()`, campos `mfa_secret`, `mfa_enabled`, `mfa_confirmed_at` no `$fillable`/casts
- [ ] Registrar alias `mfa` para `EnsureMfaActivated` em `bootstrap/app.php`
- [ ] Aplicar middleware onde necessário
- [ ] Decidir se MFA entra na v1; se não, remover código morto e métricas da tela de segurança

## 2. Cadastro público
- [ ] Registrar rotas para `RegisterController` e view `auth/register`
- [ ] Alinhar planos aceitos em `RegisterRequest` com os slugs existentes (`semente`, `profissional`, `clinica`)
- [ ] Decidir se self-service será oferecido ou se apenas super admin criará tenants/usuários

## 3. Qualidade de código
- [ ] Rodar `vendor/bin/pint` (19 arquivos com estilo fora do padrão)
- [ ] Adicionar testes para `ProfileController`
- [ ] Adicionar testes para MFA
- [ ] Adicionar testes para registro
- [ ] Adicionar testes para CRUD de tenants/planos
- [ ] Adicionar testes para `PaymentReceiptMail`

## 4. Preparação para produção
- [ ] Trocar `MAIL_MAILER=log` por SMTP real
- [ ] Configurar AWS/S3 se uploads não ficarem apenas em storage local
- [ ] Revisar credenciais de banco e variáveis de ambiente
- [ ] Confirmar seed inicial de super admin e planos em ambiente limpo

## 5. Pequenos ajustes funcionais
- [ ] Verificar se `app.name` (settings) é efetivamente usado na interface
- [ ] Tornar acionáveis as métricas de MFA na tela de segurança, ou removê-las
- [ ] Revisar fluxo de recuperação/remoção de foto de perfil em produção (storage link)
" 