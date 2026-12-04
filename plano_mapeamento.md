# Plano de mapeamento do Prontuário Eletrônico

## Diagnóstico atual (o que já funciona)
- **Paciente**: nome, código, ano de nascimento, CPF, menor de idade, responsável, status (`archived_at`) são persistidos/criptografados; edição de nome/ano/CPF já está ligada via `PUT /ajax/patients/{patient}`.
- **Registros clínicos**: criação de evolução (conteúdo, data, tipo) via `POST /ajax/clinical-records/store`, cadeia de hashes, imutabilidade e correção (`addCorrection`) existem no serviço.
- **Notas privativas**: endpoints de listagem/criação/leitura/exclusão existem.
- **Documentos**: geração de contrato e documentos CFP existem.
- **Exportação PDF**: `ClinicalRecordService::exportPatientRecord()` existe (gera PDF + audit log).

## Campos ainda não mapeados

### Cabeçalho do paciente (view estática)
- `idade` (design mostra "29 anos"; hoje exibe `birth_year`). Calcular `ano_atual - birth_year`.
- `data da 1ª sessão` ("10/06/2026" hardcoded) → `MIN(session_date)` dos clinical records (ou `created_at`).
- `total de sessões` ("12 sessões registradas" hardcoded) → `COUNT` dos clinical records.
- Botão **Exportar Prontuário (PDF)** → sem rota/ação.
- Botão **Encerrar Caso** → sem endpoint (arquivar paciente / registrar `encerramento`).

### Aba "Prontuário Clínico"
- Linha do tempo com 2 cards fixos → deve renderizar registros reais do banco, com conteúdo descriptografado, número da sessão, data/hora, autor e hash.
- Formulário de nova evolução → não está ligado ao submit (falta JS `fetch`); falta input hidden `patient_id`; valores do select (`Evolução/Anamnese/Encaminhamento`) não batem com o enum do banco (`evolucao/anamnese/encaminhamento/encerramento`).
- Botão **Adicionar Adendo/Correção** → serviço existe, mas não há endpoint/JS.
- **Autosave de rascunho** → endpoint existe, mas não está ligado ao textarea (opcional).

### Aba "Registro Documental Privativo"
- Botão **Salvar Nota Privativa** → sem handler JS.
- Lista "Notas Recentes" fixa → deve listar notas reais e descriptografar conteúdo.
- `categoria` da nota ("Supervisão") → não é persistida (só `content_enc`).

### Aba "Anamnese & Histórico"
- Texto estático → deve ser dinâmico: reutilizar registros do tipo `anamnese` (já suportado no enum) ou criar modelo/fluxo dedicado com campos estruturados (queixa principal, histórico, etc.).

### Aba "Documentos & Contratos"
- Contrato estático → deve listar documentos do paciente (`documents` por `patient_id`), com status de aceite e ações (visualizar/baixar).

### Aba "Dados do Paciente"
- Formulário cobre apenas `name`, `birth_year`, `cpf`.
- Faltam: `is_minor`, `guardian_name`, `guardian_cpf`, `guardian_relation`, além dos campos coletados no cadastro mas não persistidos: `email`, `telefone`, `endereço`, `base legal LGPD`.

### Cadastro de paciente (modal)
- Campos `email`, `telefone`, `endereço`, `CPF do responsável`, `vínculo`, `base legal` são coletados no front-end mas ignorados no `PatientAjaxController::store()`.

### Modelo de dados
- `patients` não possui colunas para `email_enc`, `phone_enc`, `address_enc`, `guardian_cpf_enc`, `guardian_relation`, `legal_basis` (e `cpf` já é criptografado, mas os novos PII precisam seguir o mesmo padrão).

## Funções/endpoints que faltam

