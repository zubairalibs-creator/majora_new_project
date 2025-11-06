<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class Country extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'iso_code'];

    // Cast name and iso_code as array for multi-language
    protected $casts = [
        'name' => 'array',
        'iso_code' => 'array',
    ];

    public function states()
    {
        return $this->hasMany(State::class);
    }

    // Translate name and iso_code on create/update
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (is_string($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
            if (is_string($model->iso_code)) {
                $model->iso_code = TranslationHelper::translateToArabic($model->iso_code);
            }
        });

        static::updating(function ($model) {
            if (is_string($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
            if (is_string($model->iso_code)) {
                $model->iso_code = TranslationHelper::translateToArabic($model->iso_code);
            }
        });
    }

    // Automatically return value based on locale
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);
        if (in_array($key, ['name', 'iso_code']) && is_array($value)) {
            $locale = App::getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }
}
