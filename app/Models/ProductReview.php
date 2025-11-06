<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'review',
    ];

    protected $casts = [
        'review' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        // Translate on create
        static::creating(function ($model) {
            if (is_string($model->review)) {
                $model->review = TranslationHelper::translateToArabic($model->review);
            }
        });

        // Translate on update
        static::updating(function ($model) {
            if (is_string($model->review)) {
                $model->review = TranslationHelper::translateToArabic($model->review);
            }
        });
    }

    // Automatically return value in current locale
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
