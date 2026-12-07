<form method="POST" action="{{ route('register.store') }}">
@csrf
<input name="name" placeholder="Nome" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Senha" required>
<input name="password_confirmation" type="password" placeholder="Confirmar" required>
<input name="tenant_name" placeholder="Clínica" required>
<select name="profile_type">
<option value="psicologa">Psicóloga</option>
<option value="psicanalista">Psicanalista</option>
</select>
<input name="crp_number" placeholder="CRP">
<button type="submit">Registrar</button>
</form>
