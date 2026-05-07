<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // 'paper'  → Formula-based (Imposition + Wastage + Margin)
            // 'fixed'  → Vendor cost × Margin only (no wastage)
            $table->enum('pricing_type', ['paper', 'fixed'])
                  ->default('paper')
                  ->after('is_active');

            // For 'fixed' type products — raw vendor/wholesale cost
            $table->decimal('vendor_cost', 10, 2)
                  ->nullable()
                  ->after('pricing_type')
                  ->comment('Used for fixed-price products. Selling price = vendor_cost × (1 + margin%)');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pricing_type', 'vendor_cost']);
        });
    }
};
