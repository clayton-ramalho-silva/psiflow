<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agenda Semanal — PsiFlow</title>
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
        <a href="{{ route('agenda.index') }}" aria-current="page" title="Agenda" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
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

      <!-- 1. Barra de Ferramentas da Agenda -->
      <section aria-label="Barra de ferramentas da agenda" class="flex flex-col lg:flex-row lg:items-center justify-between gap-md">
        <div class="flex flex-col gap-xs">
          <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface" data-design-text-token="headline-lg">
            Agenda Semanal
          </h1>
          <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
            Gestão de sessões clínicas com lembretes neutros de privacidade (LGPD).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-sm">
          <!-- Visualização (Dia / Semana / Mês) -->
          <div class="inline-flex rounded-lg bg-surface-container-lowest border border-outline-variant/60 p-xs" role="group" aria-label="Visualização do calendário">
            <button type="button" data-view="day" class="view-btn px-sm py-xs rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm">Dia</button>
            <button type="button" data-view="week" class="view-btn px-sm py-xs rounded bg-primary-container text-on-primary-container font-label text-label-sm">Semana</button>
            <button type="button" data-view="month" class="view-btn px-sm py-xs rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-sm">Mês</button>
          </div>

          <!-- Navegação de Datas -->
          <div class="inline-flex items-center gap-xs rounded-lg bg-surface-container-lowest border border-outline-variant/60 px-sm py-xs">
            <button type="button" id="prev-week-btn" aria-label="Semana anterior" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            </button>
            <span class="font-mono text-mono-sm text-on-surface tabular-nums px-xs" data-design-text-token="mono-sm">{{ $from->format('d M') }} – {{ $to->format('d M Y') }}</span>
            <button type="button" id="next-week-btn" aria-label="Próxima semana" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </button>
          </div>

          <!-- Filtro por Modalidade -->
          <div class="flex items-center gap-xs">
            <label for="modality-filter" class="sr-only">Filtrar por modalidade</label>
            <select id="modality-filter" class="rounded-lg bg-surface-container-lowest border border-outline-variant/60 font-label text-label-sm text-on-surface pl-sm pr-xl py-sm focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="all" selected>Todas modalidades</option>
              <option value="Presencial">Presencial</option>
              <option value="Online">Online</option>
            </select>
          </div>

          <!-- Botão Agendar Sessão -->
          <!-- COMPONENT: button-primary -->
          <button id="open-schedule-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true" data-original-icon="event_add">circle</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Agendar Sessão</span>
          </button>
        </div>
      </section>

      <!-- Legenda de Status -->
      <section aria-label="Legenda de status das sessões" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 px-md py-sm flex flex-wrap items-center gap-md shadow-sm">
        <span class="font-label text-label-sm text-on-surface-variant">Legenda:</span>
        <span class="inline-flex items-center gap-xs font-body text-body-sm text-on-surface">
          <span class="w-3 h-3 rounded-sm bg-primary-container border border-primary/40"></span>
          <span>Agendada / Confirmada</span>
        </span>
        <span class="inline-flex items-center gap-xs font-body text-body-sm text-on-surface">
          <span class="w-3 h-3 rounded-sm bg-secondary-container border border-secondary/40"></span>
          <span>Atendida (Prontuário OK)</span>
        </span>
        <span class="inline-flex items-center gap-xs font-body text-body-sm text-on-surface">
          <span class="w-3 h-3 rounded-sm bg-warning-container border border-warning/40"></span>
          <span>Sem Registro de Prontuário (Alerta)</span>
        </span>
        <span class="inline-flex items-center gap-xs font-body text-body-sm text-on-surface">
          <span class="w-3 h-3 rounded-sm bg-surface-variant border border-outline/40"></span>
          <span>Horário Bloqueado / Recorrência</span>
        </span>
      </section>

      <div id="view-week">
      @php
        $weekDays = [];
        for ($i = 0; $i < 6; $i++) { $weekDays[] = $from->copy()->addDays($i); }
        $weekSlots = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00'];
        $dayNames = ['Segunda','Terca','Quarta','Quinta','Sexta','Sabado'];
        $byDayHour = [];
        foreach (($appointments ?? []) as $a) {
            $d = $a->starts_at->toDateString();
            $h = $a->starts_at->format('H:00');
            $byDayHour[$d][$h][] = $a;
        }
      @endphp
      <section aria-label="Grade horaria semanal" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-x-auto">
        <div class="min-w-[840px]">
          <div class="grid grid-cols-7 border-b border-outline-variant/60 bg-surface-container-low/60">
            <div class="px-sm py-md font-label text-label-sm text-on-surface-variant text-center border-r border-outline-variant/40">Horario</div>
            @foreach($weekDays as $day)
              <div class="px-sm py-md text-center border-r border-outline-variant/40">
                <span class="font-label text-label-sm text-on-surface block">{{ $dayNames[$day->dayOfWeekIso - 1] ?? $day->format('D') }}</span>
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $day->format('d/m') }}</span>
              </div>
            @endforeach
          </div>
          <div class="divide-y divide-outline-variant/40">
            @foreach($weekSlots as $slot)
              <div class="grid grid-cols-7 min-h-[60px]">
                <div class="px-sm py-sm font-mono text-mono-sm text-on-surface-variant text-center border-r border-outline-variant/40 tabular-nums">{{ $slot }}</div>
                @foreach($weekDays as $day)
                  <div class="p-xs border-r border-outline-variant/40">
                    @foreach($byDayHour[$day->toDateString()][$slot] ?? [] as $a)
                      <div class="session-block h-full rounded-lg bg-primary-container text-on-primary-container p-xs flex flex-col justify-between" data-modality="{{ ucfirst($a->modality ?? 'Presencial') }}">
                        <span class="font-label text-label-sm">{{ $a->patient_label ?? 'Agendamento' }}</span>
                        <span class="font-body text-body-sm">{{ $a->status ?? '' }}</span>
                        @if(!empty($a->patient_id))
                          <a href="/prontuario/{{ $a->patient_id }}?appointment={{ $a->id }}&date={{ $a->starts_at ? $a->starts_at->toDateString() : '' }}" class="font-label text-label-sm underline">Ver sessão</a>
                        @endif
                      </div>
                    @endforeach
                  </div>
                @endforeach
              </div>
            @endforeach
          </div>
        </div>
      </section>
    </div>

