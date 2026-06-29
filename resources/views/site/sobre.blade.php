@extends('layouts.site')

@section('title', 'Sobre')

@section('content')
<x-ui.page-header title="Sobre {{ $imobiliaria->nome }}" />

<x-ui.card class="prose prose-sm max-w-none">
    {!! nl2br(e($texto)) !!}
</x-ui.card>
@endsection
