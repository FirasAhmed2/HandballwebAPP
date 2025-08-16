<?php

namespace Modules\Player\Actions;

use Modules\Player\Entities\PlayerHistory;

class UpdatePlayerHistoryAction
{
    public function execute(int $playerId, int $newClubId, ?int $oldClubId = null): void
    {
        // Expire old record if exists
        if ($oldClubId) {
            PlayerHistory::where('player_id', $playerId)
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'end_date' => now()
                ]);
        }

        // Create new history record
        PlayerHistory::create([
            'player_id' => $playerId,
            'club_id' => $newClubId,
            'start_date' => now(),
            'is_current' => true
        ]);
    }
}
