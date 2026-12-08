{{-- Kelola slide banner hero beranda. Letak: resources/views/admin/partials/hero-slides.blade.php --}}
@php
    $daftarSlide = \Illuminate\Support\Facades\Schema::hasTable('hero_slides')
        ? \App\Models\HeroSlide::orderBy('sort_order')->orderBy('id')->get()
        : collect();
@endphp

<section id="hero" class="hsa">
    <style>
        .hsa{margin:0 0 28px}
        .hsa h2{margin:0 0 4px;font-size:1.35rem;font-weight:800;color:#00351f}
        .hsa-lead{margin:0 0 18px;color:#52605a;font-size:.92rem}
        .hsa-card{background:#fff;border:1px solid #dde5df;border-radius:12px;margin-bottom:12px;overflow:hidden}
        .hsa-card>summary{display:flex;align-items:center;gap:12px;padding:12px 16px;cursor:pointer;list-style:none;font-weight:700;color:#0f1713}
        .hsa-card>summary::-webkit-details-marker{display:none}
        .hsa-card>summary:after{content:"\25BE";margin-left:auto;color:#6b7872}
        .hsa-card[open]>summary:after{content:"\25B4"}
        .hsa-thumb{width:56px;height:40px;border-radius:6px;object-fit:cover;background:#eef3f0;flex-shrink:0}
        .hsa-meta{display:flex;flex-direction:column;min-width:0}
        .hsa-meta small{color:#6b7872;font-weight:600}
        .hsa-badge{padding:2px 10px;border-radius:999px;font-size:.72rem;font-weight:800;background:#ecfdf5;color:#166534}
        .hsa-badge.off{background:#f3f4f6;color:#6b7280}
        .hsa-body{padding:16px;border-top:1px solid #e5efe9;background:#fafcfb}
        .hsa-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 16px}
        .hsa-grid .penuh{grid-column:1/-1}
        .hsa-grid label{display:block;margin:0 0 5px;font-size:.84rem;font-weight:700;color:#1f2937}
        .hsa-grid input:not([type=checkbox]):not([type=file]),.hsa-grid select,.hsa-grid textarea{display:block;width:100%;padding:9px 12px;border:1px solid #c5d0c9;border-radius:8px;background:#fff;color:#111827;font:inherit}
        .hsa-grid input:focus,.hsa-grid select:focus,.hsa-grid textarea:focus{outline:0;border-color:#007a3d;box-shadow:0 0 0 3px rgba(0,122,61,.14)}
        .hsa-bantu{display:block;margin-top:4px;color:#6b7872;font-size:.78rem}
        .hsa-grid label.hsa-cek{display:flex;align-items:center;gap:8px;margin-top:8px;font-weight:600;cursor:pointer}
        .hsa-aksi{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
        .hsa-btn{padding:10px 20px;border:0;border-radius:8px;background:#007a3d;color:#fff;font-weight:800;cursor:pointer}
        .hsa-btn:hover{background:#00512d}
        .hsa-btn.hapus{background:#dc2626}
        .hsa-btn.hapus:hover{background:#b91c1c}
        .hsa-err{margin:0 0 14px;padding:10px 14px;border-radius:8px;background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;font-size:.88rem}
        .hsa-err ul{margin:0;padding-left:18px}
        .hsa-kosong{padding:18px;text-align:center;color:#6b7872;border:1px dashed #c5d0c9;border-radius:12px;margin-bottom:12px}
        @media(max-width:640px){.hsa-grid{grid-template-columns:1fr}}
    </style>

    <h2>Banner Hero (Slider)</h2>
    <p class="hsa-lead">Atur slide yang tampil di bagian paling atas beranda. Slide berganti otomatis sesuai urutan. Bila tidak ada slide aktif, beranda memakai slide Zakat Fitrah bawaan.</p>

    @if($errors->any())
        <div class="hsa-err">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @forelse($daftarSlide as $slide)
        <details class="hsa-card">
            <summary>
                @if($slide->image)
                    <img class="hsa-thumb" src="{{ asset('storage/' . $slide->image) }}" alt="">
                @else
                    <span class="hsa-thumb"></span>
                @endif
                <span class="hsa-meta">
                    <span>{{ $slide->title }}</span>
                    <small>Urutan {{ $slide->sort_order }} &middot; Tema {{ \App\Models\HeroSlide::THEMES[$slide->theme][0] ?? $slide->theme }}</small>
                </span>
                <span class="hsa-badge {{ $slide->is_active ? '' : 'off' }}">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </summary>
            <div class="hsa-body">
                <form method="POST" action="{{ route('admin.hero-slides.update', $slide) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.partials.hero-slide-fields', ['slide' => $slide])
                    <div class="hsa-aksi">
                        <button type="submit" class="hsa-btn">Simpan Perubahan</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?')" style="margin-top:10px">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hsa-btn hapus">Hapus Slide</button>
                </form>
            </div>
        </details>
    @empty
        <div class="hsa-kosong">Belum ada slide. Tambahkan slide pertama di bawah.</div>
    @endforelse

    <details class="hsa-card" {{ $errors->any() && ! old('_method') ? 'open' : '' }}>
        <summary>+ Tambah Slide Baru</summary>
        <div class="hsa-body">
            <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.partials.hero-slide-fields', ['slide' => null])
                <div class="hsa-aksi">
                    <button type="submit" class="hsa-btn">Tambah Slide</button>
                </div>
            </form>
        </div>
    </details>
</section>