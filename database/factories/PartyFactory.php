<?php

namespace Database\Factories;

use App\Models\Party;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartyFactory extends Factory
{
    protected $model = Party::class;

    public function definition(): array
    {
        $status = $this->faker->randomElement(['New', 'Pending', 'Closed']);

        return [
            'party_type' => $this->faker->randomElement(['1', '2']),
            'name' => $this->faker->company(),
            'phone' => $this->faker->e164PhoneNumber(),
            'other' => $status,
            'user_id' => User::factory(),
            'is_active' => $status === 'Closed' ? 0 : 1,
        ];
    }

    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'party_type' => '1',
        ]);
    }

    public function supplier(): static
    {
        return $this->state(fn (array $attributes) => [
            'party_type' => '2',
        ]);
    }
}
