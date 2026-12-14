<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientLogo extends Model
{
    protected $fillable = [
        'name',
        'logo_path',
        'url',
        'has_consent',
        'is_active',
        'sort',
    ];

    protected function casts(): array
    {
        return [
            'has_consent' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
