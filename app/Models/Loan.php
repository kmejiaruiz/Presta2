<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Loan extends Model implements HasMedia
{
    use InteractsWithMedia;
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = [
        'amount',
        'interest_type',
        'interest_percentage',
        'interest_amount',
        'total_amount',
        'start_date',
        'end_date',
        'frequency',
        'payment_type',
        'payment_amount',
        'payment_quantity',
        'last_payment_amount',
        'client_id',
        'user_id',
        'authorized_by',
        'authorized_at',
    ];

    protected $casts = [
        'start_date' => 'datetime:Y-m-d',
        'end_date' => 'datetime:Y-m-d',
    ];

    protected $appends = ['code', 'status', 'balance', 'expired_payments', 'description', 'formatted'];

    const FREQUENCIES = ['UNICO PAGO', 'SEMANAL', 'QUINCENAL', 'LUNES A VIERNES'];

    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function authorizer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => str_pad($this->id, 5, '0', STR_PAD_LEFT)
        );
    }

    protected function balance(): Attribute
    {
        $balance = $this->payments()->sum('amount_paid');
        $result = $this->total_amount - $balance;

        return Attribute::make(
            get: fn () => [
                'pending' => $result > 0 ? $result : 0,
                'paid' => $balance,
            ]
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn () => sprintf(
                "Préstamo de C$%s con interés de C$%s (%s%%)\nAbono %s de C$%s",
                number_format($this->amount, 2),
                number_format($this->interest_amount, 2),
                number_format($this->interest_percentage),
                $this->frequency,
                number_format($this->payment_amount, 2),
            )
        );
    }

    protected function formatted(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'total_amount' => 'C$'.number_format($this->total_amount, 2),
                'amount' => 'C$'.number_format($this->amount, 2),
                'interest_amount' => 'C$'.number_format($this->interest_amount, 2),
                'payment_amount' => 'C$'.number_format($this->payment_amount, 2),
                'last_payment_amount' => $this->last_payment_amount ? 'C$'.number_format($this->last_payment_amount, 2) : null,
                'balance' => [
                    'pending' => 'C$'.number_format($this->balance['pending'], 2),
                    'paid' => 'C$'.number_format($this->balance['paid'], 2),
                ],
            ]
        );
    }

    public function expiredPayments(): Attribute
    {
        $expired = $this->payments()
            ->whereDate('date_to_pay', '<', now()->format('Y-m-d'))
            ->isPending()
            ->get(['id', 'amount_to_pay']);

        return Attribute::make(
            get: fn () => [
                'amount' => $expired->sum('amount_to_pay'),
                'count' => $expired->count(),
            ]
        );
    }

    protected function status(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (! $this->authorized_by) {
                    return 'NO AUTORIZADO';
                }

                if ($this->balance['pending'] <= 0) {
                    return 'COMPLETADO';
                }

                if (Carbon::now()->isBetween($this->start_date, $this->end_date)) {
                    return 'EN CURSO';
                }

                return 'EXPIRADO';
            }
        );
    }

    public function scopeIsAuthorized(Builder $builder): Builder
    {
        return $builder->whereNotNull('authorized_by')->whereNotNull('authorized_at');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->useLogName('Prestamo')
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }

    public function scopeOnlyMyLoan(Builder $query): Builder
    {
        return $query->where('user_id', auth()->id())
            ->orWhereHas('users', function ($query) {
                $query->where('users.id', auth()->id());
            });
    }
}
