<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no','order_id','issued_at','due_date','status','subtotal','total'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'due_date' => 'date',
        'subtotal' => 'integer',
        'total' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function payments(){ return $this->hasMany(\App\Models\Payment::class); }
}