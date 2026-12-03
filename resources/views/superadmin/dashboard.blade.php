<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuperAdmin Dashboard — PsiFlow</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@500;600;700&family=Sometype+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-background text-on-background font-body antialiased">
<main class="max-w-7xl mx-auto px-md py-lg">
<h1 class="font-headline text-headline-lg text-on-surface mb-lg">SuperAdmin Dashboard</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-md">
@foreach ([
 ['Total tenants', $metrics['tenants_total']],
 ['Tenants psicóloga', $metrics['tenants_psicologa']],
 ['Tenants psicanalista', $metrics['tenants_psicanalista']],
 ['Total usuários', $metrics['users_total']],
 ['Usuários clínicos', $metrics['users_clinical']],
 ['Total pagamentos', $metrics['payments_total']],
] as [$label,$value])
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-md">
<h3 class="font-label text-label-sm text-on-surface-variant">{{ $label }}</h3>
<p class="font-display text-display-md-mobile text-on-surface tabular-nums">{{ $value }}</p>
</article>
@endforeach
</div>
<div class="mt-lg">
<a href="{{ route('superadmin.tenants.index') }}" class="inline-flex items-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary">Gerenciar Tenants</a>
</div>
</main>
</body>
</html>
