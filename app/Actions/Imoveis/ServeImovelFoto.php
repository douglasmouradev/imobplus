<?php

namespace App\Actions\Imoveis;

use App\Models\Imovel;
use App\Models\ImovelFoto;
use App\Support\MediaStorage;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServeImovelFoto
{
    public function public(Imovel $imovel, ImovelFoto $foto, ?Request $request = null): StreamedResponse
    {
        abort_unless($imovel->publicado_em !== null, 404);
        abort_unless($foto->imovel_id === $imovel->id, 404);

        return MediaStorage::disk()->response($this->resolvePath($foto, $request));
    }

    public function private(Imovel $imovel, ImovelFoto $foto, ?Request $request = null): StreamedResponse
    {
        abort_unless($foto->imovel_id === $imovel->id, 404);

        return MediaStorage::disk()->response($this->resolvePath($foto, $request));
    }

    private function resolvePath(ImovelFoto $foto, ?Request $request): string
    {
        $request ??= request();

        if ($request->string('size')->toString() === 'thumb' && $foto->thumb_caminho) {
            return $foto->thumb_caminho;
        }

        return $foto->caminho;
    }
}
