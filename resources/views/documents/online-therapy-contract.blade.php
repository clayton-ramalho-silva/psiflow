<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Contrato Terapêutico</title></head>
<body>
<h1>Contrato Terapêutico de Atendimento Online</h1>
<p>Paciente: {{ $patient->display_code }}</p>
<p>Profissional: {{ $author->name }} (CRP: {{ $author->crp_number }})</p>
<h2>Cláusulas Obrigatórias (Res. CFP 09/2024 Art. 7º)</h2>
<ul>
<li>Recursos tecnológicos utilizados para o atendimento online.</li>
<li>Privacidade e sigilo das informações.</li>
<li>Política de cancelamento e remarcação.</li>
<li>Honorários e forma de pagamento.</li>
</ul>
<p>{{ $data['content'] ?? '' }}</p>
</body>
</html>
