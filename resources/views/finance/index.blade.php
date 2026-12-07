<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Módulo Financeiro &amp; Receita Saúde — PsiFlow</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Sometype+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-background text-on-background font-body antialiased">

  <div class="min-h-[1024px] flex bg-background text-on-background" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Backdrop Mobile -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-on-surface/30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Sidebar Lateral Retrátil -->
    <aside id="app-sidebar" data-collapsed="false" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:self-start min-h-[1024px] bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-all duration-state-change ease-state-change shrink-0" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="px-md py-md border-b border-outline-variant/60 flex items-center justify-between gap-sm">
        <a href="#" class="flex items-center gap-sm min-w-0">
          <span class="w-9 h-9 rounded-xl bg-primary text-on-primary inline-flex items-center justify-center shadow-sm shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-headline-sm">psychology</span>
          </span>
          <span class="sidebar-label font-headline text-title-md text-on-surface truncate" data-design-text-token="title-md">{{ $appName }}</span>
        </a>

        <button id="sidebar-collapse-btn" type="button" aria-label="Recolher menu lateral" aria-expanded="true" class="hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span id="sidebar-collapse-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
        </button>

        <button id="sidebar-close-btn" type="button" aria-label="Fechar menu lateral" class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <nav aria-label="Navegação principal" class="flex-1 px-sm py-md flex flex-col gap-xs">
        <a href="{{ route('dashboard') }}" title="Início" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">home</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Início</span>
        </a>
        <a href="{{ route('patients.index') }}" title="Pacientes" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">group</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Pacientes</span>
        </a>
        <a href="{{ route('agenda.index') }}" title="Agenda" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Agenda</span>
        </a>        <a href="{{ route('finance.index') }}" aria-current="page" title="Financeiro" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">payments</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Financeiro</span>
        </a>
        <a href="{{ route('documents.index') }}" title="Documentos" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">description</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Documentos</span>
        </a>
        <a href="{{ route('career.index') }}" title="Carreira" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">work</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Carreira</span>
        </a>
      </nav>
    </aside>

    <!-- Coluna Principal -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Header Superior: Toggle + Informações da Psicóloga -->
      <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant/60">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-sm sm:py-md flex items-center justify-between gap-sm">

          <div class="flex items-center gap-sm min-w-0">
            <button id="sidebar-toggle-btn" type="button" aria-label="Alternar menu lateral" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change shrink-0">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>

            <div class="flex items-center gap-sm min-w-0">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAYZpxYy980oojC0hhvj_t-2_ziVYHa71gtxZzJ4xyEPlzq4csQSCwPaA7N8bay3oSTqlab7HmoLYn7f96xAvvkiV5dtZ1XRmAjo1DcKwO5PBlnKQpBl69oNMaZThcdIYqIG4u-ofEOZ_j9sZ8_rQi_wr6boQ7jponDNdqvA9HmRE6S-slUvj1ALDYiSzbqSKNnbiGGadV0u7NyQiIGdKiHJ7sxevGUJ6_ZBnrvo2GI5-UHrKgQP0mt" alt="Foto de perfil da Dra. Camila Mendes" class="w-9 h-9 rounded-full object-cover border border-outline-variant shrink-0">
              <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">{{ auth()->user()?->name ?? 'Usuário' }}</span>
                <span class="font-body text-body-sm text-on-surface-variant truncate hidden sm:inline" data-design-text-token="body-sm">{{ ($t = \App\Models\Tenant::find(session('tenant_id') ?? auth()->user()?->tenant_id))?->name ?? 'Tenant' }}@if(!empty($t?->profile_type)) · {{ $t->profile_type }}@endif @if(!empty($t?->plan)) · {{ $t->plan }}@endif @if(auth()->user()?->crp_number) · CRP {{ auth()->user()->crp_number }}@endif</span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-sm shrink-0">
            <div class="hidden md:inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container shrink-0">
              <span class="material-symbols-outlined text-label-sm shrink-0" aria-hidden="true">spa</span>
              <span class="font-label text-label-sm tabular-nums" data-design-text-token="label-sm">Plano Semente - 2/3 pacientes</span>
            </div>

            <div class="relative shrink-0">
              <label for="tenant-selector" class="sr-only">Selecionar perfil profissional</label>
              <select id="tenant-selector" class="appearance-none rounded-lg bg-surface-container-low border border-outline-variant/80 text-on-surface font-label text-label-sm pl-sm pr-xl py-xs focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="crp" selected>Psicóloga · CRP 06/184290</option>
                <option value="psicanalista">Psicanalista · Clínica</option>
              </select>
            </div>
          </div>

        </div>
      </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-md sm:px-lg py-lg flex flex-col gap-lg">

      <!-- Título -->
      <section class="flex flex-col gap-xs">
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface" data-design-text-token="headline-lg">
          Controle Financeiro &amp; Receita Saúde
        </h1>
        <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
          Acompanhe recebimentos de sessões, concilie recibos pendentes e gere o lote conforme a IN RFB 2.240/2024.
        </p>
      </section>

      <!-- 1. Header Financeiro (3 cards) -->
      <section aria-label="Resumo financeiro do mês" class="grid grid-cols-1 md:grid-cols-3 gap-md items-stretch">
        <!-- Receita Mensal -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-sm">
            <h2 class="font-label text-label-lg text-on-surface-variant" data-design-text-token="label-lg">Receita Mensal ({{ now()->format("m/Y") }})</h2>
            <span class="w-9 h-9 rounded-lg bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">payments</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">R$ {{ number_format($summary["total"] ?? 0, 2, ",", ".") }}</p>
            <p class="font-body text-body-sm text-secondary" data-design-text-token="body-sm">{{ $summary["count"] ?? 0 }} pagamentos no período</p>
          </div>
        </article>

        <!-- Pagamentos Pendentes -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-sm">
            <h2 class="font-label text-label-lg text-on-surface-variant" data-design-text-token="label-lg">Pagamentos Pendentes</h2>
            <span class="w-9 h-9 rounded-lg bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">pending_actions</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">R$ {{ number_format($summary["pending"] ?? 0, 2, ",", ".") }}</p>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">{{ $payments->where("receipt_issued", false)->count() }} aguardando confirmação</p>
          </div>
        </article>

        <!-- Total de Recibos Emitidos -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-sm">
            <h2 class="font-label text-label-lg text-on-surface-variant" data-design-text-token="label-lg">Recibos Emitidos no Mês</h2>
            <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">receipt_long</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">{{ $summary["receipts_issued"] ?? 0 }} recibos</p>
            <p class="font-body text-body-sm text-warning" data-design-text-token="body-sm">{{ $unissued->count() }} recebimentos sem recibo fiscal</p>
          </div>
        </article>
      </section>

      <!-- 3. Seção Especial: Conciliador "Pagamentos Sem Recibo Emitido" (Alerta Fiscal) -->
      <section aria-label="Conciliador de pagamentos sem recibo" class="rounded-xl bg-warning-container/60 border border-warning/30 shadow-sm p-lg flex flex-col gap-md">
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
          <div class="flex items-start gap-md">
            <span class="w-10 h-10 rounded-lg bg-warning text-on-warning inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">gavel</span>
            </span>
            <div class="flex flex-col gap-xs">
              <h2 class="font-headline text-headline-sm text-on-warning-container" data-design-text-token="headline-sm">
                Conciliador: Pagamentos Sem Recibo Emitido (Alerta Fiscal)
              </h2>
              <p class="font-body text-body-md text-on-warning-container" data-design-text-token="body-md">
                Recebimentos já confirmados que ainda precisam de emissão no Receita Saúde.
              </p>
            </div>
          </div>
        </header>

        <div class="bg-surface-container-lowest rounded-xl border border-warning/25 overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-outline-variant/50 bg-surface-container-low/60">
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Data</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Paciente</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Meio</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Valor</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Conciliação</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/40">
              @forelse ($unissued as $u)
              <tr>
                <td class="px-md py-sm font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ optional($u->payment_date)->format('d/m/Y') }}</td>
                <td class="px-md py-sm font-title text-title-md text-on-surface">{{ $u->patient?->display_code ?? 'Paciente' }}</td>
                <td class="px-md py-sm font-body text-body-md text-on-surface-variant">{{ $u->payer_type }}</td>
                <td class="px-md py-sm font-mono text-mono-sm text-on-surface tabular-nums">R$ {{ number_format($u->amount, 2, ",", ".") }}</td>
                <td class="px-md py-sm text-right">
                  <button type="button" class="issue-receipt-btn inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-warning text-on-warning font-label text-label-sm hover:opacity-90" data-id="{{ $u->id }}">Incluir no Lote</button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-md py-sm text-on-surface-variant">Nenhum pagamento pendente de recibo.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <!-- Grid Inferior: Lançamentos + Painel Gerador de Lote Receita Saúde -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

        <!-- 2. Tabela de Lançamentos de Sessões (7 colunas) -->
        <article class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-hidden">
          <header class="px-lg py-md border-b border-outline-variant/50 flex items-center justify-between gap-sm">
            <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Lançamentos de Sessões</h2>
            <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Últimos atendimentos</span>
          </header>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant/50 bg-surface-container-low/60">
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Data</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Paciente</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Valor (R$)</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Pagamento</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Meio</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Recibo</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Ações</th>
                </tr>
              </thead>
            <tbody class="divide-y divide-outline-variant/40">
              @forelse ($payments as $payment)
              <tr>
                <td class="px-md py-sm font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ optional($payment->payment_date)->format('d/m') }}</td>
                <td class="px-md py-sm font-body text-body-md text-on-surface">{{ $payment->patient?->display_code ?? 'Paciente' }}</td>
                <td class="px-md py-sm font-mono text-mono-sm text-on-surface tabular-nums">{{ number_format($payment->amount, 2, ",", ".") }}</td>
                <td class="px-md py-sm">
                  @if($payment->status === 'paid')
                    <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pago</span>
                  @elseif($payment->status === 'cancelled')
                    <span class="px-sm py-xs rounded-full bg-error-container text-on-error-container font-label text-label-sm">Cancelado</span>
                  @else
                    <span class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Pendente</span>
                  @endif
                </td>
                <td class="px-md py-sm font-body text-body-sm text-on-surface-variant">{{ $payment->payer_type }}</td>
                <td class="px-md py-sm font-label text-label-sm {{ $payment->receipt_issued ? 'text-secondary' : 'text-warning' }}">{{ $payment->receipt_issued ? 'Sim' : 'Não' }}</td>
                <td class="px-md py-sm text-right">
                  <select class="action-select rounded-lg border border-outline-variant bg-surface px-sm py-xs font-label text-label-sm" data-id="{{ $payment->id }}">
                    <option value="">Ações</option>
                    @if($payment->status !== 'paid')
                      <option value="mark-paid">Marcar pago</option>
                    @endif
                    <option value="issue-receipt" {{ $payment->receipt_issued ? 'disabled' : '' }}>{{ $payment->receipt_issued ? 'Ver recibo' : 'Emitir recibo' }}</option>
                    @if($payment->receipt_issued)
                      <option value="send-receipt">Enviar recibo</option>
                    @endif
                  </select>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="px-md py-sm text-on-surface-variant">Nenhum lançamento no período.</td>
              </tr>
              @endforelse
            </tbody>
            </table>
          </div>
        </article>

        <!-- 4. Painel de Geração do Arquivo de Lote Receita Saúde (5 colunas) -->
        <aside class="lg:col-span-5 bg-surface-container-lowest rounded-xl border border-primary/30 shadow-sm p-lg flex flex-col gap-md">
          <header class="flex flex-col gap-xs">
            <div class="flex items-center gap-sm">
              <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">account_balance</span>
              </span>
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Lote Receita Saúde</h2>
            </div>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Emita os recibos dos seus pacientes PF conforme exigido pela Instrução Normativa RFB 2.240/2024.
            </p>
          </header>

          <!-- Seleção do Mês/Ano de Competência -->
          <div class="flex flex-col gap-xs">
            <label for="competencia-select" class="font-label text-label-sm text-on-surface">Mês/Ano de Competência</label>
            <select id="competencia-select" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="2026-12" selected>Dezembro / 2026 (3 parcelas pendentes)</option>
              <option value="2026-11">Novembro / 2026 (Emitido)</option>
            </select>
          </div>

          <!-- Tabela de Conferência Prévia -->
          <div class="rounded-lg border border-outline-variant/60 overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low/60 border-b border-outline-variant/50">
                  <th scope="col" class="px-sm py-xs font-label text-label-sm text-on-surface-variant">CPF Pagador</th>
                  <th scope="col" class="px-sm py-xs font-label text-label-sm text-on-surface-variant">Beneficiário</th>
                  <th scope="col" class="px-sm py-xs font-label text-label-sm text-on-surface-variant">Data</th>
                  <th scope="col" class="px-sm py-xs font-label text-label-sm text-on-surface-variant text-right">Valor</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/40">
                <tr>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">***.412.880-**</td>
                  <td class="px-sm py-xs font-body text-body-sm text-on-surface">Ana Silva</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">02/12</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface text-right tabular-nums">150,00</td>
                </tr>
                <tr>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">***.903.118-**</td>
                  <td class="px-sm py-xs font-body text-body-sm text-on-surface">Mariana Souza</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">01/12</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface text-right tabular-nums">150,00</td>
                </tr>
                <tr>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">***.275.649-**</td>
                  <td class="px-sm py-xs font-body text-body-sm text-on-surface">João Pedro</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface-variant tabular-nums">30/11</td>
                  <td class="px-sm py-xs font-mono text-mono-sm text-on-surface text-right tabular-nums">150,00</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div id="batch-feedback" class="hidden rounded-lg bg-secondary-container text-on-secondary-container p-sm font-body text-body-sm flex items-center gap-xs">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
            <span>Lote Receita Saúde validado com 3 registros (Total: R$ 450,00) e pronto para transmissão no portal e-CAC.</span>
          </div>

          <!-- COMPONENT: button-primary -->
          <button id="generate-batch-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="w-full inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">file_present</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Gerar Arquivo de Lote Receita Saúde (.txt/XML)</span>
          </button>
        </aside>

      </section>

    </main>

    </div>

  </div>

  <script>
    (function () {
      var sidebar = document.getElementById('app-sidebar');
      var backdrop = document.getElementById('sidebar-backdrop');
      var toggleBtn = document.getElementById('sidebar-toggle-btn');
      var collapseBtn = document.getElementById('sidebar-collapse-btn');
      var collapseIcon = document.getElementById('sidebar-collapse-icon');
      var closeBtn = document.getElementById('sidebar-close-btn');
      var sidebarLabels = document.querySelectorAll('.sidebar-label');
      var sidebarLinks = document.querySelectorAll('.sidebar-link');

      function setMobileOpen(open) {
        if (!sidebar || !backdrop) return;
        if (open) {
          sidebar.classList.remove('-translate-x-full');
          backdrop.classList.remove('hidden');
          if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        } else {
          sidebar.classList.add('-translate-x-full');
          backdrop.classList.add('hidden');
          if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }
      }

      function setDesktopCollapsed(collapsed) {
        if (!sidebar) return;
        sidebar.setAttribute('data-collapsed', collapsed ? 'true' : 'false');
        if (collapsed) {
          sidebar.classList.remove('w-64');
          sidebar.classList.add('w-20');
          sidebarLabels.forEach(function (el) { el.classList.add('hidden'); });
          sidebarLinks.forEach(function (el) { el.classList.add('justify-center'); });
          if (collapseIcon) collapseIcon.textContent = 'chevron_right';
          if (collapseBtn) collapseBtn.setAttribute('aria-expanded', 'false');
        } else {
          sidebar.classList.remove('w-20');
          sidebar.classList.add('w-64');
          sidebarLabels.forEach(function (el) { el.classList.remove('hidden'); });
          sidebarLinks.forEach(function (el) { el.classList.remove('justify-center'); });
          if (collapseIcon) collapseIcon.textContent = 'chevron_left';
          if (collapseBtn) collapseBtn.setAttribute('aria-expanded', 'true');
        }
      }

      if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
          if (window.innerWidth < 1024) {
            var isOpen = sidebar && !sidebar.classList.contains('-translate-x-full');
            setMobileOpen(!isOpen);
          } else {
            var isCollapsed = sidebar && sidebar.getAttribute('data-collapsed') === 'true';
            setDesktopCollapsed(!isCollapsed);
          }
        });
      }
      if (collapseBtn) {
        collapseBtn.addEventListener('click', function () {
          var isCollapsed = sidebar && sidebar.getAttribute('data-collapsed') === 'true';
          setDesktopCollapsed(!isCollapsed);
        });
      }
      if (closeBtn) closeBtn.addEventListener('click', function () { setMobileOpen(false); });
      if (backdrop) backdrop.addEventListener('click', function () { setMobileOpen(false); });

      var batchBtn = document.getElementById('generate-batch-btn');
      var batchFeedback = document.getElementById('batch-feedback');
      var competenciaSelect = document.getElementById('competencia-select');
      var tenantId = '{{ session('tenant_id') ?? auth()->user()?->tenant_id }}';
      if (batchBtn) {
        batchBtn.addEventListener('click', async function () {
          var value = competenciaSelect ? competenciaSelect.value : '';
          var parts = value.split('-');
          var year = parts[0] || new Date().getFullYear();
          var month = parts[1] || (new Date().getMonth() + 1);
          try {
            var res = await fetch('/tenants/' + tenantId + '/receita-saude/batch?year=' + encodeURIComponent(year) + '&month=' + encodeURIComponent(month), {
              method: 'GET',
              headers: { 'Accept': 'text/plain' },
            });
            if (!res.ok) {
              var err = await res.text();
              alert(err || 'Não foi possível gerar o lote.');
              return;
            }
            var blob = await res.blob();
            var url = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'receita-saude-' + year + '-' + String(month).padStart(2, '0') + '.txt';
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
            if (batchFeedback) batchFeedback.classList.remove('hidden');
            setTimeout(function () { window.location.reload(); }, 1200);
          } catch (e) {
            alert('Erro de comunicação ao gerar o lote.');
          }
        });
      }

      var csrfMeta = document.querySelector('meta[name="csrf-token"]');
      var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
      document.querySelectorAll('.issue-receipt-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          var id = btn.getAttribute('data-id');
          if (!id || btn.disabled) return;
          try {
            var res = await fetch('/ajax/payments/' + id + '/issue-receipt', {
              method: 'POST',
              headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
            var data = await res.json();
            if (res.ok && data.success) {
              alert('Recibo emitido com sucesso. ID: ' + (data.receipt ? data.receipt.id : ''));
              window.location.href = window.location.pathname + '?_ts=' + Date.now();
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível emitir o recibo.');
            }
          } catch (e) {
            alert('Erro de comunicação.');
          }
        });
      });

      document.querySelectorAll('.mark-paid-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          var id = btn.getAttribute('data-id');
          if (!id) return;
          try {
            var res = await fetch('/ajax/payments/' + id + '/mark-paid', {
              method: 'POST',
              headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
            var data = await res.json();
            if (res.ok && data.success) {
              window.location.href = window.location.pathname + '?_ts=' + Date.now();
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível marcar como pago.');
            }
          } catch (e) {
            alert('Erro de comunicação.');
          }
        });
      });

      document.querySelectorAll('.send-receipt-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          var id = btn.getAttribute('data-id');
          if (!id) return;
          try {
            var res = await fetch('/ajax/payments/' + id + '/send-receipt', {
              method: 'POST',
              headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
            var data = await res.json();
            if (res.ok && data.success) {
              if (data.sent) {
                alert('Recibo enviado para ' + data.email + '.');
              } else {
                alert('Recibo emitido, mas não foi possível enviar por e-mail' + (data.email ? ' (' + data.email + ')' : '') + '.');
              }
              window.location.href = window.location.pathname + '?_ts=' + Date.now();
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível enviar o recibo.');
            }
          } catch (e) {
            alert('Erro de comunicação.');
          }
        });
      });

      document.querySelectorAll('.action-select').forEach(function (sel) {
        sel.addEventListener('change', async function () {
          var id = sel.getAttribute('data-id');
          var action = sel.value;
          if (!id || !action) return;
          sel.disabled = true;
          try {
            if (action === 'mark-paid') {
              var res = await fetch('/ajax/payments/' + id + '/mark-paid', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
              });
              var data = await res.json();
              if (res.ok && data.success) {
                window.location.href = window.location.pathname + '?_ts=' + Date.now();
              } else {
                alert((data && data.message) ? data.message : 'Não foi possível marcar como pago.');
                sel.value = '';
                sel.disabled = false;
              }
            } else if (action === 'issue-receipt') {
              var res2 = await fetch('/ajax/payments/' + id + '/issue-receipt', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
              });
              var data2 = await res2.json();
              if (res2.ok && data2.success) {
                alert('Recibo emitido com sucesso. ID: ' + (data2.receipt ? data2.receipt.id : ''));
                window.location.href = window.location.pathname + '?_ts=' + Date.now();
              } else {
                alert((data2 && data2.message) ? data2.message : 'Não foi possível emitir o recibo.');
                sel.value = '';
                sel.disabled = false;
              }
            } else if (action === 'send-receipt') {
              var res3 = await fetch('/ajax/payments/' + id + '/send-receipt', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
              });
              var data3 = await res3.json();
              if (res3.ok && data3.success) {
                if (data3.sent) {
                  alert('Recibo enviado para ' + data3.email + '.');
                } else {
                  alert('Recibo emitido, mas não foi possível enviar por e-mail' + (data3.email ? ' (' + data3.email + ')' : '') + '.');
                }
                window.location.href = window.location.pathname + '?_ts=' + Date.now();
              } else {
                alert((data3 && data3.message) ? data3.message : 'Não foi possível enviar o recibo.');
                sel.value = '';
                sel.disabled = false;
              }
            }
          } catch (e) {
            alert('Erro de comunicação.');
            sel.value = '';
            sel.disabled = false;
          }
        });
      });
    })();
  </script>



</body></html>