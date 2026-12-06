<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'pilar_code', 'title', 'description', 'indicator',
        'target_amount', 'collected_amount', 'image', 'is_active'
    ];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Hitung ulang "Terkumpul" dari donasi berstatus verified.
     * Dipanggil setiap kali donasi diverifikasi atau ditolak.
     */
    public function refreshCollectedAmount(): void
    {
        $total = $this->donations()
            ->where('status', Donation::STATUS_VERIFIED)
            ->sum('amount');

        $this->update(['collected_amount' => $total]);
    }

    /** Persentase capaian (0-100) untuk progress bar di web publik */
    public function getProgressPercentAttribute(): int
    {
        if (!$this->target_amount || $this->target_amount <= 0) {
            return 0;
        }

        return (int) min(100, round($this->collected_amount / $this->target_amount * 100));
    }
}