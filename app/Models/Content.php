<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    /**
     * type: profil | pengurus | berita | galeri | testimoni | faq
     * FAQ  : title = pertanyaan, subtitle = kategori, body = jawaban
     */
    protected $fillable = ['type', 'title', 'subtitle', 'body', 'image'];
}