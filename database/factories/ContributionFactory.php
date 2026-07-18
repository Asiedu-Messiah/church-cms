<?php

namespace Database\Factories;

use App\Models\Contribution;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContributionFactory extends Factory
{
    protected $model = Contribution::class;

    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'type' => $this->faker->randomElement(['tithe', 'offering', 'pledge', 'building_fund', 'special']),
            'amount' => $this->faker->randomFloat(2, 5, 500),
            'payment_method' => $this->faker->randomElement(['momo', 'vodafone_cash', 'airteltigo', 'cash']),
            'transaction_reference' => strtoupper($this->faker->bothify('??######')),
            'contribution_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'notes' => null,
        ];
    }
}
