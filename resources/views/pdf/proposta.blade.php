<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Proposta #{{ $proposta->id }}</title>
<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222}h1{font-size:18px}table{width:100%;border-collapse:collapse;margin-top:16px}td,th{border:1px solid #ddd;padding:8px;text-align:left}</style>
</head>
<body>
<h1>Proposta comercial</h1>
<p><strong>{{ $imobiliaria->nome }}</strong></p>
<table>
<tr><th>Lead</th><td>{{ $proposta->lead->nome }}</td></tr>
<tr><th>Imóvel</th><td>{{ $proposta->imovel->titulo }}</td></tr>
<tr><th>Valor proposto</th><td>R$ {{ number_format((float) $proposta->valor_proposto, 2, ',', '.') }}</td></tr>
<tr><th>Status</th><td>{{ $proposta->status->label() }}</td></tr>
<tr><th>Data</th><td>{{ $proposta->created_at->format('d/m/Y H:i') }}</td></tr>
</table>
@if (! empty($proposta->negociacao))
<h2 style="margin-top:24px;font-size:14px">Histórico</h2>
<ul>@foreach ($proposta->negociacao as $item)<li>{{ $item['texto'] ?? '' }} — {{ $item['usuario'] ?? '' }}</li>@endforeach</ul>
@endif
</body></html>
