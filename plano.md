# Plano — Primeira versão do PsiFlow

## Status geral
- Testes: 35 passando (108 assertions)
- View cache: OK
- Migrations: todas aplicadas
- MFA removido da v1
- Bloqueadores corrigidos: erro de sintaxe em recibo de pagamento e rotas `show` inexistentes

## 1. Cadastro público
- [ ] Registrar rotas para `RegisterController` e view `auth/register`
- [ ] Alinhar planos aceitos em `RegisterRequest` com os slugs existentes (`semente`, `profissional`, `clinica`)
- [ ] Decidir se self-service será oferecido ou se apenas super admin criará tenants/usuários

## 2. Qualidade de código
- [ ] Rodar `vendor/bin/pint` (19 arquivos com estilo fora do padrão)
- [ ] Adicionar testes para `ProfileController`
- [ ] Adicionar testes para registro
- [ ] Adicionar testes para CRUD de tenants/planos
- [ ] Adicionar testes para `PaymentReceiptMail`

## 3. Preparação para produção
- [ ] Trocar `MAIL_MAILER=log` por SMTP real
- [ ] Configurar AWS/S3 se uploads não ficarem apenas em storage local
- [ ] Revisar credenciais de banco e variáveis de ambiente
- [ ] Confirmar seed inicial de super admin e planos em ambiente limpo

## 4. Pequenos ajustes funcionais
- [ ] Verificar se `app.name` (settings) é efetivamente usado na interface
- [ ] Revisar fluxo de recuperação/remoção de foto de perfil em produção (storage link)
"