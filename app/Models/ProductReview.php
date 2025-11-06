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

    // Remove cast for now, text column can't be cast to array unless it's JSON
    // protected $casts = [
    //     'review' => 'array',
    // ];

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

        static::creating(function ($model) {
            if (!empty($model->review) && is_string($model->review)) {
                $translated = TranslationHelper::translateToArabic($model->review);
                $model->review = json_encode([
                    'en' => $model->review,       // original English stays
                    'ar' => $translated['ar']     // Arabic translation
                ]);
            }
        });

        static::updating(function ($model) {
            if (!empty($model->review) && is_string($model->review)) {
                $translated = TranslationHelper::translateToArabic($model->review);
                $model->review = json_encode([
                    'en' => $model->review,       // keep English
                    'ar' => $translated['ar']     // Arabic translation
                ]);
            }
        });
    }

    // Automatically return value in current locale
    public function getReviewAttribute($value)
    {
        $decoded = json_decode($value, true);

        if (is_array($decoded)) {
            $locale = App::getLocale();
            return $decoded[$locale] ?? $decoded['en'] ?? null;
        }

        return $value; // fallback
    }
}
