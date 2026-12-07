<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PsiFlow — Gestão para clínicas de psicologia</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@500;600;700&family=Sometype+Mono:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>.material-symbols-outlined{display:inline-block;vertical-align:middle;}</style>
</head>
<body class="bg-background text-on-background font-body antialiased">
  <header class="max-w-7xl mx-auto px-md sm:px-lg py-md flex items-center justify-between">
    <a href="{{ url('/') }}" class="flex items-center gap-sm">
      <span class="font-headline text-title-md text-on-surface">{{ $appName ?? 'PsiFlow' }}</span>
    </a>
    <a href="{{ route('login') }}" class="px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-lg shadow-sm hover:opacity-90 transition-opacity">Entrar</a>
  </header>

  <main>
    <section class="max-w-7xl mx-auto px-md sm:px-lg py-xl grid grid-cols-1 lg:grid-cols-2 gap-xl items-center">
      <div class="flex flex-col gap-md">
        <span class="inline-flex w-fit items-center gap-xs px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
          <span class="material-symbols-outlined text-label-sm">verified</span>
          V1 disponível
        </span>
        <h1 class="font-headline text-display-md-mobile sm:text-display-md text-on-surface">Gestão completa para clínicas e consultórios de psicologia</h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-xl">
          O PsiFlow reúne agenda, prontuário eletrônico, financeiro, documentos, carreira profissional e painel administrativo em uma única plataforma, com foco em segurança e LGPD.
        </p>
        <div class="flex flex-wrap gap-sm">
          <a href="{{ route('login') }}" class="px-lg py-sm rounded-lg bg-primary text-on-primary font-label text-label-lg shadow-sm hover:opacity-90 transition-opacity">Acessar o sistema</a>
          <a href="https://github.com/clayton-ramalho-silva/psiflow" class="px-lg py-sm rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors">Ver no GitHub</a>
        </div>
      </div>
      <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
        <div class="flex items-center justify-between">
          <span class="font-label text-label-sm text-on-surface-variant">Painel do profissional</span>
          <span class="font-mono text-mono-sm text-secondary">Hoje</span>
        </div>
        <div class="grid grid-cols-2 gap-sm">
          <div class="rounded-xl bg-surface-container-low p-md">
            <p class="font-label text-label-sm text-on-surface-variant">Pacientes</p>
            <p class="font-headline text-headline-lg text-on-surface">128</p>
          </div>
          <div class="rounded-xl bg-surface-container-low p-md">
            <p class="font-label text-label-sm text-on-surface-variant">Sessões</p>
            <p class="font-headline text-headline-lg text-on-surface">42</p>
          </div>
          <div class="rounded-xl bg-surface-container-low p-md">
            <p class="font-label text-label-sm text-on-surface-variant">Receita</p>
            <p class="font-headline text-headline-lg text-on-surface">R$ 8.420</p>
          </div>
          <div class="rounded-xl bg-surface-container-low p-md">
            <p class="font-label text-label-sm text-on-surface-variant">Documentos</p>
            <p class="font-headline text-headline-lg text-on-surface">19</p>
          </div>
        </div>
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-md sm:px-lg py-xl">
      <div class="flex flex-col gap-xs mb-lg">
        <h2 class="font-headline text-headline-lg text-on-surface">Funcionalidades</h2>
        <p class="font-body text-body-md text-on-surface-variant">Tudo o que a clínica precisa em um só lugar.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">calendar_month</span>
          <h3 class="font-headline text-title-md text-on-surface">Agenda</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Atendimentos, conflitos, status e lembretes por e-mail/WhatsApp.</p>
        </article>
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">clinical_notes</span>
          <h3 class="font-headline text-title-md text-on-surface">Prontuário</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Evoluções, notas privativas e documentos com criptografia.</p>
        </article>
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">payments</span>
          <h3 class="font-headline text-title-md text-on-surface">Financeiro</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Pagamentos, recibos e exportação Receita Saúde.</p>
        </article>
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">description</span>
          <h3 class="font-headline text-title-md text-on-surface">Documentos</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Atestados, declarações, relatórios e laudos CFP.</p>
        </article>
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">work</span>
          <h3 class="font-headline text-title-md text-on-surface">Carreira</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Perfil público do profissional.</p>
        </article>
        <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md flex flex-col gap-xs hover:shadow-sm transition-shadow">
          <span class="material-symbols-outlined text-primary text-title-md">admin_panel_settings</span>
          <h3 class="font-headline text-title-md text-on-surface">Super Admin</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Tenants, planos, auditoria e configurações.</p>
        </article>
      </div>
    </section>
  </main>

  <footer class="border-t border-outline-variant/60">
    <div class="max-w-7xl mx-auto px-md sm:px-lg py-md flex flex-col sm:flex-row items-center justify-between gap-sm text-body-sm text-on-surface-variant">
      <span>Open source sob licença MIT.</span>
      <a href="{{ route('login') }}" class="text-primary font-label">Entrar no sistema</a>
    </div>
  </footer>
</body></html>
