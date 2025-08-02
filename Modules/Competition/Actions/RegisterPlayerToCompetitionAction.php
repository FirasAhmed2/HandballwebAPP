<?php

namespace Modules\Competition\Actions;

use Modules\Player\Models\Player;

class RegisterPlayerToCompetitionAction
{
    public function execute(Player $player)
    {
        if ($player->status !== 'pending_confirmation') {
            throw new \Exception('Player cannot be registered. Invalid status.');
        }

        // Attach logic to competition, if needed

        $player->update([
            'status' => 'pending_confirmation'
        ]);

        return $player;
    }
}
