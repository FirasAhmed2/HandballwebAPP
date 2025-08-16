<?php

namespace Modules\Club\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Club\Entities\Club;

class ClubDatabaseSeeder extends Seeder
{
    public function run()
    {
        Club::factory()
            ->count(20)
            ->create();
    }
}