<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_uploads', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();

            $table->string('file_url');
            $table->string('cloudinary_public_id')->nullable();
            $table->string('original_name')->nullable();
            $table->string('file_type')->nullable();

            $table->string('design_type')->nullable();
            $table->string('design_preview_url')->nullable();
            $table->string('render_pdf_url')->nullable();

            $table->timestamps();

            $table->index(['order_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_uploads');
    }
};