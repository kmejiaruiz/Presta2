<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Payment extends Model
{
    use LogsActivity;

    protected $fillable = [
        'amount_to_pay',
        'amount_paid',
        'date_to_pay',
        'paid_at',
        'loan_id',
        'user_id',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    protected static $recordEvents = ['updated', 'deleted'];

    protected function formatted(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'amount_to_pay' => 'C$'.number_format($this->amount_to_pay, 2),
                'amount_paid' => $this->amount_paid ? 'C$'.number_format($this->amount_paid, 2) : null,
            ]
        );
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => str_pad($this->id, 5, '0', STR_PAD_LEFT)
        );
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected $appends = ['status', 'formatted', 'code'];

    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->paid_at && $this->amount_paid ? 'COMPLETADO' : ($this->date_to_pay < now()->format('Y-m-d') ? 'VENCIDO' : 'PENDIENTE')
        );
    }

    public function scopeIsPending(Builder $query)
    {
        return $query->whereNull('amount_paid')->whereNull('paid_at');
    }

    public function scopeDate(Builder $query, $date)
    {
        return $query->whereDate('date_to_pay', $date);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'amount_to_pay',
                'amount_paid',
                'date_to_pay',
                'paid_at',
            ])
            ->logOnlyDirty()
            ->useLogName('Pago')
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }
}
