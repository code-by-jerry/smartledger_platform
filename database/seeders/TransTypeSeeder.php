<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransTypeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $types = [
            ['id' => 1, 'name' => 'Item Out'],
            ['id' => 2, 'name' => 'Amount Received'],
            ['id' => 3, 'name' => 'Item In'],
            ['id' => 4, 'name' => 'Amount Paid'],
        ];

        foreach ($types as $type) {
            DB::table('trans_types')->updateOrInsert(
                ['name' => $type['name']],
                [
                    'id' => $type['id'],
                    'name' => $type['name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
