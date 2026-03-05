<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    protected $fillable = [
        'user_id','company_name','address','city','phone','description','is_active',
        'approved_at','approved_by','suspended_at','suspend_reason'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'approved_at' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function approvedByUser(){ return $this->belongsTo(\App\Models\User::class, 'approved_by'); }

    public function scopePublic($q){
        return $q->where('is_active',1)->whereNotNull('approved_at')->whereNull('suspended_at');
    }
}
