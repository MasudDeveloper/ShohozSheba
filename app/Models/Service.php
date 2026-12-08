<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'notice',
        'delivery_time',
        'estimated_minutes',
        'icon',
        'type', // 'auto', 'manual'
        'regular_price',
        'vip_price',
        'route_name',
        'input_fields',
        'order_position',
        'is_active',
    ];

    protected $casts = [
        'regular_price' => 'decimal:2',
        'vip_price' => 'decimal:2',
        'estimated_minutes' => 'integer',
        'input_fields' => 'array',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getPriceForUser(?User $user): float
    {
        if ($user && $user->isVip()) {
            return (float) $this->vip_price;
        }
        return (float) $this->regular_price;
    }
}
