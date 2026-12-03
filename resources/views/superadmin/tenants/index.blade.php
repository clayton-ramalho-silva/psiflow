<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tenants — PsiFlow</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@500;600;700&family=Sometype+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-background text-on-background font-body antialiased">
<main class="max-w-7xl mx-auto px-md py-lg">
<div class="flex items-center justify-between mb-lg">
<h1 class="font-headline text-headline-lg text-on-surface">Tenants</h1>
<a href="{{ route('superadmin.tenants.create') }}" class="inline-flex items-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary">Novo Tenant</a>
</div>
@if(session('status'))<div class="mb-md p-md rounded-lg bg-secondary-container text-on-secondary-container">{{ session('status') }}</div>@endif
@if(session('tenant_access'))
@php $access = session('tenant_access'); @endphp
<div class="mb-md p-md rounded-lg bg-surface-container-lowest border border-primary/40">
<h2 class="font-headline text-headline-sm text-on-surface mb-sm">Acesso do tenant</h2>
<p class="text-body-sm text-on-surface-variant mb-sm">Repasse estes dados ao responsável. A senha é exibida apenas agora.</p>
<div class="grid gap-xs font-mono text-body-sm">
<div><strong>E-mail:</strong> {{ $access['email'] }}</div>
<div><strong>Senha:</strong> {{ $access['password'] }}</div>
</div>
</div>
@endif
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm overflow-hidden">
<table class="w-full">
<thead class="bg-surface-container-low">
<tr>
<th class="text-left p-md font-label text-label-sm text-on-surface-variant">Nome</th>
<th class="text-left p-md font-label text-label-sm text-on-surface-variant">Perfil</th>
<th class="text-left p-md font-label text-label-sm text-on-surface-variant">Plano</th>
<th class="text-left p-md font-label text-label-sm text-on-surface-variant">Usuários</th>
<th class="text-left p-md font-label text-label-sm text-on-surface-variant">Ações</th>
</tr>
</thead>
<tbody>
@foreach($tenants as $tenant)
<tr class="border-t border-outline-variant/40">
<td class="p-md">{{ $tenant->name }}</td>
<td class="p-md">{{ $tenant->profile_type }}</td>
<td class="p-md">{{ $tenant->plan }}</td>
<td class="p-md">{{ $tenant->users_count }}</td>
<td class="p-md flex gap-sm">
<a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="text-primary">Editar</a>
<form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant) }}" class="inline">
@csrf @method('DELETE')
<button type="submit" class="text-error">Excluir</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</main>
</body>
</html>
