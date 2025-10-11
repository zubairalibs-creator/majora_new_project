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

            // Relationship to products
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Variant details (JSON for multilingual)
            $table->json('type')->nullable(); // e.g., {"en": "Color", "ar": "اللون"}
            $table->json('name')->nullable(); // e.g., {"en": "Red", "ar": "أحمر"}

            $table->decimal('price', 10, 2)->default(0);
            $table->integer('inventory')->default(0);
            $table->string('image')->nullable();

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
