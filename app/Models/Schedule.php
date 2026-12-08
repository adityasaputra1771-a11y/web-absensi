<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public const DEFAULT_CHECKOUT_START = '12:00:00';

    protected $fillable = ['scan_start_time', 'start_time', 'checkout_start_time'];

    public static function checkoutStart(?self $schedule): string
    {
        return substr($schedule?->checkout_start_time ?? self::DEFAULT_CHECKOUT_START, 0, 5);
    }
}
