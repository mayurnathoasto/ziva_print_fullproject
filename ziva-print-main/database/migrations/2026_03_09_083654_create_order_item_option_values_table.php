<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_option_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_option_group_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_option_value_id')->nullable()->constrained()->nullOnDelete();

            $table->string('group_name_snapshot');
            $table->string('value_label_snapshot');
            $table->decimal('price_modifier_snapshot', 12, 2)->default(0);

            $table->timestamps();

            $table->index(['order_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_option_values');
    }
};