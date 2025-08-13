<?php

namespace Modules\Club\Entities;

use Illuminate\Database\Eloquent\Model;

class ClubHistory extends Model
{
    protected $fillable = ['player_id', 'club_id', 'start_date', 'end_date', 'is_current'];

    public function player()
    {
        return $this->belongsTo(\Modules\Player\Entities\Player::class);
    }

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
