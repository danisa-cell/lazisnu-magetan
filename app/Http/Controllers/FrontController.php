<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Donation;
use App\Models\HeroSlide;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class FrontController extends Controller
{
    public function index()
    {
        // Urutan kartu mengikuti nomor pilar (1 sampai 5); program dalam satu pilar urut dari yang terlama
        $urutanPilar = ['kemanusiaan', 'cerdas', 'sehat', 'berdaya', 'hijau'];
        $programs = Program::where('is_active', true)->get()
            ->sortBy(fn ($p) => [
                ($i = array_search($p->pilar_code, $urutanPilar, true)) === false ? 99 : $i,
                $p->id,
            ])
            ->values();

        $setting = SiteSetting::first();

        // Slide banner hero (kosong bila tabel belum dimigrasi, beranda memakai slide bawaan)
        $heroSlides = Schema::hasTable('hero_slides')
            ? HeroSlide::tampil()->get()
            : collect();

        // Konten dinamis dari Super Admin (berita, galeri, profil, faq) urut terbaru di depan
        $konten = Schema::hasTable('contents')
            ? Content::orderByDesc('id')->get()->groupBy('type')
            : collect();

        return view('front.home', compact('programs', 'setting', 'heroSlides', 'konten'));
    }

    public function storeDonation(Request $request)
    {
        $validated = $request->validate([
            'donor_name'     => 'required|string|max:120',
            'address'        => 'nullable|string|max:255',
            'whatsapp'       => 'required|string|max:25',
            'donation_types' => 'required|string|max:150',
            'program_id'     => 'nullable|integer|exists:programs,id',
            'program_name'   => 'nullable|string|max:150',
            'amount'         => 'required|numeric|min:1000',
        ]);

        // Kalau donatur memilih program dari kartu, nama program diambil dari database
        if (!empty($validated['program_id'])) {
            $validated['program_name'] = Program::whereKey($validated['program_id'])->value('title');
        }

        Donation::create($validated + ['status' => 'pending']);

        return response()->json(['ok' => true, 'message' => 'Data donasi tersimpan.']);
    }
}