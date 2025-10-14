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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'business_name', 'address', 'language_preference']);
        });

        Schema::table('user_details', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('phone');
            $table->string('address2')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('remember_token');
            $table->string('business_name')->nullable()->after('phone');
            $table->string('address')->nullable()->after('business_name');
            $table->string('language_preference')->default('en')->after('address');
        });

        Schema::table('user_details', function (Blueprint $table) {
            $table->dropColumn(['business_name', 'address2']);
        });
    }
};
