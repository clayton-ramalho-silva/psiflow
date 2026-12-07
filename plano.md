# Plano — Primeira versão do PsiFlow

## Status geral
- Testes: 43 passando (128 assertions)
- View cache: OK
- Migrations: todas aplicadas
- MFA removido da v1
- Cadastro público removido: SuperAdmin cria tenants/usuários
- SuperAdmin padrão: superadmin@psiflow.local / SuperAdmin@123
- Qualidade de código: Pint aplicado e testes adicionados
- Bloqueadores corrigidos: erro de sintaxe em recibo de pagamento e rotas `show` inexistentes

## 1. Preparação para produção
- [ ] Trocar `MAIL_MAILER=log` por SMTP real
- [ ] Configurar AWS/S3 se uploads não ficarem apenas em storage local
- [ ] Revisar credenciais de banco e variáveis de ambiente
- [ ] Confirmar seed inicial de super admin e planos em ambiente limpo

## 2. Pequenos ajustes funcionais
- [ ] Verificar se `app.name` (settings) é efetivamente usado na interface
- [ ] Revisar fluxo de recuperação/remoção de foto de perfil em produção (storage link)
"