1. **Listagem de registros clínicos no prontuário** — ajustar rota `/prontuario/{patient}` para carregar `ClinicalRecord` (ordenado), descriptografar conteúdo e passar `$records`, `$firstSessionDate`, `$sessionCount` (e autor).
2. **Correção/Adendo** — `POST /ajax/clinical-records/{record}/correction` chamando `ClinicalRecordService::addCorrection()` + JS.
3. **Notas privativas** — ligar save/lista aos endpoints existentes; ajustar `PrivateNoteController::index()` para descriptografar conteúdo (ou criar view parcial).
4. **Documentos do paciente** — `GET /patients/{patient}/documents` (ou inclusão na rota do prontuário) + renderização dinâmica.
5. **Exportar PDF** — `GET /patients/{patient}/export` retornando arquivo gerado por `exportPatientRecord()`.
6. **Encerrar caso** — `POST /patients/{patient}/archive` (setar `archived_at`) e opcionalmente criar registro `encerramento`.
7. **Paciente (store/update)** — aceitar e criptografar `email`, `phone`, `address`, `guardian_cpf`, persistir `guardian_relation` e `legal_basis`; estender validação.
8. **Autosave de rascunho** (opcional) — ligar textarea ao endpoint existente.

## Mudanças de modelo/migração necessárias

- Nova migration em `patients`: `email_enc`, `phone_enc`, `address_enc`, `guardian_cpf_enc` (longText nullable), `guardian_relation` (string nullable), `legal_basis` (enum: `tutela`, `consentimento`, default `tutela`).
- Atualizar `Patient` (`$fillable`, casts) e `PatientAjaxController` (store/update) para criptografar os novos PII com AAD por `patient_id`.
- (Opcional) `session_number` em `clinical_records` — recomendo derivar por ordem de criação em vez de nova coluna.

## Fases de implementação (ordem sugerida)

1. **Dados**: migration + model + store/update com criptografia dos novos campos.
2. **Rota do prontuário**: carregar registros reais, stats e autor; descriptografar.
3. **View (timeline + header)**: substituir cards fixos por loop Blade; exibir idade, 1ª sessão, total.
4. **JS do formulário de evolução**: alinhar enum, adicionar `patient_id`, `fetch` e append do card.
5. **Correção**: endpoint + botão.
6. **Notas privativas**: wiring + descriptografia.
7. **Documentos**: listagem dinâmica.
8. **Exportar/Encerrar**: rotas + botões.
9. **Dados do Paciente**: ampliar formulário e update.
10. **Testes**: feature tests para novos endpoints e campos; `php artisan view:cache` + suite.

## Riscos/observações

- Recriptografar campos no `update` usa o mesmo `patient_id` como AAD (já validado na correção anterior).
- Manter `key_version` consistente ao recriptografar.
- Registros antigos (pré-correção) já foram removidos do banco de dev; em produção aplicar migration sem perda.
- Evitar expor conteúdo descriptografado em logs/JS; renderizar server-side.

---

## Tutorial de prompts (passo a passo para execução)

Use estes prompts em sequência com o assistente. Cada prompt corresponde a uma fase do plano acima.

### Prompt 1 — Fase 1: Dados e migração
"Crie a migration para adicionar em `patients` os campos `email_enc`, `phone_enc`, `address_enc`, `guardian_cpf_enc` (longText nullable), `guardian_relation` (string nullable) e `legal_basis` (enum tutela/consentimento, default tutela). Atualize o model `Patient` (fillable/casts) e o `PatientAjaxController` (store e update) para validar, criptografar (AAD por patient_id) e persistir esses campos. Rode a migration e os testes."

### Prompt 2 — Fase 2: Rota do prontuário com dados reais
"Ajuste a rota `/prontuario/{patient}` para carregar os `ClinicalRecord` do paciente (ordenados por created_at desc), descriptografar o conteúdo, calcular idade, data da 1ª sessão e total de sessões, e passar `$records`, `$firstSessionDate`, `$sessionCount` para a view."

### Prompt 3 — Fase 3: Timeline e cabeçalho dinâmicos
"Substitua os cards fixos da linha do tempo por um loop Blade sobre `$records` (usando o partial `clinical-record-card`), exibindo número da sessão, data/hora, autor e hash. Atualize o cabeçalho para mostrar idade, 1ª sessão e total de sessões dinâmicos."

