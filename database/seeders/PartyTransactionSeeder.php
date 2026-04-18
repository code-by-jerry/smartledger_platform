<?php

namespace Database\Seeders;

use App\Models\Party;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class PartyTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('admin123'),
            ]);
        }

        $customers = Party::factory()
            ->count(50)
            ->customer()
            ->create(['user_id' => $user->id]);

        $suppliers = Party::factory()
            ->count(50)
            ->supplier()
            ->create(['user_id' => $user->id]);

        $allParties = $customers->concat($suppliers);

        foreach ($allParties as $party) {
            Transaction::factory()
                ->count(rand(8, 12))
                ->create(['party_id' => $party->id]);
        }
    }
}
