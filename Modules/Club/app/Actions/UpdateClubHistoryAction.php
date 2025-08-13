<?php

namespace Modules\Club\Actions;

use Modules\Club\Entities\ClubHistory;

class UpdateClubHistoryAction
{
    public function execute(int $playerId, int $newClubId, ?int $oldClubId = null): void
    {
        // Expire old record
        if ($oldClubId) {
            ClubHistory::where('player_id', $playerId)
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'end_date' => now()
                ]);
        }

        // Create new record
        ClubHistory::create([
            'player_id' => $playerId,
            'club_id' => $newClubId,
            'start_date' => now(),
            'is_current' => true
        ]);
    }
}