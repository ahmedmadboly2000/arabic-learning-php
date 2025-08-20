<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlphabetLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter',
        'name_en',
        'voice_ar',
        'voice_en',
        'image',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
