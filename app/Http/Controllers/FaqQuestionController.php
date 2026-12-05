<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\FaqQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FaqQuestionController extends Controller
{
    /**
     * PUBLIK: pengunjung mengirim pertanyaan dari website.
     */
    public function store(Request $request)
    {
        $kembali = route('home') . '#tanya-faq';

        // Honeypot anti-spam: kolom "website" tersembunyi, manusia tidak akan mengisinya.
        if ($request->filled('website')) {
            return redirect($kembali);
        }

        $v = Validator::make($request->all(), [
            'name'     => 'nullable|string|max:80',
            'contact'  => 'nullable|string|max:80',
            'question' => 'required|string|min:10|max:500',
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'question.min'      => 'Pertanyaan terlalu pendek, tulis minimal 10 karakter.',
            'question.max'      => 'Pertanyaan maksimal 500 karakter.',
            'name.max'          => 'Nama maksimal 80 karakter.',
            'contact.max'       => 'Kontak maksimal 80 karakter.',
        ]);

        if ($v->fails()) {
            return redirect($kembali)->withErrors($v, 'faq')->withInput();
        }

        $d = $v->validated();

        FaqQuestion::create([
            'name'     => isset($d['name']) ? trim($d['name']) : null,
            'contact'  => isset($d['contact']) ? trim($d['contact']) : null,
            'question' => trim($d['question']),
        ]);

        return redirect($kembali)->with('faq_sent', true);
    }

    /**
     * ADMIN: menjawab pertanyaan. Jawaban otomatis menjadi FAQ yang tampil di website
     * (disimpan ke tabel contents dengan type = faq, sama seperti menu FAQ biasa).
     */
    public function answer(Request $request, FaqQuestion $faqQuestion)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:500',
            'subtitle' => 'nullable|string|max:60',
            'body'     => 'required|string|max:5000',
        ]);

        DB::transaction(function () use ($data, $faqQuestion) {
            $faq = new Content();
            $faq->type     = 'faq';
            $faq->title    = $data['title'];
            $faq->subtitle = $data['subtitle'] ?? null;
            $faq->body     = $data['body'];
            $faq->save();

            $faqQuestion->status      = 'answered';
            $faqQuestion->answered_at = now();
            $faqQuestion->save();
        });

        return back()->with('success', 'Pertanyaan sudah dijawab dan langsung tampil di FAQ website.');
    }

    /**
     * ADMIN: hapus pertanyaan masuk (mis. spam).
     */
    public function destroy(FaqQuestion $faqQuestion)
    {
        $faqQuestion->delete();

        return back()->with('success', 'Pertanyaan dihapus.');
    }
}