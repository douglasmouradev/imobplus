<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class CorretorVisibility
{
    public static function applies(User $user): bool
    {
        return $user->hasRole('corretor') && ! $user->hasAnyRole(['dono', 'gerente']);
    }

    /**
     * @param  Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return Builder<\Illuminate\Database\Eloquent\Model>
     */
    public static function scope(Builder $query, User $user, string $column = 'corretor_id'): Builder
    {
        if (! static::applies($user)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($user, $column) {
            $q->whereNull($column)->orWhere($column, $user->id);
        });
    }

    public static function canAccess(User $user, ?int $corretorId): bool
    {
        if (! static::applies($user)) {
            return true;
        }

        return $corretorId === null || $corretorId === $user->id;
    }
}
