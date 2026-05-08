<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'table_number',
        'note',
        'payment_method',
        'total_price',
        'bukti_pembayaran',
        'status'
    ];

    // 🔥 RELASI KE DETAIL
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    // 🔥 RELASI KE USER (INI YANG KURANG)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}