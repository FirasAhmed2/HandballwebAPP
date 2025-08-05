<?php

namespace Modules\Club\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Club\Database\Factories\CreateClubHistoriesFactory;

class CreateClubHistories extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'player_id', 'club_id', 'start_date', 'end_date', 'is_current'
    ];

    public function player()
    {
        return $this->belongsTo(\Modules\Player\Models\Player::class);
    }

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // protected static function newFactory(): CreateClubHistoriesFactory
    // {
    //     // return CreateClubHistoriesFactory::new();
    // }
}
