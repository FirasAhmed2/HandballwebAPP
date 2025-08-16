<?php

namespace Modules\Player\Database\Factories;

use Modules\Player\Entities\PlayerHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerHistoryFactory extends Factory
{
    protected $model = PlayerHistory::class;

    public function definition()
    {
        return [
            'player_id' => \Modules\Player\Entities\Player::factory(),
            'club_id' => \Modules\Club\Entities\Club::factory(),
            'start_date' => $this->faker->dateTimeBetween('-2 years', '-1 month'),
            'end_date' => $this->faker->optional(0.3)->dateTimeBetween('-1 year', 'now'),
            'is_current' => false,
        ];
    }

    public function current()
    {
        return $this->state(function (array $attributes) {
            return [
                'end_date' => null,
                'is_current' => true,
            ];
        });
    }
}

