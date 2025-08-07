<?php

namespace App\Models;

use App\Enums\UserStatusEnum;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasRoles;
    use LogsActivity;
    use Notifiable;

    const STATUSES = [
        [
            'label' => 'Activo',
            'value' => UserStatusEnum::ACTIVO,
        ],
        [
            'label' => 'Inactivo',
            'value' => UserStatusEnum::INACTIVO,
        ],
        [
            'label' => 'Pendiente de aprobación',
            'value' => UserStatusEnum::PENDIENTE,
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'status',
        'last_activity',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_activity' => 'datetime',
        ];
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function cashCounts(): HasMany
    {
        return $this->hasMany(CashCount::class, 'created_by');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'username', 'status'])
            ->logOnlyDirty()
            ->useLogName('Usuario')
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }
}
