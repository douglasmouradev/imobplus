@php
    $cliente = $cliente ?? null;
    $endereco = old('logradouro') ? [
        'cep' => old('cep'),
        'logradouro' => old('logradouro'),
        'numero' => old('numero'),
        'complemento' => old('complemento'),
        'bairro' => old('bairro'),
        'cidade' => old('cidade'),
        'uf' => old('uf'),
    ] : ($cliente?->endereco ?? []);
@endphp

<div class="space-y-8">
    <x-ui.section title="Dados do cliente">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input
                class="sm:col-span-2"
                name="nome"
                label="Nome completo"
                value="{{ old('nome', $cliente?->nome) }}"
                required
                placeholder="Ex: Ana Paula Mendes"
            />

            <x-ui.select name="tipo" label="Tipo" required>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->value }}" @selected(old('tipo', $cliente?->tipo?->value ?? 'comprador') === $tipo->value)>{{ $tipo->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="corretor_id" label="Corretor responsável">
                <option value="">Selecione o corretor</option>
                @foreach ($corretores as $corretor)
                    <option value="{{ $corretor->id }}" @selected(old('corretor_id', $cliente?->corretor_id) == $corretor->id)>{{ $corretor->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input
                name="email"
                type="email"
                label="E-mail"
                value="{{ old('email', $cliente?->email) }}"
                placeholder="cliente@email.com"
            />

            <x-ui.input
                name="telefone"
                label="Telefone"
                value="{{ old('telefone', $cliente?->telefone) }}"
                placeholder="(11) 99999-9999"
            />

            <x-ui.input
                name="cpf_cnpj"
                label="CPF ou CNPJ"
                value="{{ old('cpf_cnpj', $cliente?->cpf_cnpj) }}"
                placeholder="000.000.000-00"
            />

            <x-ui.textarea
                class="sm:col-span-2"
                name="observacoes"
                label="Observações"
                rows="4"
                placeholder="Preferências, histórico de contato, perfil de busca…"
            >{{ old('observacoes', $cliente?->observacoes) }}</x-ui.textarea>
        </div>
    </x-ui.section>

    <x-ui.section title="Endereço (opcional)">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.input type="text" name="cep" label="CEP" value="{{ old('cep', $endereco['cep'] ?? '') }}" placeholder="00000-000" />
            <x-ui.input class="sm:col-span-2 lg:col-span-3" type="text" name="logradouro" label="Logradouro" value="{{ old('logradouro', $endereco['logradouro'] ?? '') }}" />
            <x-ui.input type="text" name="numero" label="Número" value="{{ old('numero', $endereco['numero'] ?? '') }}" />
            <x-ui.input type="text" name="complemento" label="Complemento" value="{{ old('complemento', $endereco['complemento'] ?? '') }}" />
            <x-ui.input type="text" name="bairro" label="Bairro" value="{{ old('bairro', $endereco['bairro'] ?? '') }}" />
            <x-ui.input type="text" name="cidade" label="Cidade" value="{{ old('cidade', $endereco['cidade'] ?? '') }}" />
            <x-ui.input type="text" name="uf" label="UF" value="{{ old('uf', $endereco['uf'] ?? '') }}" maxlength="2" class="uppercase" />
        </div>
    </x-ui.section>
</div>
