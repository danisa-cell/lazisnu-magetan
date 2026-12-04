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
        $programs = Program::where('is_active', true)->latest()->get();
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
            'program_name'   => 'nullable|string|max:150',
            'amount'         => 'required|numeric|min:1000',
        ]);

        Donation::create($validated + ['status' => 'pending']);

        return response()->json(['ok' => true, 'message' => 'Data donasi tersimpan.']);
    }
}