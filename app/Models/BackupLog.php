<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    protected $fillable = [
        'filename',
        'method',
        'size_bytes',
        'disk',
        'remote_path',
        'sucesso',
        'erro',
    ];

    protected function casts(): array
    {
        return [
            'sucesso' => 'boolean',
        ];
    }
}
