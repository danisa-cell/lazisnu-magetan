<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuperAdminController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->get();
        $donations = Donation::latest()->get();
        $setting = SiteSetting::firstOrCreate([]);

        $stats = [
            'total_programs'  => $programs->count(),
            'total_donations' => $donations->count(),
            'verified_amount' => $donations->where('status', 'verified')->sum('amount'),
            'pending_count'   => $donations->where('status', 'pending')->count(),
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
            'collected_amount' => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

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
            'collected_amount' => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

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
            'hero_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'logo_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'qr_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bri_account' => 'required|string|max:60',
            'bsi_account' => 'required|string|max:60',
            'cp_hanif'    => 'required|string|max:30',
            'cp_kholis'   => 'required|string|max:30',
            'secretariat' => 'nullable|string|max:255',
        ]);

        foreach (['hero_image', 'logo_image', 'qr_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($setting->$field) {
                    Storage::disk('public')->delete($setting->$field);
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            }
        }

        $setting->update($data);

        return back()->with('success', 'Pengaturan gambar (Hero, Logo, QR) & info lembaga berhasil disimpan.');
    }

    public function verifyDonation(Donation $donation)
    {
        $donation->update(['status' => 'verified']);

        return 
        back()->with('success', 'Donasi atas nama ' . $donation->donor_name . ' telah diverifikasi.');
    }
}