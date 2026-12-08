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
.fqm-item{border:1px solid #e4e9e6;border-left:4px solid #d4a72c;border-radius:12px;background:#fff;padding:16px 18px;margin-bottom:14px;box-shadow:0 1px 2px rgba(16,24,20,.05)}
.fqm-meta{display:flex;flex-wrap:wrap;gap:6px 18px;align-items:center;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #edf0ee;color:#5c6b63;font-size:.84rem}
.fqm-meta i{color:#8a978f;margin-right:3px}
.fqm-meta b{color:#14231b}
.fqm-meta a{color:#0b6b3a;font-weight:600}
.fqm-aksi{display:flex;gap:8px;flex-wrap:wrap}
.fqm-kosong{text-align:center;color:#8a978f;padding:26px 10px}
.fqm-kosong i{display:block;font-size:2rem;color:#b6c6bc;margin-bottom:8px}
.fqm-info{margin-top:6px;color:#5c6b63;font-size:.85rem}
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
                    <form id="hapusq{{ $q->id }}" method="POST" action="{{ route('admin.faq-questions.destroy', $q->id) }}" data-konfirmasi="hapus" data-pesan="Hapus pertanyaan ini?">@csrf @method('DELETE')</form>
                </div>
            @endforeach
        @endif
        @if($qSiap && $qSudah > 0)
            <div class="fqm-info"><i class="fas fa-check-circle" style="color:#0b6b3a"></i> {{ $qSudah }} pertanyaan sudah dijawab dan ada di Daftar FAQ di bawah.</div>
        @endif
    </div>
</div>