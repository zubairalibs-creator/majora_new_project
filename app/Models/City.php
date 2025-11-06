<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['state_id', 'name'];

    protected $casts = [
        'name' => 'array',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (is_string($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
        });

        static::updating(function ($model) {
            if (is_string($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
        });
    }

    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);
        if ($key === 'name' && is_array($value)) {
            $locale = App::getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }
}
