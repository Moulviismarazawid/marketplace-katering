<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id','customer_id','merchant_id',
        'method','amount','status',
        'proof_path','payer_name','reference',
        'submitted_at','verified_at','verified_by','reject_reason'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'amount' => 'integer',
    ];

    public function invoice(){ return $this->belongsTo(Invoice::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function merchant(){ return $this->belongsTo(Merchant::class); }
    public function verifier(){ return $this->belongsTo(User::class, 'verified_by'); }
}
