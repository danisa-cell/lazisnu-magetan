<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    /** tema => [nama tampil, id checkbox jenis donasi yang otomatis dipilih saat tombol utama ditekan] */
    public const THEMES = [
        'zakat'   => ['Zakat', 'cbZakatMal'],
        'infak'   => ['Infak', 'cbInfak'],
        'sedekah' => ['Sedekah', 'cbSedekah'],
        'koin'    => ['Koin NU', 'cbKoinNU'],
        'wakaf'   => ['Wakaf', ''],
        'umum'    => ['Umum', ''],
    ];

    protected $fillable = [
        'theme', 'tag', 'title', 'headline_1', 'headline_2', 'description', 'badge',
        'arabic', 'translation', 'source', 'image', 'btn1_text', 'btn2_text', 'btn2_link',
        'chips', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeTampil($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getJenisCheckboxAttribute(): string
    {
        return self::THEMES[$this->theme][1] ?? '';
    }

    public function getChipListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->chips))));
    }
}