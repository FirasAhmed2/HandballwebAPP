<?php

namespace Modules\Club\Entities;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = ['name', 'location', 'federation_id'];

    public function federation()
    {
        return $this->belongsTo(\Modules\Federation\Entities\Federation::class);
    }

   //todo: current player relation, betweeen club and player, club has many players
}
