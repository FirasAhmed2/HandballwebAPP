<?php

namespace Modules\Competition\Entities;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'registration_deadline',
        'federation_id',
        'status'
    ];

    public function federation()
    {
        return $this->belongsTo(\Modules\Federation\Entities\Federation::class);
    }

    public function players()
    {
        return $this->belongsToMany(\Modules\Player\Entities\Player::class)
            ->withPivot('status', 'rejection_reason');
    }
}
