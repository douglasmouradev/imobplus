<?xml version="1.0" encoding="UTF-8"?>
<Imoveis xmlns="http://www.vivareal.com/schemas/1.0/VRSync">
@foreach ($imoveis as $imovel)
    <Imovel>
        <CodigoImovel>{{ $imovel->id }}</CodigoImovel>
        <Titulo><![CDATA[{{ $imovel->titulo }}]]></Titulo>
        <TipoImovel>{{ \App\Support\PortalFeedBuilder::tipoPortal($imovel->tipo) }}</TipoImovel>
        <SubTipoImovel>{{ $imovel->tipo->label() }}</SubTipoImovel>
        <Categoria>{{ \App\Support\PortalFeedBuilder::finalidadePortal($imovel->finalidade) }}</Categoria>
        <Preco>{{ number_format((float) $imovel->valor, 2, '.', '') }}</Preco>
        <AreaUtil>{{ $imovel->area_m2 ?? '' }}</AreaUtil>
        <Quartos>{{ $imovel->quartos ?? 0 }}</Quartos>
        <Banheiros>{{ $imovel->banheiros ?? 0 }}</Banheiros>
        <Vagas>{{ $imovel->vagas ?? 0 }}</Vagas>
        <Cidade><![CDATA[{{ $imovel->cidade }}]]></Cidade>
        <Bairro><![CDATA[{{ $imovel->bairro }}]]></Bairro>
        <Descricao><![CDATA[{{ strip_tags($imovel->descricao ?? '') }}]]></Descricao>
        <URL>{{ route('site.imovel', [$imobiliaria->subdominio, $imovel]) }}</URL>
        <Fotos>
@foreach ($imovel->fotos as $foto)
            <Foto>
                <URL>{{ route('site.imovel.foto', [$imobiliaria->subdominio, $imovel, $foto]) }}</URL>
                <Principal>{{ $foto->capa ? '1' : '0' }}</Principal>
            </Foto>
@endforeach
        </Fotos>
    </Imovel>
@endforeach
</Imoveis>
