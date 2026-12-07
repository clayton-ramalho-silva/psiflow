<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clínicas &amp; Tenants (SuperAdmin) — PsiFlow</title>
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
        <a href="#" class="flex items-center gap-sm min-w-0">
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
        <a href="{{ route('superadmin.dashboard') }}" title="Visão Geral" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Visão Geral</span>
        </a>
        <a href="#" aria-current="page" title="Clínicas &amp; Tenants" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
          </div>

        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 max-w-7xl w-full mx-auto px-md sm:px-lg py-lg flex flex-col gap-lg">

        <!-- Cabeçalho da Página -->
        <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div class="flex flex-col gap-xs">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
              Clínicas &amp; Tenants
            </h1>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Gerencie ambientes isolados, aprove registros CRP e acompanhe limites de assinatura por clínica.
            </p>
          </div>

          <div class="flex items-center gap-sm self-start sm:self-auto shrink-0">
            <!-- COMPONENT: button-primary -->
            <a href="{{ route('superadmin.tenants.create') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="shrink-0 inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">add_business</span>
              <span class="font-label text-label-lg" data-design-text-token="label-lg">Novo Tenant</span>
            </a>
          </div>
        </section>

        @if(session('status'))
        <div class="p-md rounded-lg bg-secondary-container text-on-secondary-container">{{ session('status') }}</div>
        @endif
        @if(session('tenant_access'))
        @php $access = session('tenant_access'); @endphp
        <div class="p-md rounded-lg bg-surface-container-lowest border border-primary/40">
          <h2 class="font-headline text-headline-sm text-on-surface mb-sm">Acesso do tenant</h2>
          <p class="text-body-sm text-on-surface-variant mb-sm">Repasse estes dados ao responsável. A senha é exibida apenas agora.</p>
          <div class="grid gap-xs font-mono text-body-sm">
            <div><strong>E-mail:</strong> {{ $access['email'] }}</div>
            <div><strong>Senha:</strong> {{ $access['password'] }}</div>
          </div>
        </div>
        @endif

        <!-- Resumo Rápido de Operação -->
        <section aria-label="Resumo de status dos tenants" class="grid grid-cols-2 lg:grid-cols-4 gap-md items-stretch">
          <article class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex items-center justify-between gap-sm">
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Tenants Ativos</span>
              <span class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $tenants->count() }}</span>
            </div>
            <span class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">domain</span>
            </span>
          </article>

          <article class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex items-center justify-between gap-sm">
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pagantes</span>
              <span class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $tenants->where("plan","!=","semente")->count() }}</span>
            </div>
            <span class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">workspace_premium</span>
            </span>
          </article>

          <article class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex items-center justify-between gap-sm">
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">CRP Pendente</span>
              <span class="font-headline text-headline-lg-mobile sm:text-headline-lg text-warning tabular-nums" data-design-text-token="headline-lg">2</span>
            </div>
            <span class="w-10 h-10 rounded-lg bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">fact_check</span>
            </span>
          </article>

          <article class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex items-center justify-between gap-sm">
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Suspensos</span>
              <span class="font-headline text-headline-lg-mobile sm:text-headline-lg text-error tabular-nums" data-design-text-token="headline-lg">3</span>
            </div>
            <span class="w-10 h-10 rounded-lg bg-error-container text-on-error-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">pause_circle</span>
            </span>
          </article>
        </section>

        <!-- Tabela & Filtros de Tenants -->
        <section aria-label="Listagem completa de clínicas e tenants" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-hidden flex flex-col">

          <!-- Barra de Busca e Filtros -->
          <div class="p-md sm:p-lg border-b border-outline-variant/40 flex flex-col gap-md">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-md">
              <!-- Busca -->
              <div class="relative w-full lg:max-w-md">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input id="tenant-search" type="search" placeholder="Buscar por clínica, psicólogo, CNPJ ou CRP..." aria-label="Buscar por clínica, psicólogo, CNPJ ou CRP" class="w-full pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
              </div>

              <!-- Filtro de Status -->
              <div class="flex items-center gap-sm">
                <label for="status-filter" class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Status:</label>
                <select id="status-filter" class="rounded-lg border border-outline-variant bg-surface text-on-surface font-label text-label-sm px-sm py-xs focus:border-primary focus:ring-2 focus:ring-primary/20">
                  <option value="all">Todos os status</option>
                  <option value="conforme">Conforme</option>
                  <option value="pendente">Validação CRP</option>
                  <option value="suspenso">Pagamento Pendente</option>
                </select>
              </div>
            </div>

            <!-- Chips de Plano -->
            <div class="flex flex-wrap items-center gap-xs" role="group" aria-label="Filtrar por plano">
              <button type="button" data-plan-filter="all" class="plan-filter-btn px-sm py-xs rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
                Todos (142)
              </button>
              <button type="button" data-plan-filter="semente" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm transition-colors duration-state-change ease-state-change">
                Semente (98)
              </button>
              <button type="button" data-plan-filter="profissional" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm transition-colors duration-state-change ease-state-change">
                Profissional (34)
              </button>
              <button type="button" data-plan-filter="clinica" class="plan-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label text-label-sm transition-colors duration-state-change ease-state-change">
                Clínica (10)
              </button>
            </div>
          </div>

          <!-- Tabela Desktop -->
          <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant/60 bg-surface-container-low/50">
                  <th scope="col" class="px-lg py-sm font-label text-label-sm text-on-surface-variant">Clínica / Subdomínio</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">CRP / CNPJ</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Plano &amp; MRR</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Uso</th>
                  <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Status</th>
                  <th scope="col" class="px-lg py-sm font-label text-label-sm text-on-surface-variant text-right">Ações</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/40">
