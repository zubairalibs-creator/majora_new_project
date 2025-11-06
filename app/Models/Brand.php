<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Translation support
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    protected $casts = [
        'name' => 'array',
    ];

    /**
     * Relationship: A brand can have many products.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Boot method: auto-translate on create/update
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
     * Translate brand name to Arabic (or other locales)
     */
    protected function applyTranslation()
    {
        if (isset($this->name) && is_string($this->name)) {
            $this->name = TranslationHelper::translateToArabic($this->name);
        }
    }

    /**
     * Return translated brand name based on current locale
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

    /**
     * Get the slug based on current locale
     */
    public function getLocalizedSlugAttribute()
    {
        $locale = App::getLocale();

        if ($locale === 'ar') {
            // Arabic slug via helper
            return TranslationHelper::convertToSlugArabic($this->name);
        }

        // Default English slug from DB
        return $this->slug;
    }
}
