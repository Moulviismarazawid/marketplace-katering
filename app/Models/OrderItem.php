<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id','menu_item_id',
        'menu_name_snapshot','price_snapshot','qty','line_total'
    ];

    protected $casts = [
        'price_snapshot' => 'integer',
        'qty' => 'integer',
        'line_total' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}