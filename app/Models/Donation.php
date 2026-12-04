<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'donor_name', 'address', 'whatsapp',
        'donation_types', 'program_name', 'amount', 'status'
    ];
}
