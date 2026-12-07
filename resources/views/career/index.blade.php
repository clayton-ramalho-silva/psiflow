<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Ferramentas de Carreira — PsiFlow</title>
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
        <a href="{{ route('documents.index') }}" title="Documentos" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">description</span>
          <span class="sidebar-label truncate" data-design-text-token="label-md">Documentos</span>
        </a>
        <a href="{{ route('career.index') }}" aria-current="page" title="Carreira" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
          Ferramentas de Início de Carreira
        </h1>
        <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
          Planeje o valor sustentável da sua sessão e configure sua página pública de apresentação.
        </p>
      </section>

      <!-- Navegação por Abas -->
      <div role="tablist" aria-label="Ferramentas de carreira" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-xs flex flex-wrap gap-xs shadow-sm self-start">
        <button type="button" role="tab" id="tab-btn-calc" aria-selected="true" aria-controls="panel-calc" data-tab-target="panel-calc" class="career-tab-btn inline-flex items-center gap-xs px-md py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-sm transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">calculate</span>
          <span data-design-text-token="label-sm">Calculadora de Preço por Sessão</span>
        </button>

        <button type="button" role="tab" id="tab-btn-perfil" aria-selected="false" aria-controls="panel-perfil" data-tab-target="panel-perfil" class="career-tab-btn inline-flex items-center gap-xs px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">badge</span>
          <span data-design-text-token="label-sm">Configuração da Página Profissional</span>
        </button>
      </div>

      <!-- Aba 1: Calculadora de Preço por Sessão -->
      <section id="panel-calc" role="tabpanel" aria-labelledby="tab-btn-calc" class="career-panel grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

        <!-- Entradas de Dados (Sliders / Inputs) -->
        <article class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-lg">
          <header class="flex flex-col gap-xs pb-sm border-b border-outline-variant/40">
            <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Parâmetros do Seu Consultório</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Ajuste os valores para descobrir o valor mínimo sustentável por atendimento.</p>
          </header>

          <!-- Custos Fixos Mensais -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="calc-costs" class="font-label text-label-lg text-on-surface">Custos Fixos Mensais (Supervisão, CRP, internet, plataforma)</label>
              <span id="val-costs" class="font-mono text-mono-sm text-primary tabular-nums">R$ 1.200</span>
            </div>
            <input id="calc-costs" type="range" min="300" max="5000" step="50" value="1200" class="w-full accent-primary cursor-pointer">
          </div>

          <!-- Horas de Atendimento -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="calc-hours" class="font-label text-label-lg text-on-surface">Horas de Atendimento Pretendidas por Semana</label>
              <span id="val-hours" class="font-mono text-mono-sm text-primary tabular-nums">15h / sem</span>
            </div>
            <input id="calc-hours" type="range" min="5" max="40" step="1" value="15" class="w-full accent-primary cursor-pointer">
          </div>

          <!-- Horas de Estudo / Prontuários -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="calc-study" class="font-label text-label-lg text-on-surface">Horas Dedicadas a Estudo / Prontuários por Semana</label>
              <span id="val-study" class="font-mono text-mono-sm text-secondary tabular-nums">5h / sem</span>
            </div>
            <input id="calc-study" type="range" min="1" max="20" step="1" value="5" class="w-full accent-secondary cursor-pointer">
          </div>

          <!-- Meta de Renda Líquida Mensal -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="calc-net" class="font-label text-label-lg text-on-surface">Meta de Renda Líquida Mensal</label>
              <span id="val-net" class="font-mono text-mono-sm text-primary tabular-nums">R$ 5.500</span>
            </div>
            <input id="calc-net" type="range" min="1500" max="15000" step="100" value="5500" class="w-full accent-primary cursor-pointer">
          </div>

          <!-- Margem de Impostos / Carnê-Leão -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="calc-tax" class="font-label text-label-lg text-on-surface">Margem de Impostos / Carnê-Leão (%)</label>
              <span id="val-tax" class="font-mono text-mono-sm text-warning tabular-nums">15%</span>
            </div>
            <input id="calc-tax" type="range" min="0" max="28" step="1" value="15" class="w-full accent-warning cursor-pointer">
          </div>
        </article>

        <!-- Resultado em Destaque -->
        <aside class="lg:col-span-5 flex flex-col gap-md">

          <!-- Card Principal do Valor Recomendado -->
          <article class="rounded-xl bg-primary text-on-primary shadow-sm p-lg flex flex-col gap-md">
            <header class="flex items-center justify-between gap-sm">
              <span class="font-label text-label-lg text-on-primary/90">Valor Mínimo Recomendado por Sessão</span>
              <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">auto_awesome</span>
            </header>
            <p id="res-session-price" class="font-display text-display-md text-on-primary tabular-nums" data-design-text-token="display-md">R$ 145,00</p>
            <p id="res-sessions-month" class="font-body text-body-sm text-on-primary/85 tabular-nums">Baseado em 60 sessões/mês (4 semanas)</p>
          </article>

          <!-- Projeção Bruto vs Líquido + Distribuição -->
          <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Projeção Mensal</h3>

            <div class="grid grid-cols-2 gap-sm">
              <div class="rounded-lg bg-surface-container-low p-md flex flex-col gap-xs">
                <span class="font-label text-label-sm text-on-surface-variant">Faturamento Bruto</span>
                <span id="res-gross" class="font-title text-title-md text-on-surface tabular-nums">R$ 8.700,00</span>
              </div>
              <div class="rounded-lg bg-secondary-container/60 p-md flex flex-col gap-xs">
                <span class="font-label text-label-sm text-on-secondary-container">Renda Líquida</span>
                <span id="res-net-display" class="font-title text-title-md text-on-secondary-container tabular-nums">R$ 5.500,00</span>
              </div>
            </div>

            <!-- Gráfico simples de distribuição de horas e custos -->
            <div class="flex flex-col gap-sm pt-sm border-t border-outline-variant/40">
              <span class="font-label text-label-sm text-on-surface-variant">Distribuição Semanal de Horas</span>
              <div class="w-full h-3 rounded-full bg-surface-variant overflow-hidden flex">
                <div id="bar-attend" class="h-full bg-primary" style="width: 75%;"></div>
                <div id="bar-study" class="h-full bg-secondary" style="width: 25%;"></div>
              </div>
              <div class="flex items-center justify-between font-body text-body-sm text-on-surface-variant">
                <span id="legend-attend" class="tabular-nums">Atendimento: 15h (75%)</span>
                <span id="legend-study" class="tabular-nums">Estudo/Prontuário: 5h (25%)</span>
              </div>
            </div>
          </article>

        </aside>

      </section>

      <!-- Aba 2: Configuração da Página Profissional (Perfil Público para Agendamento) -->
      <section id="panel-perfil" role="tabpanel" aria-labelledby="tab-btn-perfil" class="career-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">

        <!-- Formulário de Edição (7 colunas) -->
        <article class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
          <header class="pb-sm border-b border-outline-variant/40">
            <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Perfil Público para Agendamento</h2>
            <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Edite as informações exibidas aos novos pacientes no seu link público.</p>
          </header>

          <div class="flex items-center gap-md">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAYZpxYy980oojC0hhvj_t-2_ziVYHa71gtxZzJ4xyEPlzq4csQSCwPaA7N8bay3oSTqlab7HmoLYn7f96xAvvkiV5dtZ1XRmAjo1DcKwO5PBlnKQpBl69oNMaZThcdIYqIG4u-ofEOZ_j9sZ8_rQi_wr6boQ7jponDNdqvA9HmRE6S-slUvj1ALDYiSzbqSKNnbiGGadV0u7NyQiIGdKiHJ7sxevGUJ6_ZBnrvo2GI5-UHrKgQP0mt" alt="Foto pública da Dra. Camila Mendes" class="w-16 h-16 rounded-full object-cover border border-outline-variant shrink-0">
            <div class="flex flex-col gap-xs">
              <span class="font-title text-title-md text-on-surface">Dra. Camila Mendes</span>
              <span class="font-body text-body-sm text-on-surface-variant">Foto verificada · Formato recomendado 1:1</span>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
            <div class="flex flex-col gap-xs">
              <label for="prof-approach" class="font-label text-label-sm text-on-surface">Abordagem Clínica</label>
              <input id="prof-approach" type="text" value="Terapia Cognitivo-Comportamental (TCC)" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
            </div>
            <div class="flex flex-col gap-xs">
              <label for="prof-reg" class="font-label text-label-sm text-on-surface">Número do CRP ou Registro</label>
              <input id="prof-reg" type="text" value="CRP 06/184290" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums">
            </div>
          </div>

          <div class="flex flex-col gap-xs">
            <label for="prof-bio" class="font-label text-label-sm text-on-surface">Biografia / Apresentação</label>
            <textarea id="prof-bio" rows="4" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface p-sm">Psicóloga clínica dedicada ao acolhimento de jovens adultos em transição de carreira, manejo de ansiedade e construção de limites saudáveis. Atendimentos online e presenciais.</textarea>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
            <div class="flex flex-col gap-xs">
              <label for="prof-whatsapp" class="font-label text-label-sm text-on-surface">WhatsApp Profissional</label>
              <input id="prof-whatsapp" type="text" value="(11) 98840-2210" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums">
            </div>
            <div class="flex flex-col gap-xs">
              <label for="prof-instagram" class="font-label text-label-sm text-on-surface">Link / Instagram Profissional</label>
              <input id="prof-instagram" type="text" value="@camilamendes.psi" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs">
            </div>
          </div>

          <footer class="pt-sm flex justify-end">
            <button id="publish-profile-btn" type="button" class="inline-flex items-center gap-xs px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container font-label text-label-lg">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">publish</span>
              <span>Publicar Página Profissional</span>
            </button>
          </footer>
        </article>

        <!-- Preview ao Vivo em Mock-up de Smartphone (5 colunas) -->
        <aside class="lg:col-span-5 flex flex-col items-center gap-sm">
          <span class="font-label text-label-sm text-on-surface-variant">Pré-visualização em Smartphone</span>
          <div class="w-full max-w-[320px] rounded-2xl border-4 border-on-surface bg-surface-container-lowest shadow-lg overflow-hidden p-md flex flex-col gap-md">
            <div class="flex flex-col items-center text-center gap-xs pt-sm">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAYZpxYy980oojC0hhvj_t-2_ziVYHa71gtxZzJ4xyEPlzq4csQSCwPaA7N8bay3oSTqlab7HmoLYn7f96xAvvkiV5dtZ1XRmAjo1DcKwO5PBlnKQpBl69oNMaZThcdIYqIG4u-ofEOZ_j9sZ8_rQi_wr6boQ7jponDNdqvA9HmRE6S-slUvj1ALDYiSzbqSKNnbiGGadV0u7NyQiIGdKiHJ7sxevGUJ6_ZBnrvo2GI5-UHrKgQP0mt" alt="Preview Dra. Camila Mendes" class="w-20 h-20 rounded-full object-cover border-2 border-primary">
              <h3 class="font-headline text-headline-sm text-on-surface">Camila Mendes</h3>
              <span id="prev-reg" class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-sm py-xs rounded-full tabular-nums">CRP 06/184290</span>
              <span id="prev-approach" class="font-label text-label-sm text-secondary">Terapia Cognitivo-Comportamental (TCC)</span>
            </div>

            <p id="prev-bio" class="font-body text-body-sm text-on-surface-variant text-center text-pretty">
              Psicóloga clínica dedicada ao acolhimento de jovens adultos em transição de carreira, manejo de ansiedade e construção de limites saudáveis. Atendimentos online e presenciais.
            </p>

            <div class="flex flex-col gap-xs pt-xs">
              <div class="w-full py-sm px-md rounded-lg bg-primary text-on-primary text-center font-label text-label-sm">
                Agendar Primeira Conversa
              </div>
              <div id="prev-contact" class="w-full py-xs px-md rounded-lg bg-surface-container-low text-on-surface text-center font-mono text-mono-sm tabular-nums">
                (11) 98840-2210 · @camilamendes.psi
              </div>
            </div>
          </div>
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

      var tabBtns = document.querySelectorAll('.career-tab-btn');
      var panels = document.querySelectorAll('.career-panel');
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
          panels.forEach(function (p) {
            p.classList.toggle('hidden', p.id !== targetId);
          });
        });
      });

      var costsEl = document.getElementById('calc-costs');
      var hoursEl = document.getElementById('calc-hours');
      var studyEl = document.getElementById('calc-study');
      var netEl = document.getElementById('calc-net');
      var taxEl = document.getElementById('calc-tax');

      function formatBRL(num) {
        return 'R$ ' + Math.round(num).toLocaleString('pt-BR') + ',00';
      }

      function recalc() {
        var costs = Number(costsEl.value);
        var hours = Number(hoursEl.value);
        var study = Number(studyEl.value);
        var net = Number(netEl.value);
        var tax = Number(taxEl.value);

        document.getElementById('val-costs').textContent = 'R$ ' + costs.toLocaleString('pt-BR');
        document.getElementById('val-hours').textContent = hours + 'h / sem';
        document.getElementById('val-study').textContent = study + 'h / sem';
        document.getElementById('val-net').textContent = 'R$ ' + net.toLocaleString('pt-BR');
        document.getElementById('val-tax').textContent = tax + '%';

        var sessionsMonth = hours * 4;
        var taxFactor = Math.max(0.1, 1 - tax / 100);
        var gross = (net + costs) / taxFactor;
        var perSession = sessionsMonth > 0 ? gross / sessionsMonth : 0;

        document.getElementById('res-session-price').textContent = formatBRL(perSession);
        document.getElementById('res-sessions-month').textContent = 'Baseado em ' + sessionsMonth + ' sessões/mês (4 semanas)';
        document.getElementById('res-gross').textContent = formatBRL(gross);
        document.getElementById('res-net-display').textContent = formatBRL(net);
        window.lastSessionPrice = perSession;

        var totalH = hours + study;
        var attendPct = totalH > 0 ? Math.round((hours / totalH) * 100) : 75;
        var studyPct = 100 - attendPct;
        document.getElementById('bar-attend').style.width = attendPct + '%';
        document.getElementById('bar-study').style.width = studyPct + '%';
        document.getElementById('legend-attend').textContent = 'Atendimento: ' + hours + 'h (' + attendPct + '%)';
        document.getElementById('legend-study').textContent = 'Estudo/Prontuário: ' + study + 'h (' + studyPct + '%)';
      }

      [costsEl, hoursEl, studyEl, netEl, taxEl].forEach(function (el) {
        if (el) el.addEventListener('input', recalc);
      });
      recalc();

      var approachEl = document.getElementById('prof-approach');
      var regEl = document.getElementById('prof-reg');
      var bioEl = document.getElementById('prof-bio');
      var waEl = document.getElementById('prof-whatsapp');
      var igEl = document.getElementById('prof-instagram');

      function updateProfilePreview() {
        if (approachEl) document.getElementById('prev-approach').textContent = approachEl.value;
        if (regEl) document.getElementById('prev-reg').textContent = regEl.value;
        if (bioEl) document.getElementById('prev-bio').textContent = bioEl.value;
        if (waEl && igEl) document.getElementById('prev-contact').textContent = waEl.value + ' · ' + igEl.value;
      }

      [approachEl, regEl, bioEl, waEl, igEl].forEach(function (el) {
        if (el) el.addEventListener('input', updateProfilePreview);
      });

      async function loadProfile() {
        try {
          var res = await fetch('/carreira/profile', { headers: { 'Accept': 'application/json' } });
          if (!res.ok) return;
          var data = await res.json();
          if (approachEl && data.approach) approachEl.value = data.approach;
          if (regEl && data.crp_number) regEl.value = data.crp_number;
          if (bioEl && data.bio) bioEl.value = data.bio;
          if (waEl && data.whatsapp) waEl.value = data.whatsapp;
          if (igEl && data.instagram) igEl.value = data.instagram;
          updateProfilePreview();
        } catch (e) {}
      }
      loadProfile();

      var publishBtn = document.getElementById('publish-profile-btn');
      if (publishBtn) {
        publishBtn.addEventListener('click', async function () {
          publishBtn.disabled = true;
          try {
            var payload = {
              approach: approachEl ? approachEl.value : '',
              crp_number: regEl ? regEl.value : '',
              bio: bioEl ? bioEl.value : '',
              whatsapp: waEl ? waEl.value : '',
              instagram: igEl ? igEl.value : '',
              calculated_session_price: window.lastSessionPrice || null,
            };
            var res = await fetch('/carreira/profile', {
              method: 'PUT',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute('content') || '' },
              body: JSON.stringify(payload),
            });
            var data = await res.json();
            if (res.ok && data.success) {
              alert('Perfil publicado com sucesso.');
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível publicar o perfil.');
            }
          } catch (e) {
            alert('Erro de comunicação.');
          } finally {
            publishBtn.disabled = false;
          }
        });
      }
    })();
  </script>



</body></html>