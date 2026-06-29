<?php

namespace Database\Seeders;

use App\Enums\FinalidadeImovel;
use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LocalTestSeeder extends Seeder
{
    public function run(): void
    {
        $plano = Plano::query()->where('slug', 'profissional')->first();

        $imobiliaria = Imobiliaria::query()->updateOrCreate(
            ['subdominio' => 'alpha-imoveis'],
            [
                'plano_id' => $plano?->id,
                'nome' => 'Alpha Imóveis',
                'slug' => 'alpha-imoveis',
                'email' => 'contato@alpha-imoveis.local',
                'telefone' => '(11) 3456-7890',
                'cnpj' => '12.345.678/0001-90',
                'ativo' => true,
                'trial_ends_at' => now()->addDays(14),
                'endereco' => [
                    'logradouro' => 'Rua Oscar Freire',
                    'numero' => '1200',
                    'bairro' => 'Jardins',
                    'cidade' => 'São Paulo',
                    'uf' => 'SP',
                    'cep' => '01426-001',
                ],
                'configuracoes' => [
                    'whatsapp' => '5511987654321',
                    'slogan' => 'Seu parceiro imobiliário nos Jardins',
                    'mensagem_whatsapp' => 'Olá! Tenho interesse em um imóvel.',
                ],
            ],
        );

        $dono = $this->usuario($imobiliaria, 'dono', [
            'name' => 'Marina Costa',
            'email' => 'marina@alpha-imoveis.local',
        ]);

        $gerente = $this->usuario($imobiliaria, 'gerente', [
            'name' => 'Ricardo Almeida',
            'email' => 'ricardo@alpha-imoveis.local',
        ]);

        $corretor = $this->usuario($imobiliaria, 'corretor', [
            'name' => 'Juliana Ferreira',
            'email' => 'juliana@alpha-imoveis.local',
        ]);

        $imoveis = [
            [
                'titulo' => 'Cobertura duplex nos Jardins',
                'slug' => 'cobertura-duplex-jardins',
                'tipo' => TipoImovel::Cobertura,
                'finalidade' => FinalidadeImovel::Venda,
                'status' => StatusImovel::Disponivel,
                'valor' => 4850000,
                'area_m2' => 320,
                'quartos' => 4,
                'banheiros' => 5,
                'vagas' => 4,
                'corretor_id' => $corretor->id,
                'endereco' => ['bairro' => 'Jardins', 'cidade' => 'São Paulo', 'uf' => 'SP'],
                'descricao' => 'Cobertura com vista permanente, piscina privativa e automação completa.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'titulo' => 'Apartamento garden em Moema',
                'slug' => 'apartamento-garden-moema',
                'tipo' => TipoImovel::Apartamento,
                'finalidade' => FinalidadeImovel::Aluguel,
                'status' => StatusImovel::Disponivel,
                'valor' => 12500,
                'area_m2' => 185,
                'quartos' => 3,
                'banheiros' => 3,
                'vagas' => 2,
                'corretor_id' => $corretor->id,
                'endereco' => ['bairro' => 'Moema', 'cidade' => 'São Paulo', 'uf' => 'SP'],
                'descricao' => 'Garden de 80m² com pé-direito duplo e acabamento em madeira natural.',
            ],
            [
                'titulo' => 'Casa em condomínio — Alphaville',
                'slug' => 'casa-alphaville',
                'tipo' => TipoImovel::Casa,
                'finalidade' => FinalidadeImovel::Venda,
                'status' => StatusImovel::Reservado,
                'valor' => 3200000,
                'area_m2' => 450,
                'quartos' => 5,
                'banheiros' => 6,
                'vagas' => 4,
                'corretor_id' => $gerente->id,
                'endereco' => ['bairro' => 'Alphaville', 'cidade' => 'Barueri', 'uf' => 'SP'],
                'descricao' => 'Arquitetura contemporânea, home theater e área gourmet integrada à piscina.',
            ],
        ];

        foreach ($imoveis as $dados) {
            Imovel::query()->updateOrCreate(
                [
                    'imobiliaria_id' => $imobiliaria->id,
                    'slug' => $dados['slug'],
                ],
                array_merge($dados, [
                    'imobiliaria_id' => $imobiliaria->id,
                    'publicado_em' => now(),
                    'caracteristicas' => ['piscina', 'varanda', 'closet'],
                ]),
            );
        }

        $imovelLead = Imovel::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->where('slug', 'cobertura-duplex-jardins')
            ->first();

        Lead::query()->updateOrCreate(
            [
                'imobiliaria_id' => $imobiliaria->id,
                'email' => 'cliente.teste@email.com',
            ],
            [
                'imovel_id' => $imovelLead?->id,
                'corretor_id' => $corretor->id,
                'nome' => 'Fernando Mendes',
                'telefone' => '(11) 99876-5432',
                'origem' => LeadOrigem::Site,
                'estagio' => LeadEstagio::VisitaAgendada,
                'observacoes' => 'Interessado em visita no sábado pela manhã.',
            ],
        );

        if ($this->command) {
            $this->command->newLine();
            $this->command->info('═══ Perfil de teste local criado ═══');
            $this->command->table(
                ['Perfil', 'Subdomínio', 'E-mail', 'Senha'],
                [
                    ['Super admin', '(em branco)', 'admin@imobplus.local', 'password'],
                    ['Dono', 'alpha-imoveis', 'marina@alpha-imoveis.local', 'password'],
                    ['Gerente', 'alpha-imoveis', 'ricardo@alpha-imoveis.local', 'password'],
                    ['Corretor', 'alpha-imoveis', 'juliana@alpha-imoveis.local', 'password'],
                ],
            );
            $this->command->info("Imobiliária: {$imobiliaria->nome} · 3 imóveis · 1 lead");
        }
    }

    /**
     * @param  array{name: string, email: string}  $dados
     */
    private function usuario(Imobiliaria $imobiliaria, string $papel, array $dados): User
    {
        $user = User::query()->updateOrCreate(
            [
                'imobiliaria_id' => $imobiliaria->id,
                'email' => $dados['email'],
            ],
            [
                'name' => $dados['name'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        if (! $user->hasRole($papel)) {
            $user->assignRole($papel);
        }

        return $user;
    }
}
