@php $lead = $lead ?? null; @endphp

<div class="space-y-8">
    <x-ui.section title="Dados do lead">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input class="sm:col-span-2" name="nome" label="Nome" value="{{ old('nome', $lead?->nome) }}" required />

            <x-ui.select name="origem" label="Origem" required>
                @foreach ($origens as $origem)
                    <option value="{{ $origem->value }}" @selected(old('origem', $lead?->origem?->value ?? 'site') === $origem->value)>{{ $origem->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="estagio" label="Estágio" required>
                @foreach ($estagios as $estagio)
                    <option value="{{ $estagio->value }}" @selected(old('estagio', $lead?->estagio?->value ?? 'novo') === $estagio->value)>{{ $estagio->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input name="email" type="email" label="E-mail" value="{{ old('email', $lead?->email) }}" />
            <x-ui.input name="telefone" label="Telefone" value="{{ old('telefone', $lead?->telefone) }}" />

            <x-ui.select name="cliente_id" label="Cliente vinculado">
                <option value="">Nenhum</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" @selected(old('cliente_id', $lead?->cliente_id) == $cliente->id)>{{ $cliente->nome }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="imovel_id" label="Imóvel de interesse">
                <option value="">Nenhum</option>
                @foreach ($imoveis as $imovel)
                    <option value="{{ $imovel->id }}" @selected(old('imovel_id', $lead?->imovel_id) == $imovel->id)>{{ $imovel->titulo }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="corretor_id" label="Corretor" class="sm:col-span-2">
                <option value="">Selecione</option>
                @foreach ($corretores as $corretor)
                    <option value="{{ $corretor->id }}" @selected(old('corretor_id', $lead?->corretor_id) == $corretor->id)>{{ $corretor->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.textarea class="sm:col-span-2" name="observacoes" label="Observações" rows="4">{{ old('observacoes', $lead?->observacoes) }}</x-ui.textarea>
        </div>
    </x-ui.section>
</div>
