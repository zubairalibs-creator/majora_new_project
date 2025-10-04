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
        Schema::create('products', function (Blueprint $table) {
             $table->id();
            $table->unsignedBigInteger('category_id')->nullable();  
            $table->unsignedBigInteger('business_id');   
            $table->string('title');                      
            $table->text('description')->nullable();   // ✅ description column
            $table->decimal('price', 10, 2);   
            $table->string('image')->nullable();    // Image column added                 
            $table->boolean('status')->default(1);  // 1 = active, 0 = inactive
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
