@extends('layouts.painel')

@section('title', 'Agendar visita — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Agendar visita" description="Vincule lead, imóvel e corretor responsável.">
        <x-slot:actions>
            <a href="{{ route('painel.visitas.index') }}" class="text-sm text-ink-muted hover:text-ink">← Visitas</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('painel.visitas.store') }}" class="space-y-5">
        @csrf
        <x-ui.select name="lead_id" label="Lead" required>
            <option value="">Selecione</option>
            @foreach ($leads as $lead)
                <option value="{{ $lead->id }}" @selected(old('lead_id', $selectedLeadId) == $lead->id)>{{ $lead->nome }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="imovel_id" label="Imóvel" required>
            <option value="">Selecione</option>
            @foreach ($imoveis as $imovel)
                <option value="{{ $imovel->id }}" @selected(old('imovel_id', $selectedImovelId) == $imovel->id)>{{ $imovel->titulo }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="corretor_id" label="Corretor" required>
            @foreach ($corretores as $corretor)
                <option value="{{ $corretor->id }}" @selected(old('corretor_id', $defaultCorretorId) == $corretor->id)>{{ $corretor->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.input type="datetime-local" name="agendada_para" label="Data e hora" value="{{ old('agendada_para') }}" required />
        <x-ui.textarea name="notas" label="Observações" rows="3">{{ old('notas') }}</x-ui.textarea>
        <div class="ui-action-row">
            <x-ui.button type="submit">Agendar</x-ui.button>
            <x-ui.button :href="route('painel.visitas.index')" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
