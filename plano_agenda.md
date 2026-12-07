# Plano de implementação — Funcionalidade de Agendamento (Agenda)

> Status: **Todas as fases (1 a 10) concluídas.** Funcionalidade de agendamento implementada e verificada.

## Objetivo

Permitir que o profissional:

1. Agende uma sessão clínica com um paciente.
2. Visualize as sessões no calendário semanal (e, depois, dia/mês).
3. Envie lembrete neutro (LGPD) por e-mail e/ou WhatsApp Web.
4. Inicie a sessão diretamente pela agenda, abrindo o prontuário do paciente.
5. Gerencie toda a agenda: remarcar, cancelar, marcar como atendida, bloquear horários e filtrar por modalidade.

## Diagnóstico atual

- A view `resources/views/agenda/index.blade.php` já contém o layout completo (grade semanal, legenda, modal de agendamento e preview neutro), mas tudo é estático.
- O modal de agendamento não envia dados para o backend (`form` apenas fecha o modal).
- Não existe modelo, migration, rota ou controller para agendamentos.
- `Patient` já fornece `display_code` e nome criptografado; `User` possui `Notifiable`.
- O middleware `auth`, `tenant` e `inactivity` já protege as rotas clínicas.
- O padrão do projeto usa controllers Ajax (`/ajax/...`), services, eventos/listeners e testes Feature com `RefreshDatabase`.

## Decisões de escopo (MVP)

- **MVP**: agendamento individual, visualização semanal dinâmica, remarcação/cancelamento, início de sessão, lembrete por e-mail + link do WhatsApp Web.
- **Fase posterior**: recorrência automática, bloqueio de horários recorrentes, visualização mensal, envio automático via provedor WhatsApp (Z-API/Evolution), sincronização com Google Calendar.
- **Privacidade**: o calendário exibirá apenas iniciais + código interno (`L. R. (P-0008)`), nunca nome completo. Lembretes não mencionarão "psicologia", "terapia" ou diagnóstico.
- **Conflito de horário**: impedir dois agendamentos ativos para o mesmo profissional no mesmo intervalo.

## Modelo de dados

### Nova tabela `appointments`

Campos propostos:

| Campo | Tipo | Observação |
|---|---|---|
| `id` | uuid | PK |
| `tenant_id` | uuid | FK/escopo tenant |
| `patient_id` | uuid | FK `patients` |
| `professional_id` | uuid | FK `users` |
| `starts_at` | datetime | início |
| `ends_at` | datetime | fim |
| `modality` | enum (`presencial`, `online`) | |
| `status` | enum (`scheduled`, `confirmed`, `attended`, `cancelled`, `no_show`, `blocked`) | default `scheduled` |
| `price` | decimal(10,2) nullable | valor da sessão |
| `reminder_channel` | enum (`none`, `email`, `whatsapp`, `both`) | default `none` |
| `reminder_sent_at` | timestamp nullable | |
| `clinical_record_id` | uuid nullable | preenchido ao iniciar sessão |
| `cancellation_reason` | text nullable | |
| `cancelled_at` | timestamp nullable | |
| `notes` | text nullable | observação interna (não enviada ao paciente) |
| `created_at`, `updated_at` | timestamps | |

Índices: `(tenant_id, starts_at)`, `(professional_id, starts_at, ends_at)`, `(patient_id, starts_at)`, `(status)`.

### Model `App\Models\Appointment`

- Traits: `HasUuids`, `BelongsToTenant`.
- Relações: `patient()`, `professional()`, `clinicalRecord()`.
- Scopes: `upcoming()`, `forPeriod($start, $end)`, `active()` (não cancelado/no-show).
- Accessor `patientLabel`: iniciais + `display_code` (sem nome completo).
- Mutator/validação de intervalo (`ends_at > starts_at`).

### (Opcional, fase posterior) `appointment_recurrences`

Para bloqueios recorrentes (ex.: supervisão toda segunda 08:00). MVP pode armazenar `recurrence_rule` (string nullable) em `appointments` para ocorrências futuras, mas a geração automática fica para fase posterior.

## Rotas

Dentro do grupo `auth, tenant, inactivity`:

### Página
- `GET /agenda` — já existe; passará a carregar semana atual, pacientes e agendamentos.

