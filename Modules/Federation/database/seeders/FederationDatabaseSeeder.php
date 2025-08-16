<?php

namespace Modules\Federation\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Federation\Entities\Federation;

class FederationDatabaseSeeder extends Seeder
{
    public function run()
    {
        Federation::factory()
            ->count(5)
            ->hasClubs(4) // Each federation has 4 clubs
            ->create();
    }
}
