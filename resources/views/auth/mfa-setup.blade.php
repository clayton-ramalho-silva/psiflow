<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Configurar MFA — PsiFlow</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased">
<main class="max-w-xl mx-auto px-md py-lg">
<h1 class="font-headline text-headline-lg text-on-surface mb-md">Configurar autenticação em duas etapas</h1>
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm p-lg flex flex-col gap-md">
<p class="text-body-md text-on-surface-variant">1. Instale um aplicativo autenticador (Google Authenticator, Authy, 1Password, etc.).</p>
<p class="text-body-md text-on-surface-variant">2. Cadastre manualmente este segredo no app:</p>
<p class="font-mono text-body-lg bg-surface-container-low p-sm rounded-lg break-all">{{ $secret }}</p>
<p class="text-body-md text-on-surface-variant">3. O app gerará um código de 6 dígitos. Digite esse código abaixo. O segredo acima não é o código.</p>
<p class="text-body-sm text-on-surface-variant break-all"><strong>URL otpauth:</strong> {{ $qr }}</p>
<form method="POST" action="{{ route('mfa.confirm') }}" class="flex flex-col gap-sm">
@csrf
<input name="code" placeholder="Código de 6 dígitos" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required class="rounded-lg border border-outline-variant px-md py-sm">
<button type="submit" class="self-start px-md py-sm rounded-lg bg-primary text-on-primary">Confirmar</button>
</form>
</div>
</main>
</body>
</html>
