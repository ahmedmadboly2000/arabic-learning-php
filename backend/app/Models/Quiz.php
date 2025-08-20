<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'question_en',
        'question_ar',
        'choices',
        'correct_answer',
        'category',
    ];

    protected $casts = [
        'choices' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
