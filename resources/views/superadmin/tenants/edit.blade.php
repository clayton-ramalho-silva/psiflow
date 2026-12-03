<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Tenant — PsiFlow</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@500;600;700&family=Sometype+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-background text-on-background font-body antialiased">
<main class="max-w-3xl mx-auto px-md py-lg">
<h1 class="font-headline text-headline-lg text-on-surface mb-lg">Editar Tenant</h1>
<form method="POST" action="{{ route('superadmin.tenants.update', $tenant) }}" class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
@csrf @method('PUT')
<label class="flex flex-col gap-xs"><span class="font-label text-label-sm text-on-surface-variant">Nome</span><input name="name" value="{{ $tenant->name }}" required class="rounded-lg border border-outline-variant px-md py-sm"></label>
<label class="flex flex-col gap-xs"><span class="font-label text-label-sm text-on-surface-variant">Perfil</span>
<select name="profile_type" required class="rounded-lg border border-outline-variant px-md py-sm">
<option value="psicologa" @selected($tenant->profile_type==='psicologa')>Psicóloga</option>
<option value="psicanalista" @selected($tenant->profile_type==='psicanalista')>Psicanalista</option>
</select></label>
<label class="flex flex-col gap-xs"><span class="font-label text-label-sm text-on-surface-variant">Plano</span><input name="plan" value="{{ $tenant->plan }}" required class="rounded-lg border border-outline-variant px-md py-sm"></label>
<button type="submit" class="self-start px-md py-sm rounded-lg bg-primary text-on-primary">Salvar</button>
</form>
</main>
</body>
</html>
