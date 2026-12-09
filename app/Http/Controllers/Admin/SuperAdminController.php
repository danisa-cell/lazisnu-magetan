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
    /** Gambar pada halaman Pengaturan: kolom => [nama tampil, batas ukuran (KB)] */
    private const GAMBAR_PENGATURAN = [
        'hero_image' => ['Banner Hero', 3072],
        'logo_image' => ['Logo Lembaga', 2048],
        'qr_image'   => ['QR Code Donasi', 2048],
    ];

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

    /** Simpan pengaturan TEKS (rekening, kontak, kalkulator). Gambar diurus method terpisah di bawah. */
    public function updateSetting(Request $request)
    {
        $setting = SiteSetting::firstOrCreate([]);

        $data = $request->validate([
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

        // Kolom zakat diisi eksplisit dan dilewati bila kosong supaya tidak menimpa nilai lama dengan null.
        foreach (['gold_price', 'silver_price', 'nisab_gold_gram', 'nisab_silver_gram'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null) {
                $setting->$field = $data[$field];
            }
            unset($data[$field]);
        }

        $setting->update($data);

        return $this->kePengaturan()->with('success', 'Pengaturan rekening, kontak, dan kalkulator berhasil disimpan.');
    }

    /** Upload / ganti satu gambar pengaturan (hero, logo, atau QR) */
    public function uploadSettingImage(Request $request, string $field)
    {
        abort_unless(array_key_exists($field, self::GAMBAR_PENGATURAN), 404);
        [$nama, $batasKb] = self::GAMBAR_PENGATURAN[$field];

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . $batasKb],
        ], [
            'image.required' => 'Pilih gambar dulu sebelum menekan Upload.',
            'image.uploaded' => 'Upload gagal: ukuran file melebihi batas server. Perbesar upload_max_filesize dan post_max_size di php.ini, lalu restart server.',
            'image.image'    => 'File harus berupa gambar.',
            'image.mimes'    => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max'      => $nama . ' maksimal ' . round($batasKb / 1024) . ' MB.',
        ]);

        $setting = SiteSetting::firstOrCreate([]);

        $pathBaru = $request->file('image')->store('settings', 'public');

        if (! $pathBaru || ! Storage::disk('public')->exists($pathBaru)) {
            return $this->kePengaturan()->withErrors(['image' => 'Gambar gagal disimpan di server. Cek izin folder storage/app/public.']);
        }

        // Hapus file lama setelah yang baru aman tersimpan
        if ($setting->$field && Storage::disk('public')->exists($setting->$field)) {
            Storage::disk('public')->delete($setting->$field);
        }

        // forceFill: tidak bergantung pada $fillable
        $setting->forceFill([$field => $pathBaru])->save();

        return $this->kePengaturan()->with('success', $nama . ' berhasil diupload (' . $pathBaru . ').');
    }

    /** Hapus satu gambar pengaturan */
    public function deleteSettingImage(string $field)
    {
        abort_unless(array_key_exists($field, self::GAMBAR_PENGATURAN), 404);
        [$nama] = self::GAMBAR_PENGATURAN[$field];

        $setting = SiteSetting::firstOrCreate([]);

        if ($setting->$field && Storage::disk('public')->exists($setting->$field)) {
            Storage::disk('public')->delete($setting->$field);
        }

        $setting->forceFill([$field => null])->save();

        return $this->kePengaturan()->with('success', $nama . ' berhasil dihapus.');
    }

    private function kePengaturan()
    {
        return redirect(route('admin.dashboard') . '#pengaturan');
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

    /** Batalkan verifikasi atau penolakan: status kembali ke Pending */
    public function unverifyDonation(Donation $donation)
    {
        if ($donation->status === Donation::STATUS_PENDING) {
            return back()->with('success', 'Donasi atas nama ' . $donation->donor_name . ' sudah berstatus Pending.');
        }

        DB::transaction(function () use ($donation) {
            $donation->update([
                'status'         => Donation::STATUS_PENDING,
                'verified_at'    => null,
                'verified_by'    => null,
                'rejection_note' => null,
            ]);

            // Angka Terkumpul program ikut turun bila sebelumnya terverifikasi
            $this->syncProgramTotal($donation);
        });

        return back()->with('success', 'Status donasi atas nama ' . $donation->donor_name . ' dikembalikan ke Pending.');
    }

    /** Hapus data donasi */
    public function destroyDonation(Donation $donation)
    {
        $nama = $donation->donor_name;

        DB::transaction(function () use ($donation) {
            $programId = $donation->program_id;
            $donation->delete();

            if ($programId && $program = Program::find($programId)) {
                $program->refreshCollectedAmount();
            }
        });

        return back()->with('success', 'Data donasi atas nama ' . $nama . ' berhasil dihapus.');
    }

    /** Hitung ulang angka Terkumpul program yang terkait dengan donasi ini */
    private function syncProgramTotal(Donation $donation): void
    {
        if ($donation->program_id && $program = Program::find($donation->program_id)) {
            $program->refreshCollectedAmount();
        }
    }
}