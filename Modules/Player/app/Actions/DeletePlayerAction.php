<?php

namespace Modules\Player\Actions;

use Modules\Player\Entities\Player;

class DeletePlayerAction
{
    public function execute(Player $player): void
    {
        // Business Rule: Only allow deletion if status is 'pending_confirmation'
        if ($player->status !== 'pending_confirmation') {
            throw new \Exception('Player cannot be deleted after submission.');
        }

        $player->delete();
    }
}