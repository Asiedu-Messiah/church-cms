<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'title' => $this->faker->randomElement(['Sunday Worship Service', 'Youth Conference', 'Prayer Meeting', 'Choir Concert']),
            'description' => $this->faker->sentence(),
            'event_date' => $this->faker->dateTimeBetween('now', '+2 months'),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'location' => $this->faker->address(),
            'event_type' => $this->faker->randomElement(['service', 'conference', 'outreach', 'other']),
        ];
    }

    public function past(): static
    {
        return $this->state(fn () => ['event_date' => $this->faker->dateTimeBetween('-2 months', '-1 day')]);
    }
}
