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
        DB::table('coupons')->get()->each(function ($coupon) {
            DB::table('coupons')
                ->where('id', $coupon->id)
                ->update([
                    'promo_code' => json_encode([
                        'en' => $coupon->promo_code,
                        'ar' => $coupon->promo_code
                    ])
                ]);
        });

        // Step 2: Change column type to JSON
        Schema::table('coupons', function (Blueprint $table) {
            $table->json('promo_code')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('coupons')->get()->each(function ($coupon) {
            $promo = json_decode($coupon->promo_code, true);
            DB::table('coupons')
                ->where('id', $coupon->id)
                ->update([
                    'promo_code' => $promo['en'] ?? null
                ]);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->string('promo_code', 255)->change();
        });
    }
};
