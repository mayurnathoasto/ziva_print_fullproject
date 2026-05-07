<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();

            $table->string('assignment_type', 20)->default('auto'); // auto, manual
            $table->string('assignment_status', 30)->default('pending'); // pending, accepted, rejected, reassigned, cancelled, completed

            $table->decimal('distance_km', 8, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('admin_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reassigned_from_vendor_id')->nullable()->constrained('vendors')->nullOnDelete();

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'assignment_status']);
            $table->index(['vendor_id', 'assignment_status']);
            $table->index(['assignment_type', 'assignment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_assignments');
    }
};