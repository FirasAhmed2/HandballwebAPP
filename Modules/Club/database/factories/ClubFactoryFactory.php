<?php

namespace Modules\Club\Database\Factories;

use Modules\Club\Entities\Club;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClubFactory extends Factory
{
    protected $model = Club::class;

    public function definition()
    {
        return [
            'name' => $this->faker->city . ' ' . $this->faker->randomElement(['FC', 'Handball Club', 'Team']),
            'location' => $this->faker->city,
            'federation_id' => \Modules\Federation\Entities\Federation::factory(),
        ];
    }
}