### Ajax
- `GET /ajax/appointments` — lista por período (`from`, `to`, `modality`, `status`).
- `POST /ajax/appointments` — cria agendamento.
- `GET /ajax/appointments/{appointment}` — detalhes.
- `PUT /ajax/appointments/{appointment}` — atualiza (remarcar/editar).
- `POST /ajax/appointments/{appointment}/cancel` — cancela.
- `POST /ajax/appointments/{appointment}/start` — marca como atendida/em andamento e retorna URL do prontuário.
- `POST /ajax/appointments/{appointment}/reminder` — envia lembrete.

### Início de sessão
- Ao iniciar, redirecionar para `/prontuario/{patient}?appointment={appointment_id}` (ou rota equivalente) para criar a evolução vinculada.

## Service layer

### `App\Services\AppointmentService`

Responsabilidades:
- `create(array $data, User $professional): Appointment`
- `update(Appointment $appointment, array $data): Appointment`
- `cancel(Appointment $appointment, ?string $reason): Appointment`
- `start(Appointment $appointment, User $professional): array` (status + URL)
- `listForPeriod(Carbon $from, Carbon $to, array $filters): Collection`
- `hasConflict(professionalId, startsAt, endsAt, ignoreId): bool`
- `sendReminder(Appointment $appointment, string $channel): array`
- `whatsappWebUrl(Appointment $appointment): ?string`

Regras:
- Validar tenant ativo.
- Validar paciente pertence ao tenant.
- Validar intervalo e conflito.
- Registrar `AuditLog` em criar/cancelar/remarcar/iniciar/enviar lembrete.
- Disparar evento `AppointmentScheduled` / `AppointmentCancelled` / `AppointmentStarted`.

### Conflito de horário

```text
exists where professional_id = ? and status not in (cancelled,no_show)
and starts_at < new_ends_at and ends_at > new_starts_at
```

## Controller

### `App\Http\Controllers\Ajax\AppointmentAjaxController`

Métodos:
- `index(Request)` — lista.
- `store(Request)` — valida e cria.
- `show(Appointment)`.
- `update(Request, Appointment)`.
- `cancel(Request, Appointment)`.
- `start(Request, Appointment)`.
- `reminder(Request, Appointment)`.

Validação:
- `patient_id` uuid existente.
- `date` date, `start_time`/`end_time` time.
- `modality` in presencial/online.
- `price` nullable numeric.
- `reminder_channel` in none/email/whatsapp/both.

### `App\Http\Controllers\AppointmentController` (opcional)

Pode concentrar a renderização da página e filtros server-side. Alternativa: manter closure em `routes/web.php`, como já é feito para `/agenda`, mas recomenda-se controller para testabilidade.

## Notificações

### `App\Notifications\AppointmentReminderNotification`

- Canal `mail`.
- Conteúdo neutro: `Olá {primeiro nome}, confirmamos seu compromisso agendado para {data} às {hora}.`
- Sem termos clínicos.
- Usar `Mail::fake()` nos testes.

### WhatsApp Web (MVP)

- Gerar URL `https://wa.me/{telefone}?text={mensagem_codificada}`.
- Telefone do paciente deve ser descriptografado server-side.
- Retornar a URL ao frontend para abertura em nova aba.
- Registrar `reminder_sent_at` apenas quando o profissional confirmar o envio (ou ao abrir o link, conforme decisão de UX).
- Se não houver telefone, retornar erro amigável e desabilitar a opção.

### Envio automático (fase posterior)

Se for necessário envio sem clique manual, usar `gravity_index` para escolher provedor (Z-API, Evolution API, Twilio etc.) e implementar canal customizado. Não incluir dependência agora.

## Integração com o prontuário

- A tabela `clinical_records` já possui `session_date`.
- Ao iniciar sessão:
  1. Atualizar `appointment.status = attended` (ou `in_progress`, se preferir).
  2. Preencher `clinical_record_id` quando a evolução for criada.
  3. Redirecionar para `/prontuario/{patient}?appointment={id}`.
- A view do prontuário pode exibir banner "Sessão em andamento" com horário/modalidade e botão "Finalizar" (opcional).
- O `ClinicalRecordService::addEvolution()` pode receber `appointment_id` no array de dados, se for desejado vincular.

## View (`agenda/index.blade.php`)

Alterações necessárias:
- Substituir grade estática por renderização a partir de `$appointments` (ou fetch inicial via JS).
- Cada célula de horário deve ser clicável para criar agendamento naquele slot (preenche data/hora no modal).
- Modal:
  - `sched-patient` deve ser populado por `/ajax/patients/search` ou lista server-side.
  - Submit via `fetch POST /ajax/appointments`.
  - Após sucesso, inserir bloco na grade e fechar modal.
