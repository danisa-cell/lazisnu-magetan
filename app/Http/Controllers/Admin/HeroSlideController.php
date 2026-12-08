<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HeroSlideController extends Controller
{
    private function aturan(): array
    {
        return [
            'theme'       => ['required', Rule::in(array_keys(HeroSlide::THEMES))],
            'tag'         => 'nullable|string|max:40',
            'title'       => 'required|string|max:60',
            'headline_1'  => 'required|string|max:60',
            'headline_2'  => 'nullable|string|max:60',
            'description' => 'required|string|max:400',
            'badge'       => 'nullable|string|max:80',
            'arabic'      => 'nullable|string|max:400',
            'translation' => 'nullable|string|max:400',
            'source'      => 'nullable|string|max:80',
            'btn1_text'   => 'required|string|max:30',
            'btn2_text'   => 'nullable|string|max:30',
            'btn2_link'   => ['nullable', 'string', 'max:150', 'regex:/^(#|\/|https?:\/\/)/'],
            'chips'       => 'nullable|string|max:200',
            'sort_order'  => 'nullable|integer|min:0|max:9999',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];
    }

    private function pesan(): array
    {
        return [
            'image.image'      => 'File harus berupa gambar.',
            'image.mimes'      => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max'        => 'Gambar slide maksimal 3 MB.',
            'image.uploaded'   => 'Upload gagal: ukuran file melebihi batas server. Perbesar upload_max_filesize dan post_max_size di php.ini, lalu restart server.',
            'btn2_link.regex'  => 'Tujuan tombol kedua tidak valid.',
        ];
    }

    private function kembali()
    {
        return redirect(route('admin.dashboard') . '#hero');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            $data['sort_order'] = ((int) HeroSlide::max('sort_order')) + 1;
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        HeroSlide::create($data);

        return $this->kembali()->with('success', 'Slide baru berhasil ditambahkan.');
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            $data['sort_order'] = $heroSlide->sort_order;
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($heroSlide->image) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $data['image'] = $request->file('image')->store('hero', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            if ($heroSlide->image) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $heroSlide->update($data);

        return $this->kembali()->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image) {
            Storage::disk('public')->delete($heroSlide->image);
        }
        $heroSlide->delete();

        return $this->kembali()->with('success', 'Slide berhasil dihapus.');
    }
}