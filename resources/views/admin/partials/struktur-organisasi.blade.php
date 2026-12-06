{{--
    Section Struktur Organisasi & Pengurus (beranda).
    Pasang di resources/views/front/home.blade.php, misalnya setelah section Visi & Misi:
        @include('front.partials.struktur-organisasi')
    Data diambil dari admin: menu "Bagan Struktur" (gambar bagan) dan "Struktur Pengurus" (foto, nama, jabatan, urutan).
--}}
@php
    $bagan = \App\Models\Content::where('type', 'struktur')->latest()->first();
    $pengurusList = \App\Models\Content::where('type', 'pengurus')->orderBy('sort_order')->orderBy('id')->get();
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
    #struktur-organisasi .so-kosong {
        text-align: center; color: #6B7C72; padding: 36px 16px; border: 2px dashed #B7D3C3;
        border-radius: 14px; background: #F6FBF8; font-weight: 600;
    }
    #struktur-organisasi .so-sub { font-weight: 800; color: #00351F; letter-spacing: .3px; }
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
                             alt="{{ $bagan->title }}" loading="lazy"
                             data-toggle="modal" data-target="#modalBaganStruktur">
                        <div class="so-bagan-cap">
                            <div>
                                <strong class="text-nu">{{ $bagan->title }}</strong>
                                @if($bagan->subtitle)<span class="text-muted small d-block">{{ $bagan->subtitle }}</span>@endif
                            </div>
                            <button type="button" class="btn btn-outline-nu btn-sm" data-toggle="modal" data-target="#modalBaganStruktur">
                                <i class="icofont-search-1 mr-1"></i> Perbesar
                            </button>
                        </div>
                    </div>

                    <div class="modal fade" id="modalBaganStruktur" tabindex="-1" role="dialog" aria-label="{{ $bagan->title }}" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header py-2">
                                    <h6 class="modal-title font-weight-bold text-nu">{{ $bagan->title }}</h6>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <div class="modal-body p-2 text-center">
                                    <img src="{{ asset('storage/' . $bagan->image) }}" alt="{{ $bagan->title }}" style="max-width:100%; height:auto;">
                                </div>
                            </div>
                        </div>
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
            <div class="row justify-content-center">
                @foreach($pengurusList as $orang)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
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
        @endif
    </div>
</section>