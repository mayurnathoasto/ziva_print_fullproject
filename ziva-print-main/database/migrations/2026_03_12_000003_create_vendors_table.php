<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            $table->string('vendor_code', 30)->unique();
            $table->string('business_name', 255);
            $table->string('contact_person_name', 255)->nullable();

            $table->string('email', 255)->unique();
            $table->string('phone', 20)->unique();
            $table->string('password');

            $table->foreignId('zone_id')->nullable()->constrained('zones')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete();

            $table->string('address_line_1', 255)->nullable();
            $table->string('address_line_2', 255)->nullable();
            $table->string('area_name', 150)->nullable();
            $table->string('pincode', 20)->nullable();

            $table->text('formatted_address')->nullable();
            $table->string('google_place_id', 255)->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('service_radius_km', 8, 2)->default(5.00);

            $table->boolean('is_online')->default(false);
            $table->boolean('is_active')->default(true);

            $table->string('approval_status', 30)->default('approved');
            $table->timestamp('last_seen_at')->nullable();

            $table->rememberToken();
            $table->timestamps();

            $table->index(['zone_id', 'city_id']);
            $table->index(['is_active', 'is_online']);
            $table->index('approval_status');
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};