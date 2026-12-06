<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ContentController extends Controller
{
    private const TYPES = ['profil', 'struktur', 'pengurus', 'berita', 'galeri', 'testimoni', 'faq'];

    private function rules(Request $request): array
    {
        // Gambar bagan struktur biasanya lebih besar dari foto biasa
        $maxImage = $request->input('type') === 'struktur' ? 4096 : 2048;

        return [
            'type'       => ['required', Rule::in(self::TYPES)],
            'title'      => ['required', 'string', 'max:255'],
            'subtitle'   => ['nullable', 'string', 'max:255'],
            // FAQ wajib punya jawaban
            'body'       => [Rule::requiredIf($request->input('type') === 'faq'), 'nullable', 'string', 'max:5000'],
            'image'      => ['nullable', 'image', 'max:' . $maxImage],
            // Urutan jabatan (dipakai untuk pengurus): angka kecil tampil lebih dulu
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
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

        if ($request->hasFile('image')) {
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