<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public const STATUS_PENDING  = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'donor_name', 'address', 'whatsapp',
        'donation_types', 'program_name', 'amount', 'status',
        // tambahan alur verifikasi
        'donation_code', 'program_id',
        'verified_at', 'verified_by', 'rejection_note',
    ];

    protected $casts = [
        'amount'      => 'integer',
        'verified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Setiap donasi baru otomatis dapat kode unik, contoh: LZN-261206-K7QM
        static::creating(function (Donation $donation) {
            if (empty($donation->donation_code)) {
                $donation->donation_code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // tanpa 0/O dan 1/I agar tidak membingungkan

        do {
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'LZN-' . now()->format('ymd') . '-' . $suffix;
        } while (static::where('donation_code', $code)->exists());

        return $code;
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_REJECTED => 'Ditolak',
            default               => 'Pending',
        };
    }
}