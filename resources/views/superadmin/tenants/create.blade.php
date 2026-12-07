<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro e Edição de Tenant (SuperAdmin) — PsiFlow</title>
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
            <span class="font-headline text-title-md text-on-surface leading-tight truncate" data-design-text-token="title-md">PsiFlow</span>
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
        <a href="{{ route('superadmin.tenants.index') }}" aria-current="page" title="Clínicas &amp; Tenants" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Clínicas &amp; Tenants</span>
        </a>
        <a href="#" title="Planos &amp; Assinaturas" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">workspace_premium</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Planos &amp; Assinaturas</span>
        </a>
        <a href="#" title="Auditoria LGPD" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">shield_lock</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Auditoria LGPD</span>
        </a>
        <a href="#" title="Logs &amp; Segurança" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">monitoring</span>
          <span class="sidebar-label truncate" data-design-text-token="label-lg">Logs &amp; Segurança</span>
        </a>
        <a href="#" title="Configurações" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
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

        <!-- Breadcrumb + Alternador Create / Edit -->
        <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div class="flex flex-col gap-xs">
            <a href="{{ route('superadmin.tenants.index') }}" class="inline-flex items-center gap-xs font-label text-label-sm text-primary hover:underline self-start">
              <span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_back</span>
              <span data-design-text-token="label-sm">Voltar para Clínicas &amp; Tenants</span>
            </a>
            <h1 id="form-page-title" class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
              Provisionar Novo Tenant
            </h1>
            <p id="form-page-subtitle" class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Configure o ambiente isolado, valide o registro no CRP e defina o plano da clínica ou profissional.
            </p>
          </div>

          <!-- Seletor de Modo (Criar / Editar) -->
          <div class="inline-flex p-xs rounded-xl bg-surface-container-low border border-outline-variant/60 self-start sm:self-auto shrink-0" role="group" aria-label="Alternar modo do formulário">
            <button id="mode-create-btn" type="button" class="px-md py-xs rounded-lg bg-primary text-on-primary font-label text-label-sm transition-colors duration-state-change ease-state-change">
              Novo Tenant
            </button>
            <button id="mode-edit-btn" type="button" class="px-md py-xs rounded-lg text-on-surface-variant hover:text-on-surface font-label text-label-sm transition-colors duration-state-change ease-state-change">
              Editar Existente
            </button>
          </div>
        </section>

        <!-- Formulário + Resumo -->
        <form id="tenant-form" method="POST" action="{{ route('superadmin.tenants.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
          @csrf
          @if ($errors->any())
          <div class="lg:col-span-12 p-md rounded-lg bg-error-container text-on-error-container">
            <ul class="list-disc pl-md">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          <!-- Coluna Esquerda: Seções do Formulário (8 cols) -->
          <div class="lg:col-span-8 flex flex-col gap-lg">

            <!-- 1. Dados do Tenant & Subdomínio -->
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <header class="pb-sm border-b border-outline-variant/40 flex items-center justify-between gap-sm">
                <div class="flex flex-col gap-xs">
                  <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">1. Identificação do Tenant</h2>
                  <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Dados cadastrais e endereço exclusivo de acesso na plataforma.</p>
                </div>
                <span id="tenant-id-badge" class="hidden px-sm py-xs rounded-full bg-surface-container font-mono text-mono-sm text-on-surface tabular-nums">ID: TNT-0142</span>
              </header>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                  <label for="clinic-name" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Nome da Clínica ou Consultório</label>
                  <input id="clinic-name" name="name" type="text" value="{{ old('name') }}" placeholder="Ex.: Clínica Espaço Ser ou Consultório Dra. Ana Lima" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="tenant-type" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Tipo de Operação</label>
                  <select id="tenant-type" name="operation_type" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="individual">Consultório Individual (PF)</option>
                    <option value="clinica">Clínica Multi-Profissional (PJ)</option>
                  </select>
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="tenant-doc" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">CPF ou CNPJ</label>
                  <input id="tenant-doc" name="document" type="text" value="{{ old('document') }}" placeholder="00.000.000/0001-00" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-mono text-mono-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                  <label for="tenant-slug" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Subdomínio PsiFlow</label>
                  <div class="flex rounded-lg border border-outline-variant overflow-hidden focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                    <input id="tenant-slug" name="slug" type="text" value="{{ old('slug') }}" placeholder="nome-da-clinica" class="flex-1 min-w-0 px-md py-sm border-0 bg-surface text-on-surface font-mono text-mono-sm focus:ring-0">
                    <span class="px-md py-sm bg-surface-container-low border-l border-outline-variant font-mono text-mono-sm text-on-surface-variant shrink-0">.psiflow.com.br</span>
                  </div>
                </div>
              </div>
            </section>

            <!-- 2. Responsável Técnico & CRP -->
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <header class="pb-sm border-b border-outline-variant/40">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">2. Responsável Técnico &amp; Registro CFP</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Credenciais do administrador principal e validação no Conselho Regional de Psicologia.</p>
              </header>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                  <label for="resp-name" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Nome do(a) Psicólogo(a) Responsável</label>
                  <input id="resp-name" name="admin_name" type="text" value="{{ old('admin_name') }}" placeholder="Ex.: Dra. Mariana Vasconcelos" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="resp-email" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">E-mail de Acesso (Admin)</label>
                  <input id="resp-email" name="admin_email" type="email" value="{{ old('admin_email') }}" placeholder="contato@clinica.com.br" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="resp-crp" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Número do CRP</label>
                  <input id="resp-crp" name="crp_number" type="text" value="{{ old('crp_number') }}" placeholder="06/148920" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-mono text-mono-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="crp-status" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Status de Validação CRP</label>
                  <select id="crp-status" name="crp_status" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="pendente">Aguardando Conferência CFP</option>
                    <option value="validado">Validado e Ativo</option>
                    <option value="bloqueado">Irregular / Bloqueado</option>
                  </select>
                </div>
                <div class="flex flex-col gap-xs">
                  <label for="profile-type" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Perfil Profissional (CRP)</label>
                  <select id="profile-type" name="profile_type" required class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="psicologa" @selected(old('profile_type') === 'psicologa')>Psicóloga</option>
                    <option value="psicanalista" @selected(old('profile_type') === 'psicanalista')>Psicanalista</option>
                  </select>
                </div>
              </div>
            </section>

            <!-- 3. Plano, Limites & Faturamento -->
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <header class="pb-sm border-b border-outline-variant/40">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">3. Plano &amp; Limites do Ambiente</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Defina o pacote de assinatura, capacidade de profissionais e ciclo de faturamento.</p>
              </header>

              <!-- Seleção de Plano (Radio Cards) -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm" role="radiogroup" aria-label="Plano de assinatura">
                <label class="plan-card cursor-pointer rounded-xl border border-outline-variant p-md flex flex-col gap-xs hover:bg-surface-container-low/50 transition-colors duration-state-change ease-state-change">
                  <div class="flex items-center justify-between gap-xs">
                    <span class="font-title text-title-md text-on-surface">Semente</span>
                    <input type="radio" name="plan" value="semente" @checked(old('plan', 'profissional') === 'semente') class="text-primary focus:ring-primary">
                  </div>
                  <span class="font-mono text-mono-sm text-secondary tabular-nums">R$ 0,00/mês</span>
                  <span class="font-body text-body-sm text-on-surface-variant">Até 3 pacientes · 1 prof.</span>
                </label>

                <label class="plan-card cursor-pointer rounded-xl border-2 border-primary bg-primary-container/30 p-md flex flex-col gap-xs transition-colors duration-state-change ease-state-change">
                  <div class="flex items-center justify-between gap-xs">
                    <span class="font-title text-title-md text-on-surface">Profissional</span>
                    <input type="radio" name="plan" value="profissional" @checked(old('plan', 'profissional') === 'profissional') class="text-primary focus:ring-primary">
                  </div>
                  <span class="font-mono text-mono-sm text-primary tabular-nums">R$ 129,00/mês</span>
                  <span class="font-body text-body-sm text-on-surface-variant">Até 30 pacientes · 1 prof.</span>
                </label>

                <label class="plan-card cursor-pointer rounded-xl border border-outline-variant p-md flex flex-col gap-xs hover:bg-surface-container-low/50 transition-colors duration-state-change ease-state-change">
                  <div class="flex items-center justify-between gap-xs">
                    <span class="font-title text-title-md text-on-surface">Clínica</span>
                    <input type="radio" name="plan" value="clinica" @checked(old('plan', 'profissional') === 'clinica') class="text-primary focus:ring-primary">
                  </div>
                  <span class="font-mono text-mono-sm text-tertiary tabular-nums">R$ 299,00/mês</span>
                  <span class="font-body text-body-sm text-on-surface-variant">Ilimitado · até 15 prof.</span>
                </label>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
                <div class="flex flex-col gap-xs">
                  <label for="limit-prof" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Limite de Profissionais</label>
                  <input id="limit-prof" name="limit_professionals" type="number" min="1" value="{{ old('limit_professionals', '1') }}" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-mono text-mono-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="billing-cycle" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Ciclo de Cobrança</label>
                  <select id="billing-cycle" name="billing_cycle" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="mensal">Mensal</option>
                    <option value="anual">Anual (-15%)</option>
                  </select>
                </div>

                <div class="flex flex-col gap-xs">
                  <label for="billing-day" class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">Dia de Vencimento</label>
                  <select id="billing-day" name="billing_day" class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="05">Todo dia 05</option>
                    <option value="10" selected>Todo dia 10</option>
                    <option value="15">Todo dia 15</option>
                  </select>
                </div>
              </div>
            </section>

            <!-- 4. Conformidade LGPD & Módulos -->
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
              <header class="pb-sm border-b border-outline-variant/40">
                <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">4. Conformidade LGPD &amp; Módulos</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Controles de sigilo clínico e recursos regulatórios liberados para este tenant.</p>
              </header>

              <div class="flex flex-col gap-sm">
                <label class="flex items-center justify-between gap-md p-sm rounded-lg bg-surface-container-low/50 border border-outline-variant/40">
                  <div class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Cofre de Prontuários (AES-256)</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Criptografia obrigatória conforme Resolução CFP 01/2009.</span>
                  </div>
                  <input type="checkbox" checked disabled class="rounded text-primary opacity-70 cursor-not-allowed">
                </label>

                <label class="flex items-center justify-between gap-md p-sm rounded-lg border border-outline-variant/40 cursor-pointer hover:bg-surface-container-low/30">
                  <div class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Emissão Receita Saúde</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Integração fiscal para geração de recibos psicológicos.</span>
                  </div>
                  <input type="checkbox" checked class="rounded text-primary focus:ring-primary">
                </label>

                <label class="flex items-center justify-between gap-md p-sm rounded-lg border border-outline-variant/40 cursor-pointer hover:bg-surface-container-low/30">
                  <div class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Gerador de Documentos CFP 06/2019</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Modelos de atestados, declarações e laudos psicológicos.</span>
                  </div>
                  <input type="checkbox" checked class="rounded text-primary focus:ring-primary">
                </label>
              </div>
            </section>

            <!-- Zona Crítica (Visível no modo Edição) -->
            <section id="danger-zone" class="hidden bg-error-container/30 rounded-xl border border-error/30 p-lg flex-col sm:flex-row sm:items-center justify-between gap-md">
              <div class="flex flex-col gap-xs">
                <h2 class="font-headline text-headline-sm text-error" data-design-text-token="headline-sm">Suspensão ou Encerramento</h2>
                <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Bloqueia novos logins preservando prontuários em custódia por 5 anos (CFP).</p>
              </div>
              <button type="button" class="px-md py-sm rounded-lg border border-error text-error hover:bg-error-container font-label text-label-sm shrink-0 transition-colors duration-state-change ease-state-change">
                Suspender Tenant
              </button>
            </section>

          </div>

          <!-- Coluna Direita: Resumo & Ações (4 cols) -->
          <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
            <header class="pb-sm border-b border-outline-variant/40 flex items-center justify-between gap-sm">
              <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Resumo do Tenant</h2>
              <span id="summary-mode-pill" class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Novo</span>
            </header>

            <dl class="flex flex-col gap-sm">
              <div class="flex items-center justify-between gap-sm">
                <dt class="font-body text-body-sm text-on-surface-variant">Ambiente</dt>
                <dd id="summary-slug" class="font-mono text-mono-sm text-primary truncate">novo-tenant.psiflow.com.br</dd>
              </div>
              <div class="flex items-center justify-between gap-sm">
                <dt class="font-body text-body-sm text-on-surface-variant">Plano selecionado</dt>
                <dd id="summary-plan" class="font-label text-label-lg text-on-surface">Profissional</dd>
              </div>
              <div class="flex items-center justify-between gap-sm">
                <dt class="font-body text-body-sm text-on-surface-variant">MRR estimado</dt>
                <dd id="summary-mrr" class="font-mono text-mono-sm text-on-surface tabular-nums">R$ 129,00/mês</dd>
              </div>
              <div class="flex items-center justify-between gap-sm">
                <dt class="font-body text-body-sm text-on-surface-variant">Isolamento</dt>
                <dd class="font-label text-label-sm text-secondary">Schema Dedicado + AES-256</dd>
              </div>
            </dl>

            <div class="pt-sm border-t border-outline-variant/40 flex flex-col gap-sm">
              <!-- COMPONENT: button-primary -->
              <button id="submit-tenant-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                <span id="submit-btn-label" class="font-label text-label-lg" data-design-text-token="label-lg">Provisionar Tenant</span>
              </button>

              <a href="{{ route('superadmin.tenants.index') }}" class="w-full inline-flex items-center justify-center px-md py-sm rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                Cancelar
              </a>
            </div>
          </aside>

        </form>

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

      // Create / Edit mode toggle + dynamic summary
      var modeCreateBtn = document.getElementById('mode-create-btn');
      var modeEditBtn = document.getElementById('mode-edit-btn');
      var pageTitle = document.getElementById('form-page-title');
      var pageSubtitle = document.getElementById('form-page-subtitle');
      var tenantIdBadge = document.getElementById('tenant-id-badge');
      var dangerZone = document.getElementById('danger-zone');
      var summaryModePill = document.getElementById('summary-mode-pill');
      var submitLabel = document.getElementById('submit-btn-label');

      var clinicName = document.getElementById('clinic-name');
      var tenantType = document.getElementById('tenant-type');
      var tenantDoc = document.getElementById('tenant-doc');
      var tenantSlug = document.getElementById('tenant-slug');
      var respName = document.getElementById('resp-name');
      var respEmail = document.getElementById('resp-email');
      var respCrp = document.getElementById('resp-crp');
      var crpStatus = document.getElementById('crp-status');
      var limitProf = document.getElementById('limit-prof');
      var summarySlug = document.getElementById('summary-slug');
      var summaryPlan = document.getElementById('summary-plan');
      var summaryMrr = document.getElementById('summary-mrr');
      var planRadios = document.querySelectorAll('input[name="plan"]');

      var planMeta = {
        semente: { label: 'Semente', mrr: 'R$ 0,00/mês', prof: '1' },
        profissional: { label: 'Profissional', mrr: 'R$ 129,00/mês', prof: '1' },
        clinica: { label: 'Clínica', mrr: 'R$ 299,00/mês', prof: '5' }
      };

      function updatePlanUI(val) {
        var meta = planMeta[val] || planMeta.profissional;
        if (summaryPlan) summaryPlan.textContent = meta.label;
        if (summaryMrr) summaryMrr.textContent = meta.mrr;
        if (limitProf) limitProf.value = meta.prof;
        document.querySelectorAll('.plan-card').forEach(function (card) {
          var radio = card.querySelector('input[type="radio"]');
          if (radio && radio.value === val) {
            card.classList.remove('border', 'border-outline-variant');
            card.classList.add('border-2', 'border-primary', 'bg-primary-container/30');
          } else {
            card.classList.remove('border-2', 'border-primary', 'bg-primary-container/30');
            card.classList.add('border', 'border-outline-variant');
          }
        });
      }

      planRadios.forEach(function (r) {
        r.addEventListener('change', function () {
          if (r.checked) updatePlanUI(r.value);
        });
      });

      if (tenantSlug) {
        tenantSlug.addEventListener('input', function () {
          var v = tenantSlug.value.trim() || 'novo-tenant';
          if (summarySlug) summarySlug.textContent = v + '.psiflow.com.br';
        });
      }

      function setMode(mode) {
        if (mode === 'edit') {
          modeEditBtn.classList.add('bg-primary', 'text-on-primary');
          modeEditBtn.classList.remove('text-on-surface-variant');
          modeCreateBtn.classList.remove('bg-primary', 'text-on-primary');
          modeCreateBtn.classList.add('text-on-surface-variant');

          if (pageTitle) pageTitle.textContent = 'Editar Tenant: Clínica Espaço Ser';
          if (pageSubtitle) pageSubtitle.textContent = 'Atualize dados cadastrais, status do CRP, limites de profissionais ou suspenda o acesso.';
          if (tenantIdBadge) tenantIdBadge.classList.remove('hidden');
          if (dangerZone) { dangerZone.classList.remove('hidden'); dangerZone.classList.add('flex'); }
          if (summaryModePill) summaryModePill.textContent = 'Edição';
          if (submitLabel) submitLabel.textContent = 'Salvar Alterações';

          if (clinicName) clinicName.value = 'Clínica Espaço Ser';
          if (tenantType) tenantType.value = 'clinica';
          if (tenantDoc) tenantDoc.value = '42.190.812/0001-10';
          if (tenantSlug) tenantSlug.value = 'espaco-ser';
          if (respName) respName.value = 'Dra. Mariana Vasconcelos';
          if (respEmail) respEmail.value = 'mariana@espacoser.com.br';
          if (respCrp) respCrp.value = '06/148920';
          if (crpStatus) crpStatus.value = 'validado';
          if (summarySlug) summarySlug.textContent = 'espaco-ser.psiflow.com.br';

          var clinicaRadio = document.querySelector('input[name="plan"][value="clinica"]');
          if (clinicaRadio) { clinicaRadio.checked = true; updatePlanUI('clinica'); }
        } else {
          modeCreateBtn.classList.add('bg-primary', 'text-on-primary');
          modeCreateBtn.classList.remove('text-on-surface-variant');
          modeEditBtn.classList.remove('bg-primary', 'text-on-primary');
          modeEditBtn.classList.add('text-on-surface-variant');

          if (pageTitle) pageTitle.textContent = 'Provisionar Novo Tenant';
          if (pageSubtitle) pageSubtitle.textContent = 'Configure o ambiente isolado, valide o registro no CRP e defina o plano da clínica ou profissional.';
          if (tenantIdBadge) tenantIdBadge.classList.add('hidden');
          if (dangerZone) { dangerZone.classList.add('hidden'); dangerZone.classList.remove('flex'); }
          if (summaryModePill) summaryModePill.textContent = 'Novo';
          if (submitLabel) submitLabel.textContent = 'Provisionar Tenant';

          if (clinicName) clinicName.value = '';
          if (tenantType) tenantType.value = 'individual';
          if (tenantDoc) tenantDoc.value = '';
          if (tenantSlug) tenantSlug.value = '';
          if (respName) respName.value = '';
          if (respEmail) respEmail.value = '';
          if (respCrp) respCrp.value = '';
          if (crpStatus) crpStatus.value = 'pendente';
          if (summarySlug) summarySlug.textContent = 'novo-tenant.psiflow.com.br';

          var profRadio = document.querySelector('input[name="plan"][value="profissional"]');
          if (profRadio) { profRadio.checked = true; updatePlanUI('profissional'); }
        }
      }

      if (modeCreateBtn) modeCreateBtn.addEventListener('click', function () { setMode('create'); });
      if (modeEditBtn) modeEditBtn.addEventListener('click', function () { setMode('edit'); });

    })();
  </script>



</body></html>