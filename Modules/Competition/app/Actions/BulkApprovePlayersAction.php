<?php
namespace Modules\Competition\Actions;

use Modules\Competition\Entities\Competition;
use Modules\Player\Notifications\PlayerApprovalNotification;

class BulkApprovePlayersAction
{
    public function execute(Competition $competition, array $playerIds): void
    {
        $competition->players()->whereIn('player_id', $playerIds)->update([
            'status' => 'approved'
        ]);

        $competition->players()
            ->whereIn('player_id', $playerIds)
            ->each(function ($player) use ($competition) {
                $player->notify(
                    new PlayerApprovalNotification(
                        competitionName: $competition->name,
                        status: 'approved'
                    )
                );
            });
    }

    
}