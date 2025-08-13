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

    public function histories()
    {
        return $this->hasMany(ClubHistory::class);
    }
}
