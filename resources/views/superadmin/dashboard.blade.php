<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard SuperAdmin — PsiFlow</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Sometype+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-background text-on-background font-body antialiased">

  <div class="min-h-[1024px] flex bg-background text-on-background" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Backdrop Mobile -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-on-surface/30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Sidebar Lateral Retrátil (SuperAdmin) -->
    <aside id="app-sidebar" data-collapsed="false" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:self-start min-h-[1024px] bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-all duration-state-change ease-state-change shrink-0" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="px-md py-md border-b border-outline-variant/60 flex items-center justify-between gap-sm">
        <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-sm min-w-0">
          <span class="w-9 h-9 rounded-xl bg-primary text-on-primary inline-flex items-center justify-center shadow-sm shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-headline-sm">admin_panel_settings</span>
          </span>
          <div class="sidebar-label flex flex-col min-w-0">
            <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">{{ $appName }}</span>
            <span class="font-label text-label-sm text-primary truncate" data-design-text-token="label-sm">SuperAdmin</span>
          </div>
        </a>

        <button id="sidebar-collapse-btn" type="button" aria-label="Recolher menu lateral" aria-expanded="true" class="hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span id="sidebar-collapse-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
        </button>

        <button id="sidebar-close-btn" type="button" aria-label="Fechar menu lateral" class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <nav aria-label="Navegação SuperAdmin" class="flex-1 px-sm py-md flex flex-col gap-xs">
        <a href="{{ route('superadmin.dashboard') }}" aria-current="page" title="Visão Geral" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Visão Geral</span>
        </a>
        <a href="{{ route('superadmin.tenants.index') }}" title="Clínicas &amp; Tenants" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Clínicas &amp; Tenants</span>
        </a>
        <a href="{{ route('superadmin.plans.index') }}" title="Planos &amp; Assinaturas" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">workspace_premium</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Planos &amp; Assinaturas</span>
        </a>
        <a href="{{ route('superadmin.audit') }}" title="Auditoria LGPD" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">shield_lock</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Auditoria LGPD</span>
        </a>
        <a href="{{ route('superadmin.security') }}" title="Logs &amp; Segurança" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">monitoring</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Logs &amp; Segurança</span>
        </a>
        <a href="{{ route('superadmin.settings') }}" title="Configurações" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">settings</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Configurações</span>
        </a>
      </nav>
    </aside>

    <!-- Coluna Principal -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Header Superior -->
      <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant/60">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-sm sm:py-md flex items-center justify-between gap-sm">

          <div class="flex items-center gap-sm min-w-0">
            <button id="sidebar-toggle-btn" type="button" aria-label="Alternar menu lateral" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change shrink-0">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>

            <div class="flex items-center gap-sm min-w-0">
              <span class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container inline-flex items-center justify-center border border-primary/20 shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">verified_user</span>
              </span>
              <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">Administração Global</span>
                <span class="font-body text-body-sm text-on-surface-variant truncate hidden sm:inline" data-design-text-token="body-sm">Operação Multi-Tenant PsiFlow</span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-sm shrink-0">
            <div class="hidden sm:inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container shrink-0">
              <span class="material-symbols-outlined text-label-sm shrink-0" aria-hidden="true">cloud_done</span>
              <span class="font-label text-label-sm tabular-nums" data-design-text-token="label-sm">Plataforma Online · 99,98% SLA</span>
            </div>

            <div class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-low border border-outline-variant/80 shrink-0">
              <span class="font-label text-label-sm text-on-surface" data-design-text-token="label-sm">SuperAdmin</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
              @csrf
              <button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change" aria-label="Sair">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
              </button>
            </form>
          </div>

        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 max-w-7xl w-full mx-auto px-md sm:px-lg py-lg flex flex-col gap-lg">

        <!-- Cabeçalho da Página -->
        <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div class="flex flex-col gap-xs">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
              Painel SuperAdmin
            </h1>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Visão consolidada de clínicas ativas, receita recorrente, assinaturas e conformidade regulatória.
            </p>
          </div>

          <!-- COMPONENT: button-primary -->
          <a href="{{ route('superadmin.tenants.create') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="shrink-0 inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change self-start sm:self-auto whitespace-nowrap">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">add_business</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Provisionar Tenant</span>
          </a>
        </section>

        <!-- 1. KPIs Globais (4 cards) -->
        <section aria-label="Métricas globais da plataforma" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-md items-stretch">

          <!-- MRR -->
          <!-- COMPONENT: card-elevated -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
            <header class="flex items-center justify-between gap-xs">
              <h2 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Receita Mensal (MRR)</h2>
              <span class="w-9 h-9 rounded-lg bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">payments</span>
              </span>
            </header>
            <div class="flex flex-col gap-xs">
              <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">R$ 18.420</p>
              <p class="font-body text-body-sm text-secondary tabular-nums" data-design-text-token="body-sm">+14,2% vs. novembro</p>
            </div>
          </article>

          <!-- Tenants Ativos -->
          <!-- COMPONENT: card-elevated -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
            <header class="flex items-center justify-between gap-xs">
              <h2 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Tenants Ativos</h2>
              <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">domain</span>
              </span>
            </header>
            <div class="flex flex-col gap-xs">
              <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">{{ $metrics['tenants_total'] }} clínicas</p>
              <p class="font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm">{{ $metrics['tenants_psicologa'] }} psicóloga · {{ $metrics['tenants_psicanalista'] }} psicanalista</p>
            </div>
          </article>

          <!-- Pacientes Gerenciados -->
          <!-- COMPONENT: card-elevated -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
            <header class="flex items-center justify-between gap-xs">
              <h2 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pacientes Sob Sigilo</h2>
              <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">enhanced_encryption</span>
              </span>
            </header>
            <div class="flex flex-col gap-xs">
              <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">1.284</p>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">100% criptografados (AES-256)</p>
            </div>
          </article>

          <!-- Pendências de Validação -->
          <!-- COMPONENT: card-elevated -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
            <header class="flex items-center justify-between gap-xs">
              <h2 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Validações CRP</h2>
              <span class="w-9 h-9 rounded-lg bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">fact_check</span>
              </span>
            </header>
            <div class="flex flex-col gap-xs">
              <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">2 pendentes</p>
              <p class="font-body text-body-sm text-warning" data-design-text-token="body-sm">Aguardando conferência no CFP</p>
            </div>
          </article>

        </section>

        <!-- 2. Grid Analítico (Distribuição de Planos + Saúde da Infraestrutura) -->
        <section aria-label="Distribuição de planos e saúde da plataforma" class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

          <!-- Distribuição por Plano (7 colunas) -->
          <article class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <header class="flex items-center justify-between gap-sm pb-sm border-b border-outline-variant/40">
              <div class="flex flex-col gap-xs">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Distribuição por Plano</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Taxa de conversão Semente para pago: 31% · Churn mensal: 1,4%</p>
              </div>
              <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm tabular-nums shrink-0" data-design-text-token="label-sm">{{ $metrics['tenants_total'] }} total</span>
            </header>

            <div class="flex flex-col gap-md">
              <!-- Plano Semente -->
              <div class="flex flex-col gap-xs">
                <div class="flex items-center justify-between gap-sm">
                  <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Plano Semente (Gratuito · até 3 pacientes)</span>
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">98 tenants (69%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-secondary rounded-full" style="width: 69%;"></div>
                </div>
              </div>

              <!-- Plano Profissional -->
              <div class="flex flex-col gap-xs">
                <div class="flex items-center justify-between gap-sm">
                  <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Plano Profissional (R$ 129/mês)</span>
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">34 tenants (24%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-primary rounded-full" style="width: 24%;"></div>
                </div>
              </div>

              <!-- Plano Clínica -->
              <div class="flex flex-col gap-xs">
                <div class="flex items-center justify-between gap-sm">
                  <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Plano Clínica Multi-Tenant (R$ 299/mês)</span>
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">10 tenants (7%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-tertiary rounded-full" style="width: 7%;"></div>
                </div>
              </div>
            </div>
          </article>

          <!-- Saúde da Infraestrutura & Segurança (5 colunas) -->
          <article class="lg:col-span-5 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <header class="pb-sm border-b border-outline-variant/40">
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Infraestrutura &amp; Conformidade</h2>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Serviços críticos da operação em tempo real</p>
            </header>

            <ul class="flex flex-col gap-sm">
              <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 px-md py-sm flex items-center justify-between gap-sm">
                <div class="flex items-center gap-sm min-w-0">
                  <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">lock</span>
                  <span class="font-body text-body-md text-on-surface truncate" data-design-text-token="body-md">Cofre de Prontuários (AES-256)</span>
                </div>
                <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm shrink-0">Ativo</span>
              </li>

              <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 px-md py-sm flex items-center justify-between gap-sm">
                <div class="flex items-center gap-sm min-w-0">
                  <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">receipt_long</span>
                  <span class="font-body text-body-md text-on-surface truncate" data-design-text-token="body-md">Motor Receita Saúde (IN 2.240)</span>
                </div>
                <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm shrink-0">Operacional</span>
              </li>

              <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 px-md py-sm flex items-center justify-between gap-sm">
                <div class="flex items-center gap-sm min-w-0">
                  <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">backup</span>
                  <span class="font-body text-body-md text-on-surface truncate" data-design-text-token="body-md">Backup Diário Criptografado</span>
                </div>
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums shrink-0">04:00</span>
              </li>

              <li class="rounded-lg bg-warning-container/60 border border-warning/30 px-md py-sm flex items-center justify-between gap-sm">
                <div class="flex items-center gap-sm min-w-0">
                  <span class="material-symbols-outlined text-title-md text-warning shrink-0" aria-hidden="true">pending_actions</span>
                  <span class="font-body text-body-md text-on-warning-container truncate" data-design-text-token="body-md">Fila de Revisão de CRP</span>
                </div>
                <span class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm tabular-nums shrink-0">2 pendentes</span>
              </li>
            </ul>
          </article>

        </section>

        <!-- 3. Tabela de Tenants / Clínicas -->
        <section aria-label="Gestão de clínicas e tenants" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-hidden flex flex-col">

          <header class="px-lg py-md border-b border-outline-variant/40 flex flex-col md:flex-row md:items-center justify-between gap-md">
            <div class="flex flex-col gap-xs">
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Clínicas &amp; Profissionais (Tenants)</h2>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Filtre por plano ou busque pelo nome do consultório ou registro CRP.</p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-sm">
              <div class="relative">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-sm top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <label for="tenant-search" class="sr-only">Buscar clínica ou CRP</label>
                <input id="tenant-search" type="search" placeholder="Buscar clínica ou CRP..." class="w-full sm:w-56 rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-sm text-on-surface pl-xl pr-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
              </div>

              <div class="inline-flex flex-wrap gap-xs" role="group" aria-label="Filtrar por plano">
                <button type="button" data-plan-filter="all" class="plan-filter-btn px-sm py-xs rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm">Todos</button>
                <button type="button" data-plan-filter="semente" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm">Semente</button>
                <button type="button" data-plan-filter="profissional" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm">Profissional</button>
                <button type="button" data-plan-filter="clinica" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm">Clínica</button>
              </div>
            </div>
          </header>

          <!-- Desktop Table -->
          <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low/70 border-b border-outline-variant/60">
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Consultório / Profissional</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Registro</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Plano</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Pacientes</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Conformidade</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">MRR</th>
                  <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Ações</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/40">
                @foreach ($tenants as $tenant)
                <tr class="tenant-row" data-plan="{{ $tenant->plan }}" data-search="{{ strtolower($tenant->name.' '.$tenant->crp_number) }}">
                  <td class="px-md py-sm font-title text-title-md text-on-surface">{{ $tenant->name }}</td>
                  <td class="px-md py-sm font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $tenant->crp_number ?? '—' }}</td>
                  <td class="px-md py-sm"><span class="px-sm py-xs rounded-full bg-surface-container text-on-surface font-label text-label-sm">{{ ucfirst($tenant->plan) }}</span></td>
                  <td class="px-md py-sm font-mono text-mono-sm text-on-surface tabular-nums">{{ $tenant->users_count ?? 0 }}</td>
                  <td class="px-md py-sm"><span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Conforme</span></td>
                  <td class="px-md py-sm font-mono text-mono-sm text-on-surface text-right tabular-nums">—</td>
                  <td class="px-md py-sm text-right">
                    <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="font-label text-label-sm text-primary hover:underline whitespace-nowrap">Gerenciar</a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <!-- Mobile Cards -->
          <div class="md:hidden divide-y divide-outline-variant/40">
            @foreach ($tenants as $tenant)
            <article class="tenant-card p-md flex flex-col gap-sm" data-plan="{{ $tenant->plan }}" data-search="{{ strtolower($tenant->name.' '.$tenant->crp_number) }}">
              <div class="flex items-start justify-between gap-sm">
                <div>
                  <h3 class="font-title text-title-md text-on-surface">{{ $tenant->name }}</h3>
                  <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $tenant->crp_number ?? '—' }}</p>
                </div>
                <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm shrink-0">Conforme</span>
              </div>
              <div class="flex items-center justify-between gap-sm">
                <span class="font-label text-label-sm text-on-surface-variant">{{ ucfirst($tenant->plan) }}</span>
                <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="font-label text-label-sm text-primary hover:underline">Gerenciar</a>
              </div>
            </article>
            @endforeach
          </div>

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

      var searchInput = document.getElementById('tenant-search');
      var filterBtns = document.querySelectorAll('.plan-filter-btn');
      var rows = document.querySelectorAll('.tenant-row');
      var cards = document.querySelectorAll('.tenant-card');
      var activePlan = 'all';

      function applyFilters() {
        var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        function matches(el) {
          var plan = el.getAttribute('data-plan') || '';
          var hay = (el.getAttribute('data-search') || '').toLowerCase();
          var planOk = activePlan === 'all' || plan === activePlan;
          var queryOk = !query || hay.indexOf(query) !== -1;
          return planOk && queryOk;
        }
        rows.forEach(function (r) { r.classList.toggle('hidden', !matches(r)); });
        cards.forEach(function (c) { c.classList.toggle('hidden', !matches(c)); });
      }

      if (searchInput) searchInput.addEventListener('input', applyFilters);
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activePlan = btn.getAttribute('data-plan-filter') || 'all';
          filterBtns.forEach(function (b) {
            b.classList.remove('bg-primary-container', 'text-on-primary-container');
            b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
          });
          btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
          btn.classList.add('bg-primary-container', 'text-on-primary-container');
          applyFilters();
        });
      });
    })();
  </script>



</body></html>