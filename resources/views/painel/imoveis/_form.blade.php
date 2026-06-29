@php
    use App\Support\Money;
    $imovel = $imovel ?? null;
    $endereco = old('logradouro') ? [
        'cep' => old('cep'),
        'logradouro' => old('logradouro'),
        'numero' => old('numero'),
        'complemento' => old('complemento'),
        'bairro' => old('bairro'),
        'cidade' => old('cidade'),
        'uf' => old('uf'),
    ] : ($imovel?->endereco ?? []);
    $itensSelecionados = old('caracteristicas', $imovel?->caracteristicasItens() ?? []);
@endphp

<div class="space-y-8">
    <x-ui.section title="Informações principais">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input
                class="sm:col-span-2"
                name="titulo"
                label="Título do anúncio"
                value="{{ old('titulo', $imovel?->titulo) }}"
                required
                placeholder="Ex: Cobertura duplex com vista para o parque"
            />

            <x-ui.select name="tipo" label="Tipo" required>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->value }}" @selected(old('tipo', $imovel?->tipo?->value) === $tipo->value)>{{ $tipo->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="finalidade" label="Finalidade" required>
                @foreach ($finalidades as $finalidade)
                    <option value="{{ $finalidade->value }}" @selected(old('finalidade', $imovel?->finalidade?->value) === $finalidade->value)>{{ $finalidade->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="status" label="Status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $imovel?->status?->value ?? 'disponivel') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="corretor_id" label="Corretor responsável">
                <option value="">Selecione o corretor</option>
                @foreach ($corretores as $corretor)
                    <option value="{{ $corretor->id }}" @selected(old('corretor_id', $imovel?->corretor_id) == $corretor->id)>{{ $corretor->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.textarea
                class="sm:col-span-2"
                name="descricao"
                label="Descrição"
                rows="5"
                placeholder="Descreva os diferenciais do imóvel…"
            >{{ old('descricao', $imovel?->descricao) }}</x-ui.textarea>
            @if (\App\Services\Ai\AiAssistantService::isAvailable())
                <div class="sm:col-span-2">
                    <button
                        type="button"
                        data-ai-imovel-descricao
                        data-url="{{ $imovel ? route('assistente.imoveis.descricao', $imovel) : route('assistente.descricao-imovel') }}"
                        class="text-sm font-medium text-accent hover:underline"
                    >
                        ✨ Gerar descrição com IA
                    </button>
                </div>
            @endif
        </div>
    </x-ui.section>

    <x-ui.section title="Valores e metragem">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.input
                type="text"
                name="valor"
                label="Valor {{ old('finalidade', $imovel?->finalidade?->value) === 'aluguel' ? '(aluguel/mês)' : '(venda)' }}"
                value="{{ old('valor', $imovel ? Money::inputValue($imovel->valor) : '') }}"
                required
                placeholder="0,00"
                inputmode="decimal"
            />
            <x-ui.input
                type="text"
                name="valor_condominio"
                label="Condomínio"
                value="{{ old('valor_condominio', $imovel ? Money::inputValue($imovel->valorCondominio()) : '') }}"
                placeholder="0,00"
                inputmode="decimal"
            />
            <x-ui.input
                type="text"
                name="valor_iptu"
                label="IPTU (anual)"
                value="{{ old('valor_iptu', $imovel ? Money::inputValue($imovel->valorIptu()) : '') }}"
                placeholder="0,00"
                inputmode="decimal"
            />
            <x-ui.input type="number" name="area_m2" label="Área (m²)" value="{{ old('area_m2', $imovel?->area_m2) }}" step="0.01" min="0" />
            <x-ui.input type="number" name="quartos" label="Quartos" value="{{ old('quartos', $imovel?->quartos) }}" min="0" />
            <x-ui.input type="number" name="banheiros" label="Banheiros" value="{{ old('banheiros', $imovel?->banheiros) }}" min="0" />
            <x-ui.input type="number" name="vagas" label="Vagas" value="{{ old('vagas', $imovel?->vagas) }}" min="0" />
        </div>
    </x-ui.section>

    <x-ui.section title="Endereço">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.input type="text" name="cep" label="CEP" value="{{ old('cep', $endereco['cep'] ?? '') }}" required maxlength="9" placeholder="00000-000" />
            <x-ui.input class="sm:col-span-2 lg:col-span-3" type="text" name="logradouro" label="Logradouro" value="{{ old('logradouro', $endereco['logradouro'] ?? '') }}" required />
            <x-ui.input type="text" name="numero" label="Número" value="{{ old('numero', $endereco['numero'] ?? '') }}" required />
            <x-ui.input type="text" name="complemento" label="Complemento" value="{{ old('complemento', $endereco['complemento'] ?? '') }}" />
            <x-ui.input type="text" name="bairro" label="Bairro" value="{{ old('bairro', $endereco['bairro'] ?? '') }}" required />
            <x-ui.input type="text" name="cidade" label="Cidade" value="{{ old('cidade', $endereco['cidade'] ?? '') }}" required />
            <x-ui.input type="text" name="uf" label="UF" value="{{ old('uf', $endereco['uf'] ?? '') }}" required maxlength="2" class="uppercase" />
            <x-ui.input type="text" name="latitude" label="Latitude" value="{{ old('latitude', $imovel?->latitude) }}" placeholder="-23.5505" inputmode="decimal" />
            <x-ui.input type="text" name="longitude" label="Longitude" value="{{ old('longitude', $imovel?->longitude) }}" placeholder="-46.6333" inputmode="decimal" />
            <p class="sm:col-span-2 text-xs text-ink-muted">Coordenadas opcionais para exibir o imóvel no mapa do site.</p>
        </div>
    </x-ui.section>

    <x-ui.section title="Características">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($caracteristicasOpcoes as $key => $label)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-border px-4 py-3 text-sm transition hover:bg-surface">
                    <input type="checkbox" name="caracteristicas[]" value="{{ $key }}"
                           @checked(in_array($key, $itensSelecionados, true))
                           class="rounded border-border text-accent focus:ring-accent">
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </x-ui.section>

    <x-ui.section title="Mídia e publicação">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input type="url" name="video_url" label="Vídeo (YouTube/Vimeo)" value="{{ old('video_url', $imovel?->video_url) }}" placeholder="https://" />
            <x-ui.input type="url" name="tour_virtual_url" label="Tour virtual" value="{{ old('tour_virtual_url', $imovel?->tour_virtual_url) }}" placeholder="https://" />
            <div class="sm:col-span-2">
                <label class="ui-label">Fotos do imóvel</label>
                <input type="file" name="fotos[]" multiple accept="image/*"
                       class="ui-input border-dashed bg-surface py-6 file:mr-4 file:rounded-md file:border-0 file:bg-accent-soft file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-accent">
                <p class="ui-hint">JPG ou PNG, até 5 MB cada. Máximo 20 fotos.</p>
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="publicado" value="1"
                           @checked(old('publicado', $imovel?->publicado_em !== null))
                           class="rounded border-border text-accent focus:ring-accent">
                    Publicar no site da imobiliária
                </label>
            </div>
        </div>
    </x-ui.section>
</div>
