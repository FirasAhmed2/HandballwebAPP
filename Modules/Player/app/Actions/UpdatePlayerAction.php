<?php

namespace Modules\Player\Actions;

use Modules\Player\Entities\Player;
use Modules\Club\Actions\UpdateClubHistoryAction;

class UpdatePlayerAction
{
    public function __construct(
        private UpdateClubHistoryAction $updateClubHistory
    ) {}

    public function execute(Player $player, array $data): Player
    {
        // Validate data
        $validated = validator($data, [
            'full_name' => 'sometimes|string',
            'club_id' => 'sometimes|exists:clubs,id'
        ])->validate();

        // Business Rule: Only allow updates if status is 'pending_confirmation'
        if ($player->status !== 'pending_confirmation') {
            throw new \Exception('Player cannot be modified after submission.');
        }

        // Update club history if club_id changes
        if (isset($validated['club_id']) && $player->club_id !== $validated['club_id']) {
            $this->updateClubHistory->execute(
                playerId: $player->id,
                newClubId: $validated['club_id'],
                oldClubId: $player->club_id
            );
        }

        $player->update($validated);
        return $player;

        if (isset($data['club_id']) && $player->club_id !== $data['club_id']) {
            app(UpdatePlayerHistoryAction::class)->execute(
                $player->id,
                $data['club_id'],
                $player->club_id
            );
        }

        $player->update($data);
        return $player;
    }
}
