<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'hero_image', 'logo_image', 'qr_image',
        'bri_account', 'bri_holder', 'bsi_account', 'bsi_holder',
        'cp_hanif', 'cp_kholis', 'secretariat'
    ];
}