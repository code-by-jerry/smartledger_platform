<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            if (! Schema::hasColumn('parties', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index(['user_id', 'party_type', 'is_active'], 'parties_user_type_active_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index(['party_id', 'active_id', 'date'], 'transactions_party_active_date_idx');
        });

        if (! Schema::hasTable('import_logs')) {
            Schema::create('import_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('party_id')->constrained()->cascadeOnDelete();
                $table->string('file_hash', 64);
                $table->timestamps();

                $table->unique(['user_id', 'file_hash'], 'import_logs_user_hash_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_party_active_date_idx');
            if (Schema::hasColumn('transactions', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('parties', function (Blueprint $table) {
            $table->dropIndex('parties_user_type_active_idx');
            if (Schema::hasColumn('parties', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
