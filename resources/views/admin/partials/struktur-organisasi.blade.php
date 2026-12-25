@php
    $bagan = \App\Models\Content::where('type', 'struktur')->latest()->first();
    $baganUrl = $bagan && $bagan->image
        ? asset('storage/' . $bagan->image)
        : (file_exists(public_path('images/struktur_pengurus.png')) ? asset('images/struktur_pengurus.png') : null);
    $baganJudul = $bagan?->title ?? 'Struktur Pengurus';
    $pengurusList = \App\Models\Content::where('type', 'pengurus')->orderBy('sort_order')->orderBy('id')->get();
    $pengurusBaris = $pengurusList->groupBy(fn ($p) => (int) $p->sort_order)->values();

    // Dipakai bila data pengurus di admin masih kosong: [nama file, jabatan]
    $pengurusFoto = [
        ['Hanif Nur Azis', 'Ketua', 'hanif.jpeg'],
        ['Salis Saifudin', 'Sekretaris'],
        ['Khulturika', 'Bendahara'],
        ['Muchlas Al Amin', 'Manajer Program'],
        ['Suyono', 'Manajer Fundraising'],
        ['Ida Mairawati', 'Manajer Keuangan'],
        ['M. Hidayat Nurrohim', 'Manajer IT'],
        ['Abdul Karim Masngudi', ''],
        ['Syamsul Wathoni', ''],
        ['M. Nur Nawawi', ''],
        ['Nurkholis', ''],
        ['Agus Riyanto', ''],
        ['H. Sujianto', ''],
        ['Sucipto', ''],
        ['Ngifah Rizal', ''],
    ];
@endphp

