<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ContentController extends Controller
{
    // 'testimoni' dihapus: bagian Testimoni di beranda sekarang diambil dari FAQ
    private const TYPES = ['profil', 'struktur', 'pengurus', 'berita', 'galeri', 'faq'];

    // Tipe konten yang hanya berisi teks (tanpa foto)
    private const TEXT_ONLY = ['profil'];

    private function rules(Request $request): array
    {
        // Gambar bagan struktur biasanya lebih besar dari foto biasa
        $maxImage = $request->input('type') === 'struktur' ? 4096 : 2048;

        return [
            'type'       => ['required', Rule::in(self::TYPES)],
            'title'      => ['required', 'string', 'max:255'],
            'subtitle'   => ['nullable', 'string', 'max:255'],
            // FAQ dan Profil/Visi/Misi wajib punya isi
            'body'       => [Rule::requiredIf(in_array($request->input('type'), ['faq', 'profil'], true)), 'nullable', 'string', 'max:5000'],
            'image'      => ['nullable', 'image', 'max:' . $maxImage],
            // Urutan jabatan (dipakai untuk pengurus): angka kecil tampil lebih dulu
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if (in_array($data['type'], self::TEXT_ONLY, true)) {
            // Visi & Misi tidak memakai foto
            unset($data['image']);
        } elseif ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('contents', 'public');
        }

        Content::create($data);

        return redirect(url()->previous() . '#' . $data['type'])->with('success', 'Data berhasil disimpan.');
    }

    public function update(Request $request, Content $content)
    {
        $data = $request->validate($this->rules($request));

        // Urutan hanya diubah bila memang dikirim dari form (form pengurus)
        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = $data['sort_order'] ?? 0;
        }

        if (in_array($data['type'], self::TEXT_ONLY, true)) {
            // Bersihkan foto lama (data lama sebelum fitur foto dihapus)
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }
            $data['image'] = $request->file('image')->store('contents', 'public');
        } else {
            unset($data['image']); // pertahankan foto lama
        }

        $content->update($data);

        return redirect(url()->previous() . '#' . $data['type'])->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Content $content)
    {
        $type = $content->type;

        if ($content->image) {
            Storage::disk('public')->delete($content->image);
        }
        $content->delete();

        return redirect(url()->previous() . '#' . $type)->with('success', 'Data berhasil dihapus.');
    }
}