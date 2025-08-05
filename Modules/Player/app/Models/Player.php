<?php

namespace Modules\Player\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Player\Database\Factories\PlayerFactory;

class Player extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [ 
        'full_name',
        'dob',
        'gender',
        'position',
        'federation_id',
        'club_id',
        'status',];
    public function clubHistory()
{
    return $this->hasMany(\Modules\Club\Models\CreateClubHistories::class);
}

    // protected static function newFactory(): PlayerFactory
    // {
    //     // return PlayerFactory::new();
    // }
}
