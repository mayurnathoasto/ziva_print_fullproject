<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // e.g. 'margin_percent'
            $table->decimal('value', 12, 4);          // numeric value
            $table->string('label');                  // Human-readable label
            $table->string('category');               // Group: margin | wastage | paper_cost | print_rate | setup | delivery
            $table->string('unit')->default('');      // %, ₹, days, etc.
            $table->text('description')->nullable();  // Tooltip / notes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_settings');
    }
};
