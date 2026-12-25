<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'NU CARE - LAZISNU PCNU Kabupaten Magetan')</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('front/plugins/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('front/plugins/icofont/icofont.min.css') }}">
<link rel="stylesheet" href="{{ asset('front/plugins/slick-carousel/slick/slick.css') }}">
<link rel="stylesheet" href="{{ asset('front/plugins/slick-carousel/slick/slick-theme.css') }}">
<link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
<style>
:root{--nu-green:#007A3D;--nu-green-dark:#00552A;--nu-green-soft:#ECFDF5;--nu-amber:#F59E0B;--nu-amber-dark:#D97706}
html{scroll-behavior:smooth;zoom:.9!important}
body{font-family:'Plus Jakarta Sans',sans-serif;color:#1F2937;background:#F8FAFC;overflow-x:hidden}
section[id],div[id]{scroll-margin-top:84px}
.header-top-bar{background:var(--nu-green-dark)!important;font-size:.8rem}
.main-nav-nu{background:linear-gradient(90deg,#00552A,#007A3D 65%,#009148)!important;border-bottom:3px solid var(--nu-amber)}
.brand-logo-plate{display:flex;align-items:center;justify-content:center}
.brand-logo-plate img{height:64px;width:auto;display:block;object-fit:contain;filter:brightness(0) invert(1) drop-shadow(0 2px 6px rgba(0,0,0,.35))}
.main-nav-nu .navbar-nav .nav-link{color:#fff!important;font-weight:600;font-size:.9rem;padding:.55rem .75rem!important;white-space:nowrap}
.main-nav-nu .navbar-nav .nav-link:hover,.main-nav-nu .navbar-nav .show>.nav-link{color:#FBBF24!important}
.main-nav-nu .navbar-nav .dropdown-toggle::after{content:"";display:inline-block;width:7px;height:7px;margin:0 0 4px 8px;border:0;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);vertical-align:middle;transition:.25s}
.main-nav-nu .navbar-nav .show>.dropdown-toggle::after,.main-nav-nu .navbar-nav .dropdown-toggle[aria-expanded="true"]::after{transform:rotate(-135deg);margin-bottom:-2px}
.main-nav-nu .dropdown-menu{min-width:315px;max-height:calc(100vh - 95px);overflow-y:auto;padding:12px;margin-top:8px;border:1.5px solid rgba(255,193,7,.55);border-top:4px solid var(--nu-amber);border-radius:16px;background:linear-gradient(155deg,#040A07,#00351F 58%,#0A6B3B 88%,rgba(255,255,255,.96) 145%)!important;box-shadow:0 18px 40px rgba(0,0,0,.52),0 0 22px rgba(14,166,87,.24)}
.main-nav-nu .dropdown-header-nu{padding:2px 6px 8px;margin-bottom:8px;border-bottom:1px dashed rgba(255,255,255,.24);font-size:.7rem;font-weight:800;letter-spacing:1px;color:#FFE082;text-transform:uppercase}
.main-nav-nu .dropdown-item.dropdown-box-item{display:flex;align-items:center;gap:11px;padding:10px 12px;margin-bottom:8px;border-radius:11px;white-space:normal;background:linear-gradient(135deg,rgba(255,255,255,.97),#EEF7F2)!important;border:1px solid rgba(255,255,255,.85);border-left:4px solid var(--nu-green);color:#0D1F16!important;box-shadow:0 4px 12px rgba(0,0,0,.22);transition:.22s}
.main-nav-nu .dropdown-item.dropdown-box-item:last-child{margin-bottom:0}
.main-nav-nu .dropdown-box-item strong{display:block;font-size:.87rem;font-weight:800;color:#00351F;line-height:1.25}
.main-nav-nu .dropdown-box-item small{display:block;font-size:.73rem;color:#495D52;line-height:1.3;margin-top:2px}
.main-nav-nu .badge-kotak{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;border-radius:8px;font-size:.74rem;font-weight:800;background:linear-gradient(135deg,#040A07,#007A3D);color:#FFC107;flex-shrink:0}
.main-nav-nu .dropdown-item.dropdown-box-item:hover{transform:translateX(4px);background:linear-gradient(135deg,#00351F,#007A3D)!important;border-color:#FFC107}
.main-nav-nu .dropdown-box-item:hover strong{color:#FFE082}
.main-nav-nu .dropdown-box-item:hover small{color:#E6F4EC}
.main-nav-nu .dropdown-box-item:hover .badge-kotak{background:#FFC107;color:#040A07}
.btn-main-2{background:var(--nu-amber)!important;border-color:var(--nu-amber)!important;color:#111827!important;font-weight:700}
.btn-main-2:hover{background:var(--nu-amber-dark)!important;border-color:var(--nu-amber-dark)!important;color:#fff!important}
.btn-nu{background:var(--nu-green);border:1px solid var(--nu-green);color:#fff;border-radius:50px;padding:8px 20px;font-weight:600}
.btn-nu:hover{background:var(--nu-green-dark);border-color:var(--nu-green-dark);color:#fff}
.btn-outline-nu{border:1.5px solid var(--nu-green);color:var(--nu-green);background:#fff;border-radius:50px;padding:7px 18px;font-weight:600}
.btn-outline-nu:hover{background:var(--nu-green-soft);color:var(--nu-green-dark)}
.text-nu{color:var(--nu-green)!important}.bg-nu{background-color:var(--nu-green)!important}.bg-nu-dark{background-color:var(--nu-green-dark)!important}.bg-nu-soft{background-color:var(--nu-green-soft)!important}
.divider{background:var(--nu-green)!important;height:4px;width:52px;border-radius:4px}
.progress-bar-nu{background:linear-gradient(90deg,#007A3D,#10B981)}
.floating-wa{position:fixed;bottom:20px;right:20px;z-index:999;background:#16A34A;color:#fff;border-radius:50px;padding:10px 16px;box-shadow:0 8px 20px rgba(22,163,74,.35);font-size:.82rem;font-weight:700;display:flex;align-items:center;gap:8px;transition:.2s}
.floating-wa:hover{background:#15803D;color:#fff;text-decoration:none;transform:translateY(-2px)}
.footer .ft-peta{margin-top:8px;padding-top:28px;border-top:1px solid #E5E7EB}
.footer .ft-peta-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px 20px;margin-bottom:16px}
.footer .ft-peta-head h6{margin:0 0 4px;font-weight:800;text-transform:uppercase}
.footer .ft-peta-head p{margin:0;color:#6B7280;font-size:.86rem;line-height:1.6}
.footer .ft-peta-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 20px;border-radius:999px;background:var(--nu-green);color:#fff;font-size:.86rem;font-weight:700;text-decoration:none;white-space:nowrap;transition:.2s}
.footer .ft-peta-btn:hover{background:var(--nu-green-dark);color:#fff;transform:translateY(-2px)}
.footer .ft-peta-box{position:relative;width:100%;height:340px;overflow:hidden;border:1px solid #D9E2DC;border-radius:14px;background:#EEF3EF;box-shadow:0 6px 20px rgba(0,0,0,.07)}
.footer .ft-peta-box iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
@media(min-width:1200px){
.header-top-bar>.container,.main-nav-nu>.container{max-width:1320px}
.main-nav-nu .navbar-nav .nav-link{padding:.55rem .6rem!important}
.main-nav-nu .navbar-nav .nav-link.dropdown-toggle{border-radius:999px;background:rgba(255,255,255,.09)}
.main-nav-nu .navbar-nav .nav-link.dropdown-toggle:hover,.main-nav-nu .navbar-nav .show>.nav-link.dropdown-toggle{background:rgba(255,255,255,.17)}}
@media(min-width:1200px) and (max-width:1399.98px){.main-nav-nu .navbar-nav .nav-link{font-size:.84rem;padding:.5rem .4rem!important}.brand-logo-plate img{height:54px}}
@media(max-width:1199.98px){
.main-nav-nu .navbar-toggler{border:1px solid rgba(255,255,255,.45);padding:.4rem .6rem}
.main-nav-nu .navbar-collapse{margin-top:10px;padding:4px 4px 12px;max-height:calc(100vh - 140px);overflow-y:auto;-webkit-overflow-scrolling:touch}
.main-nav-nu .navbar-nav .nav-link{display:flex;align-items:center;justify-content:space-between;padding:.85rem .75rem!important;border-bottom:1px solid rgba(255,255,255,.12);white-space:normal}
.main-nav-nu .navbar-nav .dropdown-toggle::after{margin:0 4px 3px 12px}
.main-nav-nu .navbar-nav .show>.dropdown-toggle::after,.main-nav-nu .navbar-nav .dropdown-toggle[aria-expanded="true"]::after{margin:0 4px -3px 12px}
.main-nav-nu .dropdown-menu{min-width:0;max-height:none;width:100%;margin:6px 0 12px;padding:10px}
.main-nav-nu .btn-main-2{display:block;width:100%;padding:.75rem 1rem!important}}
@media(max-width:991.98px){.header-top-bar{font-size:.74rem;text-align:center}.header-top-bar .text-lg-right{text-align:center!important;margin-top:2px}.footer .ft-peta-box{height:300px}}
@media(max-width:767.98px){html{zoom:1!important}.footer{padding-top:2.5rem!important}}
@media(max-width:575.98px){
.brand-logo-plate img{height:46px}
.floating-wa{bottom:16px;right:16px;padding:13px 15px;font-size:1.15rem}
.footer .ft-peta{padding-top:22px}
.footer .ft-peta-head{flex-direction:column;align-items:stretch}
.footer .ft-peta-btn{width:100%}
.footer .ft-peta-box{height:260px;border-radius:12px}
.footer .footer-btm .text-lg-right{text-align:left!important}}

/* HP & tablet: menu memanjang di bawah logo, seperti di laptop */
@media(max-width:1199.98px){
section[id],div[id]{scroll-margin-top:170px}
.main-nav-nu>.container{position:relative}
.main-nav-nu .navbar-toggler{display:none}
.main-nav-nu .navbar-collapse{display:block!important;flex-basis:100%;margin-top:4px;padding:4px 0 0;max-height:none;overflow:visible;border-top:1px solid rgba(255,255,255,.15)}
.main-nav-nu .navbar-nav{flex-direction:row;flex-wrap:wrap;justify-content:center;align-items:center;gap:2px}
.main-nav-nu .nav-item.dropdown{position:static}
.main-nav-nu .navbar-nav .nav-link{padding:.4rem .55rem!important;border:0;font-size:.8rem;white-space:nowrap}
.main-nav-nu .navbar-nav .dropdown-toggle::after,.main-nav-nu .navbar-nav .dropdown-toggle[aria-expanded="true"]::after{margin:0 0 2px 6px}
.main-nav-nu .navbar-nav .dropdown-menu{position:absolute;top:100%;left:8px;right:8px;width:auto;margin:6px 0 0;max-height:60vh;overflow-y:auto;z-index:1050}
.main-nav-nu .btn-main-2{width:auto;padding:.3rem .9rem!important;margin-left:4px}
.main-nav-nu .navbar-nav .nav-item.mt-2{margin-top:0!important}
}
</style>
@stack('styles')
</head>
<body id="top">
@php
    $appSetting  = $setting ?? null;
    $cpHanifApp  = filled(optional($appSetting)->cp_hanif) ? $appSetting->cp_hanif : '0813-3369-3523';
    $cpKholisApp = filled(optional($appSetting)->cp_kholis) ? $appSetting->cp_kholis : '0857-3266-6747';
    $alamatApp   = filled(optional($appSetting)->secretariat) ? $appSetting->secretariat : 'Jl. MT Haryono Permai IX, No. 09 Kab. Magetan, 63311, Jawa Timur';
    $digitWaApp  = preg_replace('/\D/', '', $cpHanifApp);
    $waAdminApp  = str_starts_with($digitWaApp, '0') ? '62' . substr($digitWaApp, 1) : $digitWaApp;

    // [anchor, judul, keterangan]
    $menuTentang = [
        ['tentang-kami', 'Profil NU Care Lazisnu', 'Legalitas & kiprah PCNU Kabupaten Magetan'],
        ['visi-misi', 'Visi, Misi, dan Nilai', 'Amanah, profesional, transparan & berdaya guna'],
        ['struktur-organisasi', 'Struktur Organisasi', 'Bagan dan susunan pengurus LAZISNU'],
        ['program-khas', 'Layanan & Jemput Zakat', 'Koin NU, jemput ZIS & konsultasi zakat'],
        ['berita', 'Berita & Kegiatan', 'Kabar terbaru kegiatan LAZISNU Magetan'],
        ['galeri', 'Galeri Dokumentasi', 'Foto kegiatan dan penyaluran donasi'],
        ['testimoni', 'Lini Masa & Testimoni', 'Kepercayaan muzaki dan donatur Magetan'],
    ];
    $menuCepat = [
        ['tentang-kami', 'Apa itu Ziswaf?', 'Pengertian Zakat, Infak, Sedekah & Wakaf'],
        ['kalkulator-zakat', 'Kalkulator Zakat', 'Hitung zakat emas, uang, pertanian & ternak'],
        ['form-donatur', 'Rekening dan Form Ziswaf', 'Salurkan via BRI, BSI & konfirmasi WhatsApp'],
    ];
@endphp

<div class="header-top-bar py-1 text-white">
    <div class="container"><div class="row align-items-center">
        <div class="col-lg-8">
            <span class="mr-3 d-none d-md-inline-block"><i class="icofont-location-pin mr-1"></i> {{ $alamatApp }}</span>
            <span><i class="icofont-envelope mr-1"></i> nucare.lazisnumagetan@gmail.com</span>
        </div>
        <div class="col-lg-4 text-lg-right">
            <span class="font-weight-bold"><i class="icofont-whatsapp mr-1"></i> Kontak: {{ $cpHanifApp }}</span>
        </div>
    </div></div>
</div>

<header class="sticky-top">
    <nav class="navbar navbar-expand-xl navbar-dark main-nav-nu shadow-sm py-2" id="navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center py-1" href="{{ route('home') }}">
                <span class="brand-logo-plate mr-2"><img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU Magetan"></span>
                <div style="line-height:1.15">
                    <span class="font-weight-bold text-white d-block" style="font-size:1.05rem">LAZISNU</span>
                    <small class="text-warning" style="font-size:.72rem">NU Care - Lazisnu PCNU Magetan</small>
                </div>
            </a>

            {{-- Tanpa data-toggle: menu diatur script di bawah --}}
            <button class="navbar-toggler" type="button" aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarmain">
                <ul class="navbar-nav ml-auto align-items-xl-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#top">Beranda</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownTentang" aria-haspopup="true" aria-expanded="false">Tentang Kami</a>
                        <div class="dropdown-menu" aria-labelledby="dropdownTentang">
                            <div class="dropdown-header-nu">Tentang Lembaga</div>
                            @foreach($menuTentang as [$anchor, $judul, $ket])
                                <a class="dropdown-item dropdown-box-item" href="{{ route('home') }}#{{ $anchor }}">
                                    <span class="badge-kotak">0{{ $loop->iteration }}</span>
                                    <div><strong>{{ $judul }}</strong><small>{{ $ket }}</small></div>
                                </a>
                            @endforeach
                        </div>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#katalog-donasi">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kalkulator-zakat">Kalkulator Zakat</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#testimoni">Testimoni</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownLinksCepat" aria-haspopup="true" aria-expanded="false">Links Cepat</a>
                        <div class="dropdown-menu" aria-labelledby="dropdownLinksCepat">
                            <div class="dropdown-header-nu">Akses Cepat Layanan</div>
                            @foreach($menuCepat as [$anchor, $judul, $ket])
                                <a class="dropdown-item dropdown-box-item" href="{{ route('home') }}#{{ $anchor }}">
                                    <span class="badge-kotak">0{{ $loop->iteration }}</span>
                                    <div><strong>{{ $judul }}</strong><small>{{ $ket }}</small></div>
                                </a>
                            @endforeach
                        </div>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faq-section">FAQs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak-footer">Kontak</a></li>
                    <li class="nav-item ml-xl-2 mt-2 mt-xl-0">
                        <a href="{{ route('home') }}#form-donatur" class="btn btn-main-2 btn-sm rounded-pill px-3 py-2">Donasi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="footer bg-white pt-5 pb-4 mt-5 border-top" id="kontak-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mr-auto col-sm-6 mb-4">
                <img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU Magetan" style="height:70px;width:auto;display:block;margin-bottom:12px">
                <h5 class="text-nu font-weight-bold mb-2">NU CARE - LAZISNU PCNU MAGETAN</h5>
                <span class="badge bg-nu-soft text-nu px-3 py-1 mb-3 font-weight-bold" style="white-space:normal;line-height:1.5">AMANAH &bull; PROFESIONAL &bull; TRANSPARAN &bull; BERDAYA GUNA</span>
                <p class="text-muted small">Lembaga Amil Zakat Infak Sedekah Nahdlatul Ulama PCNU Magetan (SK Menteri Agama Nomor 65 Tahun 2005). Terimakasih atas kepedulian dan kepercayaan Anda. Setiap donasi Anda membawa manfaat bagi umat.</p>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <h6 class="font-weight-bold text-uppercase mb-3">Program &amp; Layanan</h6>
                <div class="divider mb-3"></div>
                <ul class="list-unstyled small text-muted" style="line-height:2">
                    @foreach(['NU Peduli Kemanusiaan', 'NU Cerdas (Pendidikan)', 'NU Sehat (Kesehatan)', 'NU Berdaya (UMKM)', 'NU Hijau / Pangan'] as $namaProgram)
                        <li><a href="{{ route('home') }}#katalog-donasi" class="text-muted">{{ $namaProgram }}</a></li>
                    @endforeach
                    <li><a href="{{ route('home') }}#kalkulator-zakat" class="text-muted">Kalkulator Zakat</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                <h6 class="font-weight-bold text-uppercase mb-3">Sekretariat &amp; Contact Person</h6>
                <div class="divider mb-3"></div>
                <p class="small text-muted mb-2"><strong>Alamat:</strong> {{ $alamatApp }}</p>
                <p class="small text-muted mb-1"><strong>Hanif:</strong> {{ $cpHanifApp }}</p>
                <p class="small text-muted mb-1"><strong>Nur Kholis:</strong> {{ $cpKholisApp }}</p>
                <p class="small text-muted mb-0"><strong>Email:</strong> nucare.lazisnumagetan@gmail.com</p>
            </div>
        </div>

        <div class="ft-peta">
            <div class="ft-peta-head">
                <div>
                    <h6>Lokasi Sekretariat</h6>
                    <p>Jl. MT Haryono Permai IX, No. 09, Kepolorejo, Kec. Magetan, Kab. Magetan, Jawa Timur 63311</p>
                </div>
                <a class="ft-peta-btn" href="https://maps.app.goo.gl/qzTLJNxEvWcMZgx3A" target="_blank" rel="noopener noreferrer"><i class="icofont-location-pin"></i> Buka di Google Maps</a>
            </div>
            <div class="ft-peta-box">
                <iframe title="Peta lokasi sekretariat NU CARE - LAZISNU PCNU Magetan" src="https://www.google.com/maps?q=-7.6477644,111.3279727&z=17&hl=id&output=embed" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="footer-btm py-3 mt-4 border-top">
            <div class="row align-items-center">
                <div class="col-lg-8"><div class="small text-muted">&copy; {{ date('Y') }} NU CARE - LAZISNU PCNU Kabupaten Magetan. Seluruh hak cipta dilindungi.</div></div>
                <div class="col-lg-4 text-lg-right mt-2 mt-lg-0"><a href="#top" class="text-nu font-weight-bold small"><i class="icofont-simple-up mr-1"></i> Kembali ke atas</a></div>
            </div>
        </div>
    </div>
</footer>

<a href="https://wa.me/{{ $waAdminApp }}" target="_blank" rel="noopener noreferrer" class="floating-wa" aria-label="Hubungi Kami via WhatsApp">
    <i class="icofont-whatsapp"></i><span class="d-none d-sm-inline">Hubungi Kami</span>
</a>

<script src="{{ asset('front/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('front/plugins/bootstrap/js/popper.min.js') }}"></script>
<script src="{{ asset('front/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('front/plugins/slick-carousel/slick/slick.min.js') }}"></script>
<script src="{{ asset('front/js/script.js') }}"></script>

<script>
// Menu HP dan dropdown, tidak bergantung pada jQuery/Bootstrap
(function () {
    var menu = document.getElementById('navbarmain');
    var tombol = document.querySelector('.navbar-toggler');

    function atur(li, buka) {
        li.classList.toggle('show', buka);
        li.querySelector('.dropdown-menu').classList.toggle('show', buka);
        li.querySelector('.dropdown-toggle').setAttribute('aria-expanded', buka);
    }
    function tutupDropdown(kecuali) {
        menu.querySelectorAll('.dropdown').forEach(function (li) { if (li !== kecuali) atur(li, false); });
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('.navbar-toggler')) {
            tombol.setAttribute('aria-expanded', menu.classList.toggle('show'));
            return;
        }
        var judul = e.target.closest('#navbarmain .dropdown-toggle');
        if (judul) {
            e.preventDefault();
            var li = judul.parentElement;
            tutupDropdown(li);
            atur(li, !li.classList.contains('show'));
            return;
        }
        if (e.target.closest('#navbarmain a') || !e.target.closest('#navbarmain')) {
            tutupDropdown();
            menu.classList.remove('show');
            tombol.setAttribute('aria-expanded', 'false');
        }
    });
})();
</script>

@stack('scripts')
</body>
</html>