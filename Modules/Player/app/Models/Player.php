<?php

namespace Modules\Player\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Player extends Model
{
    protected $fillable = [
        'full_name',
        'dob',
        'gender',
        'position',
        'status',
        'club_id',
        'federation_id'
    ];

    // Relationships
    public function club()
    {
        return $this->belongsTo(\Modules\Club\Entities\Club::class);
    }

    public function federation()
    {
        return $this->belongsTo(\Modules\Federation\Entities\Federation::class);
    }

    public function competitions()
    {
        return $this->belongsToMany(\Modules\Competition\Entities\Competition::class)
            ->withPivot('status');
    }
    use Notifiable;

    public function routeNotificationForMail(): array|string
    {
        return $this->email; //TODO: Add 'email' field to players 
    }

    public function histories()
    {
        return $this->hasMany(PlayerHistory::class);
    }

    public function currentClub()
    {
        return $this->belongsTo(\Modules\Club\Entities\Club::class, 'club_id');
    }
}
