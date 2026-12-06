<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalystRequest extends Model
{
    protected $fillable = [
        'full_name',
        'dni',
        'phone',
        'product',
        'notes',
        'consent',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
        ];
    }
}
