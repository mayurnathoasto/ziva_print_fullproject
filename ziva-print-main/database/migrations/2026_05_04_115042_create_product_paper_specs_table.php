<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_paper_specs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // ── Paper properties ──────────────────────────────
            $table->unsignedSmallInteger('gsm');
            // e.g. 'Art Card Glossy', 'Glossy 130 gsm', 'NCR 2-ply'
            $table->string('paper_type', 80)->default('');

            // ── Imposition ────────────────────────────────────
            // How many FINAL products fit on ONE printing sheet
            // e.g. Visiting card A4 → imposition=24 (24 cards per sheet)
            $table->unsignedSmallInteger('imposition')->default(1);

            // ── Pages / sides per product ─────────────────────
            // e.g. 8-page brochure → pages_or_sides=8
            // (used with imposition to calc sheets needed per product)
            $table->unsignedSmallInteger('pages_or_sides')->default(1);

            // ── Finishing cost per piece (lamination, cutting etc) ─
            $table->decimal('finishing_cost_per_pc', 8, 2)->default(0);

            // ── Sheet size (optional, for future imposition calculator) ──
            // e.g. '12.5x18.5' inches
            $table->string('sheet_size', 30)->nullable();

            // ── Notes ─────────────────────────────────────────
            $table->string('notes', 255)->nullable();

            $table->timestamps();

            // One product can only have one paper spec
            $table->unique('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_paper_specs');
    }
};
