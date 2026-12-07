<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PsiFlow — Gestão para clínicas de psicologia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <header class="max-w-7xl mx-auto px-md sm:px-lg py-md flex items-center justify-between">
        <span class="font-headline text-title-md text-on-surface">{{ $appName ?? 'PsiFlow' }}</span>
        <a href="{{ route('login') }}" class="px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-lg">Entrar</a>
    </header>

    <main class="max-w-7xl mx-auto px-md sm:px-lg py-xl flex flex-col gap-xl">
        <section class="flex flex-col gap-md max-w-3xl">
            <h1 class="font-headline text-headline-lg text-on-surface">Gestão completa para clínicas e consultórios de psicologia</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                O PsiFlow reúne agenda, prontuário eletrônico, financeiro, documentos, carreira profissional e painel administrativo em uma única plataforma, com foco em segurança e LGPD.
            </p>
            <div class="flex gap-sm">
                <a href="{{ route('login') }}" class="px-md py-sm rounded-lg bg-primary text-on-primary font-label text-label-lg">Acessar o sistema</a>
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Agenda</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Atendimentos, conflitos, status e lembretes.</p>
            </article>
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Prontuário</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Evoluções, notas privativas e documentos.</p>
            </article>
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Financeiro</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Pagamentos, recibos e Receita Saúde.</p>
            </article>
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Documentos</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Atestados, declarações, relatórios e laudos CFP.</p>
            </article>
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Carreira</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Perfil público do profissional.</p>
            </article>
            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-md">
                <h2 class="font-headline text-title-md text-on-surface">Super Admin</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Tenants, planos, auditoria e configurações.</p>
            </article>
        </section>
    </main>

    <footer class="max-w-7xl mx-auto px-md sm:px-lg py-md text-body-sm text-on-surface-variant">
        Open source sob licença MIT.
    </footer>
</body>
</html>
