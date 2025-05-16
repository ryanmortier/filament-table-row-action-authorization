<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $user, User $record): bool
    {
        return $user->id === $record->id;
    }
}
