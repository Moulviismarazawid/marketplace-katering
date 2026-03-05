<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no','customer_id','merchant_id','delivery_date','notes','status',
        'subtotal','service_fee','discount','fee_amount','net_income','total'
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'subtotal' => 'integer',
        'service_fee' => 'integer',
        'discount' => 'integer',
        'fee_amount' => 'integer',
        'net_income' => 'integer',
        'total' => 'integer',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function scopeValid($query)
    {
        return $query->whereIn('status', ['confirmed', 'completed']);
    }

    public function calculateFee(): void
    {
        $feePercent = MarketplaceSettings::getFeePercent();
        $this->fee_amount = round($this->total * $feePercent / 100);
        $this->net_income = $this->total - $this->fee_amount;
        $this->save();
    }
}
