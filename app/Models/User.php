<?php

namespace App\Models;

use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['imobiliaria_id', 'name', 'email', 'password', 'terms_accepted_at', 'privacy_version', 'terms_accepted_ip', 'preferencias_notificacao'])]
#[Hidden(['password', 'remember_token', 'two_factor_recovery_codes', 'two_factor_secret'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    protected static function booted(): void
    {
        ResetPassword::createUrlUsing(function (User $user, string $token): string {
            $params = [
                'token' => $token,
                'email' => $user->email,
            ];

            if ($user->imobiliaria_id) {
                $params['imobiliaria_id'] = $user->imobiliaria_id;
            }

            return url(route('password.reset', $params, false));
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'preferencias_notificacao' => 'array',
        ];
    }

    public function imobiliaria(): BelongsTo
    {
        return $this->belongsTo(Imobiliaria::class);
    }

    public function imoveis(): HasMany
    {
        return $this->hasMany(Imovel::class, 'corretor_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'corretor_id');
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function isTenantUser(): bool
    {
        return $this->imobiliaria_id !== null && ! $this->is_super_admin;
    }

    public function hasVerifiedEmail(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->email_verified_at !== null;
    }
}
