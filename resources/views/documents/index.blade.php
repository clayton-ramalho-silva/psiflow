<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Gerador de Documentos CFP — PsiFlow</title>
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
        </a>        <a href="{{ route('finance.index') }}" title="Financeiro" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">payments</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Financeiro</span>
        </a>
        <a href="{{ route('documents.index') }}" aria-current="page" title="Documentos" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
          Gerador de Contratos &amp; Documentos CFP
        </h1>
        <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
          Modelos estruturados em conformidade com as Resoluções CFP 06/2019 e 09/2024.
        </p>
      </section>

      <!-- 1. Seleção de Tipo de Documento (Grid de Cards) -->
      <section aria-label="Seleção de tipo de documento" class="grid grid-cols-1 md:grid-cols-3 gap-md items-stretch">

        <button type="button" data-doc-mode="contrato" class="doc-type-card h-full text-left bg-surface-container-lowest rounded-xl border-2 border-primary shadow-sm p-lg flex flex-col justify-between gap-sm transition-colors duration-state-change ease-state-change">
          <div class="flex items-start justify-between gap-sm">
            <span class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">handshake</span>
            </span>
            <span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Res. CFP 09/2024</span>
          </div>
          <div class="flex flex-col gap-xs">
            <h2 class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Contrato Terapêutico Online/Presencial</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Wizard guiado com cláusulas obrigatórias do Art. 7º e aceite eletrônico.</p>
          </div>
        </button>

        <button type="button" data-doc-mode="oficial" data-doc-sub="atestado" class="doc-type-card h-full text-left bg-surface-container-lowest rounded-xl border border-outline-variant/60 hover:border-primary/50 shadow-sm p-lg flex flex-col justify-between gap-sm transition-colors duration-state-change ease-state-change">
          <div class="flex items-start justify-between gap-sm">
            <span class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">fact_check</span>
            </span>
            <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Res. CFP 06/2019</span>
          </div>
          <div class="flex flex-col gap-xs">
            <h2 class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Declaração de Comparecimento / Atestado</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Comprovação de atendimento ou afastamento com estrutura oficial.</p>
          </div>
        </button>

        <button type="button" data-doc-mode="oficial" data-doc-sub="relatorio" class="doc-type-card h-full text-left bg-surface-container-lowest rounded-xl border border-outline-variant/60 hover:border-primary/50 shadow-sm p-lg flex flex-col justify-between gap-sm transition-colors duration-state-change ease-state-change">
          <div class="flex items-start justify-between gap-sm">
            <span class="w-10 h-10 rounded-lg bg-surface-container-low text-primary inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">article</span>
            </span>
            <span class="px-sm py-xs rounded-full bg-surface-container-low text-on-surface-variant font-label text-label-sm">Res. CFP 06/2019</span>
          </div>
          <div class="flex flex-col gap-xs">
            <h2 class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Relatório Psicológico / Laudo Psicológico</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Editor com checklist obrigatório e confirmação de entrevista devolutiva.</p>
          </div>
        </button>

      </section>

      <!-- 2. Wizard de Criação do Contrato Terapêutico (Res. CFP 09/2024 Art. 7º) -->
      <section id="section-contrato" aria-label="Wizard de contrato terapêutico" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-lg">

        <!-- Barra de Progresso do Wizard -->
        <header class="flex flex-col gap-md pb-md border-b border-outline-variant/50">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
            <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Wizard do Contrato Terapêutico (Res. CFP 09/2024 Art. 7º)</h2>
            <span id="wizard-step-label" class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-sm py-xs rounded-full tabular-nums self-start sm:self-auto">Etapa 1 de 3</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm" role="tablist" aria-label="Etapas do contrato">
            <button type="button" data-step="1" class="wizard-step-btn text-left p-sm rounded-lg bg-primary-container text-on-primary-container border border-primary/30 font-label text-label-sm">
              1. Dados das Partes
            </button>
            <button type="button" data-step="2" class="wizard-step-btn text-left p-sm rounded-lg bg-surface-container-low text-on-surface-variant border border-outline-variant/50 font-label text-label-sm">
              2. Cláusulas Obrigatórias
            </button>
            <button type="button" data-step="3" class="wizard-step-btn text-left p-sm rounded-lg bg-surface-container-low text-on-surface-variant border border-outline-variant/50 font-label text-label-sm">
              3. Revisão e Aceite Eletrônico
            </button>
          </div>
        </header>

        <!-- Etapa 1: Dados das Partes -->
        <div id="wizard-step-1" class="wizard-panel grid grid-cols-1 md:grid-cols-2 gap-lg">
          <div class="flex flex-col gap-md">
            <h3 class="font-title text-title-md text-on-surface">Profissional Responsável</h3>
            <div class="flex flex-col gap-xs">
              <label for="prof-name" class="font-label text-label-sm text-on-surface">Nome Completo</label>
              <input id="prof-name" type="text" value="Camila Mendes" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
            </div>
            <div class="flex flex-col gap-xs">
              <label for="prof-crp" class="font-label text-label-sm text-on-surface">Registro CRP</label>
              <input id="prof-crp" type="text" value="CRP 06/184290" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums">
            </div>
          </div>

          <div class="flex flex-col gap-md">
            <h3 class="font-title text-title-md text-on-surface">Paciente / Responsável Legal</h3>
            <div class="flex flex-col gap-xs">
              <label for="contract-patient" class="font-label text-label-sm text-on-surface">Selecionar Paciente</label>
              <select id="contract-patient" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
                @foreach($patients as $p)
                  <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->display_code }})</option>
                @endforeach
              </select>
            </div>
            <div class="flex flex-col gap-xs">
              <label for="contract-guardian" class="font-label text-label-sm text-on-surface">Responsável Legal (se menor de idade)</label>
              <input id="contract-guardian" type="text" placeholder="Opcional — apenas para atendimento infantojuvenil" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
            </div>
          </div>
        </div>

        <!-- Etapa 2: Cláusulas Obrigatórias -->
        <div id="wizard-step-2" class="wizard-panel hidden grid grid-cols-1 md:grid-cols-2 gap-md">
          <div class="flex flex-col gap-xs">
            <label for="clause-freq" class="font-label text-label-sm text-on-surface">Frequência e Duração</label>
            <input id="clause-freq" type="text" value="Semanal · 50 minutos por sessão" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
          </div>
          <div class="flex flex-col gap-xs">
            <label for="clause-value" class="font-label text-label-sm text-on-surface">Valor e Forma de Pagamento</label>
            <input id="clause-value" type="text" value="R$ 150,00 por sessão via Pix até o dia do atendimento" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
          </div>
          <div class="flex flex-col gap-xs">
            <label for="clause-cancel" class="font-label text-label-sm text-on-surface">Política de Faltas e Desmarcação</label>
            <input id="clause-cancel" type="text" value="Aviso prévio mínimo de 24 horas para reagendamento sem cobrança" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
          </div>
          <div class="flex flex-col gap-xs">
            <label for="clause-tech" class="font-label text-label-sm text-on-surface">Tecnologia Utilizada e Garantia de Sigilo</label>
            <input id="clause-tech" type="text" value="Sala criptografada ponta a ponta (LGPD / Res. CFP 09/2024)" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
          </div>
        </div>

        <!-- Etapa 3: Revisão e Envio para Aceite Eletrônico -->
        <div id="wizard-step-3" class="wizard-panel hidden flex flex-col gap-md">
          <div class="rounded-xl bg-surface-container-low/70 border border-outline-variant/60 p-md flex flex-col gap-sm">
            <h3 class="font-title text-title-md text-on-surface">Link Público para Aceite Eletrônico (Token / WhatsApp)</h3>
            <p class="font-body text-body-md text-on-surface-variant">Envie o link seguro abaixo para que o paciente leia as cláusulas obrigatórias e registre o aceite com código de verificação.</p>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-sm">
              <input type="text" readonly value="https://app.psiflow.com.br/aceite/ctr-9482-a7f1" class="flex-1 rounded-lg bg-surface-container-lowest border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs">
              <button type="button" class="inline-flex items-center justify-center gap-xs px-md py-xs rounded-lg bg-secondary text-on-secondary font-label text-label-lg hover:opacity-90">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                <span>Enviar por WhatsApp</span>
              </button>
            </div>
          </div>
        </div>

        <footer class="pt-md border-t border-outline-variant/50 flex items-center justify-between gap-sm">
          <button id="wizard-prev-btn" type="button" class="px-md py-sm rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low font-label text-label-lg">
            Etapa Anterior
          </button>
          <button id="wizard-next-btn" type="button" class="px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container font-label text-label-lg">
            Próxima Etapa
          </button>
        </footer>

      </section>

      <!-- 3. Formulário de Documentos Oficiais (Res. CFP 06/2019) -->
      <section id="section-oficial" aria-label="Formulário de documentos oficiais CFP" class="hidden bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-lg">

        <header class="flex flex-col gap-md pb-md border-b border-outline-variant/50">
          <div class="flex flex-col gap-xs">
            <label for="official-patient" class="font-label text-label-sm text-on-surface">Paciente</label>
            <select id="official-patient" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
              @foreach($patients as $p)
                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->display_code }})</option>
              @endforeach
            </select>
          </div>
          <div class="flex flex-col gap-xs">
            <h2 id="oficial-title" class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Relatório / Documento Psicológico (Res. CFP 06/2019)</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Preencha todos os itens obrigatórios da estrutura oficial antes de assinar.</p>
          </div>

          <!-- Checklist visual de campos obrigatórios no topo -->
          <div class="flex flex-wrap items-center gap-sm" aria-label="Checklist de campos obrigatórios">
            <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check</span>
              <span>Identificação</span>
            </span>
            <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check</span>
              <span>Descrição da Demanda</span>
            </span>
            <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check</span>
              <span>Análise</span>
            </span>
            <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">check</span>
              <span>Conclusão</span>
            </span>
          </div>
        </header>

        <form class="flex flex-col gap-md">
          <div class="flex flex-col gap-xs">
            <label for="doc-ident" class="font-label text-label-sm text-on-surface">1. Identificação</label>
            <input id="doc-ident" type="text" value="Paciente: Ana Silva (P-0012) · Solicitante: Própria paciente · Finalidade: Acompanhamento clínico" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
          </div>

          <div class="flex flex-col gap-xs">
            <label for="doc-demanda" class="font-label text-label-sm text-on-surface">2. Descrição da Demanda</label>
            <textarea id="doc-demanda" rows="3" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface p-sm">Solicitação de relatório de acompanhamento psicoterapêutico iniciado em 10/06/2026 com frequência semanal.</textarea>
          </div>

          <div class="flex flex-col gap-xs">
            <label for="doc-analise" class="font-label text-label-sm text-on-surface">3. Análise</label>
            <textarea id="doc-analise" rows="3" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface p-sm">Ao longo das 12 sessões realizadas, observou-se evolução favorável no manejo de estressores ocupacionais e melhora na qualidade do sono.</textarea>
          </div>

          <div class="flex flex-col gap-xs">
            <label for="doc-conclusao" class="font-label text-label-sm text-on-surface">4. Conclusão</label>
            <textarea id="doc-conclusao" rows="2" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface p-sm">Recomenda-se a continuidade do acompanhamento psicológico semanal. Documento sigiloso nos termos do Código de Ética Profissional.</textarea>
          </div>

          <!-- Checkbox Obrigatório antes da Emissão -->
          <label class="flex items-start gap-sm p-md rounded-xl bg-primary-container/40 border border-primary/30 cursor-pointer">
            <input type="checkbox" checked class="mt-xs w-4 h-4 rounded text-primary border-outline focus:ring-primary">
            <span class="font-label text-label-lg text-on-surface">Confirmo que a Entrevista Devolutiva (Art. 18) foi realizada com o paciente.</span>
          </label>

          <footer class="pt-sm flex justify-end">
            <!-- COMPONENT: button-primary -->
            <button id="official-submit-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
              <span class="font-label text-label-lg" data-design-text-token="label-lg">Gerar PDF com Assinatura Digital (ICP-Brasil / gov.br)</span>
            </button>
          </footer>
        </form>

      </section>

      <!-- 4. Documentos Emitidos -->
      <section aria-label="Documentos emitidos" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
          <h2 class="font-headline text-headline-sm text-on-surface">Documentos Emitidos</h2>
          <select id="docs-patient" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
            <option value="">Selecione um paciente</option>
            @foreach($patients as $p)
              <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->display_code }})</option>
            @endforeach
          </select>
        </header>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead>
              <tr class="border-b border-outline-variant/60">
                <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Tipo</th>
                <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Título</th>
                <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Criado em</th>
                <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Aceite</th>
                <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Ações</th>
              </tr>
            </thead>
            <tbody id="docs-tbody" class="divide-y divide-outline-variant/40">
              <tr><td colspan="5" class="px-md py-sm text-on-surface-variant">Selecione um paciente para listar documentos.</td></tr>
            </tbody>
          </table>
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

      var docCards = document.querySelectorAll('.doc-type-card');
      var secContrato = document.getElementById('section-contrato');
      var secOficial = document.getElementById('section-oficial');
      var oficialTitle = document.getElementById('oficial-title');

      docCards.forEach(function (card) {
        card.addEventListener('click', function () {
          docCards.forEach(function (c) {
            c.classList.remove('border-2', 'border-primary');
            c.classList.add('border', 'border-outline-variant/60');
          });
          card.classList.remove('border', 'border-outline-variant/60');
          card.classList.add('border-2', 'border-primary');

          var mode = card.getAttribute('data-doc-mode');
          var sub = card.getAttribute('data-doc-sub');
          window.currentDocSub = sub || 'relatorio';
          if (mode === 'contrato') {
            if (secContrato) secContrato.classList.remove('hidden');
            if (secOficial) secOficial.classList.add('hidden');
          } else {
            if (secContrato) secContrato.classList.add('hidden');
            if (secOficial) secOficial.classList.remove('hidden');
            if (oficialTitle) {
              oficialTitle.textContent = sub === 'atestado'
                ? 'Declaração de Comparecimento / Atestado Psicológico (Res. CFP 06/2019)'
                : 'Relatório / Laudo Psicológico (Res. CFP 06/2019)';
            }
          }
        });
      });

      var currentStep = 1;
      var stepLabel = document.getElementById('wizard-step-label');
      var stepBtns = document.querySelectorAll('.wizard-step-btn');
      var prevBtn = document.getElementById('wizard-prev-btn');
      var nextBtn = document.getElementById('wizard-next-btn');

      function setStep(step) {
        currentStep = Math.max(1, Math.min(3, step));
        if (stepLabel) stepLabel.textContent = 'Etapa ' + currentStep + ' de 3';
        for (var i = 1; i <= 3; i++) {
          var panel = document.getElementById('wizard-step-' + i);
          if (panel) panel.classList.toggle('hidden', i !== currentStep);
        }
        stepBtns.forEach(function (btn) {
          var s = Number(btn.getAttribute('data-step'));
          if (s === currentStep) {
            btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant', 'border-outline-variant/50');
            btn.classList.add('bg-primary-container', 'text-on-primary-container', 'border-primary/30');
          } else {
            btn.classList.remove('bg-primary-container', 'text-on-primary-container', 'border-primary/30');
            btn.classList.add('bg-surface-container-low', 'text-on-surface-variant', 'border-outline-variant/50');
          }
        });
        if (nextBtn) nextBtn.textContent = currentStep === 3 ? 'Concluir Contrato' : 'Próxima Etapa';
      }

      stepBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          setStep(Number(btn.getAttribute('data-step')));
        });
      });
      async function submitContract() {
        var patientSelect = document.getElementById('contract-patient');
        var patientId = patientSelect ? patientSelect.value : '';
        if (!patientId) { alert('Selecione um paciente.'); return; }
        var payload = {
          prof_name: (document.getElementById('prof-name') || {}).value || '',
          prof_crp: (document.getElementById('prof-crp') || {}).value || '',
          patient_id: patientId,
          guardian: (document.getElementById('contract-guardian') || {}).value || '',
          clause_freq: (document.getElementById('clause-freq') || {}).value || '',
          clause_value: (document.getElementById('clause-value') || {}).value || '',
          clause_cancel: (document.getElementById('clause-cancel') || {}).value || '',
          clause_tech: (document.getElementById('clause-tech') || {}).value || '',
        };
        if (nextBtn) nextBtn.disabled = true;
        try {
          var res = await fetch('/patients/' + patientId + '/documents/contract', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute('content') || '' },
            body: JSON.stringify(payload),
          });
          var data = await res.json();
          if (res.ok && data.success) {
            alert('Contrato gerado com sucesso.');
            window.location.href = '/documents/' + data.document_id + '/download';
          } else {
            alert((data && data.message) ? data.message : 'Não foi possível gerar o contrato.');
          }
        } catch (e) {
          alert('Erro de comunicação.');
        } finally {
          if (nextBtn) nextBtn.disabled = false;
        }
      }

      if (prevBtn) prevBtn.addEventListener('click', function () { setStep(currentStep - 1); });
      if (nextBtn) nextBtn.addEventListener('click', function () {
        if (currentStep === 3) {
          submitContract();
        } else {
          setStep(currentStep + 1);
        }
      });

      async function submitOfficial() {
        var patientSelect = document.getElementById('official-patient');
        var patientId = patientSelect ? patientSelect.value : '';
        if (!patientId) { alert('Selecione um paciente.'); return; }
        var type = (window.currentDocSub === 'atestado') ? 'atestado' : 'relatorio';
        var ident = (document.getElementById('doc-ident') || {}).value || '';
        var demanda = (document.getElementById('doc-demanda') || {}).value || '';
        var analise = (document.getElementById('doc-analise') || {}).value || '';
        var conclusao = (document.getElementById('doc-conclusao') || {}).value || '';
        var content = [ident, demanda, analise, conclusao].filter(Boolean).join('\n\n');
        var devolutiva = document.querySelector('#section-oficial input[type="checkbox"]');
        var devolutivaRealizada = devolutiva ? devolutiva.checked : false;
        if (!devolutivaRealizada) { alert('Confirme que a entrevista devolutiva foi realizada.'); return; }
        var btn = document.getElementById('official-submit-btn');
        if (btn) btn.disabled = true;
        try {
          var res = await fetch('/patients/' + patientId + '/documents', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute('content') || '' },
            body: JSON.stringify({ type: type, content: content, devolutiva_realizada: devolutivaRealizada }),
          });
          var data = await res.json();
          if (res.ok && data.success) {
            alert('Documento gerado com sucesso.');
            window.location.href = '/documents/' + data.document_id + '/download';
          } else {
            alert((data && data.message) ? data.message : 'Não foi possível gerar o documento.');
          }
        } catch (e) {
          alert('Erro de comunicação.');
        } finally {
          if (btn) btn.disabled = false;
        }
      }

      var officialBtn = document.getElementById('official-submit-btn');
      if (officialBtn) officialBtn.addEventListener('click', submitOfficial);

      var docsPatient = document.getElementById('docs-patient');
      var docsTbody = document.getElementById('docs-tbody');
      if (docsTbody) {
        docsTbody.addEventListener('click', async function (e) {
          var btn = e.target && e.target.closest ? e.target.closest('.accept-doc-btn') : null;
          if (!btn) return;
          var id = btn.getAttribute('data-id');
          if (!id) return;
          btn.disabled = true;
          try {
            var res = await fetch('/documents/' + id + '/accept', {
              method: 'POST',
              headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute('content') || '' },
            });
            var data = await res.json();
            if (res.ok && data.success) {
              if (docsPatient && docsPatient.value) docsPatient.dispatchEvent(new Event('change'));
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível registrar o aceite.');
              btn.disabled = false;
            }
          } catch (err) {
            alert('Erro de comunicação.');
            btn.disabled = false;
          }
        });
      }
      if (docsPatient && docsTbody) {
        docsPatient.addEventListener('change', async function () {
          var pid = docsPatient.value;
          if (!pid) {
            docsTbody.innerHTML = '<tr><td colspan="5" class="px-md py-sm text-on-surface-variant">Selecione um paciente para listar documentos.</td></tr>';
            return;
          }
          try {
            var res = await fetch('/patients/' + pid + '/documents', { headers: { 'Accept': 'application/json' } });
            var data = await res.json();
            if (!res.ok) throw new Error('fail');
            if (!data.length) {
              docsTbody.innerHTML = '<tr><td colspan="5" class="px-md py-sm text-on-surface-variant">Nenhum documento emitido.</td></tr>';
              return;
            }
            docsTbody.innerHTML = data.map(function (d) {
              return '<tr>' +
                '<td class="px-md py-sm font-body text-body-sm text-on-surface">' + (d.type || '') + '</td>' +
                '<td class="px-md py-sm font-body text-body-sm text-on-surface">' + (d.title || '') + '</td>' +
                '<td class="px-md py-sm font-mono text-mono-sm text-on-surface-variant">' + (d.created_at || '') + '</td>' +
                '<td class="px-md py-sm font-label text-label-sm ' + (d.accepted_at ? 'text-secondary' : 'text-warning') + '">' + (d.accepted_at || 'Não') + (d.accepted_at ? '' : ' <button type="button" class="accept-doc-btn ml-sm font-label text-label-sm text-primary hover:underline" data-id="' + d.id + '">Aceitar</button>') + '</td>' +
                '<td class="px-md py-sm text-right"><a href="/documents/' + d.id + '/download" class="font-label text-label-sm text-primary hover:underline">Baixar</a></td>' +
              '</tr>';
            }).join('');
          } catch (e) {
            docsTbody.innerHTML = '<tr><td colspan="5" class="px-md py-sm text-error">Erro ao carregar documentos.</td></tr>';
          }
        });
      }
    })();
  </script>



</body></html>