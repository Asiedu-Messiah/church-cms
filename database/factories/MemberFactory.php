<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    protected array $ghanaianFirst = ['Kwame', 'Ama', 'Kofi', 'Abena', 'Yaw', 'Akosua', 'Kwabena', 'Efua'];
    protected array $ghanaianLast = ['Mensah', 'Owusu', 'Boateng', 'Asante', 'Osei', 'Agyeman'];

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement($this->ghanaianFirst) . ' ' . $this->faker->randomElement($this->ghanaianLast),
            'phone' => '+233' . $this->faker->unique()->numerify('#########'),
            'email' => $this->faker->optional(0.7)->safeEmail(),
            'address' => $this->faker->streetAddress() . ', Accra',
            'date_of_birth' => $this->faker->dateTimeBetween('-75 years', '-18 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'marital_status' => $this->faker->randomElement(['single', 'married', 'divorced', 'widowed']),
            'membership_date' => $this->faker->dateTimeBetween('-10 years', 'now'),
            'branch_id' => Branch::factory(),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => 'inactive']);
    }
}
