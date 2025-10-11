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
        Schema::table('product_variants', function (Blueprint $table) {
            // ✅ Step 1: Add JSON column safely (only if it doesn’t exist)
            if (!Schema::hasColumn('product_variants', 'type')) {
                $table->json('type')->nullable()->after('product_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            // ✅ Step 2: Remove JSON column on rollback (only if it exists)
            if (Schema::hasColumn('product_variants', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
