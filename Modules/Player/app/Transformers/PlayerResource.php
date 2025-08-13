<?php

namespace Modules\Player\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PlayerResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'club' => $this->club->name,
            'status' => $this->status
        ];
    }
}
