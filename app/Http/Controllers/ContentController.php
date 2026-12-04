<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    private function validated(Request $request): array
    {
        return $request->validate([
            'type'     => 'required|in:profil,pengurus,berita,galeri,testimoni,faq',
            'title'    => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:150',
            'body'     => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('contents', 'public');
        }
        Content::create($data);

        return back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, Content $content)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }
            $data['image'] = $request->file('image')->store('contents', 'public');
        }
        $content->update($data);

        return back()->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Content $content)
    {
        if ($content->image) {
            Storage::disk('public')->delete($content->image);
        }
        $content->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }
}