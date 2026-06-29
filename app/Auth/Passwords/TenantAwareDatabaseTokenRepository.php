<?php

namespace App\Auth\Passwords;

use App\Models\User;
use Illuminate\Auth\Passwords\DatabaseTokenRepository;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Support\Carbon;

class TenantAwareDatabaseTokenRepository extends DatabaseTokenRepository
{
    public function create(CanResetPasswordContract $user)
    {
        $email = $user->getEmailForPasswordReset();

        $this->deleteExisting($user);

        $token = $this->createNewToken();

        $this->getTable()->insert([
            'email' => $email,
            'imobiliaria_id' => $this->imobiliariaId($user),
            'token' => $this->hasher->make($token),
            'created_at' => new Carbon,
        ]);

        return $token;
    }

    protected function deleteExisting(CanResetPasswordContract $user)
    {
        return $this->getTable()->where([
            'email' => $user->getEmailForPasswordReset(),
            'imobiliaria_id' => $this->imobiliariaId($user),
        ])->delete();
    }

    public function exists(CanResetPasswordContract $user, #[\SensitiveParameter] $token)
    {
        $record = (array) $this->getTable()->where([
            'email' => $user->getEmailForPasswordReset(),
            'imobiliaria_id' => $this->imobiliariaId($user),
        ])->first();

        return $record &&
               ! $this->tokenExpired($record['created_at']) &&
                 $this->hasher->check($token, $record['token']);
    }

    public function recentlyCreatedToken(CanResetPasswordContract $user)
    {
        $record = (array) $this->getTable()->where([
            'email' => $user->getEmailForPasswordReset(),
            'imobiliaria_id' => $this->imobiliariaId($user),
        ])->first();

        return $record && $this->tokenRecentlyCreated($record['created_at']);
    }

    protected function imobiliariaId(CanResetPasswordContract $user): int
    {
        if ($user instanceof User && $user->imobiliaria_id) {
            return (int) $user->imobiliaria_id;
        }

        throw new \InvalidArgumentException('Password reset requires a tenant user.');
    }
}
