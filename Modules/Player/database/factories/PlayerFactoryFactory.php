<?php

namespace Modules\Player\Database\Factories;

use Modules\Player\Entities\Player;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    protected $model = Player::class;

    public function definition()
    {
        return [
            'full_name' => $this->faker->name,
            'dob' => $this->faker->dateTimeBetween('-30 years', '-18 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'position' => $this->faker->randomElement(['goalkeeper', 'forward', 'defender']),
            'status' => 'pending_confirmation',
            'club_id' => \Modules\Club\Entities\Club::factory(),
            'federation_id' => \Modules\Federation\Entities\Federation::factory(),
        ];
    }
}
