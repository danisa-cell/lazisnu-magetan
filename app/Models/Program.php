<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'pilar_code', 'title', 'description', 'indicator',
        'target_amount', 'collected_amount', 'image', 'is_active'
    ];
}