- Ações no bloco da sessão:
  - "Iniciar" → `POST /ajax/appointments/{id}/start`, depois redirecionar.
  - "Remarcar" → abrir modal preenchido.
  - "Cancelar" → confirm + endpoint.
  - "Enviar lembrete" → endpoint + abrir WhatsApp Web se aplicável.
- Filtros:
  - Visualização Dia/Semana/Mês (MVP: Semana).
  - Navegação anterior/próxima semana atualiza `from/to` e re-renderiza.
  - Modalidade.
- Status visual conforme legenda.

## Segurança e LGPD

- `BelongsToTenant` garante isolamento por tenant.
- `AppointmentPolicy`: apenas o profissional/tenant dono pode gerenciar.
- Não expor nome completo do paciente no calendário ou notificações públicas.
- Lembrete neutro, sem termos clínicos.
- Registrar auditoria de criação, alteração, cancelamento, início e lembrete.
- Não registrar conteúdo clínico no agendamento.

## Testes previstos

Feature:
1. Criar agendamento válido retorna sucesso e persiste.
2. Conflito de horário retorna 422/erro.
3. Paciente de outro tenant não pode ser usado.
4. Cancelamento atualiza status e `cancelled_at`.
5. Iniciar sessão retorna URL do prontuário e atualiza status.
6. Lembrete por e-mail é enviado (`Mail::fake`).
7. Link do WhatsApp Web é gerado quando há telefone.
8. Isolamento por tenant na listagem.
9. View da agenda renderiza sem erro com dados.

Unit:
- `hasConflict` (sobreposição parcial, total, adjacente).
- `whatsappWebUrl` (telefone vazio, com máscara, mensagem codificada).
- `patientLabel`.

## Fases de implementação (sequência de execução)

> Executar somente após revisão e aprovação deste arquivo.

1. **Fase 1 — Dados**: migration `appointments`, model `Appointment`, policy básica, factory (se necessário).
2. **Fase 2 — Service**: `AppointmentService` com CRUD, conflito, listagem e auditoria.
3. **Fase 3 — Eventos**: `AppointmentScheduled`, `AppointmentCancelled`, `AppointmentStarted` + listeners de audit (separados dos clínicos).
4. **Fase 4 — Rotas e controller Ajax**: endpoints de listagem/criação/edição/cancelamento/início/lembrete.
5. **Fase 5 — Página dinâmica**: controller/closure de `/agenda` carregando semana inicial e pacientes; renderização server-side.
6. **Fase 6 — Modal e JS**: submit real, inserção na grade, navegação de semana, filtros.
7. **Fase 7 — Início de sessão**: vínculo com prontuário e redirecionamento.
8. **Fase 8 — Lembretes**: notificação por e-mail + link WhatsApp Web.
9. **Fase 9 — Gerenciamento avançado**: remarcação, bloqueio de horário, status no-show, observações.
10. **Fase 10 — Testes e verificação**: `php artisan migrate`, `php artisan view:cache`, `vendor/bin/phpunit`, build de assets se necessário.

## Riscos e observações

- `BelongsToTenant` depende de `session('tenant_id')` ou `auth()->user()->tenant_id`; manter padrão já usado.
- SQLite (testes) não suporta constraints de exclusão por intervalo; validar conflito na aplicação.
- A grade atual é estática e extensa; a migração para dados dinâmicos deve ser incremental para não quebrar o layout.
- WhatsApp Web exige telefone válido; pacientes sem telefone devem ter a opção desabilitada.
- Envio automático por WhatsApp exigirá provedor externo e deve ser tratado em fase separada.
- Evitar expor nome completo do paciente em logs, payloads JSON e HTML do calendário.

## Critérios de aceite

- Profissional consegue criar, visualizar, remarcar e cancelar agendamento.
- Agendamento aparece na grade semanal correta.
- Conflito de horário é bloqueado.
- É possível iniciar sessão pela agenda e abrir o prontuário do paciente.
- Lembrete por e-mail é enviado com texto neutro.
- Link do WhatsApp Web é gerado corretamente quando houver telefone.
- Testes automatizados cobrem os fluxos principais e passam.
- `php artisan view:cache` e `vendor/bin/phpunit` executam sem erro.
EOF