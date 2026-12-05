{{--
    FAQ halaman publik, terhubung ke dashboard admin.
    - Daftar FAQ dibaca dari tabel contents (type = faq), yang dikelola di menu FAQ admin.
    - Form "Tanya langsung" mengirim pertanyaan ke menu FAQ super admin (tabel faq_questions).
    Simpan di: resources/views/front/faq-public.blade.php
    Pakai di front/home.blade.php dengan: @include('front.faq-public')
    CSS dan JS diberi awalan "fqp" supaya tidak bentrok dengan bagian lain.
--}}
@php
    $faqPublik = \Illuminate\Support\Facades\Schema::hasTable('contents')
        ? \App\Models\Content::where('type', 'faq')->orderBy('id')->get()
        : collect();
    $faqKategori = $faqPublik->pluck('subtitle')->filter()->unique()->values();
    $faqTanyaAktif = \Illuminate\Support\Facades\Schema::hasTable('faq_questions')
        && \Illuminate\Support\Facades\Route::has('faq.ask');
    $faqErr = $errors->getBag('faq');
@endphp

<style>
.fqp{position:relative;padding:76px 16px 84px;background:#eef6f1;scroll-margin-top:90px;font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;color:#0f1713;line-height:1.6;overflow:hidden}
.fqp:before{content:"";position:absolute;inset:0;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cg fill='none' stroke='%23007a3d' stroke-opacity='.10'%3E%3Cpath d='M12 12h24v24H12z'/%3E%3Cpath d='M24 7l17 17-17 17L7 24z'/%3E%3C/g%3E%3C/svg%3E")}
.fqp *{box-sizing:border-box}
.fqp [hidden]{display:none!important}
.fqp-wrap{position:relative;max-width:860px;margin:0 auto}

.fqp-head{text-align:center;margin-bottom:30px}
.fqp-eyebrow{display:inline-block;padding:5px 14px;border-radius:999px;background:#00462a;color:#ffc107;font-weight:700;font-size:.78rem;letter-spacing:.14em;text-transform:uppercase;border-bottom:3px solid #ffc107}
.fqp-head h2{margin:14px 0 8px;font-size:clamp(1.6rem,3.2vw,2.3rem);font-weight:800;color:#00462a;line-height:1.2}
.fqp-head p{max-width:560px;margin:0 auto;color:#3f554a}
.fqp-orn{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:16px}
.fqp-orn i{width:56px;height:2px;background:linear-gradient(90deg,transparent,#ffc107)}
.fqp-orn i:last-child{background:linear-gradient(270deg,transparent,#ffc107)}
.fqp-orn b{width:10px;height:10px;background:#ffc107;border:1px solid #9a7000;transform:rotate(45deg)}

.fqp-tools{margin-bottom:18px}
.fqp-search{position:relative;margin-bottom:12px}
.fqp-search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#007a3d;pointer-events:none}
.fqp-search input{width:100%;font:inherit;padding:12px 14px 12px 42px;border:1.5px solid #b4c8bc;border-radius:12px;background:#fff;color:#0f1713;box-shadow:0 4px 12px rgba(15,23,19,.08)}
.fqp-search input:focus{outline:2px solid #007a3d;outline-offset:0}
.fqp-chips{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
.fqp-chip{font:inherit;font-weight:700;font-size:.88rem;padding:6px 15px;border-radius:999px;border:1.5px solid #b4c8bc;background:#fff;color:#00462a;cursor:pointer;transition:.15s}
.fqp-chip:hover,.fqp-chip.aktif{background:#007a3d;border-color:#007a3d;color:#fff}

.fqp-item{background:#fff;border:1.5px solid #c6d7cd;border-left:5px solid #ffc107;border-radius:14px;margin-bottom:12px;box-shadow:0 6px 16px rgba(15,23,19,.08);overflow:hidden;transition:box-shadow .2s,border-color .2s}
.fqp-item:hover{box-shadow:0 10px 22px rgba(15,23,19,.14)}
.fqp-item[open]{border-left-color:#007a3d;box-shadow:0 12px 26px rgba(0,122,61,.18)}
.fqp-item>summary{list-style:none;display:flex;align-items:center;gap:12px;padding:14px 16px;cursor:pointer;font-weight:700;color:#0f1713}
.fqp-item>summary::-webkit-details-marker{display:none}
.fqp-item>summary:focus-visible{outline:2px solid #007a3d;outline-offset:-2px}
.fqp-no{flex:none;width:30px;height:30px;border-radius:9px;background:#0f1713;color:#ffc107;display:flex;align-items:center;justify-content:center;font-size:.82rem}
.fqp-q{flex:1}
.fqp-tag{flex:none;padding:3px 10px;border-radius:999px;font-size:.74rem;font-weight:700;background:#e8f5ee;color:#007a3d}
.fqp-arrow{flex:none;width:18px;height:18px;color:#007a3d;transition:transform .2s}
.fqp-item[open] .fqp-arrow{transform:rotate(180deg)}
.fqp-a{padding:14px 18px 18px 58px;border-top:1px dashed #c6d7cd;background:linear-gradient(180deg,#fbfdfc,#f1f7f3);color:#33443b}

.fqp-empty{text-align:center;padding:38px 20px;border-radius:16px;background:#fff;border:1.5px dashed #9fbbab;color:#5f7a6c}
.fqp-empty svg{width:42px;height:42px;color:#9fbbab;margin-bottom:8px}

/* ===== Form tanya langsung ===== */
.fqp-ask{scroll-margin-top:90px;margin-top:28px;padding:22px 22px 24px;border-radius:16px;background:linear-gradient(145deg,#070d0a 0%,#0f1f17 65%,#003b22 100%);border:1.5px solid rgba(255,193,7,.45);border-bottom:4px solid #ffc107;box-shadow:0 12px 26px rgba(0,0,0,.28);color:#d3ddd7}
.fqp-ask h3{margin:0 0 4px;color:#ffc107;font-size:1.2rem;font-weight:800}
.fqp-ask>p{margin:0 0 16px;color:#cfe3d8;font-size:.92rem}
.fqp-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.fqp-ask label{display:block;margin:0 0 4px;font-weight:700;font-size:.86rem;color:#f3f7f4}
.fqp-ask label small{font-weight:500;color:#9fbbab}
.fqp-ask input,.fqp-ask textarea{width:100%;font:inherit;padding:10px 12px;border:1.5px solid #b4c8bc;border-radius:10px;background:#fcfefd;color:#0f1713;margin-bottom:12px}
.fqp-ask input:focus,.fqp-ask textarea:focus{outline:2px solid #ffc107;outline-offset:0}
.fqp-ask textarea{resize:vertical;min-height:96px}
.fqp-btn{display:inline-flex;align-items:center;gap:8px;font:inherit;font-weight:800;padding:11px 22px;border:0;border-radius:999px;background:#ffc107;color:#0f1713;cursor:pointer;box-shadow:0 6px 14px rgba(255,193,7,.3);transition:.15s}
.fqp-btn:hover{transform:translateY(-1px);background:#ffd24a}
.fqp-btn:disabled{opacity:.6;cursor:wait;transform:none}
.fqp-btn svg{width:16px;height:16px}
.fqp-hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.fqp-note{margin:10px 0 0;font-size:.8rem;color:#9fbbab}
.fqp-msg{padding:11px 14px;border-radius:10px;margin-bottom:14px;font-weight:600;font-size:.92rem}
.fqp-msg.ok{background:#dcf3e5;color:#00462a;border:1px solid #007a3d}
.fqp-msg.err{background:#fde8e8;color:#8a1f1f;border:1px solid #c62828}

@media(max-width:600px){
    .fqp{padding:56px 14px 64px}
    .fqp-a{padding-left:18px}
    .fqp-tag{display:none}
    .fqp-row{grid-template-columns:1fr}
    .fqp-ask{padding:18px 16px 20px}
}
@media(prefers-reduced-motion:reduce){.fqp-item,.fqp-arrow,.fqp-btn{transition:none}}
</style>

<section id="faq-section" class="fqp">
    <div class="fqp-wrap">
        <div class="fqp-head">
            <span class="fqp-eyebrow">Tanya Jawab</span>
            <h2>Pertanyaan yang Sering Diajukan</h2>
            <p>Jawaban atas hal-hal yang sering ditanyakan seputar zakat, infak, sedekah, dan donasi di NU Care - LAZISNU Magetan.</p>
            <div class="fqp-orn"><i></i><b></b><i></i></div>
        </div>

        @if($faqPublik->isEmpty())
            <div class="fqp-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.6 2.2c-.7.4-1.1.9-1.1 1.8M12 16.5h.01"/></svg>
                <div>Belum ada pertanyaan yang ditampilkan.<br>Punya pertanyaan? Tulis lewat form di bawah ini.</div>
            </div>
        @else
            <div class="fqp-tools">
                <div class="fqp-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input type="search" placeholder="Cari pertanyaan atau jawaban..." aria-label="Cari FAQ">
                </div>
                @if($faqKategori->count())
                    <div class="fqp-chips">
                        <button type="button" class="fqp-chip aktif" data-kat="">Semua</button>
                        @foreach($faqKategori as $k)
                            <button type="button" class="fqp-chip" data-kat="{{ $k }}">{{ $k }}</button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="fqp-list">
                @foreach($faqPublik as $faq)
                    <details class="fqp-item" data-kat="{{ $faq->subtitle }}">
                        <summary>
                            <span class="fqp-no">{{ $loop->iteration }}</span>
                            <span class="fqp-q">{{ $faq->title }}</span>
                            @if($faq->subtitle)<span class="fqp-tag">{{ $faq->subtitle }}</span>@endif
                            <svg class="fqp-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                        </summary>
                        <div class="fqp-a">{!! nl2br(e($faq->body)) !!}</div>
                    </details>
                @endforeach
            </div>

            <div class="fqp-empty fqp-none" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <div>Tidak ada pertanyaan yang cocok dengan pencarianmu.<br>Coba tanyakan langsung lewat form di bawah ini.</div>
            </div>
        @endif

        @if($faqTanyaAktif)
        <div class="fqp-ask" id="tanya-faq">
            <h3>Belum menemukan jawabannya? Tanyakan langsung</h3>
            <p>Tulis pertanyaanmu, admin LAZISNU akan menjawabnya dan jawabannya tampil di daftar FAQ ini.</p>

            @if(session('faq_sent'))
                <div class="fqp-msg ok">Terima kasih! Pertanyaanmu sudah kami terima dan akan dijawab oleh admin.</div>
            @endif
            @if($faqErr->any())
                <div class="fqp-msg err">@foreach($faqErr->all() as $pesan)<div>{{ $pesan }}</div>@endforeach</div>
            @endif

            <form method="POST" action="{{ route('faq.ask') }}">
                @csrf
                <div class="fqp-hp" aria-hidden="true">
                    <label>Website</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="fqp-row">
                    <div>
                        <label for="fqp_nama">Nama <small>(opsional)</small></label>
                        <input id="fqp_nama" type="text" name="name" maxlength="80" value="{{ old('name') }}" placeholder="Nama kamu">
                    </div>
                    <div>
                        <label for="fqp_kontak">WhatsApp / Email <small>(opsional)</small></label>
                        <input id="fqp_kontak" type="text" name="contact" maxlength="80" value="{{ old('contact') }}" placeholder="Agar kami bisa mengabari">
                    </div>
                </div>
                <label for="fqp_tanya">Pertanyaan</label>
                <textarea id="fqp_tanya" name="question" rows="4" maxlength="500" required placeholder="Contoh: Berapa nisab zakat penghasilan tahun ini?">{{ old('question') }}</textarea>
                <button type="submit" class="fqp-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    Kirim Pertanyaan
                </button>
                <p class="fqp-note">Pertanyaan yang dijawab akan ditampilkan untuk umum. Jangan menulis data pribadi yang sensitif.</p>
            </form>
        </div>
        @endif
    </div>
</section>

<script>
(function () {
    var root = document.getElementById('faq-section');
    if (!root) return;
    var q = root.querySelector('.fqp-search input');
    var items = [].slice.call(root.querySelectorAll('.fqp-item'));
    var none = root.querySelector('.fqp-none');
    var chips = [].slice.call(root.querySelectorAll('.fqp-chip'));
    var kat = '';

    function terapkan() {
        var t = q ? q.value.toLowerCase().trim() : '';
        var n = 0;
        items.forEach(function (el) {
            var cocok = el.textContent.toLowerCase().indexOf(t) !== -1 && (!kat || el.getAttribute('data-kat') === kat);
            el.style.display = cocok ? '' : 'none';
            if (cocok) n++;
        });
        if (none) none.hidden = n > 0;
    }

    if (q) q.addEventListener('input', terapkan);

    chips.forEach(function (c) {
        c.addEventListener('click', function () {
            chips.forEach(function (x) { x.classList.remove('aktif'); });
            c.classList.add('aktif');
            kat = c.getAttribute('data-kat') || '';
            terapkan();
        });
    });

    items.forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (!d.open) return;
            items.forEach(function (o) { if (o !== d) o.open = false; });
        });
    });

    var f = root.querySelector('.fqp-ask form');
    if (f) f.addEventListener('submit', function () {
        var b = f.querySelector('button[type=submit]');
        if (b) { b.disabled = true; b.textContent = 'Mengirim...'; }
    });
})();
</script>