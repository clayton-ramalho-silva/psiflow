<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de Pacientes — PsiFlow</title>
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
          <span class="sidebar-label font-headline text-title-md text-on-surface truncate" data-design-text-token="title-md">PsiFlow</span>
        </a>

        <button id="sidebar-collapse-btn" type="button" aria-label="Recolher menu lateral" aria-expanded="true" class="hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span id="sidebar-collapse-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
        </button>

        <button id="sidebar-close-btn" type="button" aria-label="Fechar menu lateral" class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <nav aria-label="Navegação principal" class="flex-1 px-sm py-md flex flex-col gap-xs">
        <a href="#" title="Início" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">home</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Início</span>
        </a>
        <a href="#" aria-current="page" title="Pacientes" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">group</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Pacientes</span>
        </a>
        <a href="#" title="Agenda" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Agenda</span>
        </a>
        <a href="#" title="Prontuário" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">clinical_notes</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Prontuário</span>
        </a>
        <a href="#" title="Financeiro" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">payments</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Financeiro</span>
        </a>
        <a href="#" title="Documentos" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">description</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Documentos</span>
        </a>
        <a href="#" title="Carreira" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
                <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">Dra. Camila Mendes</span>
                <span class="font-body text-body-sm text-on-surface-variant truncate hidden sm:inline" data-design-text-token="body-sm">Consultório de Psicologia · Atendimento Clínico</span>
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

      <!-- 1. Cabeçalho da Página -->
      <section class="flex flex-col md:flex-row md:items-center justify-between gap-md">
        <div class="flex flex-col gap-xs">
          <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
            Gestão de Pacientes
          </h1>
          <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
            Cadastro com minimização de dados sensíveis e controle de base legal (LGPD).
          </p>
        </div>

        <!-- COMPONENT: button-primary -->
        <button id="open-modal-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="shrink-0 inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change self-start md:self-auto">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span class="font-label text-label-lg" data-design-text-token="label-lg">Novo Paciente</span>
        </button>
      </section>

      <!-- Barra de Busca e Filtros -->
      <section aria-label="Busca e filtros de pacientes" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div class="relative flex-1 max-w-md">
          <label for="patient-search" class="sr-only">Buscar por nome ou código de exibição</label>
          <span class="material-symbols-outlined text-title-md text-outline absolute left-sm top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
          <input id="patient-search" type="search" placeholder="Buscar por nome ou código (ex.: P-0042)..." class="w-full pl-xl pr-md py-xs rounded-lg bg-surface-container-low/70 border border-outline-variant/80 font-body text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div class="flex flex-wrap items-center gap-xs" role="group" aria-label="Filtrar por status">
          <button type="button" data-status-filter="all" class="status-filter-btn px-sm py-xs rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span data-design-text-token="label-sm">Todos (5)</span>
          </button>
          <button type="button" data-status-filter="Ativo" class="status-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span data-design-text-token="label-sm">Ativo</span>
          </button>
          <button type="button" data-status-filter="Pausado" class="status-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span data-design-text-token="label-sm">Pausado</span>
          </button>
          <button type="button" data-status-filter="Arquivado" class="status-filter-btn px-sm py-xs rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span data-design-text-token="label-sm">Arquivado</span>
          </button>
        </div>
      </section>

      <!-- 2. Tabela (Desktop) & Cards (Mobile) de Pacientes -->
      <section aria-label="Lista de pacientes" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-hidden">

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-outline-variant/60 bg-surface-container-low/60">
                <th scope="col" class="px-lg py-sm font-label text-label-sm text-on-surface-variant">Código</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Nome Completo / Social</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Contato</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Início</th>
                <th scope="col" class="px-md py-sm font-label text-label-sm text-on-surface-variant">Documentação</th>
                <th scope="col" class="px-lg py-sm font-label text-label-sm text-on-surface-variant text-right">Ações</th>
              </tr>
            </thead>
            <tbody id="patients-table-body" class="divide-y divide-outline-variant/40">

              <!-- Row 1 -->
              <tr class="patient-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-status="Ativo" data-search="p-0042 ana clara silva ana.clara@email.com">
                <td class="px-lg py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums" data-design-text-token="mono-sm">P-0042</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Ana Clara Silva</span>
                    <span class="font-body text-body-sm text-secondary" data-design-text-token="body-sm">Ativo · Tutela da Saúde</span>
                  </div>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">ana.clara@email.com</span>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">(11) 98412-3301</span>
                  </div>
                </td>
                <td class="px-md py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">14/10/2026</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-wrap items-center gap-xs">
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Contrato: OK</span>
                    </span>
                    <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">schedule</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">LGPD: Pendente</span>
                    </span>
                  </div>
                </td>
                <td class="px-lg py-md whitespace-nowrap text-right">
                  <div class="inline-flex items-center gap-xs">
                    <button type="button" aria-label="Visualizar cadastro de Ana Clara Silva" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Prontuário</span>
                    </button>
                    <button type="button" aria-label="Arquivar paciente Ana Clara Silva" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">archive</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr class="patient-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-status="Ativo" data-search="p-0018 mariana souza mariana.s@email.com">
                <td class="px-lg py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums" data-design-text-token="mono-sm">P-0018</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Mariana Souza</span>
                    <span class="font-body text-body-sm text-secondary" data-design-text-token="body-sm">Ativo · Consentimento Destacado</span>
                  </div>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">mariana.s@email.com</span>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">(11) 97201-4490</span>
                  </div>
                </td>
                <td class="px-md py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">02/09/2026</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-wrap items-center gap-xs">
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Contrato: OK</span>
                    </span>
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified_user</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">LGPD: OK</span>
                    </span>
                  </div>
                </td>
                <td class="px-lg py-md whitespace-nowrap text-right">
                  <div class="inline-flex items-center gap-xs">
                    <button type="button" aria-label="Visualizar cadastro de Mariana Souza" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Prontuário</span>
                    </button>
                    <button type="button" aria-label="Arquivar paciente Mariana Souza" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">archive</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 3 -->
              <tr class="patient-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-status="Ativo" data-search="p-0021 rafael ferreira rafael.f@email.com">
                <td class="px-lg py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums" data-design-text-token="mono-sm">P-0021</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Rafael Ferreira</span>
                    <span class="font-body text-body-sm text-secondary" data-design-text-token="body-sm">Ativo · Tutela da Saúde</span>
                  </div>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">rafael.f@email.com</span>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">(21) 99145-7720</span>
                  </div>
                </td>
                <td class="px-md py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">28/11/2026</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-wrap items-center gap-xs">
                    <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">schedule</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Contrato: Pendente</span>
                    </span>
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified_user</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">LGPD: OK</span>
                    </span>
                  </div>
                </td>
                <td class="px-lg py-md whitespace-nowrap text-right">
                  <div class="inline-flex items-center gap-xs">
                    <button type="button" aria-label="Visualizar cadastro de Rafael Ferreira" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Prontuário</span>
                    </button>
                    <button type="button" aria-label="Arquivar paciente Rafael Ferreira" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">archive</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 4 -->
              <tr class="patient-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-status="Pausado" data-search="p-0012 caio almeida caio.a@email.com">
                <td class="px-lg py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums" data-design-text-token="mono-sm">P-0012</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Caio Almeida</span>
                    <span class="font-body text-body-sm text-warning" data-design-text-token="body-sm">Pausado · Tutela da Saúde</span>
                  </div>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">caio.a@email.com</span>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">(11) 96310-8812</span>
                  </div>
                </td>
                <td class="px-md py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">10/06/2026</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-wrap items-center gap-xs">
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Contrato: OK</span>
                    </span>
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified_user</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">LGPD: OK</span>
                    </span>
                  </div>
                </td>
                <td class="px-lg py-md whitespace-nowrap text-right">
                  <div class="inline-flex items-center gap-xs">
                    <button type="button" aria-label="Visualizar cadastro de Caio Almeida" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Prontuário</span>
                    </button>
                    <button type="button" aria-label="Arquivar paciente Caio Almeida" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">archive</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 5 -->
              <tr class="patient-row hover:bg-surface-container-low/40 transition-colors duration-state-change ease-state-change" data-status="Arquivado" data-search="p-0005 beatriz lima beatriz.l@email.com">
                <td class="px-lg py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums" data-design-text-token="mono-sm">P-0005</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Beatriz Lima</span>
                    <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Arquivado · Alta clínica</span>
                  </div>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-col">
                    <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">beatriz.l@email.com</span>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">(11) 95580-1194</span>
                  </div>
                </td>
                <td class="px-md py-md whitespace-nowrap">
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">18/02/2026</span>
                </td>
                <td class="px-md py-md">
                  <div class="flex flex-wrap items-center gap-xs">
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check_circle</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Contrato: OK</span>
                    </span>
                    <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                      <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified_user</span>
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">LGPD: OK</span>
                    </span>
                  </div>
                </td>
                <td class="px-lg py-md whitespace-nowrap text-right">
                  <div class="inline-flex items-center gap-xs">
                    <button type="button" aria-label="Visualizar cadastro de Beatriz Lima" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                      <span class="font-label text-label-sm" data-design-text-token="label-sm">Prontuário</span>
                    </button>
                  </div>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Mobile Cards List -->
        <div class="md:hidden divide-y divide-outline-variant/40" id="patients-mobile-list">
          <article class="patient-card p-md flex flex-col gap-sm" data-status="Ativo" data-search="p-0042 ana clara silva ana.clara@email.com">
            <div class="flex items-start justify-between gap-sm">
              <div class="flex flex-col">
                <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Ana Clara Silva</span>
                <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">ana.clara@email.com · (11) 98412-3301</span>
              </div>
              <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">P-0042</span>
            </div>
            <div class="flex flex-wrap items-center gap-xs">
              <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Contrato: OK</span>
              <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">LGPD: Pendente</span>
            </div>
            <div class="flex items-center justify-between pt-xs">
              <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Início: 14/10/2026</span>
              <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant font-label text-label-sm">Abrir Prontuário</button>
            </div>
          </article>

          <article class="patient-card p-md flex flex-col gap-sm" data-status="Ativo" data-search="p-0018 mariana souza mariana.s@email.com">
            <div class="flex items-start justify-between gap-sm">
              <div class="flex flex-col">
                <span class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Mariana Souza</span>
                <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">mariana.s@email.com · (11) 97201-4490</span>
              </div>
              <span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-sm py-xs rounded-lg border border-outline-variant/50 tabular-nums shrink-0" data-design-text-token="mono-sm">P-0018</span>
            </div>
            <div class="flex flex-wrap items-center gap-xs">
              <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Contrato: OK</span>
              <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">LGPD: OK</span>
            </div>
            <div class="flex items-center justify-between pt-xs">
              <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Início: 02/09/2026</span>
              <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-lowest text-primary border border-outline-variant font-label text-label-sm">Abrir Prontuário</button>
            </div>
          </article>
        </div>

      </section>

    </main>

    </div>

  </div>

  <!-- 3. Modal de Cadastro de Paciente (Formulário Responsivo) -->
  <div id="patient-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" class="hidden fixed inset-0 z-50 bg-on-surface/50 flex items-center justify-center p-md overflow-y-auto">
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/60 shadow-lg w-full max-w-2xl overflow-hidden my-auto">

      <!-- Modal Header -->
      <header class="px-lg py-md border-b border-outline-variant/50 flex items-center justify-between gap-md">
        <div class="flex flex-col gap-xs">
          <h2 id="modal-title" class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Cadastrar Novo Paciente</h2>
          <p class="font-body text-body-sm text-secondary flex items-center gap-xs" data-design-text-token="body-sm">
            <span class="material-symbols-outlined text-label-sm" aria-hidden="true">shield_lock</span>
            <span>Colete apenas o necessário para o atendimento clínico.</span>
          </p>
        </div>
        <button id="close-modal-btn" type="button" aria-label="Fechar modal" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </header>

      <!-- Modal Form -->
      <form id="patient-form" class="p-lg flex flex-col gap-lg max-h-[768px] overflow-y-auto" data-stitch-vh="max-h-[768px]===max-h-[75vh]">

        <!-- Seção 1: Dados Essenciais -->
        <fieldset class="flex flex-col gap-md">
          <legend class="font-label text-label-lg text-on-surface mb-xs">1. Dados Essenciais</legend>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
            <div class="sm:col-span-2 flex flex-col gap-xs">
              <label for="patient-name" class="font-label text-label-sm text-on-surface">Nome Completo (ou Nome Social) *</label>
              <input id="patient-name" type="text" required placeholder="Ex.: Ana Clara Silva" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-xs">
              <label for="birth-year" class="font-label text-label-sm text-on-surface">Ano de Nascimento *</label>
              <input id="birth-year" type="number" min="1920" max="2026" required placeholder="Ex.: 1996" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
            <div class="flex flex-col gap-xs">
              <label for="patient-email" class="font-label text-label-sm text-on-surface">E-mail *</label>
              <input id="patient-email" type="email" required placeholder="paciente@email.com" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-xs">
              <label for="patient-phone" class="font-label text-label-sm text-on-surface">Telefone / WhatsApp *</label>
              <input id="patient-phone" type="tel" required placeholder="(11) 99999-9999" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
          </div>
        </fieldset>

        <!-- Seção 2: Campos Opcionais / Condicionais -->
        <fieldset class="flex flex-col gap-md pt-md border-t border-outline-variant/40">
          <legend class="font-label text-label-lg text-on-surface mb-xs">2. Dados Fiscais e Endereço (Opcionais)</legend>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
            <div class="flex flex-col gap-xs">
              <label for="patient-cpf" class="font-label text-label-sm text-on-surface">CPF</label>
              <input id="patient-cpf" type="text" placeholder="000.000.000-00" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
              <span class="font-body text-body-sm text-on-surface-variant">Obrigatório apenas para emissão de recibo Receita Saúde</span>
            </div>

            <div class="flex flex-col gap-xs">
              <label for="patient-address" class="font-label text-label-sm text-on-surface">Endereço</label>
              <input id="patient-address" type="text" placeholder="Rua, número, cidade/UF (opcional)" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
          </div>
        </fieldset>

        <!-- Toggle Switch: Menor de Idade -->
        <section class="rounded-xl bg-surface-container-low/70 border border-outline-variant/60 p-md flex flex-col gap-md">
          <div class="flex items-center justify-between gap-md">
            <div class="flex flex-col">
              <span class="font-label text-label-lg text-on-surface">O paciente é menor de idade?</span>
              <span class="font-body text-body-sm text-on-surface-variant">Exibe campos obrigatórios do responsável legal</span>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" id="minor-toggle" class="sr-only peer">
              <span class="w-11 h-6 bg-outline-variant rounded-full peer peer-checked:bg-primary transition-colors duration-state-change ease-state-change after:content-[&#39;&#39;] after:absolute after:top-0.5 after:left-0.5 after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-transform peer-checked:after:translate-x-5"></span>
            </label>
          </div>

          <!-- Campos do Responsável Legal -->
          <div id="guardian-fields" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-md pt-sm border-t border-outline-variant/40">
            <div class="flex flex-col gap-xs">
              <label for="guardian-name" class="font-label text-label-sm text-on-surface">Nome do Responsável Legal *</label>
              <input id="guardian-name" type="text" placeholder="Nome completo" class="rounded-lg bg-surface-container-lowest border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-xs">
              <label for="guardian-cpf" class="font-label text-label-sm text-on-surface">CPF do Responsável *</label>
              <input id="guardian-cpf" type="text" placeholder="000.000.000-00" class="rounded-lg bg-surface-container-lowest border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-xs">
              <label for="guardian-relation" class="font-label text-label-sm text-on-surface">Vínculo *</label>
              <input id="guardian-relation" type="text" placeholder="Ex.: Mãe, Pai, Tutor" class="rounded-lg bg-surface-container-lowest border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
          </div>
        </section>

        <!-- Seção 3: Base Legal LGPD -->
        <fieldset class="flex flex-col gap-sm">
          <legend class="font-label text-label-lg text-on-surface mb-xs">3. Seleção de Base Legal (LGPD)</legend>

          <label class="flex items-start gap-sm p-sm rounded-lg border border-outline-variant/60 bg-surface-container-low/40 cursor-pointer hover:bg-surface-container-low">
            <input type="radio" name="legal-basis" value="tutela" checked class="mt-xs text-primary focus:ring-primary">
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-on-surface">Tutela da Saúde — Art. 11, II, f da LGPD</span>
              <span class="font-body text-body-sm text-on-surface-variant">Recomendado para prestação de serviços psicológicos e manutenção do prontuário.</span>
            </div>
          </label>

          <label class="flex items-start gap-sm p-sm rounded-lg border border-outline-variant/60 bg-surface-container-low/40 cursor-pointer hover:bg-surface-container-low">
            <input type="radio" name="legal-basis" value="consentimento" class="mt-xs text-primary focus:ring-primary">
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-on-surface">Consentimento Destacado — Art. 11, I da LGPD</span>
              <span class="font-body text-body-sm text-on-surface-variant">Utilizado quando o tratamento depender de autorização específica do titular ou responsável.</span>
            </div>
          </label>
        </fieldset>

        <!-- Modal Footer -->
        <footer class="pt-md border-t border-outline-variant/50 flex items-center justify-end gap-sm">
          <button id="cancel-modal-btn" type="button" class="px-md py-sm rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
            Cancelar
          </button>
          <button type="submit" class="px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
            Salvar Paciente
          </button>
        </footer>

      </form>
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

      var modal = document.getElementById('patient-modal');
      var openBtn = document.getElementById('open-modal-btn');
      var closeBtn = document.getElementById('close-modal-btn');
      var cancelBtn = document.getElementById('cancel-modal-btn');
      var minorToggle = document.getElementById('minor-toggle');
      var guardianFields = document.getElementById('guardian-fields');
      var patientForm = document.getElementById('patient-form');

      function openModal() {
        if (modal) modal.classList.remove('hidden');
      }
      function closeModal() {
        if (modal) modal.classList.add('hidden');
      }

      if (openBtn) openBtn.addEventListener('click', openModal);
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
      if (modal) {
        modal.addEventListener('click', function (e) {
          if (e.target === modal) closeModal();
        });
      }

      if (minorToggle && guardianFields) {
        minorToggle.addEventListener('change', function () {
          if (minorToggle.checked) {
            guardianFields.classList.remove('hidden');
          } else {
            guardianFields.classList.add('hidden');
          }
        });
      }

      if (patientForm) {
        patientForm.addEventListener('submit', function (e) {
          e.preventDefault();
          closeModal();
        });
      }

      var searchInput = document.getElementById('patient-search');
      var filterBtns = document.querySelectorAll('.status-filter-btn');
      var rows = document.querySelectorAll('.patient-row');
      var cards = document.querySelectorAll('.patient-card');
      var activeStatus = 'all';

      function applyFilters() {
        var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        function matches(el) {
          var status = el.getAttribute('data-status') || '';
          var hay = (el.getAttribute('data-search') || '').toLowerCase();
          var statusOk = activeStatus === 'all' || status === activeStatus;
          var queryOk = !query || hay.indexOf(query) !== -1;
          return statusOk && queryOk;
        }
        rows.forEach(function (r) {
          r.classList.toggle('hidden', !matches(r));
        });
        cards.forEach(function (c) {
          c.classList.toggle('hidden', !matches(c));
        });
      }

      if (searchInput) searchInput.addEventListener('input', applyFilters);
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activeStatus = btn.getAttribute('data-status-filter') || 'all';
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