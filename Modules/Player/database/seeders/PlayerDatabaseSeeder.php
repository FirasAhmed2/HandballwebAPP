<?php

namespace Modules\Player\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Player\Entities\Player;

class PlayerDatabaseSeeder extends Seeder
{
    public function run()
    {
        Player::factory()
            ->count(50)
            ->hasHistories(3) // Generates 3 history records per player
            ->create();
    }
}