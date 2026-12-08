<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'shop_name',
        'email',
        'phone',
        'role',
        'tier',
        'balance',
        'status',
        'avatar',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isVip(): bool
    {
        return $this->tier === 'vip';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasSufficientBalance(float $amount): bool
    {
        return (float) $this->balance >= $amount;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function recharges(): HasMany
    {
        return $this->hasMany(WalletRecharge::class);
    }

    public function ledgers(): HasMany
    {
        return $this->hasMany(WalletLedger::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(DocumentRecord::class)->latest();
    }
}
