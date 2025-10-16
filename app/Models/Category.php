<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// lenguage translation
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    // Mass assignable fields
    protected $fillable = [
        'business_id',
        'parent_id',
        'category',
        'image',
        'status',
    ];
    // language translaiton
    protected $casts = [
        'category' => 'array',
    ];



    /**
     * Parent category relationship
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Products Many-to-Many relationship
     */
    public function products() {
        return $this->belongsToMany(Product::class, 'category_product', 'category_id', 'product_id');
    }








    /**
     * Set default business_id if null
     */
    protected static function booted()
    {
        static::creating(function ($category) {
            if (!$category->business_id) {
                $category->business_id = auth()->user()->business_id ?? 1;
            }
        });
    }


    // language translation mutator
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

    /**
     * Apply translation to the category field
     */
    protected function applyTranslation()
    {
        if (isset($this->category) && is_string($this->category)) {
            $this->category = TranslationHelper::translateToArabic($this->category);
        }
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
