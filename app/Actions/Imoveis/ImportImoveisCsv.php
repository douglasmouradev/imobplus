<?php

namespace App\Actions\Imoveis;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Models\Imovel;
use App\Services\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportImoveisCsv
{
    /**
     * @return array{imported: int, errors: list<string>}
     */
    public function execute(string $path): array
    {
        $handle = fopen($path, 'r');
        $imported = 0;
        $errors = [];
        $header = fgetcsv($handle, 0, ';') ?: fgetcsv($handle, 0, ',');

        if (! $header) {
            fclose($handle);

            return ['imported' => 0, 'errors' => ['Arquivo CSV vazio ou inválido.']];
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $rowNum = 1;

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            if (count($row) === 1) {
                $row = str_getcsv($row[0], ',');
            }

            $rowNum++;
            $data = array_combine($header, array_pad($row, count($header), ''));

            if (! $data || empty($data['titulo'])) {
                continue;
            }

            try {
                DB::transaction(function () use ($data) {
                    $titulo = trim((string) $data['titulo']);
                    Imovel::query()->create([
                        'imobiliaria_id' => TenantContext::id(),
                        'titulo' => $titulo,
                        'slug' => Str::slug($titulo).'-'.Str::random(4),
                        'tipo' => TipoImovel::tryFrom($data['tipo'] ?? '') ?? TipoImovel::Apartamento,
                        'finalidade' => FinalidadeImovel::tryFrom($data['finalidade'] ?? '') ?? FinalidadeImovel::Venda,
                        'status' => StatusImovel::Disponivel,
                        'valor' => (float) str_replace(',', '.', preg_replace('/[^\d,.]/', '', (string) ($data['valor'] ?? 0))),
                        'cidade' => $data['cidade'] ?? '',
                        'bairro' => $data['bairro'] ?? '',
                        'quartos' => (int) ($data['quartos'] ?? 0),
                        'area_m2' => (float) ($data['area_m2'] ?? 0),
                        'descricao' => $data['descricao'] ?? null,
                        'endereco' => ['cidade' => $data['cidade'] ?? '', 'bairro' => $data['bairro'] ?? ''],
                    ]);
                });
                $imported++;
            } catch (\Throwable $e) {
                $errors[] = "Linha {$rowNum}: ".$e->getMessage();
            }
        }

        fclose($handle);

        return compact('imported', 'errors');
    }
}
