<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prontuário Eletrônico — PsiFlow</title>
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
        <a href="#" title="Pacientes" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">group</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Pacientes</span>
        </a>
        <a href="#" title="Agenda" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Agenda</span>
        </a>
        <a href="#" aria-current="page" title="Prontuário" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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

      <!-- 1. Header do Paciente -->
      <section aria-label="Cabeçalho do paciente" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col lg:flex-row lg:items-center justify-between gap-md">
        <div class="flex flex-col gap-xs">
          <div class="flex flex-wrap items-center gap-sm">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface" data-design-text-token="headline-lg">
              Ana Silva — <span class="font-mono text-title-md text-primary tabular-nums">P-0012</span>
            </h1>
            <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">enhanced_encryption</span>
              <span class="font-label text-label-sm" data-design-text-token="label-sm">Dados Criptografados (AES-256)</span>
            </span>
          </div>
          <div class="flex flex-wrap items-center gap-md text-on-surface-variant">
            <span class="font-body text-body-md tabular-nums" data-design-text-token="body-md">29 anos</span>
            <span aria-hidden="true">·</span>
            <span class="font-body text-body-md tabular-nums" data-design-text-token="body-md">1ª Sessão em 10/06/2026</span>
            <span aria-hidden="true">·</span>
            <span class="font-body text-body-md tabular-nums" data-design-text-token="body-md">12 sessões registradas</span>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-sm shrink-0">
          <!-- COMPONENT: button-secondary -->
          <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-surface-container-lowest text-primary border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">picture_as_pdf</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Exportar Prontuário (PDF)</span>
          </button>

          <button type="button" class="inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-error-container text-on-error-container hover:opacity-90 transition-opacity duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">folder_off</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Encerrar Caso</span>
          </button>
        </div>
      </section>

      <!-- 2. Navegação por Abas Principais (Tabs) -->
      <section aria-label="Separação técnica de prontuário e registro privativo" class="flex flex-col gap-lg">

        <div role="tablist" aria-label="Seções do prontuário" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-xs flex flex-wrap gap-xs shadow-sm">
          <button type="button" role="tab" id="tab-btn-clinico" aria-selected="true" aria-controls="panel-clinico" data-tab-target="panel-clinico" class="tab-trigger flex-1 min-w-[200px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">clinical_notes</span>
            <span data-design-text-token="label-sm">Prontuário Clínico (Oficial)</span>
          </button>

          <button type="button" role="tab" id="tab-btn-privativo" aria-selected="false" aria-controls="panel-privativo" data-tab-target="panel-privativo" class="tab-trigger flex-1 min-w-[200px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">lock</span>
            <span data-design-text-token="label-sm">Registro Documental Privativo</span>
          </button>

          <button type="button" role="tab" id="tab-btn-anamnese" aria-selected="false" aria-controls="panel-anamnese" data-tab-target="panel-anamnese" class="tab-trigger flex-1 min-w-[160px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assignment</span>
            <span data-design-text-token="label-sm">Anamnese &amp; Histórico</span>
          </button>

          <button type="button" role="tab" id="tab-btn-documentos" aria-selected="false" aria-controls="panel-documentos" data-tab-target="panel-documentos" class="tab-trigger flex-1 min-w-[160px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">description</span>
            <span data-design-text-token="label-sm">Documentos &amp; Contratos</span>
          </button>
        </div>

        <!-- 3. Conteúdo da Aba 1: Prontuário Clínico (Evidência Pública & Oficial) -->
        <div id="panel-clinico" role="tabpanel" aria-labelledby="tab-btn-clinico" class="tab-panel grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

          <!-- Coluna Esquerda: Formulário de Nova Evolução (Append-Only) -->
          <section class="lg:col-span-5 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <header class="flex items-start justify-between gap-sm pb-sm border-b border-outline-variant/40">
              <div class="flex flex-col gap-xs">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Nova Evolução (Append-Only)</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Registro oficial acessível ao paciente conforme Resolução CFP 01/2009</p>
              </div>
              <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">verified</span>
            </header>

            <form id="evolution-form" class="flex flex-col gap-md">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-sm">
                <div class="flex flex-col gap-xs">
                  <label for="session-date" class="font-label text-label-sm text-on-surface">Data da Sessão</label>
                  <input id="session-date" type="date" value="2026-12-03" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col gap-xs">
                  <label for="record-type" class="font-label text-label-sm text-on-surface">Tipo de Registro</label>
                  <select id="record-type" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="Evolução" selected>Evolução</option>
                    <option value="Anamnese">Anamnese</option>
                    <option value="Encaminhamento">Encaminhamento</option>
                  </select>
                </div>
              </div>

              <!-- Editor de Texto Rico Simples -->
              <div class="flex flex-col gap-xs">
                <label for="evolution-text" class="font-label text-label-sm text-on-surface">Descrição Técnica da Sessão</label>
                <div class="rounded-lg border border-outline-variant/80 overflow-hidden bg-surface-container-low/40 focus-within:ring-2 focus-within:ring-primary">
                  <div class="px-sm py-xs bg-surface-container-low border-b border-outline-variant/50 flex items-center gap-xs">
                    <button type="button" aria-label="Negrito" class="w-7 h-7 rounded hover:bg-surface-container text-on-surface-variant inline-flex items-center justify-center">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">format_bold</span>
                    </button>
                    <button type="button" aria-label="Itálico" class="w-7 h-7 rounded hover:bg-surface-container text-on-surface-variant inline-flex items-center justify-center">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">format_italic</span>
                    </button>
                    <button type="button" aria-label="Lista com marcadores" class="w-7 h-7 rounded hover:bg-surface-container text-on-surface-variant inline-flex items-center justify-center">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">format_list_bulleted</span>
                    </button>
                  </div>
                  <textarea id="evolution-text" rows="6" placeholder="Registre de forma objetiva os procedimentos técnicos realizados, frequência e encaminhamentos (evite hipóteses pessoais aqui; use a aba privativa)." class="w-full border-0 bg-transparent p-sm font-body text-body-md text-on-surface placeholder:text-outline focus:ring-0"></textarea>
                </div>
              </div>

              <!-- COMPONENT: button-primary -->
              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">draw</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Salvar Evolução (Assinatura Digital)</span>
              </button>
            </form>
          </section>

          <!-- Coluna Direita: Linha do Tempo (Timeline) de Evoluções Anteriores -->
          <section class="lg:col-span-7 flex flex-col gap-md">
            <header class="flex items-center justify-between gap-sm">
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Linha do Tempo Imutável</h2>
              <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Registros bloqueados contra edição/exclusão</span>
            </header>

            <!-- Timeline Card 1 -->
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-sm">
              <header class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-outline-variant/40">
                <div class="flex flex-wrap items-center gap-sm">
                  <span class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-sm py-xs rounded-lg tabular-nums" data-design-text-token="mono-sm">Sessão #12</span>
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">26/11/2026 · 14:00</span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Por Dra. Camila Mendes (CRP 06/184290)</span>
                </div>
                <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Hash SHA-256 Verificado</span>
                </span>
              </header>
              <p class="font-body text-body-md text-on-surface text-pretty max-w-prose" data-design-text-token="body-md">
                Paciente compareceu pontualmente à sessão online. Trabalhou-se o reconhecimento de gatilhos de ansiedade no ambiente corporativo e técnicas de respiração diafragmática aplicadas ao cotidiano. Mantida frequência semanal.
              </p>
              <footer class="pt-xs flex items-center justify-between gap-sm">
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">SHA-256: 8f94e2...c41b</span>
                <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-low text-primary hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">post_add</span>
                  <span data-design-text-token="label-sm">Adicionar Adendo/Correção</span>
                </button>
              </footer>
            </article>

            <!-- Timeline Card 2 -->
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-sm">
              <header class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-outline-variant/40">
                <div class="flex flex-wrap items-center gap-sm">
                  <span class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-sm py-xs rounded-lg tabular-nums" data-design-text-token="mono-sm">Sessão #11</span>
                  <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">19/11/2026 · 14:00</span>
                  <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Por Dra. Camila Mendes (CRP 06/184290)</span>
                </div>
                <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">verified</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Hash SHA-256 Verificado</span>
                </span>
              </header>
              <p class="font-body text-body-md text-on-surface text-pretty max-w-prose" data-design-text-token="body-md">
                Sessão realizada com foco em reorganização da rotina de sono e limites interpessoais. Paciente relatou redução nos episódios de insônia após ajuste de horários. Sem alterações no plano terapêutico.
              </p>
              <footer class="pt-xs flex items-center justify-between gap-sm">
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" data-design-text-token="mono-sm">SHA-256: 3a71d0...9e02</span>
                <button type="button" class="inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-surface-container-low text-primary hover:bg-surface-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">post_add</span>
                  <span data-design-text-token="label-sm">Adicionar Adendo/Correção</span>
                </button>
              </footer>
            </article>
          </section>

        </div>

        <!-- 4. Conteúdo da Aba 2: Registro Documental Privativo (Notas Pessoais da Psicóloga) -->
        <div id="panel-privativo" role="tabpanel" aria-labelledby="tab-btn-privativo" class="tab-panel hidden flex flex-col gap-lg">

          <!-- Banner de Alerta Visual Escuro -->
          <div role="region" aria-label="Aviso de área privativa" class="rounded-xl bg-on-surface text-surface p-lg shadow-sm flex items-start gap-md">
            <span class="w-10 h-10 rounded-lg bg-surface/15 text-surface inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">lock</span>
            </span>
            <div class="flex flex-col gap-xs">
              <h2 class="font-title text-title-md text-surface" data-design-text-token="title-md">Área Privativa do Autor (Resolução CFP 01/2009)</h2>
              <p class="font-body text-body-md text-surface/90 text-pretty" data-design-text-token="body-md">
                Este conteúdo é sigiloso e NÃO é exportado no prontuário fornecido ao paciente ou representante legal.
              </p>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <section class="lg:col-span-6 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Anotações Técnicas e Hipóteses</h3>
              <label for="private-note" class="sr-only">Notas livres privativas</label>
              <textarea id="private-note" rows="7" placeholder="Registre hipóteses diagnósticas, impressões contratransferenciais, pontos para supervisão clínica..." class="w-full rounded-lg bg-surface-container-low/60 border border-outline-variant/80 p-sm font-body text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
              <button type="button" class="self-end inline-flex items-center gap-xs px-md py-sm rounded-lg bg-on-surface text-surface hover:opacity-90 font-label text-label-lg transition-opacity duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span data-design-text-token="label-lg">Salvar Nota Privativa</span>
              </button>
            </section>

            <section class="lg:col-span-6 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Notas Privativas Recentes</h3>
              <article class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex flex-col gap-xs">
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">26/11/2026 · Supervisão</span>
                <p class="font-body text-body-md text-on-surface text-pretty">Explorar com mais profundidade a ambivalência em relação à figura paterna nas próximas sessões. Levar recorte para supervisão quinzenal.</p>
              </article>
            </section>
          </div>

        </div>

        <!-- Aba 3: Anamnese & Histórico -->
        <div id="panel-anamnese" role="tabpanel" aria-labelledby="tab-btn-anamnese" class="tab-panel hidden bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
          <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Anamnese &amp; Histórico Clínico</h2>
          <p class="font-body text-body-md text-on-surface-variant max-w-prose" data-design-text-token="body-md">
            Queixa principal inicial: sobrecarga profissional e episódios recorrentes de ansiedade noturna desde março de 2026. Sem histórico de internações prévias.
          </p>
        </div>

        <!-- Aba 4: Documentos & Contratos Emitidos -->
        <div id="panel-documentos" role="tabpanel" aria-labelledby="tab-btn-documentos" class="tab-panel hidden bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
          <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Documentos &amp; Contratos Emitidos</h2>
          <div class="flex flex-col gap-sm">
            <div class="rounded-lg bg-surface-container-low/60 border border-outline-variant/40 p-md flex items-center justify-between gap-sm">
              <div>
                <p class="font-title text-title-md text-on-surface">Contrato Terapêutico — Res. CFP 09/2024</p>
                <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Aceite eletrônico em 10/06/2026</p>
              </div>
              <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Assinado</span>
            </div>
          </div>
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

      var tabBtns = document.querySelectorAll('.tab-trigger');
      var tabPanels = document.querySelectorAll('.tab-panel');
      tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var targetId = btn.getAttribute('data-tab-target');
          tabBtns.forEach(function (b) {
            b.setAttribute('aria-selected', 'false');
            b.classList.remove('bg-primary-container', 'text-on-primary-container');
            b.classList.add('text-on-surface-variant', 'hover:bg-surface-container-low');
          });
          btn.setAttribute('aria-selected', 'true');
          btn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-low');
          btn.classList.add('bg-primary-container', 'text-on-primary-container');

          tabPanels.forEach(function (p) {
            p.classList.toggle('hidden', p.id !== targetId);
          });
        });
      });
    })();
  </script>



</body></html>