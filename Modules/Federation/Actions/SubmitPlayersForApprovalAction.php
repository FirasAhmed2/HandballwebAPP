<?php

namespace Modules\Federation\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Player\Models\Player;
use Modules\Competition\Models\Competition;
use Modules\Federation\Notifications\PlayersSubmittedNotification;

class SubmitPlayersForApprovalAction
{
    public function execute(Competition $competition, int $federationId): int
    {
        // Check if deadline passed
        if (now()->greaterThan($competition->submission_deadline)) {
            throw new \Exception('Submission deadline has passed.');
        }

        // Get all players of this federation for this competition
        $players = Player::where('status', 'pending_confirmation')
            ->where('federation_id', $federationId)
            ->get();

        if ($players->isEmpty()) {
            throw new \Exception('No players available to submit.');
        }

        DB::transaction(function () use ($players) {
            foreach ($players as $player) {
                $player->update(['status' => 'pending_approval']);
            }
        });

        // Send notification to admins
        Notification::route('mail', ['admin@example.com']) // TODO: pull from config or DB
            ->notify(new PlayersSubmittedNotification($players));

        return $players->count();
    }
}
