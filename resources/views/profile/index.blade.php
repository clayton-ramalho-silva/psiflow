<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil — PsiFlow</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Sometype+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-background text-on-background font-body antialiased">

  <div class="min-h-[1024px] flex bg-background text-on-background" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-on-surface/30 hidden lg:hidden" aria-hidden="true"></div>

    <aside id="app-sidebar" data-collapsed="false" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:self-start min-h-[1024px] bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-all duration-state-change ease-state-change shrink-0">
      <div class="px-md py-md border-b border-outline-variant/60 flex items-center justify-between gap-sm">
        <a href="#" class="flex items-center gap-sm min-w-0">
          <span class="w-9 h-9 rounded-xl bg-primary text-on-primary inline-flex items-center justify-center shadow-sm shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-headline-sm">psychology</span>
          </span>
          <span class="sidebar-label font-headline text-title-md text-on-surface truncate">{{ $appName }}</span>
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
          <span class="sidebar-label truncate">Início</span>
        </a>
        <a href="{{ route('patients.index') }}" title="Pacientes" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">group</span>
          <span class="sidebar-label truncate">Pacientes</span>
        </a>
        <a href="{{ route('agenda.index') }}" title="Agenda" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
          <span class="sidebar-label truncate">Agenda</span>
        </a>
        <a href="{{ route('finance.index') }}" title="Financeiro" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">payments</span>
          <span class="sidebar-label truncate">Financeiro</span>
        </a>
        <a href="{{ route('documents.index') }}" title="Documentos" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">description</span>
          <span class="sidebar-label truncate">Documentos</span>
        </a>
        <a href="{{ route('career.index') }}" title="Carreira" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">work</span>
          <span class="sidebar-label truncate">Carreira</span>
        </a>
        <a href="{{ route('profile.index') }}" aria-current="page" title="Perfil" class="sidebar-link flex items-center gap-sm px-sm py-sm rounded-lg bg-primary-container text-on-primary-container font-label text-label-lg transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
          <span class="sidebar-label truncate">Perfil</span>
        </a>
      </nav>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
      <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant/60">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-sm sm:py-md flex items-center justify-between gap-sm">
          <div class="flex items-center gap-sm min-w-0">
            <button id="sidebar-toggle-btn" type="button" aria-label="Alternar menu lateral" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change ease-state-change shrink-0">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>
            <div class="flex items-center gap-sm min-w-0">
              @if($user->photo_path)
                <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto de perfil" class="w-9 h-9 rounded-full object-cover border border-outline-variant shrink-0">
              @else
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAYZpxYy980oojC0hhvj_t-2_ziVYHa71gtxZzJ4xyEPlzq4csQSCwPaA7N8bay3oSTqlab7HmoLYn7f96xAvvkiV5dtZ1XRmAjo1DcKwO5PBlnKQpBl69oNMaZThcdIYqIG4u-ofEOZ_j9sZ8_rQi_wr6boQ7jponDNdqvA9HmRE6S-slUvj1ALDYiSzbqSKNnbiGGadV0u7NyQiIGdKiHJ7sxevGUJ6_ZBnrvo2GI5-UHrKgQP0mt" alt="Foto de perfil" class="w-9 h-9 rounded-full object-cover border border-outline-variant shrink-0">
              @endif
              <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-on-surface leading-tight truncate">{{ auth()->user()?->name ?? 'Usuário' }}</span>
                <span class="font-body text-body-sm text-on-surface-variant truncate hidden sm:inline">
                  {{ ($t = \App\Models\Tenant::find(session('tenant_id') ?? auth()->user()?->tenant_id))?->name ?? 'Tenant' }}@if(!empty($t?->profile_type)) · {{ $t->profile_type }}@endif @if(auth()->user()?->crp_number) · CRP {{ auth()->user()->crp_number }}@endif
                </span>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-sm shrink-0">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="px-md py-sm rounded-lg bg-error text-on-error font-label text-label-sm">Sair</button>
            </form>
          </div>
        </div>
      </header>

      <main class="flex-1 max-w-7xl w-full mx-auto px-md sm:px-lg py-lg flex flex-col gap-lg">
        @if(session('status'))
          <div class="rounded-lg bg-secondary-container text-on-secondary-container px-md py-sm">{{ session('status') }}</div>
        @endif

        <section class="flex flex-col gap-xs">
          <h1 class="font-headline text-headline-lg text-on-surface">Perfil do Profissional</h1>
          <p class="font-body text-body-md text-on-surface-variant">Gerencie suas informações, senha e foto.</p>
        </section>

        <!-- Foto -->
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-lg flex flex-col gap-md">
          <h2 class="font-headline text-headline-sm text-on-surface">Foto</h2>
          <div class="flex items-center gap-md">
            @if($user->photo_path)
              <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto" class="w-20 h-20 rounded-full object-cover border border-outline-variant">
            @else
              <div class="w-20 h-20 rounded-full bg-surface-container-low flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-sm text-on-surface-variant">person</span>
              </div>
            @endif
            <div class="flex flex-col gap-sm">
              <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="flex items-center gap-sm">
                @csrf
                <input type="file" name="photo" accept="image/*" class="font-body text-body-sm">
                <button type="submit" class="px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-sm">Enviar Foto</button>
              </form>
              @if($user->photo_path)
                <form method="POST" action="{{ route('profile.photo.destroy') }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error hover:underline">Remover Foto</button>
                </form>
              @endif
            </div>
          </div>
        </section>

        <!-- Informações -->
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-lg flex flex-col gap-md">
          <h2 class="font-headline text-headline-sm text-on-surface">Informações</h2>
          <form method="POST" action="{{ route('profile.info') }}" class="flex flex-col gap-md">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">Nome</label>
              <input name="name" value="{{ old('name', $user->name) }}" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
            </div>
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">E-mail</label>
              <input name="email" type="email" value="{{ old('email', $user->email) }}" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
            </div>
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">CRP</label>
              <input name="crp_number" value="{{ old('crp_number', $user->crp_number) }}" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
            </div>
            <button type="submit" class="self-start px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-sm">Salvar Informações</button>
          </form>
        </section>

        <!-- Senha -->
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-lg flex flex-col gap-md">
          <h2 class="font-headline text-headline-sm text-on-surface">Senha</h2>
          <form method="POST" action="{{ route('profile.password') }}" class="flex flex-col gap-md">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">Senha Atual</label>
              <input name="current_password" type="password" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
              @error('current_password')<span class="text-error text-body-sm">{{ $message }}</span>@enderror
            </div>
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">Nova Senha</label>
              <input name="password" type="password" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
            </div>
            <div class="flex flex-col gap-xs">
              <label class="font-label text-label-sm text-on-surface">Confirmar Nova Senha</label>
              <input name="password_confirmation" type="password" class="rounded-lg bg-surface-container-low/60 border border-outline-variant/80 px-sm py-xs">
            </div>
            <button type="submit" class="self-start px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-sm">Atualizar Senha</button>
          </form>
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
    })();
  </script>
</body></html>
