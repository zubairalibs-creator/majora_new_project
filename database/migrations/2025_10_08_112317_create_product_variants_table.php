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

            // Variant details
            $table->enum('type', ['Weight', 'Color', 'Size'])->default('Weight'); // Added 'Size' for flexibility
            $table->string('name');          // e.g., "Red", "1kg", "Large"
          
            $table->decimal('price', 10, 2)->default(0); // Default 0 to avoid null issues
            $table->integer('inventory')->default(0); // Default inventory to 0
            $table->string('image')->nullable(); // Optional image per variant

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
