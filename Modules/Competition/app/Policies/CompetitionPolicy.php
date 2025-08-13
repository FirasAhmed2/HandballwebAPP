<?php

namespace Modules\Competition\Policies;

use App\Models\User;
use Modules\Player\Entities\Competition;

public function approvePlayers(User $user, Competition $competition): bool
{
    return $user->hasRole('federation_admin') && 
           $competition->federation_id === $user->federation_id;
}