<?php

namespace App\Policies;

use App\Models\User;

class PortfolioPolicy
{
    public function manage(User $user): bool
    {
        return (bool) $user->is_admin;
    }
}
