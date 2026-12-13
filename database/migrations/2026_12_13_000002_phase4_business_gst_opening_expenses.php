<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gstin', 20)->nullable();
            $table->string('state_code', 10)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->after('is_admin')->constrained('businesses')->nullOnDelete();
            $table->string('role', 20)->default('owner')->after('business_id');
        });

        Schema::table('parties', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->after('user_id')->constrained('businesses')->nullOnDelete();
            $table->decimal('opening_balance', 12, 2)->default(0)->after('other');
            $table->string('opening_balance_type', 10)->default('get')->after('opening_balance'); // get | give
            $table->index(['business_id', 'party_type', 'is_active'], 'parties_biz_type_active_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->after('user_id')->constrained('businesses')->nullOnDelete();
            $table->string('hsn_code', 20)->nullable()->after('unit');
            $table->decimal('gst_rate', 5, 2)->default(0)->after('hsn_code');
            $table->index(['business_id', 'is_active'], 'products_biz_active_idx');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('invoice_number', 40)->nullable()->after('bill_no');
            $table->decimal('gst_amount', 12, 2)->default(0)->after('amount');
            $table->decimal('cgst_amount', 12, 2)->default(0)->after('gst_amount');
            $table->decimal('sgst_amount', 12, 2)->default(0)->after('cgst_amount');
            $table->decimal('igst_amount', 12, 2)->default(0)->after('sgst_amount');
            $table->boolean('is_interstate')->default(false)->after('igst_amount');
            $table->index('invoice_number', 'transactions_invoice_num_idx');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->string('category', 100);
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 50)->default('Cash');
            $table->date('date');
            $table->string('note', 500)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['user_id', 'date'], 'expenses_user_date_idx');
            $table->index(['business_id', 'date'], 'expenses_biz_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_invoice_num_idx');
            $table->dropColumn(['invoice_number', 'gst_amount', 'cgst_amount', 'sgst_amount', 'igst_amount', 'is_interstate']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_biz_active_idx');
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn(['hsn_code', 'gst_rate']);
        });

        Schema::table('parties', function (Blueprint $table) {
            $table->dropIndex('parties_biz_type_active_idx');
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn(['opening_balance', 'opening_balance_type']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn('role');
        });

        Schema::dropIfExists('businesses');
    }
};
