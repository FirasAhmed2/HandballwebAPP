<?php

namespace App\Data;
use Modules\Player\app\Actions\StorePlayerRequest;

use Spatie\LaravelData\Data;

class PlayerData extends Data
{
    public function __construct(
        public string $full_name,
        public string $dob,
        public string $position,
        public int $club_id,
        public ?string $notes = null
    ) {}

    public static function fromRequest(StorePlayerRequest $request): self
    {
        return new self(
            $request->input('full_name'),
            $request->input('dob'),
            $request->input('position'),
            $request->input('club_id'),
            $request->input('notes')
        );
    }
}