@push('styles')
<style>
    /* Ukuran halaman publik */
    @media(min-width:1200px){html{zoom:.6}.small,small,.main-nav-nu .nav-link{font-size:.95rem!important}}
    @media(max-width:767.98px){
        input:not(#donor_amount),select,textarea{font-size:16px!important}
        .bintang-naik{display:none}
    }
    @media(max-width:575.98px){
        .hero-lz{padding:36px 0 80px!important}
        .hero-lz h1{font-size:1.65rem!important}
        .hero-lz .bismillah{font-size:1.5rem!important;text-align:center!important}
        .dalam{padding:24px 16px 20px!important}
        .foto3d{height:220px!important}
    }

    /* Struktur organisasi */
    #struktur-organisasi{scroll-margin-top:90px;background:#fff}
    #struktur-organisasi .so-bagan{background:#fff;border:1.5px solid #CFE3D7;border-top:4px solid var(--nu-amber);border-radius:16px;box-shadow:0 10px 28px rgba(0,53,31,.1);overflow:hidden}
    #struktur-organisasi .so-bagan-img{display:block;width:100%;height:auto;cursor:zoom-in;background:#F8FAFC}
    #struktur-organisasi .so-cap{padding:12px 18px;background:var(--nu-green-soft);border-top:1px solid #CFE3D7}
    #struktur-organisasi .so-kosong{text-align:center;color:#6B7C72;padding:36px 16px;border:2px dashed #B7D3C3;border-radius:14px;background:#F6FBF8;font-weight:600}
    #struktur-organisasi .so-baris{display:flex;flex-wrap:wrap;justify-content:center;gap:22px;margin-bottom:26px}
    #struktur-organisasi .so-item{width:220px;max-width:calc(50% - 11px)}
    @media(max-width:400px){#struktur-organisasi .so-item{max-width:100%}}
    #struktur-organisasi .so-card{height:100%;text-align:center;border:1px solid #DCE9E1;border-bottom:4px solid var(--nu-green);border-radius:16px;overflow:hidden;box-shadow:0 6px 18px rgba(0,53,31,.08)}
    #struktur-organisasi .so-foto{position:relative;padding-top:125%;background:linear-gradient(145deg,#00351F,#007A3D)}
    #struktur-organisasi .so-foto img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top}
    #struktur-organisasi .so-inisial{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:800;color:#FFC107}
    #struktur-organisasi .so-utuh{padding-top:0;min-height:120px}
    #struktur-organisasi .so-utuh img{position:static;display:block;height:auto}
    .so-lb{position:fixed;inset:0;z-index:2147483000;overflow:auto;background:rgba(2,6,4,.9);padding:56px 16px}
    .so-lb[hidden]{display:none}
    .so-lb img{display:block;margin:auto;max-width:100%;background:#fff;cursor:zoom-in}
    .so-lb.asli img{max-width:none;cursor:zoom-out}
    .so-lb button{position:fixed;top:10px;right:14px;width:40px;height:40px;border:0;border-radius:50%;background:#fff;font-size:1.7rem;line-height:1}
</style>
@endpush

<section class="section" id="struktur-organisasi">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold text-nu mb-2">Struktur Organisasi</h2>
            <div class="divider mx-auto my-3"></div>
            <p class="text-muted mb-0">Bagan dan susunan pengurus NU Care - LAZISNU PCNU Kabupaten Magetan.</p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                @if($baganUrl)
                    <div class="so-bagan">
                        <img class="so-bagan-img" id="soBagan" src="{{ $baganUrl }}" alt="{{ $baganJudul }}">
                        <div class="so-cap"><strong class="text-nu">{{ $baganJudul }}</strong> <small class="text-muted d-block">Klik gambar untuk memperbesar</small></div>
                    </div>
                    <div class="so-lb" id="soLb" hidden>
                        <button type="button" aria-label="Tutup">&times;</button>
                        <img src="{{ $baganUrl }}" alt="{{ $baganJudul }}">
                    </div>
                @else
                    <div class="so-kosong">Bagan struktur organisasi sedang disiapkan.</div>
                @endif
            </div>
        </div>

        @forelse($pengurusBaris as $baris)
            <div class="so-baris">
                @foreach($baris as $orang)
                    <div class="so-item">
                        <div class="so-card">
                            <div class="so-foto">
                                @if($orang->image)
                                    <img src="{{ asset('storage/' . $orang->image) }}" alt="{{ $orang->title }}" loading="lazy">
                                @elseif(stripos($orang->title, 'hanif') !== false)
                                    <img src="{{ asset('images/hanif.jpeg') }}" alt="{{ $orang->title }}" loading="lazy">
                                @else
                                    <div class="so-inisial">{{ strtoupper(mb_substr($orang->title, 0, 1)) }}</div>
                                @endif
                            </div>
                            <div class="p-3">
                                <h6 class="font-weight-bold mb-1">{{ $orang->title }}</h6>
                                <small class="text-nu font-weight-bold">{{ $orang->subtitle }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="so-baris">
                @foreach($pengurusFoto as $data)
                    @php
                        [$nama, $jabatan] = $data;
                        $file = glob(public_path('images/' . ($data[2] ?? $nama) . '*'))[0] ?? null;
                    @endphp
                    <div class="so-item">
                        <div class="so-card">
                            <div class="so-foto so-utuh">
                                @if($file)
                                    <img src="{{ asset('images/' . rawurlencode(basename($file))) }}" alt="{{ $nama }}" loading="lazy">
                                @else
                                    <div class="so-inisial">{{ mb_substr($nama, 0, 1) }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforelse
    </div>
</section>

@push('scripts')
<script>
(function () {
    var kecil = document.getElementById('soBagan'), lb = document.getElementById('soLb');
    if (!kecil || !lb) return;
    document.body.appendChild(lb);
    kecil.onclick = function () { lb.classList.remove('asli'); lb.hidden = false; };
    lb.onclick = function (e) {
        if (e.target.tagName === 'IMG') lb.classList.toggle('asli');
        else lb.hidden = true;
    };
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') lb.hidden = true; });
})();
</script>
@endpush