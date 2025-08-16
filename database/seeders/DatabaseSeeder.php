<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call([
            \Modules\Federation\Database\Seeders\FederationDatabaseSeeder::class,
            \Modules\Club\Database\Seeders\ClubDatabaseSeeder::class,
            \Modules\Player\Database\Seeders\PlayerDatabaseSeeder::class,
        ]);
    }
}
