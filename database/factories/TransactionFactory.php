<?php

namespace Database\Factories;

use App\Models\Party;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $transType = $this->faker->randomElement(['Item Out', 'Amount Received']);
        $date = $this->faker->dateTimeBetween('2020-01-01', '2026-12-31');

        $items = [];
        if ($transType === 'Item Out') {
            $itemCount = $this->faker->numberBetween(1, 3);
            for ($i = 0; $i < $itemCount; $i++) {
                $items[] = [
                    'item_name' => $this->faker->words(2, true),
                    'item_quantity' => $this->faker->numberBetween(1, 20),
                    'item_price' => $this->faker->randomFloat(2, 20, 1200),
                ];
            }
        }

        return [
            'party_id' => Party::factory(),
            'amount' => $this->faker->randomFloat(2, 100, 15000),
            'trans_type' => $transType,
            'desc' => $this->faker->sentence(8),
            'date' => $date,
            'image' => null,
            'items' => count($items) ? json_encode($items) : null,
            'active_id' => '1',
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }
}
