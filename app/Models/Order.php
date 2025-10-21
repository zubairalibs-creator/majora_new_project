<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country_id',
        'state_id',
        'city_id',
        'address',
        'postal',
        'payment_method',
        'status',
        'tracking_status',
        'order_number',
        'total_amount'
    ];

    /**
     * Each order belongs to one user detail
     */
   
    // app/Models/Order.php

    public function user() {
        return $this->belongsTo(User::class, 'user_id'); // name & email
    }

    public function user_detail() {
        return $this->belongsTo(UserDetail::class, 'user_id'); // phone, address, city
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

}
