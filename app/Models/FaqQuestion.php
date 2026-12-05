<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqQuestion extends Model
{
    protected $fillable = ['name', 'contact', 'question', 'status', 'answered_at'];

    protected $casts = [
        'answered_at' => 'datetime',
    ];
}