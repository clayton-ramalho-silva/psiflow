<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — PsiFlow</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Sometype+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-background text-on-background font-body antialiased">

  <div class="min-h-[1024px] flex flex-col items-center justify-center px-md py-xl" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <main class="w-full max-w-md flex flex-col gap-lg">

      <!-- Identidade da Marca -->
      <header class="flex flex-col items-center text-center gap-sm">
        <div class="flex items-center gap-sm">
          <span class="w-11 h-11 rounded-xl bg-primary text-on-primary inline-flex items-center justify-center shadow-sm shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-headline-lg">psychology</span>
          </span>
          <span class="font-display text-display-md-mobile text-on-surface" data-design-text-token="display-md-mobile">{{ $appName }}</span>
        </div>
        <p class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-md">
          Gestão clínica sob sigilo para psicólogos e psicanalistas.
        </p>
      </header>

      <!-- Cartão Central de Login -->
      <section aria-label="Acesso ao sistema" class="bg-surface-container-lowest rounded-2xl border border-outline-variant/60 shadow-sm p-lg sm:p-xl flex flex-col gap-lg">

        <div class="flex flex-col gap-xs">
          <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
            Entrar no consultório
          </h1>
          <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">
            Acesse sua agenda, prontuários criptografados e recibos do Receita Saúde.
          </p>
        </div>

        @if ($errors->any())
          <div role="alert" class="rounded-lg bg-error-container text-on-error-container p-sm flex items-center gap-xs">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
            <span class="font-body text-body-sm" data-design-text-token="body-sm">{{ $errors->first() }}</span>
          </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-md">
          @csrf

          <!-- E-mail Profissional -->
          <div class="flex flex-col gap-xs">
            <label for="login-email" class="font-label text-label-sm text-on-surface">
              <span data-design-text-token="label-sm">E-mail profissional</span>
            </label>
            <div class="relative">
              <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-sm top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
              <input id="login-email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" placeholder="dra.camila@psiflow.com.br" class="w-full rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface pl-xl pr-sm py-sm focus:outline-none focus:ring-2 focus:ring-primary @error('email') border-error focus:ring-error @enderror">
            </div>
            @error('email')
              <p class="font-body text-body-sm text-error" data-design-text-token="body-sm">{{ $message }}</p>
            @enderror
          </div>

          <!-- Senha com Toggle de Visibilidade -->
          <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
              <label for="login-password" class="font-label text-label-sm text-on-surface">
                <span data-design-text-token="label-sm">Senha</span>
              </label>
              <a href="#" class="font-label text-label-sm text-primary hover:underline">
                <span data-design-text-token="label-sm">Esqueci minha senha</span>
              </a>
            </div>
            <div class="relative">
              <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-sm top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
              <input id="login-password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••••••" class="w-full rounded-lg bg-surface-container-low/60 border border-outline-variant/80 font-body text-body-md text-on-surface pl-xl pr-xl py-sm focus:outline-none focus:ring-2 focus:ring-primary @error('password') border-error focus:ring-error @enderror">
              <button id="toggle-password-btn" type="button" aria-label="Mostrar senha" aria-pressed="false" class="absolute right-sm top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors duration-state-change ease-state-change">
                <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
              </button>
            </div>
            @error('password')
              <p class="font-body text-body-sm text-error" data-design-text-token="body-sm">{{ $message }}</p>
            @enderror
          </div>

          <!-- Manter Conectado -->
          <div class="flex items-center justify-between gap-sm">
            <label class="inline-flex items-center gap-sm cursor-pointer">
              <input id="remember-me" name="remember" type="checkbox" value="1" class="w-4 h-4 rounded text-primary border-outline focus:ring-primary">
              <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Manter sessão ativa neste dispositivo</span>
            </label>
          </div>

          <!-- Botão Principal -->
          <!-- COMPONENT: button-primary -->
          <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-sm px-md py-sm rounded-lg bg-primary text-on-primary shadow-sm hover:bg-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">login</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Entrar no Consultório</span>
          </button>

        </form>

        <!-- Cadastro -->
        <footer class="pt-sm border-t border-outline-variant/50 text-center">
          <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
            Ainda não usa o PsiFlow?
            <a href="#" class="font-label text-label-sm text-primary hover:underline ml-xs">
              <span data-design-text-token="label-sm">Criar conta no Plano Semente</span>
            </a>
          </p>
        </footer>

      </section>

      <!-- Selo de Segurança e Conformidade -->
      <footer class="flex items-center justify-center gap-xs text-secondary text-center">
        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">shield_lock</span>
        <span class="font-label text-label-sm" data-design-text-token="label-sm">Dados criptografados (AES-256) · Sigilo CFP 01/2009 e LGPD</span>
      </footer>

    </main>

  </div>

  <script>
    (function () {
      var passwordInput = document.getElementById('login-password');
      var toggleBtn = document.getElementById('toggle-password-btn');
      var toggleIcon = document.getElementById('toggle-password-icon');

      if (passwordInput && toggleBtn && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
          var isPassword = passwordInput.getAttribute('type') === 'password';
          passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
          toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
          toggleBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
          toggleBtn.setAttribute('aria-label', isPassword ? 'Ocultar senha' : 'Mostrar senha');
        });
      }
    })();
  </script>



</body></html>