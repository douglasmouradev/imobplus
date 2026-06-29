<?php

namespace App\Actions\Imoveis;

use App\Jobs\ProcessImovelFotoJob;
use App\Models\Imovel;
use App\Models\ImovelFoto;
use App\Support\MediaStorage;
use App\Support\ProcessingStatus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveImovel
{
    public function __construct(private ProcessImovelFoto $processFoto) {}

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<int, UploadedFile>|null  $fotos
     */
    public function execute(?Imovel $imovel, array $attributes, ?array $fotos = null): Imovel
    {
        return DB::transaction(function () use ($imovel, $attributes, $fotos) {
            if (! $imovel) {
                $attributes['slug'] = $this->uniqueSlug($attributes['titulo'], $attributes['imobiliaria_id'] ?? null);
            } elseif (($attributes['titulo'] ?? $imovel->titulo) !== $imovel->titulo) {
                $attributes['slug'] = $this->uniqueSlug($attributes['titulo'], $imovel->imobiliaria_id, $imovel->id);
            }

            $imovel = $imovel
                ? tap($imovel)->update($attributes)
                : Imovel::query()->create($attributes);

            if ($fotos) {
                $this->storeFotos($imovel, $fotos);
            }

            return $imovel->fresh(['corretor', 'fotos']);
        });
    }

    /**
     * @param  array<int, UploadedFile>  $fotos
     */
    private function storeFotos(Imovel $imovel, array $fotos): void
    {
        $ordem = (int) $imovel->fotos()->max('ordem');
        $temCapa = $imovel->fotos()->where('capa', true)->exists();
        $sync = (bool) config('imobplus.process_media_sync', false);

        foreach ($fotos as $index => $foto) {
            $this->assertValidImage($foto);
            $ordem++;

            if ($sync) {
                $processed = $this->processFoto->execute($foto, $imovel->id, $imovel->imobiliaria_id);

                ImovelFoto::query()->create([
                    'imovel_id' => $imovel->id,
                    'caminho' => $processed['path'],
                    'thumb_caminho' => $processed['thumb_path'],
                    'ordem' => $ordem,
                    'capa' => ! $temCapa && $index === 0,
                ]);

                continue;
            }

            $tempPath = MediaStorage::tenantPath($imovel->imobiliaria_id, 'tmp/'.uniqid('upload_', true).'.jpg');
            MediaStorage::disk()->put($tempPath, file_get_contents($foto->getPathname()));

            $registro = ImovelFoto::query()->create([
                'imovel_id' => $imovel->id,
                'caminho' => $tempPath,
                'thumb_caminho' => null,
                'ordem' => $ordem,
                'capa' => ! $temCapa && $index === 0,
            ]);

            ProcessImovelFotoJob::dispatch($registro->id, $imovel->imobiliaria_id, $tempPath);
            ProcessingStatus::markFotoProcessing($registro->id);
        }
    }

    private function assertValidImage(UploadedFile $file): void
    {
        $info = @getimagesize($file->getPathname());

        if ($info === false) {
            abort(422, 'O arquivo enviado não é uma imagem válida.');
        }

        $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

        if (! in_array($info[2], $allowed, true)) {
            abort(422, 'Formato de imagem não permitido.');
        }
    }

    private function uniqueSlug(string $titulo, ?int $imobiliariaId, ?int $ignoreId = null): string
    {
        $base = Str::slug($titulo);
        $slug = $base;
        $counter = 1;

        while (Imovel::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('imobiliaria_id', $imobiliariaId)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
