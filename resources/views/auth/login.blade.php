<form method="POST" action="{{ route('login.store') }}">
@csrf
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Senha" required>
<button type="submit">Entrar</button>
</form>
