<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berles extends Model
{
    protected $table = 'berlesek'; // ← EZT ADD HOZZÁ

    protected $fillable = [
        'uid',
        'chefId',
        'startDate',
        'endDate',
        'dailyRate',
        'baseFee',
    ];

    protected $casts = [
        'startDate' => 'datetime',
        'endDate'   => 'datetime',
    ];

    public function getTotalPriceAttribute(): int
    {
        $days = $this->startDate->diffInDays($this->endDate) + 1;
        return ($days * $this->dailyRate) + $this->baseFee;
    }

    protected $appends = ['totalPrice'];
}