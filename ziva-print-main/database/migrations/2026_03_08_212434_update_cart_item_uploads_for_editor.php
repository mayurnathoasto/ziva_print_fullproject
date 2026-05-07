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
        Schema::table('cart_item_uploads', function (Blueprint $table) {
            $table->string('design_type')->nullable()->after('file_type');
            // upload | template | editor

            $table->string('design_preview_url')->nullable()->after('design_type');
            $table->string('render_pdf_url')->nullable()->after('design_preview_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_item_uploads', function (Blueprint $table) {
            $table->dropColumn([
                'design_type',
                'design_preview_url',
                'render_pdf_url',
            ]);
        });
    }
};