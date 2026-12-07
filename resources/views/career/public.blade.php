<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $profile->approach ?: 'Perfil Profissional' }} — PsiFlow</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased">
  <main class="max-w-3xl mx-auto px-md py-lg flex flex-col gap-md">
    <header class="flex flex-col gap-xs">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ $user?->name ?? 'Profissional' }}</h1>
      <p class="font-mono text-mono-sm text-on-surface-variant">{{ $profile->crp_number }}</p>
      <p class="font-label text-label-lg text-secondary">{{ $profile->approach }}</p>
    </header>
    <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 p-lg">
      <p class="font-body text-body-md text-on-surface">{{ $profile->bio }}</p>
    </section>
    <section class="flex flex-col gap-xs">
      <span class="font-label text-label-sm text-on-surface-variant">Contato</span>
      <p class="font-mono text-mono-sm text-on-surface">{{ $profile->whatsapp }} · {{ $profile->instagram }}</p>
    </section>
    @if($profile->calculated_session_price)
    <section class="bg-primary-container text-on-primary-container rounded-xl p-md">
      <span class="font-label text-label-sm">Valor da sessão</span>
      <p class="font-headline text-headline-sm">R$ {{ number_format((float)$profile->calculated_session_price, 2, ',', '.') }}</p>
    </section>
    @endif
  </main>
</body></html>
