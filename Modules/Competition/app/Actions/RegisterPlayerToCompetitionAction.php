<?php

namespace Modules\Competition\Actions;

use Modules\Competition\Entities\Competition;
use Modules\Player\Entities\Player;
use Modules\Competition\Notifications\PlayerRegisteredNotification;
use Modules\Player\Notifications\PlayerRegisteredNotification as NotificationsPlayerRegisteredNotification;

class RegisterPlayerToCompetitionAction
{
    public function execute(Competition $competition, Player $player): void
    {
        // Business Rule: Only allow registration before deadline
        if (now()->gt($competition->registration_deadline)) {
            throw new \Exception('Registration deadline passed');
        }

        // Notify all admins of the federation
        $competition->federation->admins->each->notify(
            new NotificationsPlayerRegisteredNotification($competition->name)
        );

        // Attach player to competition with 'pending' status
        $competition->players()->attach($player->id, [
            'status' => 'pending'
        ]);
    }
}
