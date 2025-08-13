<?php

namespace Modules\Federation\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Federation extends Model
{
    protected $fillable = ['name', 'country_code', 'founded_date'];

    public function clubs()
    {
        return $this->hasMany(\Modules\Club\Entities\Club::class);
    }

    public function players()
    {
        return $this->hasManyThrough(
            \Modules\Player\Entities\Player::class,
            \Modules\Club\Entities\Club::class
        );
    }
}

class User extends Authenticatable
{
    use Notifiable;

    public function routeNotificationForMail(): array|string
    {
        return $this->email; // create custom email field
    }
}
