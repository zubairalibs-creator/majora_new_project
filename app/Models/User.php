<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Language translation support
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'facebook_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'name' => 'array',
    ];

    /**
     * Relations
     */

    // User has one detail
    public function detail()
    {
        return $this->hasOne(UserDetail::class, 'user_id');
    }

    // Orders 
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // User has many roles (assuming you are using a roles table)
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Helper functions
     */

    // Check if user has a specific role
    public function hasRole($roleName)
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    /*---------------------------------------------------
     | AUTO TRANSLATION HANDLING
     *--------------------------------------------------*/
    protected static function boot()
    {
        parent::boot();

        // On create: translate text fields
        static::creating(function ($model) {
            $model->applyAutoTranslation();
        });

        // On update: translate text fields
        static::updating(function ($model) {
            $model->applyAutoTranslation();
        });
    }

    /**
     * Apply translation to selected fields
     */
    protected function applyAutoTranslation()
    {
        $fieldsToTranslate = ['name'];

        foreach ($fieldsToTranslate as $field) {
            if (isset($this->{$field}) && is_string($this->{$field})) {
                $this->{$field} = TranslationHelper::translateToArabic($this->{$field});
            }
        }
    }

    /**
     * Return translated value based on current locale automatically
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


}