<div id="view-day" class="hidden bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm mb-md">
          <h2 id="day-title" class="font-headline text-headline-sm text-on-surface">Agenda do Dia</h2>
          <div class="inline-flex items-center gap-xs rounded-lg bg-surface-container-low border border-outline-variant/60 px-sm py-xs">
            <button id="prev-day-btn" type="button" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant"><span class="material-symbols-outlined">chevron_left</span></button>
            <input id="day-date-input" type="date" class="bg-transparent border-0 font-mono text-mono-sm text-on-surface tabular-nums focus:outline-none">
            <button id="next-day-btn" type="button" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant"><span class="material-symbols-outlined">chevron_right</span></button>
          </div>
        </div>
        <div id="day-appointments" class="flex flex-col gap-sm"></div>
      </div>

      <div id="view-month" class="hidden bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg">
        <div class="flex items-center justify-between mb-md">
          <button id="prev-month-btn" type="button" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant"><span class="material-symbols-outlined">chevron_left</span></button>
          <h2 id="month-title" class="font-headline text-headline-sm text-on-surface"></h2>
          <button id="next-month-btn" type="button" class="p-xs rounded hover:bg-surface-container-low text-on-surface-variant"><span class="material-symbols-outlined">chevron_right</span></button>
        </div>
        <div class="grid grid-cols-7 gap-xs mb-xs text-center font-label text-label-sm text-on-surface-variant">
          <span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sáb</span><span>Dom</span>
        </div>
        <div id="month-grid" class="grid grid-cols-7 gap-xs"></div>
      </div>

    </main>

    </div>

  </div>

  <!-- 3. Modal de Agendamento / Detalhes da Sessão -->
  <div id="schedule-modal" role="dialog" aria-modal="true" aria-labelledby="schedule-modal-title" class="hidden fixed inset-0 z-50 bg-on-surface/50 flex items-center justify-center p-md overflow-y-auto">
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/60 shadow-lg w-full max-w-xl overflow-hidden my-auto">

      <header class="px-lg py-md border-b border-outline-variant/50 flex items-center justify-between gap-md">
        <h2 id="schedule-modal-title" class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Agendar Sessão Clínica</h2>
        <button id="close-schedule-btn" type="button" aria-label="Fechar modal" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface-container-low">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="schedule-form" class="p-lg flex flex-col gap-md">

        <div class="flex flex-col gap-xs">
          <label for="sched-patient" class="font-label text-label-sm text-on-surface">Paciente</label>
          <select id="sched-patient" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
            @foreach(($patients ?? []) as $patient)
              <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->display_code }})</option>
            @endforeach
          </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm">
          <div class="flex flex-col gap-xs">
            <label for="sched-date" class="font-label text-label-sm text-on-surface">Data</label>
            <input id="sched-date" type="date" value="2026-12-04" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
          </div>
          <div class="flex flex-col gap-xs">
            <label for="sched-start" class="font-label text-label-sm text-on-surface">Início</label>
            <input id="sched-start" type="time" value="15:00" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
          </div>
          <div class="flex flex-col gap-xs">
            <label for="sched-end" class="font-label text-label-sm text-on-surface">Fim</label>
            <input id="sched-end" type="time" value="15:50" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-sm">
          <div class="flex flex-col gap-xs">
            <label for="sched-modality" class="font-label text-label-sm text-on-surface">Modalidade</label>
            <select id="sched-modality" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface px-sm py-xs focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="Online" selected>Sala de Vídeo Online</option>
              <option value="Presencial">Presencial (Consultório)</option>
            </select>
          </div>
          <div class="flex flex-col gap-xs">
            <label for="sched-price" class="font-label text-label-sm text-on-surface">Valor da Sessão (R$)</label>
            <input id="sched-price" type="text" value="150,00" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-mono text-mono-sm text-on-surface px-sm py-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-primary">
          </div>
        </div>

        <!-- Seção de Lembrete Automático (LGPD & Sigilo) -->
        <section class="rounded-xl bg-secondary-container/40 border border-secondary/30 p-md flex flex-col gap-sm">
          <label class="flex items-center gap-sm cursor-pointer">
            <input id="reminder-checkbox" type="checkbox" checked class="w-4 h-4 rounded text-secondary border-outline focus:ring-secondary">
            <span class="font-label text-label-lg text-on-surface">Enviar Lembrete por E-mail / WhatsApp</span>
          </label>
          <p class="font-body text-body-sm text-on-secondary-container flex items-center gap-xs">
            <span class="material-symbols-outlined text-label-sm" aria-hidden="true">shield_lock</span>
            <span>Aviso de sigilo (LGPD): sem mencionar &#34;psicologia&#34; ou &#34;terapia&#34;.</span>
          </p>
          <div class="rounded-lg bg-surface-container-lowest border border-outline-variant/60 p-sm">
            <p id="neutral-preview" class="font-body text-body-md text-on-surface italic">
              &#34;Olá Ana, confirmamos seu compromisso agendado para amanhã, 04/12/2026 às 15:00.&#34;
            </p>
          </div>
        </section>

        <footer class="pt-sm border-t border-outline-variant/50 flex items-center justify-end gap-sm">
          <button id="cancel-schedule-btn" type="button" class="px-md py-sm rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low font-label text-label-lg">Cancelar</button>
          <button type="submit" class="px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container font-label text-label-lg">Confirmar Agendamento</button>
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

      var modal = document.getElementById('schedule-modal');
      var openBtn = document.getElementById('open-schedule-btn');
      var closeBtn = document.getElementById('close-schedule-btn');
      var cancelBtn = document.getElementById('cancel-schedule-btn');
      var form = document.getElementById('schedule-form');

      function openModal() { if (modal) modal.classList.remove('hidden'); }
      function closeModal() { if (modal) modal.classList.add('hidden'); }

      if (openBtn) openBtn.addEventListener('click', openModal);
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
      if (modal) {
        modal.addEventListener('click', function (e) {
          if (e.target === modal) closeModal();
        });
      }
      if (form) {
        form.addEventListener('submit', async function (e) {
          e.preventDefault();
          var patientId = document.getElementById('sched-patient') ? document.getElementById('sched-patient').value : '';
          var date = document.getElementById('sched-date') ? document.getElementById('sched-date').value : '';
          var startTime = document.getElementById('sched-start') ? document.getElementById('sched-start').value : '';
          var endTime = document.getElementById('sched-end') ? document.getElementById('sched-end').value : '';
          var modalityRaw = document.getElementById('sched-modality') ? document.getElementById('sched-modality').value : 'Presencial';
          var modality = modalityRaw === 'Online' ? 'online' : 'presencial';
          var priceRaw = document.getElementById('sched-price') ? document.getElementById('sched-price').value : '';
          var price = priceRaw.replace(',', '.').trim();
          var reminder = document.getElementById('reminder-checkbox') && document.getElementById('reminder-checkbox').checked ? 'email' : 'none';

          var csrf = document.querySelector('meta[name="csrf-token"]');
          var headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
          if (csrf) headers['X-CSRF-TOKEN'] = csrf.getAttribute('content');

          try {
            var res = await fetch('/ajax/appointments', {
              method: 'POST',
              headers: headers,
              body: JSON.stringify({
                patient_id: patientId,
                date: date,
                start_time: startTime,
                end_time: endTime,
                modality: modality,
                price: price || null,
                reminder_channel: reminder,
              }),
            });
            var data = await res.json();
            if (res.ok && data.success) {
              closeModal();
              window.location.reload();
            } else {
              alert((data && data.message) ? data.message : 'Não foi possível agendar.');
            }
          } catch (err) {
            alert('Erro de comunicação ao agendar.');
          }
        });
      }

      var patSelect = document.getElementById('sched-patient');
      var dateInput = document.getElementById('sched-date');
      var startInput = document.getElementById('sched-start');
      var preview = document.getElementById('neutral-preview');

      function updatePreview() {
        if (!preview) return;
        var name = patSelect ? patSelect.value : 'Ana';
        var rawDate = dateInput ? dateInput.value : '2026-12-04';
        var parts = rawDate.split('-');
        var formattedDate = parts.length === 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : rawDate;
        var time = startInput ? startInput.value : '15:00';
        preview.textContent = '"Olá ' + name + ', confirmamos seu compromisso agendado para amanhã, ' + formattedDate + ' às ' + time + '."';
      }

      if (patSelect) patSelect.addEventListener('change', updatePreview);
      if (dateInput) dateInput.addEventListener('change', updatePreview);
      if (startInput) startInput.addEventListener('change', updatePreview);

      var modFilter = document.getElementById('modality-filter');
      var blocks = document.querySelectorAll('.session-block');
      if (modFilter) {
        modFilter.addEventListener('change', function () {
          var val = modFilter.value;
          blocks.forEach(function (b) {
            var m = b.getAttribute('data-modality');
            b.classList.toggle('opacity-25', val !== 'all' && m !== val);
          });
        });
      }

      var viewBtns = document.querySelectorAll('.view-btn');
      var viewWeek = document.getElementById('view-week');
      var viewDay = document.getElementById('view-day');
      var viewMonth = document.getElementById('view-month');
      var currentView = 'week';
      var monthCursor = new Date();

      function setActiveViewBtn(view) {
        viewBtns.forEach(function (b) {
          var isActive = b.getAttribute('data-view') === view;
          b.classList.toggle('bg-primary-container', isActive);
          b.classList.toggle('text-on-primary-container', isActive);
          b.classList.toggle('text-on-surface-variant', !isActive);
        });
      }

      function switchView(view) {
        currentView = view;
        if (viewWeek) viewWeek.classList.toggle('hidden', view !== 'week');
        if (viewDay) viewDay.classList.toggle('hidden', view !== 'day');
        if (viewMonth) viewMonth.classList.toggle('hidden', view !== 'month');
        setActiveViewBtn(view);
        if (view === 'day') {
          var dayInput0 = document.getElementById('day-date-input');
          if (dayInput0 && !dayInput0.value) {
            dayInput0.value = new Date().toISOString().slice(0, 10);
          }
          loadDay(dayInput0 && dayInput0.value ? dayInput0.value : new Date().toISOString().slice(0, 10));
        }
        if (view === 'month') {
          loadMonth(monthCursor.getFullYear(), monthCursor.getMonth());
        }
      }

      viewBtns.forEach(function (b) {
        b.addEventListener('click', function () { switchView(b.getAttribute('data-view')); });
      });
      setActiveViewBtn('week');

      function loadDay(dateStr) {
        var container = document.getElementById('day-appointments');
        var title = document.getElementById('day-title');
        var dayInput = document.getElementById('day-date-input');
        if (dayInput) dayInput.value = dateStr;
        if (title) {
          var d = new Date(dateStr + 'T00:00:00');
          title.textContent = 'Agenda do Dia — ' + d.toLocaleDateString('pt-BR', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        }
        if (!container) return;
        container.innerHTML = '<p class="text-on-surface-variant">Carregando...</p>';
        fetch('/ajax/appointments?from=' + encodeURIComponent(dateStr) + '&to=' + encodeURIComponent(dateStr))
          .then(function (r) { return r.json(); })
          .then(function (data) {
            container.innerHTML = '';
            var items = (data && data.data) ? data.data : [];
            items.sort(function (a, b) { return (a.starts_at || '').localeCompare(b.starts_at || ''); });
            if (!items.length) {
              container.innerHTML = '<div class="rounded-lg border border-dashed border-outline-variant/60 p-lg text-center text-on-surface-variant">Nenhum agendamento para este dia.</div>';
              return;
            }
            items.forEach(function (a) {
              var card = document.createElement('div');
              card.className = 'rounded-xl border border-outline-variant/60 bg-surface-container-lowest p-md flex flex-col sm:flex-row sm:items-center gap-sm shadow-sm';
              var time = (a.starts_at || '').slice(11, 16);
              var endt = (a.ends_at || '').slice(11, 16);
              var timeEl = document.createElement('div');
              timeEl.className = 'font-mono text-mono-md text-on-surface tabular-nums shrink-0 w-20';
              timeEl.textContent = time + (endt ? ' – ' + endt : '');
              card.appendChild(timeEl);

              var info = document.createElement('div');
              info.className = 'flex-1 flex flex-col gap-xs';
              var name = document.createElement('span');
              name.className = 'font-label text-label-lg text-on-surface';
              name.textContent = a.patient_label || 'Bloqueio / Recorrência';
              info.appendChild(name);
              var meta = document.createElement('span');
              meta.className = 'font-body text-body-sm text-on-surface-variant';
              meta.textContent = (a.modality || '') + ' · ' + (a.status || '');
              info.appendChild(meta);
              card.appendChild(info);

              if (a.patient_id) {
                var link = document.createElement('a');
                link.href = '/prontuario/' + a.patient_id + '?appointment=' + a.id + '&date=' + (a.starts_at || '').slice(0, 10);
                link.className = 'inline-flex items-center justify-center px-md py-xs rounded-lg bg-primary text-on-primary font-label text-label-sm hover:bg-on-primary-container shrink-0';
                link.textContent = 'Ver sessão';
                card.appendChild(link);
              }
              container.appendChild(card);
            });
          })
          .catch(function () { container.innerHTML = '<p class="text-on-surface-variant">Erro ao carregar.</p>'; });
      }

      function loadMonth(year, month) {
        var title = document.getElementById('month-title');
        if (title) {
          title.textContent = new Date(year, month, 1).toLocaleString('pt-BR', { month: 'long', year: 'numeric' });
        }
        var first = new Date(year, month, 1);
        var last = new Date(year, month + 1, 0);
        var from = first.toISOString().slice(0, 10);
        var to = last.toISOString().slice(0, 10);
        var grid = document.getElementById('month-grid');
        if (grid) grid.innerHTML = '';
        fetch('/ajax/appointments?from=' + encodeURIComponent(from) + '&to=' + encodeURIComponent(to))
          .then(function (r) { return r.json(); })
          .then(function (data) {
            var items = (data && data.data) ? data.data : [];
            var byDate = {};
            items.forEach(function (a) {
              var d = (a.starts_at || '').slice(0, 10);
              if (!byDate[d]) byDate[d] = [];
              byDate[d].push(a);
            });
            var startDay = (first.getDay() + 6) % 7;
            var daysInMonth = last.getDate();
            if (!grid) return;
            for (var i = 0; i < startDay; i++) {
              var empty = document.createElement('div');
              empty.className = 'p-xs';
              grid.appendChild(empty);
            }
            for (var day = 1; day <= daysInMonth; day++) {
              var dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
              var cell = document.createElement('button');
              cell.type = 'button';
              cell.className = 'rounded-lg border border-outline-variant/40 p-xs min-h-[60px] text-left hover:bg-surface-container-low';
              var count = (byDate[dateStr] || []).length;
              cell.innerHTML = '<span class="font-mono text-mono-sm tabular-nums">' + day + '</span>' +
                (count ? '<span class="block mt-xs text-xs text-primary font-label">' + count + ' agend.</span>' : '');
              cell.addEventListener('click', (function (ds) {
                return function () { loadDay(ds); switchView('day'); };
              })(dateStr));
              grid.appendChild(cell);
            }
          })
          .catch(function () { if (grid) grid.innerHTML = '<p class="text-on-surface-variant">Erro ao carregar.</p>'; });
      }

      var prevMonthBtn = document.getElementById('prev-month-btn');
      var nextMonthBtn = document.getElementById('next-month-btn');
      if (prevMonthBtn) prevMonthBtn.addEventListener('click', function () {
        monthCursor.setMonth(monthCursor.getMonth() - 1);
        loadMonth(monthCursor.getFullYear(), monthCursor.getMonth());
      });
      if (nextMonthBtn) nextMonthBtn.addEventListener('click', function () {
        monthCursor.setMonth(monthCursor.getMonth() + 1);
        loadMonth(monthCursor.getFullYear(), monthCursor.getMonth());
      });

      var prevDayBtn = document.getElementById('prev-day-btn');
      var nextDayBtn = document.getElementById('next-day-btn');
      var dayDateInput = document.getElementById('day-date-input');
      if (prevDayBtn) prevDayBtn.addEventListener('click', function () {
        if (!dayDateInput || !dayDateInput.value) return;
        var d = new Date(dayDateInput.value + 'T00:00:00');
        d.setDate(d.getDate() - 1);
        loadDay(d.toISOString().slice(0, 10));
      });
      if (nextDayBtn) nextDayBtn.addEventListener('click', function () {
        if (!dayDateInput || !dayDateInput.value) return;
        var d = new Date(dayDateInput.value + 'T00:00:00');
        d.setDate(d.getDate() + 1);
        loadDay(d.toISOString().slice(0, 10));
      });
      if (dayDateInput) dayDateInput.addEventListener('change', function () {
        if (dayDateInput.value) loadDay(dayDateInput.value);
      });

      function navigateWeek(offset) {
        var base = (window.AGENDA_INITIAL && window.AGENDA_INITIAL.from) ? window.AGENDA_INITIAL.from : new Date().toISOString().slice(0, 10);
        var d = new Date(base + 'T00:00:00');
        d.setDate(d.getDate() + (offset * 7));
        var y = d.getFullYear();
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var day = String(d.getDate()).padStart(2, '0');
        window.location.href = '/agenda?week=' + y + '-' + m + '-' + day;
      }

      var prevBtn = document.getElementById('prev-week-btn');
      var nextBtn = document.getElementById('next-week-btn');
      if (prevBtn) prevBtn.addEventListener('click', function () { navigateWeek(-1); });
      if (nextBtn) nextBtn.addEventListener('click', function () { navigateWeek(1); });

      (async function () {
        try {
          var res = await fetch('/carreira/profile', { headers: { 'Accept': 'application/json' } });
          if (!res.ok) return;
          var data = await res.json();
          if (data.calculated_session_price) {
            var priceInput = document.getElementById('sched-price');
            if (priceInput) priceInput.value = String(data.calculated_session_price).replace('.', ',');
          }
        } catch (e) {}
      })();
    })();
  </script>



<script>
  window.AGENDA_INITIAL = {!! json_encode([
    'from' => isset($from) ? $from->toDateString() : now()->startOfWeek()->toDateString(),
    'to' => isset($to) ? $to->toDateString() : now()->endOfWeek()->toDateString(),
    'appointments' => $appointmentData ?? [],
    'patients' => $patientData ?? [],
  ]) !!};
</script>
</body></html>