<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class ProductFaq extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'question', 'answer'];

    protected $casts = [
        'question' => 'array',
        'answer' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function boot()
    {
        parent::boot();

        // Translate on create
        static::creating(function ($model) {
            if (is_string($model->question)) {
                $model->question = TranslationHelper::translateToArabic($model->question);
            }
            if (is_string($model->answer)) {
                $model->answer = TranslationHelper::translateToArabic($model->answer);
            }
        });

        // Translate on update
        static::updating(function ($model) {
            if (is_string($model->question)) {
                $model->question = TranslationHelper::translateToArabic($model->question);
            }
            if (is_string($model->answer)) {
                $model->answer = TranslationHelper::translateToArabic($model->answer);
            }
        });
    }

    // Automatically return the value in current locale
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
