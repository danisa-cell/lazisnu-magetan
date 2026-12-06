<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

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

        return view('front.home', compact('programs', 'setting'));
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