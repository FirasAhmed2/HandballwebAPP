<?php

namespace Modules\Player\Policies;

use App\Models\User;
use Modules\Player\Entities\Player;

class PlayerPolicy
{
    public function update(User $user, Player $player): bool
    {
        return $user->hasRole('club_admin') && 
               $player->club_id === $user->club_id &&
               $player->status === 'pending_confirmation';
    }

    public function delete(User $user, Player $player): bool
    {
        return $this->update($user, $player); // Same rules as update
    }
}
