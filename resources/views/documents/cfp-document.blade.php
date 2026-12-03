<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>{{ $title }}</title></head>
<body>
<h1>{{ $title }}</h1>
<p>Paciente: {{ $patient->display_code }}</p>
<p>Profissional: {{ $author->name }} (CRP: {{ $author->crp_number }})</p>
<div>{!! nl2br(e($data['content'])) !!}</div>
</body>
</html>
