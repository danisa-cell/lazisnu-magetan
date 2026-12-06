<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuperAdminController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->get();
        $donations = Donation::with('program')->latest()->get();
        $setting = SiteSetting::firstOrCreate([]);

        $stats = [
            'total_programs'  => $programs->count(),
            'total_donations' => $donations->count(),
            'verified_amount' => $donations->where('status', 'verified')->sum('amount'),
            'pending_count'   => $donations->where('status', 'pending')->count(),
            'rejected_count'  => $donations->where('status', 'rejected')->count(),
        ];

        return view('admin.dashboard', compact('programs', 'donations', 'setting', 'stats'));
    }

    public function storeProgram(Request $request)
    {
        $data = $request->validate([
            'pilar_code'       => 'required|string|max:50',
            'title'            => 'required|string|max:150',
            'description'      => 'required|string',
            'indicator'        => 'required|string|max:150',
            'target_amount'    => 'required|integer|min:100000',
            // Terkumpul tidak lagi diisi manual, dihitung dari donasi terverifikasi
            'collected_amount' => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['collected_amount'] = 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        Program::create($data);

        return back()->with('success', 'Program baru & gambar berhasil ditambahkan.');
    }

    public function updateProgram(Request $request, Program $program)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:150',
            'indicator'        => 'required|string|max:150',
            'target_amount'    => 'required|integer|min:100000',
            'collected_amount' => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Nilai Terkumpul dari form diabaikan, tetap dihitung otomatis
        unset($data['collected_amount']);

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);
        $program->refreshCollectedAmount();

        return back()->with('success', 'Data & gambar program berhasil diperbarui.');
    }

    public function destroyProgram(Program $program)
    {
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }
        $program->delete();

        return back()->with('success', 'Program berhasil dihapus.');
    }

    public function updateSetting(Request $request)
    {
        $setting = SiteSetting::firstOrCreate([]);

        $data = $request->validate([
            'hero_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'logo_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'qr_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bri_account'       => 'required|string|max:60',
            'bsi_account'       => 'required|string|max:60',
            'cp_hanif'          => 'required|string|max:30',
            'cp_kholis'         => 'required|string|max:30',
            'secretariat'       => 'nullable|string|max:255',
            // Pengaturan kalkulator zakat (opsional, hanya diubah kalau diisi)
            'gold_price'        => 'nullable|integer|min:0',
            'silver_price'      => 'nullable|integer|min:0',
            'nisab_gold_gram'   => 'nullable|integer|min:1',
            'nisab_silver_gram' => 'nullable|integer|min:1',
        ]);

        foreach (['hero_image', 'logo_image', 'qr_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($setting->$field) {
                    Storage::disk('public')->delete($setting->$field);
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            }
        }

        // Kolom zakat diisi eksplisit (tidak bergantung pada $fillable SiteSetting)
        // dan dilewati bila kosong supaya tidak menimpa nilai lama dengan null.
        foreach (['gold_price', 'silver_price', 'nisab_gold_gram', 'nisab_silver_gram'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null) {
                $setting->$field = $data[$field];
            }
            unset($data[$field]);
        }

        $setting->update($data);

        return back()->with('success', 'Pengaturan gambar (Hero, Logo, QR) & info lembaga berhasil disimpan.');
    }

    public function verifyDonation(Donation $donation)
    {
        if ($donation->status === Donation::STATUS_VERIFIED) {
            return back()->with('success', 'Donasi atas nama ' . $donation->donor_name . ' sudah terverifikasi sebelumnya.');
        }

        DB::transaction(function () use ($donation) {
            $donation->update([
                'status'         => Donation::STATUS_VERIFIED,
                'verified_at'    => now(),
                'verified_by'    => Auth::id(),
                'rejection_note' => null,
            ]);

            $this->syncProgramTotal($donation);
        });

        return back()->with('success', 'Donasi atas nama ' . $donation->donor_name . ' telah diverifikasi.');
    }

    public function rejectDonation(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'rejection_note' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($donation, $data) {
            $donation->update([
                'status'         => Donation::STATUS_REJECTED,
                'verified_at'    => null,
                'verified_by'    => Auth::id(),
                'rejection_note' => $data['rejection_note'] ?? null,
            ]);

            // Kalau sebelumnya sudah terverifikasi, angka program ikut turun
            $this->syncProgramTotal($donation);
        });

        return back()->with('success', 'Donasi atas nama ' . $donation->donor_name . ' ditandai ditolak.');
    }

    /** Hitung ulang angka Terkumpul program yang terkait dengan donasi ini */
    private function syncProgramTotal(Donation $donation): void
    {
        if ($donation->program_id && $program = Program::find($donation->program_id)) {
            $program->refreshCollectedAmount();
        }
    }
}