@forelse($tenants as $tenant)
  @php
    $firstUser = $tenant->users->first();
    $plan = $tenant->plan;
    $planBadge = match($plan) { 'profissional' => 'bg-primary-container text-on-primary-container', 'clinica' => 'bg-tertiary-container text-on-tertiary-container', default => 'bg-surface-container text-on-surface' };
    $planLabel = match($plan) { 'profissional' => 'Profissional', 'clinica' => 'Clínica', 'semente' => 'Semente', default => ucfirst($plan) };
    $mrr = match($plan) { 'profissional' => 'R$ 129,00/mês', 'clinica' => 'R$ 299,00/mês', default => 'R$ 0,00/mês' };
  @endphp
  <tr class="tenant-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-plan="{{ $plan }}" data-status="conforme" data-search="{{ strtolower($tenant->name.' '.($firstUser->crp_number ?? '').' '.\Illuminate\Support\Str::slug($tenant->name)) }}">
    <td class="px-lg py-md">
      <div class="flex flex-col">
        <span class="font-title text-title-md text-on-surface">{{ $tenant->name }}</span>
        <span class="font-mono text-mono-sm text-primary">{{ \Illuminate\Support\Str::slug($tenant->name) }}.psiflow.com.br</span>
        <span class="font-body text-body-sm text-on-surface-variant">Resp.: {{ $firstUser->name ?? '—' }}</span>
      </div>
    </td>
    <td class="px-md py-md">
      <div class="flex flex-col">
        <span class="font-mono text-mono-sm text-on-surface tabular-nums">CRP {{ $firstUser->crp_number ?? '—' }}</span>
        <span class="font-body text-body-sm text-on-surface-variant">Pessoa Física</span>
      </div>
    </td>
    <td class="px-md py-md">
      <div class="flex flex-col items-start gap-xs">
        <span class="px-sm py-xs rounded-full {{ $planBadge }} font-label text-label-sm">{{ $planLabel }}</span>
        <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $mrr }}</span>
      </div>
    </td>
    <td class="px-md py-md">
      <div class="flex flex-col">
        <span class="font-body text-body-md text-on-surface tabular-nums">{{ $tenant->users_count }} usuários</span>
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">1 profissional</span>
      </div>
    </td>
    <td class="px-md py-md">
      <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
        <span class="material-symbols-outlined text-label-sm">check_circle</span>
        Conforme
      </span>
    </td>
    <td class="px-lg py-md text-right">
      <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg border border-outline-variant text-primary hover:bg-surface-container-low font-label text-label-sm transition-colors duration-state-change ease-state-change">
        <span class="material-symbols-outlined text-label-lg">edit</span>
        Editar
      </a>
    </td>
  </tr>
@empty
  <tr><td colspan="6" class="px-lg py-md text-center text-on-surface-variant">Nenhum tenant cadastrado.</td></tr>
