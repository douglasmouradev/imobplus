<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Contrato #{{ $contrato->id }}</title>
<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222;line-height:1.5}h1{font-size:18px}.clausula{margin-top:16px;white-space:pre-wrap}</style>
</head>
<body>
<h1>Contrato de {{ $contrato->tipo->label() }}</h1>
<p><strong>{{ $imobiliaria->nome }}</strong></p>
<p>Parte 1: {{ $contrato->campos_dinamicos['locador_nome'] ?? '—' }} ({{ $contrato->campos_dinamicos['locador_documento'] ?? '—' }})</p>
<p>Parte 2: {{ $contrato->campos_dinamicos['locatario_nome'] ?? '—' }} ({{ $contrato->campos_dinamicos['locatario_documento'] ?? '—' }})</p>
<p>Valor: R$ {{ number_format((float) ($contrato->campos_dinamicos['valor'] ?? 0), 2, ',', '.') }}</p>
@if ($contrato->inicio)<p>Vigência: {{ $contrato->inicio->format('d/m/Y') }} @if($contrato->fim) até {{ $contrato->fim->format('d/m/Y') }} @endif</p>@endif
@if (! empty($contrato->campos_dinamicos['clausulas']))
<div class="clausula"><strong>Cláusulas:</strong><br>{{ $contrato->campos_dinamicos['clausulas'] }}</div>
@endif
</body></html>
