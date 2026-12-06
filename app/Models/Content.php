<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    /**
     * type: profil | struktur | pengurus | berita | galeri | testimoni | faq
     * FAQ      : title = pertanyaan, subtitle = kategori, body = jawaban
     * struktur : image = gambar bagan struktur organisasi (yang terbaru ditampilkan)
     * pengurus : title = nama, subtitle = jabatan, image = foto, sort_order = urutan tampil (kecil = lebih dulu)
     */
    protected $fillable = ['type', 'title', 'subtitle', 'body', 'image', 'sort_order'];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}