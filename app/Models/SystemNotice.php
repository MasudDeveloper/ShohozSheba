<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemNotice extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type', // info, warning, danger, marquee
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
