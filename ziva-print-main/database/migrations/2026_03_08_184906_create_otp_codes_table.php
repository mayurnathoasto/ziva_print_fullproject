<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('identifier', 191); // mobile number or email
            $table->enum('channel', ['mobile', 'email']);
            $table->string('otp_code', 10);

            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();

            $table->unsignedSmallInteger('attempts')->default(0);
            $table->boolean('is_used')->default(false);

            $table->timestamps();

            $table->index(['identifier', 'channel']);
            $table->index(['identifier', 'channel', 'is_used']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};