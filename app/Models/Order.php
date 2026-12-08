<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'user_id',
        'service_id',
        'price',
        'estimated_minutes',
        'expected_delivery_at',
        'input_data',
        'attachment_path',
        'result_data',
        'result_file_path',
        'status',
        'admin_note',
        'completed_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'estimated_minutes' => 'integer',
        'expected_delivery_at' => 'datetime',
        'input_data' => 'array',
        'result_data' => 'array',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class)->orderBy('created_at', 'asc');
    }
}
