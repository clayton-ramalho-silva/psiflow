<form method="POST" action="{{ route('mfa.verify.submit') }}">
@csrf
<input name="code" placeholder="Código de 6 dígitos" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
<button type="submit">Verificar</button>
</form>
