<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// language translation
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'promo_code',
        'discount',
        'status',
    ];

    // language translation
    protected $casts = [
        'promo_code' => 'array',
    ];

    /**
     * Automatically translate promo_code to Arabic on create and update
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (is_string($model->promo_code)) {
                $model->promo_code = TranslationHelper::translatePromoCode($model->promo_code);
            }
        });

        static::updating(function ($model) {
            if (is_string($model->promo_code)) {
                $model->promo_code = TranslationHelper::translatePromoCode($model->promo_code);
            }
        });
    }

    /**
     * Apply translation helper manually (if needed)
     */
    protected function applyTranslation()
    {
        if (isset($this->promo_code) && is_string($this->promo_code)) {
            $this->promo_code = TranslationHelper::translateToArabic($this->promo_code);
        }
    }

    /**
     * Automatically return promo_code based on current locale
     */
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);
        if (is_array($value)) {
            $locale = App::getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }
}
