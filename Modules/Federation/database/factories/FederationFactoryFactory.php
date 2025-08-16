<?php

namespace Modules\Federation\Database\Factories;

use Modules\Federation\Entities\Federation;
use Illuminate\Database\Eloquent\Factories\Factory;

class FederationFactory extends Factory
{
    protected $model = Federation::class;

    public function definition()
    {
        return [
            'name' => $this->faker->country . ' Handball Federation',
            'country_code' => $this->faker->countryCode,
            'founded_date' => $this->faker->dateTimeBetween('-50 years', '-10 years'),
        ];
    }
}

