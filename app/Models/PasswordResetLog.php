<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'reset_by',
        'method',
        'ip_address',
        'reset_at',
    ];

    protected function casts(): array
    {
        return [
            'reset_at' => 'datetime',
        ];
    }
}