<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Denomination extends Model
{
    protected $fillable = [
        'cash_count_id',
        'currency',
        'amount',
        'quantity',
    ];

    protected $appends = ['formatted', 'symbol'];

    const LIST = [
        [
            'currency' => 'NIO',
            'symbol' => 'C$',
            'values' => [1000, 500, 200, 100, 50, 20, 10, 5, 1, 0.5],
        ],
    ];

    public static function buildDenominations(): array
    {
        $groups = [];

        foreach (self::LIST as $group) {
            $subgroup = [];

            foreach ($group['values'] as $value) {
                $subgroup[] = [
                    'currency' => $group['currency'],
                    'symbol' => $group['symbol'],
                    'amount' => $value,
                    'quantity' => 0,
                ];
            }

            $groups[] = $subgroup;
        }

        return $groups;
    }

    public function cashCount()
    {
        return $this->belongsTo(CashCount::class);
    }

    protected function symbol(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->currency === 'NIO' ? 'C$' : null,
        );
    }

    protected function formatted(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'amount' => number_format($this->amount, 2),
                'total' => number_format($this->quantity * $this->amount, 2),
            ]
        );
    }
}
