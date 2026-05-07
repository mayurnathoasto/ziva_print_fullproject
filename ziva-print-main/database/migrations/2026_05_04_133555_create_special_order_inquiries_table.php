<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('special_order_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // bulk_quote, bulk_sample, corporate
            $table->string('company_name')->nullable();
            $table->string('contact_name');
            $table->string('business_email');
            $table->string('phone')->nullable();
            $table->string('monthly_volume')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('project_description')->nullable();
            $table->string('status')->default('new'); // new, contacted, closed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('special_order_inquiries');
    }
};
