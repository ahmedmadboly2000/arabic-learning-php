<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArrangeSentence extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'category',
        'correct',
        'shuffled',
    ];

    protected $casts = [
        'shuffled' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
