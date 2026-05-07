<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add MOQ and turnaround_days to products table
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('moq')->default(1)->after('starting_price'); // Minimum Order Quantity
            $table->unsignedInteger('turnaround_days')->default(3)->after('moq'); // Delivery turnaround
        });

        // Create special_order_inquiries table for Corporate & Bulk quotes
        Schema::create('special_order_inquiries', function (Blueprint $table) {
            $table->id();

            $table->enum('type', ['corporate', 'bulk_quote', 'bulk_sample'])->default('corporate');

            // Contact info
            $table->string('company_name')->nullable();
            $table->string('contact_name');
            $table->string('business_email');
            $table->string('phone', 20)->nullable();

            // Order details
            $table->string('monthly_volume')->nullable(); // e.g. "₹1L - ₹5L"
            $table->unsignedBigInteger('product_id')->nullable(); // for bulk quote
            $table->unsignedInteger('quantity')->nullable();      // for bulk quote
            $table->text('billing_address')->nullable();
            $table->text('project_description')->nullable();

            // Status
            $table->enum('status', ['new', 'contacted', 'quoted', 'closed'])->default('new');

            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('special_order_inquiries');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['moq', 'turnaround_days']);
        });
    }
};
