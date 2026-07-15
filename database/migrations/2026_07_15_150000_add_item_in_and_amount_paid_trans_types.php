<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach ([
            ['id' => 3, 'name' => 'Item In'],
            ['id' => 4, 'name' => 'Amount Paid'],
        ] as $type) {
            $exists = DB::table('trans_types')->where('name', $type['name'])->exists();
            if (! $exists) {
                DB::table('trans_types')->insert([
                    'id' => $type['id'],
                    'name' => $type['name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('trans_types')->whereIn('name', ['Item In', 'Amount Paid'])->delete();
    }
};
