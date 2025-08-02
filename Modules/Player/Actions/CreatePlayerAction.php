<?php

namespace Modules\Player\Actions;

use Modules\Player\Models\Player;

class CreatePlayerAction
{
    public function execute(array $data): Player
    {
        // Set default status
        $data['status'] = 'pending_confirmation';

        // Create player and return
        return Player::create($data);
    }
}
