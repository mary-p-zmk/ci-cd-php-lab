<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'generated_at',
        'content',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];
}
