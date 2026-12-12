{{--
    Section Struktur Organisasi & Pengurus (beranda).
    Pasang di resources/views/front/home.blade.php, misalnya setelah section Visi & Misi:
        @include('front.partials.struktur-organisasi')
    Data diambil dari admin: menu "Bagan Struktur" (gambar bagan) dan "Struktur Pengurus" (foto, nama, jabatan, urutan).
--}}
@php
    $bagan = \App\Models\Content::where('type', 'struktur')->latest()->first();
    $pengurusList = \App\Models\Content::where('type', 'pengurus')->orderBy('sort_order')->orderBy('id')->get();
    // Urutan jabatan yang sama = satu baris (sejajar); angka lebih besar = baris di bawahnya
    $pengurusBaris = $pengurusList->groupBy(fn ($p) => (int) $p->sort_order)->values();
@endphp

@push('styles')
<style>
    #struktur-organisasi { scroll-margin-top: 90px; background: #FFFFFF; }
    #struktur-organisasi .so-bagan {
        background: #FFFFFF; border: 1.5px solid #CFE3D7; border-top: 4px solid var(--nu-amber);
        border-radius: 16px; box-shadow: 0 10px 28px rgba(0, 53, 31, 0.10); overflow: hidden;
    }
    #struktur-organisasi .so-bagan-img { display: block; width: 100%; height: auto; cursor: zoom-in; background: #F8FAFC; }
    #struktur-organisasi .so-bagan-cap {
        display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        padding: 12px 18px; background: var(--nu-green-soft); border-top: 1px solid #CFE3D7;
    }
    #struktur-organisasi .so-bagan-img { cursor: zoom-in; }
    .so-lb { position: fixed; inset: 0; z-index: 2147483000; overflow: auto; background: rgba(2, 6, 4, .88); padding: 56px 16px 52px; text-align: center; }
    .so-lb[hidden] { display: none; }
    .so-lb img { display: inline-block; max-width: 100%; height: auto; background: #fff; border-radius: 8px; cursor: zoom-in; vertical-align: top; }
    .so-lb.asli img { max-width: none; cursor: zoom-out; }
    .so-lb-x { position: fixed; top: 10px; right: 14px; z-index: 2; width: 40px; height: 40px; border: 0; border-radius: 50%; background: #fff; color: #00351F; font-size: 1.7rem; line-height: 1; cursor: pointer; }
    .so-lb-info { position: fixed; left: 0; right: 0; bottom: 12px; text-align: center; color: #fff; font-size: .82rem; pointer-events: none; }
    #struktur-organisasi .so-kosong {
        text-align: center; color: #6B7C72; padding: 36px 16px; border: 2px dashed #B7D3C3;
        border-radius: 14px; background: #F6FBF8; font-weight: 600;
    }
    #struktur-organisasi .so-sub { font-weight: 800; color: #00351F; letter-spacing: .3px; }
    #struktur-organisasi .so-baris { display: flex; flex-wrap: wrap; justify-content: center; gap: 22px; margin-bottom: 26px; }
    #struktur-organisasi .so-item { width: 220px; max-width: calc(50% - 11px); }
    @media (max-width: 400px) { #struktur-organisasi .so-item { max-width: 100%; } }
    #struktur-organisasi .so-card {
        height: 100%; text-align: center; background: #FFFFFF; border: 1px solid #DCE9E1;
        border-bottom: 4px solid var(--nu-green); border-radius: 16px; overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 53, 31, 0.08); transition: transform .2s ease, box-shadow .2s ease;
    }
    #struktur-organisasi .so-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(0, 53, 31, 0.16); }
    #struktur-organisasi .so-foto { position: relative; width: 100%; padding-top: 100%; background: linear-gradient(145deg, #00351F, #007A3D); }
    #struktur-organisasi .so-foto img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    #struktur-organisasi .so-inisial {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        font-size: 3rem; font-weight: 800; color: #FFC107;
    }
    #struktur-organisasi .so-info { padding: 14px 12px 16px; }
    #struktur-organisasi .so-nama { font-size: .98rem; font-weight: 800; color: #0D1F16; line-height: 1.3; margin: 0 0 4px; }
    #struktur-organisasi .so-jabatan {
        display: inline-block; font-size: .76rem; font-weight: 800; color: #00552A; background: var(--nu-green-soft);
        border: 1px solid #BFE0CE; border-radius: 50px; padding: 3px 12px;
    }
