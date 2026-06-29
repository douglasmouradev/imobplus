<?php

namespace App\Auth\Passwords;

use App\Models\User;
use Illuminate\Auth\Passwords\PasswordBroker;

class TenantAwarePasswordBroker extends PasswordBroker
{
    public function getUser(array $credentials)
    {
        $email = $credentials['email'] ?? null;

        if (! is_string($email) || $email === '') {
            return null;
        }

        if (! empty($credentials['imobiliaria_id'])) {
            return User::query()
                ->where('email', $email)
                ->where('imobiliaria_id', $credentials['imobiliaria_id'])
                ->first();
        }

        return null;
    }
}
