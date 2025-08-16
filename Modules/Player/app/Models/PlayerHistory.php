<?php

namespace Modules\Player\Entities;

use Illuminate\Database\Eloquent\Model;

class PlayerHistory extends Model
{
    protected $fillable = [
        'player_id',
        'club_id', 
        'start_date',
        'end_date',
        'is_current'
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function club()
    {
        return $this->belongsTo(\Modules\Club\Entities\Club::class);
    }
}