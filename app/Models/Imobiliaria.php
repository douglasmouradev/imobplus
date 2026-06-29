<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Cashier\Billable;

class Imobiliaria extends Model
{
    /** @use HasFactory<\Database\Factories\ImobiliariaFactory> */
    use Billable, HasFactory;

    protected $fillable = [
        'plano_id',
        'nome',
        'slug',
        'subdominio',
        'dominio_custom',
        'dominio_custom_verified_at',
        'cnpj',
        'telefone',
        'email',
        'endereco',
        'configuracoes',
        'ativo',
        'trial_ends_at',
        'terms_accepted_at',
        'privacy_version',
        'terms_accepted_ip',
    ];

    protected function casts(): array
    {
        return [
            'endereco' => 'array',
            'configuracoes' => 'array',
            'ativo' => 'boolean',
            'trial_ends_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'dominio_custom_verified_at' => 'datetime',
        ];
    }

    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class);
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function imoveis(): HasMany
    {
        return $this->hasMany(Imovel::class);
    }

    public function stripeName(): string
    {
        return $this->nome;
    }

    public function stripeEmail(): string
    {
        return $this->email;
    }

    public function stripePhone(): ?string
    {
        return $this->telefone;
    }

    public function hasActiveAccess(): bool
    {
        if (! $this->ativo) {
            return false;
        }

        if (! config('imobplus.enforce_subscription')) {
            return true;
        }

        if ($this->subscribed('default')) {
            return true;
        }

        return $this->onGenericTrial();
    }

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return data_get($this->configuracoes, $key, $default);
    }

    public function whatsappNumber(): ?string
    {
        $raw = $this->config('whatsapp') ?? $this->telefone;

        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $digits = preg_replace('/\D/', '', $raw);

        return $digits !== '' ? $digits : null;
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $number = $this->whatsappNumber();

        if (! $number) {
            return null;
        }

        $url = 'https://wa.me/'.$number;

        if ($message) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public function canAddUser(): bool
    {
        $limite = $this->plano?->limite_usuarios;

        if (! $limite) {
            return true;
        }

        return $this->usuarios()->count() < $limite;
    }
}
