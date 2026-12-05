{{--
    Kotak "Pertanyaan Masuk dari Website" untuk menu FAQ di dashboard super admin.
    Simpan di: resources/views/admin/faq-masuk.blade.php
    Dipanggil dari admin/dashboard.blade.php dengan: @include('admin.faq-masuk')
--}}
@php
    $qSiap = \Illuminate\Support\Facades\Schema::hasTable('faq_questions')
        && \Illuminate\Support\Facades\Route::has('admin.faq-questions.answer');
    $qAntri = $qSiap ? \App\Models\FaqQuestion::where('status', 'pending')->oldest()->get() : collect();
    $qSudah = $qSiap ? \App\Models\FaqQuestion::where('status', 'answered')->count() : 0;
    $katSaran = $katSaran ?? collect(['Zakat', 'Infak & Sedekah', 'Wakaf', 'Donasi', 'Umum']);
@endphp

<style>
.fqm-item{border:1.5px solid #c6d7cd;border-left:5px solid #ffc107;border-radius:12px;background:#fff;padding:12px 14px;margin-bottom:12px;box-shadow:0 4px 12px rgba(15,23,19,.08)}
.fqm-meta{display:flex;flex-wrap:wrap;gap:4px 16px;align-items:center;margin-bottom:10px;color:#4d6457;font-size:.88rem}
.fqm-meta b{color:#0f1713}
.fqm-meta a{color:#007a3d;font-weight:700}
.fqm-aksi{display:flex;gap:8px;flex-wrap:wrap}
.fqm-kosong{text-align:center;color:#75837b;padding:22px 10px}
.fqm-kosong i{display:block;font-size:2rem;color:#9fbbab;margin-bottom:6px}
.fqm-info{margin-top:4px;color:#5f7a6c;font-size:.88rem}
</style>

<div class="card fqm">
    <h3>Pertanyaan Masuk dari Website <span class="pill k" style="margin-left:auto">{{ $qAntri->count() }} menunggu</span></h3>
    <div class="isi">
        @if(!$qSiap)
            <div class="alert m" style="margin:0">Fitur ini belum aktif. Jalankan <b>php artisan migrate</b> dan tambahkan route <b>admin.faq-questions.answer</b> di <b>routes/web.php</b>.</div>
        @elseif($qAntri->isEmpty())
            <div class="fqm-kosong"><i class="fas fa-inbox"></i>Belum ada pertanyaan baru dari pengunjung.<br>Pertanyaan yang diketik di website akan muncul di sini.</div>
        @else
            @foreach($qAntri as $q)
                @php
                    $digit = preg_replace('/\D/', '', (string) $q->contact);
                    $wa = strlen($digit) >= 9 ? preg_replace('/^0/', '62', $digit) : null;
                @endphp
                <div class="fqm-item">
                    <div class="fqm-meta">
                        <span><i class="fas fa-user-circle"></i> <b>{{ $q->name ?: 'Pengunjung' }}</b></span>
                        @if($q->contact)
                            <span><i class="fas fa-address-card"></i>
                                @if($wa)<a href="https://wa.me/{{ $wa }}" target="_blank">{{ $q->contact }}</a>@else{{ $q->contact }}@endif
                            </span>
                        @endif
                        <span><i class="far fa-clock"></i> {{ $q->created_at->locale('id')->diffForHumans() }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.faq-questions.answer', $q->id) }}">@csrf
                        <label>Pertanyaan</label>
                        <textarea name="title" rows="2" required>{{ $q->question }}</textarea>
                        <label>Kategori</label>
                        <div class="ig"><i class="fas fa-tag"></i><input name="subtitle" placeholder="Pilih di bawah atau ketik kategori baru"></div>
                        <div class="chips kat-pilih">
                            @foreach($katSaran as $k)<button type="button" class="kchip" data-isi="{{ $k }}">{{ $k }}</button>@endforeach
                        </div>
                        <label>Jawaban</label>
                        <textarea name="body" rows="4" placeholder="Tulis jawaban yang jelas dan singkat..." required></textarea>
                        <div class="fqm-aksi">
                            <button class="btn" type="submit"><i class="fas fa-paper-plane"></i>Jawab &amp; Tampilkan di Website</button>
                            <button class="btn m" type="submit" form="hapusq{{ $q->id }}"><i class="fas fa-trash"></i>Hapus</button>
                        </div>
                    </form>
                    <form id="hapusq{{ $q->id }}" method="POST" action="{{ route('admin.faq-questions.destroy', $q->id) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">@csrf @method('DELETE')</form>
                </div>
            @endforeach
        @endif
        @if($qSiap && $qSudah > 0)
            <div class="fqm-info"><i class="fas fa-check-circle" style="color:#007a3d"></i> {{ $qSudah }} pertanyaan sudah dijawab dan ada di Daftar FAQ di bawah.</div>
        @endif
    </div>
</div>