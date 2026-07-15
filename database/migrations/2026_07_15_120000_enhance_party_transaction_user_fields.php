<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->string('adrs_1')->nullable()->after('email');
            $table->string('gstin', 20)->nullable()->after('adrs_1');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('bill_no', 50)->nullable()->after('desc');
            $table->string('payment_method', 50)->nullable()->after('bill_no');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('email');
        });

        // Promote existing Admin account if present
        if (Schema::hasTable('users')) {
            \Illuminate\Support\Facades\DB::table('users')
                ->where('email', 'admin@admin.com')
                ->orWhere('name', 'Admin')
                ->update(['is_admin' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->dropColumn(['email', 'adrs_1', 'gstin']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['bill_no', 'payment_method']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
