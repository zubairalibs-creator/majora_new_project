<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
        'country',
        'dob',
    ];
        protected $casts = [
        'address' => 'array',
        'city' => 'array',
        'country' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

       protected static function boot()
    {
        parent::boot();

        // Translate on create
        static::creating(function ($model) {
            if (is_string($model->category)) {
                $model->category = TranslationHelper::translateToArabic($model->category);
            }
        });

        // Translate on update
        static::updating(function ($model) {
            if (is_string($model->category)) {
                $model->category = TranslationHelper::translateToArabic($model->category);
            }
        });
    }

    // Automatically return value based on current locale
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