### Prompt 4 — Fase 4: Formulário de evolução funcional
"Alinhe os valores do select de tipo de registro com o enum do banco (evolucao/anamnese/encaminhamento/encerramento). Adicione input hidden `patient_id`. Implemente o JS de submit do formulário `#evolution-form` fazendo fetch POST para `/ajax/clinical-records/store`, e ao sucesso, inserir o card retornado na timeline e limpar o formulário."

### Prompt 5 — Fase 5: Correção/Adendo
"Crie o endpoint `POST /ajax/clinical-records/{record}/correction` chamando `ClinicalRecordService::addCorrection()`, registre a rota e implemente no front o botão 'Adicionar Adendo/Correção' (prompt para texto e fetch)."

### Prompt 6 — Fase 6: Notas privativas
"Ligue o botão 'Salvar Nota Privativa' ao endpoint existente via fetch, liste as notas reais descriptografando o conteúdo em `PrivateNoteController::index()` (ou view parcial) e renderize na aba."

### Prompt 7 — Fase 7: Documentos do paciente
"Crie `GET /patients/{patient}/documents` retornando documentos do paciente, e renderize dinamicamente a aba 'Documentos & Contratos' com status de aceite."

### Prompt 8 — Fase 8: Exportar e Encerrar caso
"Crie `GET /patients/{patient}/export` (download do PDF de `exportPatientRecord()`) e `POST /patients/{patient}/archive` (setar archived_at e opcionalmente criar registro encerramento). Ligue os botões do cabeçalho."

### Prompt 9 — Fase 9: Dados do Paciente completos
"Amplie o formulário da aba 'Dados do Paciente' com is_minor, responsável (nome/CPF/vínculo), email, telefone, endereço e base legal; atualize o endpoint de update para persistir/criptografar."

### Prompt 10 — Fase 10: Testes e verificação
"Adicione testes de feature para os novos endpoints e campos. Rode `php artisan view:cache`, `npm run build` e `vendor/bin/phpunit`."

### Prompt 11 — Fase 11: Anamnese dinâmica (opcional)
"Transforme a aba 'Anamnese & Histórico' para listar/criar registros do tipo `anamnese` (reutilizando o formulário de evolução) ou criar modelo dedicado."

---

## Execução iniciada

Abaixo segue o registro da execução fase a fase.

### Execução — Fase 1 (concluída)
- Migration `2026_12_04_000001_add_patient_contact_fields` criada e executada.
- Model `Patient` atualizado (fillable + casts).
- `PatientAjaxController::store()` e `::update()` validam e criptografam `email`, `phone`, `address`, `guardian_cpf`, persistem `guardian_relation` e `legal_basis`.
- Próxima fase: Fase 2 (rota do prontuário com dados reais).

### Execução — Fases 2 a 10 (concluídas)
- Fase 2: rota `/prontuario/{patient}` agora carrega clinical records, notas privativas e documentos; calcula idade, 1ª sessão e total de sessões; descriptografa campos do paciente e notas.
- Fase 3: timeline dinâmica com `@forelse` sobre `$records`; cabeçalho exibe idade, 1ª sessão e total dinâmicos.
- Fase 4: formulário de evolução ligado via fetch a `/ajax/clinical-records/store`; select alinhado ao enum; input hidden `patient_id`.
- Fase 5: endpoint `POST /ajax/clinical-records/{record}/correction` + botão com prompt.
- Fase 6: notas privativas listadas/descriptografadas e salvamento via fetch.
- Fase 7: documentos do paciente listados dinamicamente (endpoint `GET /patients/{patient}/documents`).
- Fase 8: exportação PDF (`GET /patients/{patient}/export`) e encerramento de caso (`POST /patients/{patient}/archive`) ligados aos botões.
- Fase 9: aba "Dados do Paciente" ampliada com email, telefone, endereço, menor/responsável e base legal; update persiste/criptografa.
- Fase 10: `php artisan view:cache` OK; `vendor/bin/phpunit` 21/21 OK.
- Fase 11 (anamnese dinâmica) permanece opcional.
