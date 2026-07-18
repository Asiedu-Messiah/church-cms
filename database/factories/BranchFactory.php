<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'name' => 'Grace Chapel — ' . $this->faker->city(),
            'location' => $this->faker->streetAddress() . ', ' . $this->faker->city(),
            'pastor_name' => 'Pastor ' . $this->faker->name(),
            'contact_phone' => '+233' . $this->faker->numerify('#########'),
        ];
    }
}