@endforelse
</tbody>

            </table>
          </div>

          <!-- Lista Mobile (Cards) -->
          <div class="md:hidden divide-y divide-outline-variant/40">
@forelse($tenants as $tenant)
  @php
    $firstUser = $tenant->users->first();
    $plan = $tenant->plan;
    $planLabel = match($plan) { 'profissional' => 'Profissional', 'clinica' => 'Clínica', 'semente' => 'Semente', default => ucfirst($plan) };
    $mrr = match($plan) { 'profissional' => 'R$ 129,00/mês', 'clinica' => 'R$ 299,00/mês', default => 'R$ 0,00/mês' };
  @endphp
  <article class="tenant-card p-md flex flex-col gap-sm" data-plan="{{ $plan }}" data-status="conforme" data-search="{{ strtolower($tenant->name.' '.($firstUser->crp_number ?? '')) }}">
    <div class="flex items-start justify-between gap-sm">
      <div>
        <h3 class="font-title text-title-md text-on-surface">{{ $tenant->name }}</h3>
        <p class="font-mono text-mono-sm text-primary">{{ \Illuminate\Support\Str::slug($tenant->name) }}.psiflow.com.br</p>
        <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">CRP {{ $firstUser->crp_number ?? '—' }} · {{ $tenant->users_count }} usuários</p>
      </div>
      <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm shrink-0">Conforme</span>
    </div>
    <div class="flex items-center justify-between gap-sm">
      <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $planLabel }} · {{ $mrr }}</span>
      <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="font-label text-label-sm text-primary hover:underline">Editar</a>
    </div>
  </article>
@empty
  <div class="p-md text-center text-on-surface-variant">Nenhum tenant cadastrado.</div>
@endforelse
            </div>
          <!-- Rodapé / Paginação -->
          <footer class="px-md sm:px-lg py-md border-t border-outline-variant/40 flex flex-col sm:flex-row sm:items-center justify-between gap-sm bg-surface-container-low/30">
            <span id="tenant-count-label" class="font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm">
              Exibindo {{ $tenants->count() }} de {{ $tenants->count() }} tenants ativos
            </span>
            <div class="flex items-center gap-xs">
              <button type="button" disabled class="px-sm py-xs rounded-lg border border-outline-variant/60 bg-surface-container-low text-on-surface-variant font-label text-label-sm cursor-not-allowed">Anterior</button>
              <button type="button" class="px-sm py-xs rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums">1</button>
              <button type="button" class="px-sm py-xs rounded-lg border border-outline-variant/60 text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm tabular-nums">2</button>
              <button type="button" class="px-sm py-xs rounded-lg border border-outline-variant/60 text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm tabular-nums">3</button>
              <button type="button" class="px-sm py-xs rounded-lg border border-outline-variant/60 text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm">Próxima</button>
            </div>
          </footer>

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
      var statusFilter = document.getElementById('status-filter');
      var filterBtns = document.querySelectorAll('.plan-filter-btn');
      var rows = document.querySelectorAll('.tenant-row');
      var cards = document.querySelectorAll('.tenant-card');
      var countLabel = document.getElementById('tenant-count-label');
      var activePlan = 'all';

      function applyFilters() {
        var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        var statusVal = statusFilter ? statusFilter.value : 'all';
        var visibleCount = 0;

        function matches(el) {
          var plan = el.getAttribute('data-plan') || '';
          var status = el.getAttribute('data-status') || '';
          var hay = (el.getAttribute('data-search') || '').toLowerCase();
          var planOk = activePlan === 'all' || plan === activePlan;
          var statusOk = statusVal === 'all' || status === statusVal;
          var queryOk = !query || hay.indexOf(query) !== -1;
          return planOk && statusOk && queryOk;
        }

        rows.forEach(function (r) {
          var ok = matches(r);
          r.classList.toggle('hidden', !ok);
          if (ok) visibleCount++;
        });
        cards.forEach(function (c) {
          c.classList.toggle('hidden', !matches(c));
        });

        if (countLabel) {
          countLabel.textContent = 'Exibindo ' + visibleCount + ' de 142 tenants ativos';
        }
      }

      if (searchInput) searchInput.addEventListener('input', applyFilters);
      if (statusFilter) statusFilter.addEventListener('change', applyFilters);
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