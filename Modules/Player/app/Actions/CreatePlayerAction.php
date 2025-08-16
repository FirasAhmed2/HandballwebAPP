<?php

namespace Modules\Player\Actions;

use Modules\Player\Entities\Player;

class CreatePlayerAction
{
    public function execute(array $data): Player
    {
        // Validate data (add more rules in form request)
        $validated = validator($data, [
            'full_name' => 'required|string',
            'dob' => 'required|date',
            'club_id' => 'required|exists:clubs,id',//TODO: add to form request
            'federation_id' => 'required|exists:federations,id'
        ])->validate();

        return Player::create([
            ...$validated,
            'status' => 'pending_confirmation'
        ]);
    }
}