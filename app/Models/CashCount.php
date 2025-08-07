<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashCount extends Model
{
    protected $fillable = [
        'from',
        'to',
        'user_id',
        'created_by',
        'metadata',
        'total_to_pay',
        'total_paid',
        'payments_count',
    ];

    protected $casts = [
        'metadata' => 'array',
        'from' => 'datetime',
        'to' => 'datetime',
    ];

    protected $appends = ['formatted', 'code'];

    protected function formatted(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'total_to_pay' => 'C$'.number_format($this->total_to_pay, 2),
                'total_paid' => 'C$'.number_format($this->total_paid, 2),
                'difference' => 'C$'.number_format($this->total_paid - $this->total_to_pay, 2),
            ]
        );
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => str_pad($this->id, 5, '0', STR_PAD_LEFT)
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function denominations(): HasMany
    {
        return $this->hasMany(Denomination::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
