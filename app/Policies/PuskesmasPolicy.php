<?php

namespace App\Policies;

use App\Models\User;

class PuskesmasPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
