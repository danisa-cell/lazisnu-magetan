{{-- Kelola slide banner hero beranda. Letak: resources/views/admin/partials/hero-slides.blade.php --}}
@php
    $daftarSlide = \Illuminate\Support\Facades\Schema::hasTable('hero_slides')
        ? \App\Models\HeroSlide::orderBy('sort_order')->orderBy('id')->get()
        : collect();
    $bukaTambah = $errors->any() && ! old('_method');
@endphp

<section id="hero" class="hsa">
    <style>
        .hsa .hsa-lead{margin:0;color:var(--teks2);font-size:.86rem;flex:1 1 280px}
        .hsa .hsa-atas{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:14px 20px;background:#fafcfb;border-bottom:1px solid var(--garis)}
        .hsa .hsa-daftar{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:16px;padding:18px 20px}
        .hsa .hsa-kotak{display:flex;flex-direction:column;min-width:0;overflow:hidden;border:1px solid var(--garis);border-top:3px solid var(--tua);border-radius:10px;background:#fff}
        .hsa .hsa-kotak.off{border-top-color:#9aa8a0}
        .hsa .hsa-gambar{position:relative;aspect-ratio:7/5;max-height:190px;width:100%;background:#eef3f0;display:flex;align-items:center;justify-content:center;color:var(--teks3);font-size:2rem}
        .hsa .hsa-gambar img{display:block;width:100%;height:100%;object-fit:cover}
        .hsa .hsa-urut{position:absolute;top:8px;left:8px;padding:2px 10px;border-radius:999px;background:var(--tua);color:#fff;font-size:.72rem;font-weight:800}
        .hsa .hsa-isi{display:flex;flex:1;flex-direction:column;padding:12px 14px 14px}
        .hsa .hsa-isi h4{margin:0 0 3px;font-size:.95rem;font-weight:800;color:var(--tua);line-height:1.35;overflow-wrap:anywhere}
        .hsa .hsa-judul-besar{margin:0 0 8px;font-size:.84rem;color:var(--teks2);overflow-wrap:anywhere}
        .hsa .hsa-info{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:4px}
        .hsa .hsa-badge{padding:2px 10px;border-radius:999px;font-size:.72rem;font-weight:800;background:#ecfdf5;color:#166534;border:1px solid #bfe0ce}
        .hsa .hsa-badge.off{background:#f3f4f6;color:#6b7280;border-color:#d5d9dd}
        .hsa .hsa-badge.tema{background:#fbf6e6;color:#6b5409;border-color:#efe0ac}
        .hsa .hsa-aksi-k{display:flex;gap:6px;justify-content:flex-end;margin-top:auto;padding-top:12px}
        .hsa .hsa-aksi-k form{display:inline-flex;margin:0}
        .hsa .hsa-kosong{grid-column:1/-1;padding:18px;text-align:center;color:var(--teks3)}
        .hsa .hsa-err{margin:16px 20px 0;padding:10px 14px;border-radius:8px;background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;font-size:.88rem}
        .hsa .hsa-err ul{margin:0;padding-left:18px}

        .hsa .hsa-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 14px}
        .hsa .hsa-grid .penuh{grid-column:1/-1}
        .hsa .hsa-grid label{display:block}
        .hsa .hsa-grid input:not([type=checkbox]),.hsa .hsa-grid select,.hsa .hsa-grid textarea{width:100%}
        .hsa .hsa-bantu{display:block;margin-top:4px;color:var(--teks2);font-size:.78rem}
        .hsa .hsa-grid label.hsa-cek{display:flex;align-items:center;gap:8px;margin-top:8px;font-weight:600;font-size:.86rem;cursor:pointer}
        .hsa .hsa-grid label.hsa-cek input[type=checkbox]{width:18px;height:18px;flex:none;margin:0;padding:0;border-radius:4px;accent-color:#007a3d;cursor:pointer}
        .hsa .mdl.lebar{max-width:780px}
        @media(max-width:640px){.hsa .hsa-grid{grid-template-columns:1fr}}
    </style>

    <div class="card"><h3>Banner Hero (Slider)</h3>
        <div class="hsa-atas">
            <p class="hsa-lead">Atur slide di bagian paling atas beranda. Slide berganti otomatis sesuai urutan. Bila tidak ada slide aktif, beranda memakai slide Zakat Fitrah bawaan.</p>
            <button type="button" class="btn k" data-modal="mdlHeroTambah"><i class="fas fa-plus"></i>Tambah Slide</button>
        </div>

        @if($errors->any())
            <div class="hsa-err">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="hsa-daftar">
            @forelse($daftarSlide as $slide)
                <div class="hsa-kotak {{ $slide->is_active ? '' : 'off' }}">
                    <div class="hsa-gambar">
                        @if($slide->image)<img src="{{ asset('storage/' . $slide->image) }}" alt="" loading="lazy">@else<i class="fas fa-image"></i>@endif
                        <span class="hsa-urut">Urutan {{ $slide->sort_order }}</span>
                    </div>
                    <div class="hsa-isi">
                        <h4>{{ $slide->title }}</h4>
                        <p class="hsa-judul-besar">{{ $slide->headline_1 }} {{ $slide->headline_2 }}</p>
                        <div class="hsa-info">
                            <span class="hsa-badge {{ $slide->is_active ? '' : 'off' }}">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <span class="hsa-badge tema">Tema {{ \App\Models\HeroSlide::THEMES[$slide->theme][0] ?? $slide->theme }}</span>
                        </div>
                        <div class="hsa-aksi-k">
                            <button type="button" class="btn h" data-modal="mdlHeroUbah{{ $slide->id }}"><i class="fas fa-edit"></i>Ubah</button>
                            <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" data-konfirmasi="hapus" data-pesan="Hapus slide ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn m"><i class="fas fa-trash"></i>Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="hsa-kosong">Belum ada slide. Klik <b>Tambah Slide</b> untuk menambahkan slide pertama.</div>
            @endforelse
        </div>
    </div>

    {{-- Modal: Tambah Slide --}}
    <div class="mdl-back" id="mdlHeroTambah" hidden>
        <div class="mdl lebar" role="dialog" aria-modal="true" aria-labelledby="mdlHeroTambahJudul">
            <div class="mdl-head"><h4 id="mdlHeroTambahJudul"><i class="fas fa-images"></i>Tambah Slide Baru</h4><button type="button" class="mdl-x" data-tutup aria-label="Tutup">&times;</button></div>
            <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mdl-body" style="padding-bottom:14px">
                    @include('admin.partials.hero-slide-fields', ['slide' => null])
                </div>
                <div class="mdl-foot"><button type="button" class="btn h" data-tutup>Batal</button><button type="submit" class="btn"><i class="fas fa-save"></i>Tambah Slide</button></div>
            </form>
        </div>
    </div>

    {{-- Modal: Ubah Slide (satu per data) --}}
    @foreach($daftarSlide as $slide)
    <div class="mdl-back" id="mdlHeroUbah{{ $slide->id }}" hidden>
        <div class="mdl lebar" role="dialog" aria-modal="true" aria-labelledby="mdlHeroUbahJudul{{ $slide->id }}">
            <div class="mdl-head"><h4 id="mdlHeroUbahJudul{{ $slide->id }}"><i class="fas fa-edit"></i>Ubah Slide</h4><button type="button" class="mdl-x" data-tutup aria-label="Tutup">&times;</button></div>
            <form method="POST" action="{{ route('admin.hero-slides.update', $slide) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mdl-body" style="padding-bottom:14px">
                    @include('admin.partials.hero-slide-fields', ['slide' => $slide])
                </div>
                <div class="mdl-foot"><button type="button" class="btn h" data-tutup>Batal</button><button type="submit" class="btn"><i class="fas fa-save"></i>Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
    @endforeach

    @if($bukaTambah)
    <script>
        // Buka kembali modal Tambah Slide bila validasi gagal, supaya isian lama dan pesan error terlihat
        window.addEventListener('pageshow', function () {
            setTimeout(function () {
                var m = document.getElementById('mdlHeroTambah');
                if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
            }, 0);
        });
    </script>
    @endif
</section>