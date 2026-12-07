<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Principal — PsiFlow</title>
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
      <!-- Topo da Sidebar: Marca + Toggle -->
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

      <!-- Navegação Principal -->
      <nav aria-label="Navegação principal" class="flex-1 px-sm py-md flex flex-col gap-xs">
        <a href="{{ route('dashboard') }}" aria-current="page" title="Início" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
        </a>        <a href="{{ route('finance.index') }}" title="Financeiro" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
        <a href="{{ route('profile.index') }}" title="Perfil" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Perfil</span>
        </a>
      </nav>
    </aside>

    <!-- Coluna Principal -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Header Superior: Toggle + Informações da Psicóloga -->
      <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant/60">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-sm sm:py-md flex items-center justify-between gap-sm">

          <!-- Toggle da Sidebar + Identificação da Psicóloga -->
          <div class="flex items-center gap-sm min-w-0">
            <button id="sidebar-toggle-btn" type="button" aria-label="Alternar menu lateral" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change shrink-0">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>

            <div class="flex items-center gap-sm min-w-0">
              @if(auth()->user()?->photo_path)
                <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" alt="Foto de perfil" class="w-9 h-9 rounded-full object-cover border border-outline-variant shrink-0">
              @else
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAYZpxYy980oojC0hhvj_t-2_ziVYHa71gtxZzJ4xyEPlzq4csQSCwPaA7N8bay3oSTqlab7HmoLYn7f96xAvvkiV5dtZ1XRmAjo1DcKwO5PBlnKQpBl69oNMaZThcdIYqIG4u-ofEOZ_j9sZ8_rQi_wr6boQ7jponDNdqvA9HmRE6S-slUvj1ALDYiSzbqSKNnbiGGadV0u7NyQiIGdKiHJ7sxevGUJ6_ZBnrvo2GI5-UHrKgQP0mt" alt="Foto de perfil da Dra. Camila Mendes" class="w-9 h-9 rounded-full object-cover border border-outline-variant shrink-0">
              @endif
              <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">{{ auth()->user()?->name ?? 'Usuário' }}</span>
                <span class="font-body text-body-sm text-on-surface-variant truncate hidden sm:inline" data-design-text-token="body-sm">{{ ($t = \App\Models\Tenant::find(session('tenant_id') ?? auth()->user()?->tenant_id))?->name ?? 'Tenant' }}@if(!empty($t?->profile_type)) · {{ $t->profile_type }}@endif @if(!empty($t?->plan)) · {{ $t->plan }}@endif @if(auth()->user()?->crp_number) · CRP {{ auth()->user()->crp_number }}@endif</span>
              </div>
            </div>
          </div>

          <!-- Status do Plano & Registro Profissional -->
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

      <!-- Greeting & Context -->
      <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-sm">
        <div class="flex flex-col gap-xs">
          <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
            Bom dia, Camila
          </h1>
          <p id="tenant-subtitle" class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
            Quinta-feira, 03 de dezembro · Ambiente clínico sob sigilo (CRP 06/184290)
          </p>
        </div>
        <div class="inline-flex items-center gap-xs text-secondary shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
          <span class="font-label text-label-sm" data-design-text-token="label-sm">Dados criptografados (AES-256)</span>
        </div>
      </section>

      <!-- 2. Seção de Alertas Regulatórios (Destaque Superior) -->
      <section aria-label="Alertas regulatórios">
        <!-- COMPONENT: banner-with-action -->
        <div role="region" aria-label="Alerta regulatório CFP" data-component-id="banner-with-action" data-component-type="banner" data-component-variant="warning" class="rounded-xl bg-warning-container text-on-warning-container border border-warning/25 shadow-sm p-md sm:p-lg flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div class="flex items-start gap-md">
            <span class="w-10 h-10 rounded-lg bg-warning text-on-warning inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">warning</span>
            </span>
            <div class="flex flex-col gap-xs">
              <h2 class="font-title text-title-md text-on-warning-container" data-design-text-token="title-md">
                Atenção ao Prontuário (Resolução CFP 01/2009)
              </h2>
              <p class="font-body text-body-md text-on-warning-container text-pretty" data-design-text-token="body-md">
                Você tem 2 sessões realizadas nesta semana sem evolução registrada no prontuário (Resolução CFP 01/2009).
              </p>
            </div>
          </div>
          <!-- COMPONENT: button-warning -->
          <button data-component-id="button-warning" data-component-type="button" data-component-variant="warning" type="button" class="shrink-0 inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-warning text-on-warning shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warning transition-opacity duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_note</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Registrar Agora</span>
          </button>
        </div>
      </section>

      <!-- 3. Cards de Métricas Principais (4 colunas) -->
      <section aria-label="Métricas principais" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-md items-stretch">

        <!-- Card 1: Atendimentos da Semana -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-xs">
            <h3 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Atendimentos da Semana</h3>
            <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">event_available</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">8 realizados</p>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">2 sessões agendadas até sexta</p>
          </div>
        </article>

        <!-- Card 2: Pacientes Ativos -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-xs">
            <h3 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pacientes Ativos</h3>
            <span class="w-9 h-9 rounded-lg bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">group</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">5</p>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Todos com termo LGPD ativo</p>
          </div>
        </article>

        <!-- Card 3: Pendências Financeiras / Recibos a Emitir -->
        <!-- COMPONENT: card-elevated -->
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-xs">
            <h3 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pendências Financeiras</h3>
            <span class="w-9 h-9 rounded-lg bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">receipt_long</span>
            </span>
          </header>
          <div class="flex flex-col gap-xs">
            <p class="font-display text-display-md-mobile text-on-surface tabular-nums" data-design-text-token="display-md-mobile">3 recibos</p>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Pendentes para Receita Saúde</p>
          </div>
        </article>

        <!-- Card 4: Próxima Sessão -->
        <!-- COMPONENT: card-action -->
        <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full bg-surface-container-lowest rounded-xl border border-primary/30 shadow-sm p-md flex flex-col justify-between gap-sm">
          <header class="flex items-center justify-between gap-sm">
            <div class="flex flex-col">
              <h3 class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Próxima Sessão</h3>
              <p class="font-body text-body-sm text-secondary" data-design-text-token="body-sm">Em 25 min · Sala Online</p>
            </div>
            <span class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-sm py-xs rounded-full tabular-nums shrink-0" data-design-text-token="mono-sm">14:00</span>
          </header>
          <div>
            <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">M. S. · P-0018</p>
          </div>
          <footer>
            <button type="button" class="w-full inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-primary text-on-primary hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">videocam</span>
              <span class="font-label text-label-sm" data-design-text-token="label-sm">Iniciar Atendimento</span>
            </button>
          </footer>
        </article>

      </section>

      <!-- 4. Grid Central (2 Colunas) -->
      <section aria-label="Agenda do dia e conformidade" class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

        <!-- Coluna Esquerda: Agenda do Dia (7 colunas) -->
        <article class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
          <header class="flex items-center justify-between gap-md pb-sm border-b border-outline-variant/40">
            <div class="flex flex-col gap-xs">
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Agenda do Dia</h2>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Nomes codificados para proteção de sigilo em tela</p>
            </div>
            <a href="#" class="font-label text-label-lg text-primary hover:underline shrink-0" data-design-text-token="label-lg">Ver semana</a>
          </header>

          <ul class="flex flex-col gap-sm" role="list">
            <!-- Sessão 1 -->
            <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
              <div class="flex items-center gap-md">
                <span class="font-mono text-mono-sm text-on-surface bg-surface-container-lowest px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">09:00</span>
                <div class="flex flex-col">
                  <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">L. R. · <span class="font-mono text-mono-sm text-on-surface-variant">P-0008</span></span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Psicoterapia Individual · Presencial</span>
                </div>
              </div>
              <div class="flex items-center justify-between sm:justify-end gap-sm shrink-0">
                <!-- COMPONENT: badge-success -->
                <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Confirmado</span>
                </span>
                <!-- COMPONENT: button-secondary -->
                <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Abrir Prontuário</span>
                </button>
              </div>
            </li>

            <!-- Sessão 2 -->
            <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
              <div class="flex items-center gap-md">
                <span class="font-mono text-mono-sm text-on-surface bg-surface-container-lowest px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">11:00</span>
                <div class="flex flex-col">
                  <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">C. A. · <span class="font-mono text-mono-sm text-on-surface-variant">P-0012</span></span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Sessão de Acompanhamento · Online</span>
                </div>
              </div>
              <div class="flex items-center justify-between sm:justify-end gap-sm shrink-0">
                <!-- COMPONENT: badge-error -->
                <span data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-error-container text-on-error-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">cancel</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Falta</span>
                </span>
                <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Abrir Prontuário</span>
                </button>
              </div>
            </li>

            <!-- Sessão 3 (Próxima) -->
            <li class="rounded-lg bg-primary-container/35 border border-primary/30 p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
              <div class="flex items-center gap-md">
                <span class="font-mono text-mono-sm text-on-primary-container bg-primary-container px-sm py-xs rounded-lg tabular-nums shrink-0" data-design-text-token="mono-sm">14:00</span>
                <div class="flex flex-col">
                  <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">M. S. · <span class="font-mono text-mono-sm text-on-surface-variant">P-0018</span></span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Psicoterapia Individual · Online</span>
                </div>
              </div>
              <div class="flex items-center justify-between sm:justify-end gap-sm shrink-0">
                <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Confirmado</span>
                </span>
                <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Abrir Prontuário</span>
                </button>
              </div>
            </li>

            <!-- Sessão 4 -->
            <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
              <div class="flex items-center gap-md">
                <span class="font-mono text-mono-sm text-on-surface bg-surface-container-lowest px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">16:30</span>
                <div class="flex flex-col">
                  <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">R. F. · <span class="font-mono text-mono-sm text-on-surface-variant">P-0021</span></span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Primeira Entrevista · Online</span>
                </div>
              </div>
              <div class="flex items-center justify-between sm:justify-end gap-sm shrink-0">
                <!-- COMPONENT: badge-warning -->
                <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">schedule</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Pendente</span>
                </span>
                <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Abrir Prontuário</span>
                </button>
              </div>
            </li>

            <!-- Sessão 5 -->
            <li class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
              <div class="flex items-center gap-md">
                <span class="font-mono text-mono-sm text-on-surface bg-surface-container-lowest px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">18:00</span>
                <div class="flex flex-col">
                  <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">J. P. · <span class="font-mono text-mono-sm text-on-surface-variant">P-0015</span></span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Psicoterapia Individual · Presencial</span>
                </div>
              </div>
              <div class="flex items-center justify-between sm:justify-end gap-sm shrink-0">
                <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Confirmado</span>
                </span>
                <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Abrir Prontuário</span>
                </button>
              </div>
            </li>
          </ul>
        </article>

        <!-- Coluna Direita: Atalhos Rápidos e Checklist de Conformidade (5 colunas) -->
        <div class="lg:col-span-5 flex flex-col gap-lg">

          <!-- Atalhos Rápidos -->
          <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Atalhos Rápidos</h2>
            <div class="grid grid-cols-1 gap-sm">
              <!-- COMPONENT: button-with-icon -->
              <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="w-full inline-flex items-center justify-start gap-sm px-md py-sm rounded-lg bg-primary-container text-on-primary-container hover:bg-surface-container-high transition-colors duration-state-change ease-state-change text-left">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person_add</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Cadastrar Paciente</span>
              </button>

              <!-- COMPONENT: button-quick-action -->
              <button data-component-id="button-quick-action" data-component-type="button" data-component-variant="quick-action" type="button" class="w-full inline-flex items-center justify-start gap-sm px-md py-sm rounded-lg bg-surface-container-low text-on-surface border border-outline-variant/60 hover:bg-surface-container transition-colors duration-state-change ease-state-change text-left">
                <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">note_add</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Nova Evolução</span>
              </button>

              <button data-component-id="button-quick-action" data-component-type="button" data-component-variant="quick-action" type="button" class="w-full inline-flex items-center justify-start gap-sm px-md py-sm rounded-lg bg-surface-container-low text-on-surface border border-outline-variant/60 hover:bg-surface-container transition-colors duration-state-change ease-state-change text-left">
                <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">receipt_long</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Gerar Recibo Receita Saúde</span>
              </button>

              <button data-component-id="button-quick-action" data-component-type="button" data-component-variant="quick-action" type="button" class="w-full inline-flex items-center justify-start gap-sm px-md py-sm rounded-lg bg-surface-container-low text-on-surface border border-outline-variant/60 hover:bg-surface-container transition-colors duration-state-change ease-state-change text-left">
                <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">description</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Gerar Contrato Terapêutico</span>
              </button>
            </div>
          </section>

          <!-- Widget Checklist do Primeiro Paciente -->
          <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <header class="flex items-start justify-between gap-sm">
              <div class="flex flex-col gap-xs">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Checklist do Primeiro Paciente</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Boas práticas para iniciar atendimentos com segurança jurídica</p>
              </div>
              <span id="checklist-counter" class="font-mono text-mono-sm bg-secondary-container text-on-secondary-container px-sm py-xs rounded-full tabular-nums shrink-0" data-design-text-token="mono-sm">2/3</span>
            </header>

            <!-- Barra de Progresso -->
            <div class="w-full h-2.5 rounded-full bg-surface-variant overflow-hidden" role="progressbar" aria-valuenow="67" aria-valuemin="0" aria-valuemax="100" id="checklist-progress-bar-wrap">
              <div id="checklist-progress-bar" class="h-full bg-secondary rounded-full transition-all duration-surface-enter ease-surface-enter" style="width: 66.6%;"></div>
            </div>

            <!-- Tarefas -->
            <ul class="flex flex-col gap-sm" id="checklist-items">
              <li>
                <label class="flex items-center gap-sm p-sm rounded-lg bg-surface-container-low/60 cursor-pointer hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <input type="checkbox" checked class="checklist-checkbox w-4 h-4 rounded text-secondary border-outline focus:ring-secondary">
                  <span class="font-body text-body-md text-on-surface line-through opacity-75" data-design-text-token="body-md">Termo LGPD (Consentimento e Sigilo)</span>
                </label>
              </li>
              <li>
                <label class="flex items-center gap-sm p-sm rounded-lg bg-surface-container-low/60 cursor-pointer hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <input type="checkbox" checked class="checklist-checkbox w-4 h-4 rounded text-secondary border-outline focus:ring-secondary">
                  <span class="font-body text-body-md text-on-surface line-through opacity-75" data-design-text-token="body-md">Contrato Terapêutico Assinado</span>
                </label>
              </li>
              <li>
                <label class="flex items-center gap-sm p-sm rounded-lg bg-surface-container-low/60 cursor-pointer hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                  <input type="checkbox" class="checklist-checkbox w-4 h-4 rounded text-secondary border-outline focus:ring-secondary">
                  <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Anamnese Inicial Registrada</span>
                </label>
              </li>
            </ul>
          </section>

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

      var tenantSelector = document.getElementById('tenant-selector');
      var tenantSubtitle = document.getElementById('tenant-subtitle');
      if (tenantSelector && tenantSubtitle) {
        tenantSelector.addEventListener('change', function (e) {
          if (e.target.value === 'psicanalista') {
            tenantSubtitle.textContent = 'Quinta-feira, 03 de dezembro · Ambiente clínico sob sigilo (Psicanálise)';
          } else {
            tenantSubtitle.textContent = 'Quinta-feira, 03 de dezembro · Ambiente clínico sob sigilo (CRP 06/184290)';
          }
        });
      }

      var checkboxes = document.querySelectorAll('.checklist-checkbox');
      var counter = document.getElementById('checklist-counter');
      var progressBar = document.getElementById('checklist-progress-bar');
      var progressWrap = document.getElementById('checklist-progress-bar-wrap');

      function updateChecklist() {
        var total = checkboxes.length;
        var checked = 0;
        checkboxes.forEach(function (cb) {
          var labelSpan = cb.parentElement ? cb.parentElement.querySelector('span') : null;
          if (cb.checked) {
            checked += 1;
            if (labelSpan) {
              labelSpan.classList.add('line-through', 'opacity-75');
            }
          } else if (labelSpan) {
            labelSpan.classList.remove('line-through', 'opacity-75');
          }
        });
        var pct = total > 0 ? Math.round((checked / total) * 100) : 0;
        if (counter) counter.textContent = checked + '/' + total;
        if (progressBar) progressBar.style.width = pct + '%';
        if (progressWrap) progressWrap.setAttribute('aria-valuenow', String(pct));
      }

      checkboxes.forEach(function (cb) {
        cb.addEventListener('change', updateChecklist);
      });
    })();
  </script>



</body></html>