<?php

namespace App\Models;

use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(User::class, 'id', 'user_id');
    }

    public function orderItems(){
        return $this->hasMany(OrderItem::class,'order_id','id');
    }
}
