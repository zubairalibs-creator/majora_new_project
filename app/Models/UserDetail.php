<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class UserDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'business_name',
        'address',
        'address2',
        'dob',
        'profile_image',
        'country_id', 
        'state_id', 
        'city_id',
        'zip_code'
    ];
    protected $casts = [
        'business_name' => 'array',
        'address' => 'array',
        'address2' => 'array',
        'city' => 'array',
        'country' => 'array',
    ];

    public function country() {
        return $this->belongsTo(Country::class);
    }
    public function state() {
        return $this->belongsTo(State::class);
    }
    public function city() {
        return $this->belongsTo(City::class);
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

    protected function applyAutoTranslation()
    {
        $fieldsToTranslate = ['business_name', 'address', 'address2', 'city', 'country'];

        foreach ($fieldsToTranslate as $field) {
            if (isset($this->{$field}) && is_string($this->{$field})) {
                $this->{$field} = TranslationHelper::translateToArabic($this->{$field});
            }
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
