<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\Pledge;
use Illuminate\Database\Eloquent\Factories\Factory;

class PledgeFactory extends Factory
{
    protected $model = Pledge::class;

    public function definition(): array
    {
        $target = $this->faker->randomFloat(2, 500, 5000);

        return [
            'member_id' => Member::factory(),
            'purpose' => $this->faker->randomElement(['Building Fund', 'Youth Camp', 'Missions Trip']),
            'target_amount' => $target,
            'amount_paid' => $this->faker->randomFloat(2, 0, $target),
            'due_date' => $this->faker->dateTimeBetween('now', '+6 months'),
            'status' => 'active',
        ];
    }
}
