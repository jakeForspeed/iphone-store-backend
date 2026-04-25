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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->string('sku');
            $table->unique(['product_id', 'sku']);

            $table->decimal('price', 10, 2)->index();
            $table->integer('stock')->default(0);

            // FIX: consistent type
            $table->integer('storage')->nullable()->index();

            $table->string('color')->nullable();
            $table->boolean('is_default')->default(false);

            $table->index(['product_id', 'storage']);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
