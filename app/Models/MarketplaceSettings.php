<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketplaceSettings extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getFeePercent(): int
    {
        $setting = self::where('key', 'fee_percent')->first();
        return $setting ? (int) $setting->value : 12;
    }

    public static function setFeePercent(int $percent): void
    {
        self::updateOrCreate(
            ['key' => 'fee_percent'],
            ['value' => $percent]
        );
    }
}
