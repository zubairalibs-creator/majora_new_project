<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'name',
        'price',
        'inventory',
        'image',
    ];

    protected $casts = [
        'type' => 'array',
        'name' => 'array',
    ];

    /**
     * Relationship — each variant belongs to a Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Boot model to auto-translate fields on create/update
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->applyTranslation();
        });

        static::updating(function ($model) {
            $model->applyTranslation();
        });
    }

    /**
     * Apply translation helper when saving
     */
    protected function applyTranslation()
    {
        $translatableFields = ['type', 'name'];

        foreach ($translatableFields as $field) {
            // Skip if already an array with en/ar
            if (isset($this->$field) && is_array($this->$field) && isset($this->$field['en'], $this->$field['ar'])) {
                continue;
            }

            // If plain string, translate automatically
            if (isset($this->$field) && is_string($this->$field)) {
                $this->$field = [
                    'en' => $this->$field,
                    'ar' => TranslationHelper::translateToArabic($this->$field),
                ];
            }
        }
    }

    /**
     * Return translated value based on current locale
     */
    public function getTypeAttribute($value)
    {
        if (is_null($value)) return null;
        $decoded = is_array($value) ? $value : json_decode($value, true);
        $locale = App::getLocale();
        return $decoded[$locale] ?? $decoded['en'] ?? null;
    }

    public function getNameAttribute($value)
    {
        if (is_null($value)) return null;
        $decoded = is_array($value) ? $value : json_decode($value, true);
        $locale = App::getLocale();
        return $decoded[$locale] ?? $decoded['en'] ?? null;
    }
}