</style>
@endpush

<section class="section" id="struktur-organisasi">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold text-nu mb-2">Struktur Organisasi</h2>
            <div class="divider mx-auto my-3"></div>
            <p class="text-muted mb-0">Bagan dan susunan pengurus NU Care - LAZISNU PCNU Kabupaten Magetan.</p>
        </div>

        {{-- Bagan struktur --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                @if($bagan && $bagan->image)
                    <div class="so-bagan">
                        <img class="so-bagan-img" src="{{ asset('storage/' . $bagan->image) }}"
                             alt="{{ $bagan->title }}" loading="lazy" id="soBaganGambar"
                             data-penuh="{{ asset('storage/' . $bagan->image) }}">
                        <div class="so-bagan-cap">
                            <div>
                                <strong class="text-nu">{{ $bagan->title }}</strong>
                                @if($bagan->subtitle)<span class="text-muted small d-block">{{ $bagan->subtitle }}</span>@endif
                            </div>
                            <small class="text-muted d-none d-sm-inline"><i class="icofont-search-1 mr-1"></i>Klik gambar untuk memperbesar</small>
                        </div>
                    </div>

                    {{-- Pembesar gambar (tanpa Bootstrap modal): klik gambar, klik lagi untuk ukuran asli, Esc / klik latar untuk menutup --}}
                    <div class="so-lb" id="soLightbox" hidden aria-label="{{ $bagan->title }}" role="dialog" aria-modal="true">
                        <button type="button" class="so-lb-x" id="soLbTutup" aria-label="Tutup">&times;</button>
                        <img id="soLbGambar" src="" alt="{{ $bagan->title }}">
                        <div class="so-lb-info"><span id="soLbInfo">Klik gambar untuk ukuran asli</span></div>
                    </div>
                @else
                    <div class="so-kosong"><i class="icofont-sitemap d-block mb-2" style="font-size:2rem;"></i>Bagan struktur organisasi sedang disiapkan.</div>
                @endif
            </div>
        </div>

        {{-- Pengurus --}}
        <div class="text-center mb-4">
            <h4 class="so-sub mb-1">Susunan Pengurus</h4>
            <small class="text-muted">Amanah, profesional, transparan, dan berdaya guna.</small>
        </div>

        @if($pengurusList->isEmpty())
            <div class="so-kosong">Data pengurus sedang disiapkan.</div>
        @else
            @foreach($pengurusBaris as $baris)
                <div class="so-baris">
                    @foreach($baris as $orang)
                        <div class="so-item">
                            <div class="so-card">
                                <div class="so-foto">
                                    @if($orang->image)
                                        <img src="{{ asset('storage/' . $orang->image) }}" alt="{{ $orang->title }}" loading="lazy">
                                    @else
                                        <div class="so-inisial">{{ strtoupper(mb_substr($orang->title, 0, 1)) }}</div>
                                    @endif
                                </div>
                                <div class="so-info">
                                    <h5 class="so-nama">{{ $orang->title }}</h5>
                                    @if($orang->subtitle)<span class="so-jabatan">{{ $orang->subtitle }}</span>@endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</section>

@if($bagan && $bagan->image)
@push('scripts')
<script>
(function () {
    var kecil = document.getElementById('soBaganGambar');
    var lb = document.getElementById('soLightbox');
    if (!kecil || !lb) return;
    document.body.appendChild(lb); // pindah ke body agar tidak terpotong section/zoom
    var besar = document.getElementById('soLbGambar');
    var info = document.getElementById('soLbInfo');

    function buka() {
        besar.src = kecil.getAttribute('data-penuh');
        lb.classList.remove('asli');
        info.textContent = 'Klik gambar untuk ukuran asli';
        lb.hidden = false;
        lb.scrollTop = 0; lb.scrollLeft = 0;
        document.body.style.overflow = 'hidden';
    }
    function tutup() { lb.hidden = true; document.body.style.overflow = ''; }

    kecil.addEventListener('click', buka);
    besar.addEventListener('click', function (e) {
        e.stopPropagation();
        var asli = lb.classList.toggle('asli');
        info.textContent = asli ? 'Klik gambar untuk memperkecil' : 'Klik gambar untuk ukuran asli';
    });
    document.getElementById('soLbTutup').addEventListener('click', tutup);
    lb.addEventListener('click', function (e) { if (e.target === lb) tutup(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !lb.hidden) tutup(); });
})();
</script>
@endpush
@endif