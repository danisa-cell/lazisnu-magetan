@extends('app')

@section('title', 'Beranda & Kalkulator Zakat - NU CARE LAZISNU PCNU Magetan')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap');
    :root{--hj:#007a3d;--tua:#00351f;--kn:#ffc107;--ht:#0f1713;--bayang:0 6px 12px rgba(0,0,0,.10),0 18px 34px rgba(0,0,0,.14)}
    html{scroll-behavior:smooth}
    .arab{font-family:'Amiri',serif;direction:rtl;line-height:1.9}
    .pola{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.13'%3E%3Cpath d='M14 14h28v28H14z'/%3E%3Cpath d='M28 8l20 20-20 20L8 28z'/%3E%3C/g%3E%3C/svg%3E")}
    .hero-lz{position:relative;overflow:hidden;color:#fff;padding:70px 0 110px;background:radial-gradient(circle at 80% 15%,#0b8a4b 0,#00512d 38%,#00231500 75%),#002315}
    .hero-lz>.pola{position:absolute;inset:0;animation:geser 30s linear infinite}
    .wrap{position:relative;z-index:2;max-width:1140px;margin:auto;padding:0 18px}
    .hero-grid{display:grid;grid-template-columns:1.25fr 1fr;gap:40px;align-items:center}
    .hero-lz .bismillah{font-size:2rem;color:var(--kn);text-align:left;animation:naik .9s both}
    .hero-lz h1{color:#fff;font-weight:800;font-size:2.7rem;line-height:1.2;margin:8px 0 16px;animation:naik .9s .15s both}
    .hero-lz h1 span{background:linear-gradient(90deg,#ffc107,#fff3b0,#ffc107);background-size:200%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:kilau 3.5s linear infinite}
    .hero-lz p{color:#e5f3eb;animation:naik .9s .3s both}
    .aksi{display:flex;flex-wrap:wrap;gap:12px;margin-top:22px;animation:naik .9s .45s both}
    .tbl{text-decoration:none;display:inline-block;padding:13px 24px;border-radius:40px;font-weight:800;border:2px solid var(--kn);color:#fff;transition:.25s}
    .tbl:hover{transform:translateY(-3px);text-decoration:none;color:#fff;box-shadow:0 10px 22px rgba(255,193,7,.35)}
    .tbl.isi{background:var(--kn);color:var(--ht);animation:denyut 2.2s infinite}
    .kubah{position:relative;background:#fff;color:var(--ht);border-radius:120px 120px 22px 22px;padding:62px 30px 26px;text-align:center;border-bottom:8px solid var(--kn);box-shadow:0 30px 60px rgba(0,0,0,.45);animation:naik 1s .3s both}
    .kubah .arab{font-size:1.5rem;color:var(--hj);min-height:110px}
    #arti{min-height:70px;font-size:.95rem;color:#45544b}
    .ganti{transition:opacity .5s}
.bulan {
    position: absolute;
    left: 22%;
    right: auto;
    top: 18px;
    width: 66px;
    height: 66px;
    border-radius: 50%;
    box-shadow: -15px 9px 0 0 var(--kn);
    transform: rotate(-14deg);
    animation: ayun 6s ease-in-out infinite;
    z-index: 1;
    pointer-events: none;
}
    .bintang{position:absolute;color:var(--kn);animation:kedip 2.4s ease-in-out infinite;z-index:1}
    .lentera{position:absolute;top:0;width:2px;height:70px;background:var(--kn);transform-origin:top;animation:goyang 4s ease-in-out infinite;z-index:1}
    .lentera:after{content:"";position:absolute;bottom:-38px;left:-13px;width:28px;height:40px;border-radius:50% 50% 35% 35%;background:radial-gradient(#fff6c2,#ffc107 60%,#b87900);box-shadow:0 0 28px 8px rgba(255,193,7,.5)}
    .ombak{position:absolute;left:0;right:0;bottom:-1px;height:45px;background:#f4f9f6;clip-path:ellipse(75% 100% at 50% 100%)}
    .angka{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:-55px;position:relative;z-index:3}
    .angka div{background:#fff;border-radius:18px;padding:18px;text-align:center;box-shadow:var(--bayang);border-bottom:5px solid var(--kn);transition:.3s}
    .angka div:hover{transform:translateY(-8px)}
    .angka b{display:block;font-size:2rem;color:var(--hj)}
    .judul-lz{text-align:center;margin-bottom:30px}
    .judul-lz .arab{font-size:1.6rem;color:var(--hj);direction:rtl}
    .asnaf{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .asnaf article{background:#fff;border-radius:80px 80px 16px 16px;padding:28px 14px 18px;text-align:center;box-shadow:var(--bayang);transition:.35s;border-bottom:5px solid var(--hj)}
    .asnaf article:hover{background:var(--tua);color:#fff;transform:translateY(-10px) scale(1.02);border-color:var(--kn)}
    .asnaf article:hover h6,.asnaf article:hover p{color:#fff}
    .asnaf i{display:inline-flex;width:48px;height:48px;align-items:center;justify-content:center;background:var(--kn);color:var(--ht);font-style:normal;font-weight:800;transform:rotate(45deg);border-radius:10px;margin-bottom:16px;transition:.6s}
    .asnaf i span{transform:rotate(-45deg)}
    .asnaf article:hover i{transform:rotate(405deg)}
    .asnaf p{font-size:.84rem;margin:0}
    .kotak{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .kotak article{background:#fff;color:var(--ht);border-radius:16px;overflow:hidden;box-shadow:var(--bayang);text-align:left}
    .kotak img{width:100%;height:180px;object-fit:cover}
    .kotak .badan{padding:16px}
    details.tanya{background:#fff;border-radius:12px;padding:14px 18px;margin-bottom:10px;box-shadow:var(--bayang);color:var(--ht)}
    details.tanya summary{font-weight:700;cursor:pointer}
    .gold-ribbon{background:linear-gradient(90deg,#ffd54a,#ffb300);color:var(--ht);font-weight:800;padding:7px 22px;border-radius:30px;display:inline-block;box-shadow:0 6px 14px rgba(255,179,0,.35)}
    #katalog-donasi,#form-donatur{background:#f4f9f6!important}
    #kalkulator-zakat{background:#fff}
    .campaign-card{border:0;border-radius:20px;overflow:hidden;box-shadow:var(--bayang)!important;transition:.35s;border-bottom:5px solid var(--kn)}
    .campaign-card:hover{transform:translateY(-10px)}
    .campaign-card img{transition:.6s}.campaign-card:hover img{transform:scale(1.07)}
    .campaign-card .card-body{position:relative;background:#fff}
    .progress{border-radius:10px;background:#e3efe8}
    .progress-bar-nu{background:repeating-linear-gradient(45deg,#007a3d,#007a3d 10px,#0a9a50 10px,#0a9a50 20px)!important;animation:isi 1.8s ease}
    .indikator-box{background:#fff6d6;border-left:4px solid var(--kn);color:#6b4c00;font-size:.8rem;padding:6px 10px;border-radius:6px;font-weight:600}
    #katalog-donasi .btn-main-2,#kalkulator-zakat .btn-main-2,#form-donatur .btn-main-2{background:linear-gradient(90deg,#007a3d,#00512d);border:0;color:#fff;border-radius:30px;transition:.25s}
    #katalog-donasi .btn-main-2:hover,#kalkulator-zakat .btn-main-2:hover,#form-donatur .btn-main-2:hover{background:var(--kn);color:var(--ht);transform:translateY(-2px)}
    .zakat-sidebar{border-radius:16px;overflow:hidden;box-shadow:var(--bayang)!important}
    .zakat-sidebar .list-group-item{font-weight:700;font-size:.9rem;cursor:pointer;transition:.25s}
    .zakat-sidebar .list-group-item.active{background:var(--tua);border-color:var(--tua);color:var(--kn);padding-left:30px}
    .zakat-header-bar{background:linear-gradient(90deg,#00351f,#007a3d);color:var(--kn);font-weight:700;padding:9px 14px;border-radius:8px;font-size:.92rem}
    #kalkulator-zakat .card{box-shadow:var(--bayang)!important;border-top:5px solid var(--kn)!important}
    .calc-panel{animation:naik .5s both}
    .nominal-btn{border:1.5px solid #d1d5db;background:#fff;font-weight:700;border-radius:20px;padding:8px;cursor:pointer;transition:.2s}
    .nominal-btn:hover,.nominal-btn.active{border-color:var(--hj);background:var(--hj);color:#fff}
    #form-donatur .card{box-shadow:var(--bayang)!important}
    .bank-card{border-radius:14px;border:1.5px dashed var(--hj);background:#fff;transition:.25s}.bank-card:hover{transform:translateX(6px);background:#fffaea}
    #tentang-kami,#testimoni{background-color:var(--tua)!important}
    .sosmed-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:30px;font-weight:700;font-size:.86rem;color:#fff;transition:.2s}
    .sosmed-btn:hover{transform:translateY(-3px);color:#fff;text-decoration:none}
    .form-line-input{border:0;border-bottom:1.5px solid #9ca3af;border-radius:0;padding-left:4px;background:transparent}
    .form-line-input:focus{box-shadow:none;border-bottom-color:var(--hj);background:transparent}
    @keyframes naik{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
    @keyframes geser{to{background-position:560px 280px}}
    @keyframes kilau{to{background-position:200%}}
    @keyframes denyut{0%{box-shadow:0 0 0 0 rgba(255,193,7,.7)}100%{box-shadow:0 0 0 16px rgba(255,193,7,0)}}
    @keyframes ayun{50%{transform:rotate(8deg) translateY(10px)}}
    @keyframes kedip{50%{opacity:.15;transform:scale(.6)}}
    @keyframes goyang{0%,100%{transform:rotate(5deg)}50%{transform:rotate(-5deg)}}
    @keyframes isi{from{width:0}}
    @keyframes jatuh{to{transform:translateY(105vh) rotate(720deg);opacity:.2}}

    /* ===== Kartu ayat ===== */
    .mihrab{position:relative;padding:4px;border-radius:190px 190px 28px 28px;overflow:hidden;box-shadow:0 0 50px rgba(255,193,7,.25),0 30px 60px rgba(0,0,0,.55);animation:naik 1s .3s both,apung 6s 1.4s ease-in-out infinite}
    .cincin{position:absolute;top:50%;left:50%;width:1200px;height:1200px;margin:-600px;background:conic-gradient(#ffc107,#00351f 20%,#12d27a 40%,#00351f 60%,#ffe08a 80%,#ffc107);animation:putar 8s linear infinite}
    .dalam{position:relative;overflow:hidden;border-radius:187px 187px 25px 25px;background:linear-gradient(165deg,#0a5c36,#032416 55%,#020805);padding:42px 30px 26px;text-align:center;color:#fff}
    .dalam>.pola{position:absolute;inset:0;animation:geser 25s linear infinite}
    .dalam>*:not(.pola){position:relative}
    .bintang8{width:64px;height:64px;margin:0 auto 22px}
    .bintang8 i{position:absolute;inset:8px;border:2px solid #ffc107;border-radius:8px;animation:putar 12s linear infinite}
    .bintang8 i+i{animation:putar2 12s linear infinite}
    .bintang8 b{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#ffc107;font-size:1.5rem}
    .dalam .arab{font-size:1.75rem;color:#ffe08a;min-height:105px;display:flex;align-items:center;justify-content:center;text-shadow:0 0 18px rgba(255,193,7,.55)}
    .dalam #arti{color:#d9efe3;min-height:72px;font-size:.95rem;margin:10px 0}
    .dalam #surat{color:#ffc107;letter-spacing:.5px}
    .waktu{height:4px;border-radius:4px;background:rgba(255,255,255,.12);margin:18px 0;overflow:hidden}
    .waktu i{display:block;height:100%;background:linear-gradient(90deg,#12d27a,#ffc107);animation:jalan 7s linear infinite}
    .layanan{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
    .layanan span{border:1px solid rgba(255,193,7,.5);background:rgba(255,255,255,.07);border-radius:30px;padding:6px 14px;font-size:.8rem;font-weight:700}

    /* ===== Latar gradasi hitam hijau ===== */
    .malam,#katalog-donasi,#kalkulator-zakat,#form-donatur,#pengurus,#berita,#galeri,#faq,#faq-section{
        position:relative;overflow:hidden;border:0!important;
        background:linear-gradient(135deg,#020604,#062a1a,#0a5c36,#041a10,#010302)!important;
        background-size:300% 300%!important;animation:aurora 16s ease infinite}
    #kalkulator-zakat,#berita,#faq-section{animation-delay:-8s}
    .malam:before,#katalog-donasi:before,#kalkulator-zakat:before,#form-donatur:before{
        content:"";position:absolute;inset:0;pointer-events:none;
        background:radial-gradient(circle at 12% 20%,rgba(18,210,122,.22),transparent 32%),radial-gradient(circle at 88% 75%,rgba(255,193,7,.16),transparent 30%),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.09'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E")}
    .malam:after{content:"";position:absolute;left:0;right:0;top:0;height:140px;background:linear-gradient(#020604,transparent);pointer-events:none}
    .malam>*,#katalog-donasi>.container,#kalkulator-zakat>.container,#form-donatur>.container{position:relative;z-index:1}
    .hero-lz .ombak{background:#020604}
    .hero-lz{background:radial-gradient(circle at 80% 15%,#0b8a4b 0,#00512d 35%,transparent 72%),#020d08}
    .malam .angka{margin-top:0;padding-top:10px}
    .malam .angka div,.asnaf article{background:rgba(255,255,255,.06)!important;border:1px solid rgba(255,193,7,.25);border-bottom:5px solid #ffc107;color:#e5f3eb;backdrop-filter:blur(6px)}
    .malam .angka b,.asnaf h6{color:#ffc107!important}
    .asnaf p{color:#cfe6da!important}
    .asnaf article:hover{background:linear-gradient(160deg,#0a7a46,#03150d)!important;box-shadow:0 0 30px rgba(255,193,7,.35)}
    .malam .judul-lz h2,#katalog-donasi h2,#kalkulator-zakat .text-center h2{color:#fff!important}
    .malam .judul-lz p,#katalog-donasi .text-center p,#kalkulator-zakat .text-center p{color:#bcd8ca!important}
    .malam .judul-lz .arab{color:#ffe08a;text-shadow:0 0 16px rgba(255,193,7,.5)}
    #katalog-donasi .filter-btn{border-radius:30px;border:1px solid #ffc107!important;color:#ffe08a!important;background:transparent!important}
    #katalog-donasi .filter-btn.active,#katalog-donasi .filter-btn:hover{background:#ffc107!important;color:#0f1713!important}
    #kalkulator-zakat .card{background:#f7fbf9!important;box-shadow:0 0 40px rgba(18,210,122,.25)!important}
    #faq-section h5{color:#ffc107!important}
    .bintang-naik{position:fixed;bottom:-20px;color:#ffc107;pointer-events:none;z-index:50;opacity:0;animation:terbang linear infinite}

    @keyframes aurora{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
    @keyframes putar{to{transform:rotate(360deg)}}
    @keyframes putar2{from{transform:rotate(45deg)}to{transform:rotate(-315deg)}}
    @keyframes apung{50%{transform:translateY(-12px)}}
    @keyframes jalan{from{width:0}to{width:100%}}
    @keyframes terbang{10%{opacity:.8}90%{opacity:.5}100%{transform:translate(60px,-105vh) rotate(360deg);opacity:0}}

    .dalam{padding-top:36px}
    .kop small{display:block;letter-spacing:7px;color:#d9efe3;font-weight:700}
    .kop strong{display:block;font-size:2.1rem;line-height:1.2;font-weight:800;color:#ffc107;text-shadow:0 3px 0 #6b4c00,0 0 22px rgba(255,193,7,.45)}
    .ilus{display:block;width:100%;max-width:330px;max-height:232px;object-fit:contain;margin:8px auto}
    .karung{animation:angkat 3s ease-in-out infinite}
    .koin2 circle{animation:angkat 2.2s ease-in-out infinite}.koin2 circle+circle{animation-delay:-.8s}
    .takaran{display:inline-block;background:linear-gradient(90deg,#ffd54a,#e5a100);color:#0f1713;border-radius:30px;padding:6px 18px;margin-bottom:12px}
    .dalam #ayat-kotak{border-top:1px solid rgba(255,193,7,.35);padding-top:8px}
    .dalam .arab{font-size:1.45rem;min-height:92px}
    .dalam #arti{min-height:58px;margin:4px 0 8px;font-size:.88rem}
    .waktu{margin:12px 0}
    @keyframes angkat{50%{transform:translateY(-7px)}}
    .foto3d{display:block;width:100%;height:300px;object-fit:cover;border-radius:18px;margin:12px 0;box-shadow:0 14px 30px rgba(0,0,0,.5),0 0 0 2px rgba(255,193,7,.6);animation:angkat 5s ease-in-out infinite}
    @media(max-width:991px){.hero-grid{grid-template-columns:1fr}.angka,.asnaf{grid-template-columns:repeat(2,1fr)}.kotak{grid-template-columns:1fr}.hero-lz h1{font-size:2rem}.lentera,.bulan{display:none}}
    @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.muncul{opacity:1;transform:none}}
</style>
@endpush

@section('content')

<!-- 1. HERO SECTION -->
@php
    $konten = \Illuminate\Support\Facades\Schema::hasTable('contents') ? \App\Models\Content::latest()->get()->groupBy('type') : collect();
@endphp
<section class="hero-lz">
    <div class="pola"></div>
    <div class="bulan"></div>
    <div class="lentera" style="left:4%"></div>
    <div class="lentera" style="left:52%;height:45px;animation-delay:-2s"></div>
    <span class="bintang" style="top:12%;left:30%">✦</span>
    <span class="bintang" style="top:22%;right:24%;font-size:22px;animation-delay:-1s">✦</span>
    <span class="bintang" style="bottom:22%;left:46%;animation-delay:-1.6s">✦</span>
    <div class="wrap hero-grid">
        <div>
            <div class="arab bismillah">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            <h1>Sucikan Harta,<br><span>Kuatkan Umat</span></h1>
            <p><strong>NU CARE - LAZISNU PCNU Kabupaten Magetan.</strong> Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama (SK Menteri Agama Nomor 65 Tahun 2005). Amanah, profesional, transparan, dan berdaya guna.</p>
            <div class="aksi">
                <a href="#form-donatur" class="tbl isi" id="tombol-zakat">Tunaikan Zakat</a>
                <a href="#kalkulator-zakat" class="tbl">Hitung Zakat</a>
                <a href="#katalog-donasi" class="tbl">Program Donasi</a>
            </div>
        </div>
        <div class="mihrab" id="program-khas">
            <div class="cincin"></div>
            <div class="dalam">
                <div class="pola"></div>
                <div class="kop"><small>TUNAIKAN</small><strong>Zakat Fitrah</strong></div>
                @if(file_exists(public_path('images/zakat.png')))
                    <img class="foto3d" src="{{ asset('images/zakat.png') }}" alt="Zakat">
                @endif
                <div class="takaran">Beras <b>2,5 kg</b> per jiwa</div>
                <div class="ganti" id="ayat-kotak">
                    <div class="arab" id="ayat">خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا</div>
                    <p id="arti">Ambillah zakat dari harta mereka untuk membersihkan dan menyucikan mereka.</p>
                    <strong id="surat">QS. At-Taubah: 103</strong>
                </div>
                <div class="waktu"><i></i></div>
                <div class="layanan"><span>Koin NU</span><span>Jemput ZIS</span><span>Konsultasi Zakat</span></div>
            </div>
        </div>
    </div>
    <div class="ombak"></div>
</section>

<div class="malam">
    <div class="wrap angka">
        <div><b data-hitung="5">5</b>Pilar Program</div>
        <div><b data-hitung="8">8</b>Golongan Penerima Zakat</div>
        <div><b>2,5%</b>Kadar Zakat Mal</div>
        <div><b><span data-hitung="85">85</span> gr</b>Nishab Emas</div>
    </div>
    <div class="wrap" style="padding-top:60px;padding-bottom:20px">
        <div class="judul-lz muncul">
            <div class="arab">اِنَّمَا الصَّدَقٰتُ لِلْفُقَرَاءِ وَالْمَسٰكِيْنِ</div>
            <div class="gold-ribbon my-2">8 ASNAF</div>
            <h2 class="font-weight-bold text-dark">Kepada Siapa Zakat Disalurkan?</h2>
            <p class="text-muted">Delapan golongan penerima zakat menurut QS. At-Taubah: 60.</p>
        </div>
        <div class="asnaf">
            <article class="muncul"><i><span>1</span></i><h6 class="font-weight-bold">Fakir</h6><p class="text-muted">Hampir tidak punya harta maupun penghasilan.</p></article>
            <article class="muncul"><i><span>2</span></i><h6 class="font-weight-bold">Miskin</h6><p class="text-muted">Punya penghasilan, tetapi belum mencukupi kebutuhan.</p></article>
            <article class="muncul"><i><span>3</span></i><h6 class="font-weight-bold">Amil</h6><p class="text-muted">Petugas yang menghimpun dan menyalurkan zakat.</p></article>
            <article class="muncul"><i><span>4</span></i><h6 class="font-weight-bold">Muallaf</h6><p class="text-muted">Orang yang dikuatkan hatinya dalam Islam.</p></article>
            <article class="muncul"><i><span>5</span></i><h6 class="font-weight-bold">Riqab</h6><p class="text-muted">Pembebasan dari perbudakan.</p></article>
            <article class="muncul"><i><span>6</span></i><h6 class="font-weight-bold">Gharimin</h6><p class="text-muted">Orang yang terlilit utang untuk kebutuhan yang dibenarkan.</p></article>
            <article class="muncul"><i><span>7</span></i><h6 class="font-weight-bold">Fisabilillah</h6><p class="text-muted">Pejuang di jalan Allah.</p></article>
            <article class="muncul"><i><span>8</span></i><h6 class="font-weight-bold">Ibnu Sabil</h6><p class="text-muted">Musafir yang kehabisan bekal.</p></article>
        </div>
    </div>
</div>

<!-- 2. KATALOG 5 PILAR PROGRAM KAMI + FILTER -->
<section class="section py-5" id="katalog-donasi">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <div class="gold-ribbon mb-3">PROGRAM KAMI</div>
                <h2 class="font-weight-bold text-dark">5 Pilar Program Utama LAZISNU Magetan</h2>
                <p class="text-muted">Filter program kebaikan sesuai pilar atau peruntukan manfaat di Kabupaten Magetan.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-center mb-4" id="filter-buttons">
            <button type="button" class="btn btn-nu btn-sm m-1 filter-btn active" data-filter="all">Semua Program (5)</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="kemanusiaan">1. NU Peduli Kemanusiaan</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="cerdas">2. NU Cerdas</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="sehat">3. NU Sehat</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="berdaya">4. NU Berdaya</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="hijau">5. NU Hijau / Pangan</button>
        </div>

        <div class="row" id="campaign-list">
            <!-- 1. NU Peduli Kemanusiaan -->
            <div class="col-lg-4 col-md-6 mb-4 campaign-item" data-category="kemanusiaan">
                <div class="card h-100 shadow-sm campaign-card bg-white">
                    <img src="{{ asset('front/images/service/service-1.jpg') }}" class="card-img-top" alt="NU Peduli Kemanusiaan" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-danger mb-2" style="width: fit-content;">1. NU PEDULI KEMANUSIAAN</span>
                        <h5 class="card-title font-weight-bold text-dark">NU Peduli Kemanusiaan</h5>
                        <p class="card-text text-muted small">Bantuan kebutuhan dasar, kebencanaan, dan santunan darurat bagi warga terdampak di Magetan.</p>
                        <div class="indikator-box mb-3">Indikator Manfaat: Kebutuhan mendesak tertangani</div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul: <strong>Rp 34.000.000</strong></span>
                                <span class="font-weight-bold text-nu">68%</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-nu" style="width: 68%;"></div>
                            </div>
                            <a href="#form-donatur" onclick="pilihProgram('NU Peduli Kemanusiaan')" class="btn btn-main-2 btn-block btn-sm py-2">Donasi Program Ini</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. NU Cerdas -->
            <div class="col-lg-4 col-md-6 mb-4 campaign-item" data-category="cerdas">
                <div class="card h-100 shadow-sm campaign-card bg-white">
                    <img src="{{ asset('front/images/service/service-2.jpg') }}" class="card-img-top" alt="NU Cerdas" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-success mb-2" style="width: fit-content;">2. NU CERDAS</span>
                        <h5 class="card-title font-weight-bold text-dark">NU Cerdas</h5>
                        <p class="card-text text-muted small">Beasiswa santri/pelajar yatim dan dhuafa serta dukungan pendidikan bagi generasi penerus.</p>
                        <div class="indikator-box mb-3">Indikator Manfaat: Keberlanjutan pendidikan</div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul: <strong>Rp 45.000.000</strong></span>
                                <span class="font-weight-bold text-nu">75%</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-nu" style="width: 75%;"></div>
                            </div>
                            <a href="#form-donatur" onclick="pilihProgram('NU Cerdas')" class="btn btn-main-2 btn-block btn-sm py-2">Donasi Program Ini</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. NU Sehat -->
            <div class="col-lg-4 col-md-6 mb-4 campaign-item" data-category="sehat">
                <div class="card h-100 shadow-sm campaign-card bg-white">
                    <img src="{{ asset('front/images/service/service-3.jpg') }}" class="card-img-top" alt="NU Sehat" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-info mb-2" style="width: fit-content;">3. NU SEHAT</span>
                        <h5 class="card-title font-weight-bold text-dark">NU Sehat</h5>
                        <p class="card-text text-muted small">Bantuan kesehatan dan rujukan layanan medis bagi masyarakat prasejahtera di Magetan.</p>
                        <div class="indikator-box mb-3">Indikator Manfaat: Akses layanan kesehatan meningkat</div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul: <strong>Rp 30.000.000</strong></span>
                                <span class="font-weight-bold text-nu">60%</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-nu" style="width: 60%;"></div>
                            </div>
                            <a href="#form-donatur" onclick="pilihProgram('NU Sehat')" class="btn btn-main-2 btn-block btn-sm py-2">Donasi Program Ini</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. NU Berdaya -->
            <div class="col-lg-6 col-md-6 mb-4 campaign-item" data-category="berdaya">
                <div class="card h-100 shadow-sm campaign-card bg-white">
                    <img src="{{ asset('front/images/service/service-4.jpg') }}" class="card-img-top" alt="NU Berdaya" style="height: 210px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-primary mb-2" style="width: fit-content;">4. NU BERDAYA</span>
                        <h5 class="card-title font-weight-bold text-dark">NU Berdaya</h5>
                        <p class="card-text text-muted small">Peralatan usaha, pelatihan keterampilan, dan pendampingan UMKM untuk kemandirian ekonomi warga.</p>
                        <div class="indikator-box mb-3">Indikator Manfaat: Usaha berjalan & pendapatan meningkat</div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul: <strong>Rp 26.000.000</strong></span>
                                <span class="font-weight-bold text-nu">52%</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-nu" style="width: 52%;"></div>
                            </div>
                            <a href="#form-donatur" onclick="pilihProgram('NU Berdaya')" class="btn btn-main-2 btn-block btn-sm py-2">Donasi Program Ini</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. NU Hijau / Pangan -->
            <div class="col-lg-6 col-md-6 mb-4 campaign-item" data-category="hijau">
                <div class="card h-100 shadow-sm campaign-card bg-white">
                    <img src="{{ asset('front/images/service/service-6.jpg') }}" class="card-img-top" alt="NU Hijau / Pangan" style="height: 210px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-success mb-2" style="width: fit-content;">5. NU HIJAU / PANGAN</span>
                        <h5 class="card-title font-weight-bold text-dark">NU Hijau / Pangan</h5>
                        <p class="card-text text-muted small">Ketahanan pangan, penyediaan air bersih, dan pertanian produktif berkelanjutan di Kabupaten Magetan.</p>
                        <div class="indikator-box mb-3">Indikator Manfaat: Akses pangan/air & produktivitas meningkat</div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul: <strong>Rp 19.200.000</strong></span>
                                <span class="font-weight-bold text-nu">48%</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-nu" style="width: 48%;"></div>
                            </div>
                            <a href="#form-donatur" onclick="pilihProgram('NU Hijau / Pangan')" class="btn btn-main-2 btn-block btn-sm py-2">Donasi Program Ini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. KALKULATOR ZAKAT MULTI-JENIS -->
<section class="section py-5 bg-white border-top border-bottom" id="kalkulator-zakat">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <span class="badge bg-nu-soft text-nu px-3 py-2 mb-2 font-weight-bold">KALKULATOR ZAKAT INTERAKTIF</span>
                <h2 class="font-weight-bold text-dark">Hitung Kewajiban Zakat Anda</h2>
                <p class="text-muted small">Pilih jenis zakat di menu samping untuk menghitung estimasi zakat sesuai ketentuan nishab, haul, dan persentase.</p>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar Jenis Zakat -->
            <div class="col-lg-3 mb-4">
                <div class="list-group zakat-sidebar shadow-sm" id="zakat-menu">
                    <button type="button" class="list-group-item list-group-item-action active" data-calc="emas">Zakat Emas & Perak</button>
                    <button type="button" class="list-group-item list-group-item-action" data-calc="uang">Zakat Uang & Surat Berharga</button>
                    <button type="button" class="list-group-item list-group-item-action" data-calc="pertanian">Zakat Hasil Pertanian</button>
                    <button type="button" class="list-group-item list-group-item-action" data-calc="ternak">Zakat Hewan Ternak</button>
                    <button type="button" class="list-group-item list-group-item-action" data-calc="temuan">Zakat Harta Temuan</button>
                </div>
            </div>

            <!-- Panel Perhitungan Zakat -->
            <div class="col-lg-9">
                <div class="card border shadow-sm p-4" style="border-radius: 12px; background: #F9FAFB;">

                    <!-- A. Zakat Emas & Perak -->
                    <div class="calc-panel" id="calc-emas">
                        <h4 class="font-weight-bold text-dark">Zakat Emas dan Perak</h4>
                        <p class="small text-muted">
                            Untuk menghitung zakat emas dan perak yang telah tersimpan selama <strong>1 tahun hijriyah</strong>. Zakat yang dikeluarkan sebesar <strong>2,5%</strong>.<br>
                            - Nishab emas adalah <strong>85 gram</strong>.<br>
                            - Nishab perak adalah <strong>595 gram</strong>.
                        </p>
                        <div class="zakat-header-bar mb-2">Yang Dimiliki & Perhitungan Zakat</div>
                        <div class="table-responsive bg-white border rounded p-3 mb-3">
                            <table class="table table-sm mb-0">
                                <tr>
                                    <td class="align-middle font-weight-semibold">Emas yang dimiliki</td>
                                    <td width="180"><input type="number" step="0.1" id="emas_gram" class="form-control form-control-sm" placeholder="0" oninput="hitungEmas()"></td>
                                    <td width="70" class="align-middle">gram</td>
                                </tr>
                                <tr>
                                    <td class="align-middle font-weight-semibold">Perak yang dimiliki</td>
                                    <td><input type="number" step="0.1" id="perak_gram" class="form-control form-control-sm" placeholder="0" oninput="hitungEmas()"></td>
                                    <td class="align-middle">gram</td>
                                </tr>
                                <tr>
                                    <td class="align-middle">Harga 1 gram emas (Rp)</td>
                                    <td><input type="number" id="harga_emas" class="form-control form-control-sm" value="1300000" oninput="hitungEmas()"></td>
                                    <td class="align-middle">Rp</td>
                                </tr>
                                <tr>
                                    <td class="align-middle">Harga 1 gram perak (Rp)</td>
                                    <td><input type="number" id="harga_perak" class="form-control form-control-sm" value="15000" oninput="hitungEmas()"></td>
                                    <td class="align-middle">Rp</td>
                                </tr>
                                <tr class="table-success">
                                    <td class="align-middle font-weight-bold">Total Zakat Emas & Perak (Rp)</td>
                                    <td colspan="2">
                                        <input type="text" id="hasil_emas_rp" class="form-control form-control-sm font-weight-bold bg-white" value="Rp 0" readonly>
                                        <small id="status_emas" class="text-muted d-block mt-1"></small>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <button type="button" class="btn btn-main-2 btn-sm px-4 py-2" onclick="pakaiKeDonasi('Zakat Mal (Emas & Perak)', rawEmasNominal)">
                            Salin Hasil ke Form Donasi ↓
                        </button>
                    </div>

                    <!-- B. Zakat Uang & Surat Berharga -->
                    <div class="calc-panel d-none" id="calc-uang">
                        <h4 class="font-weight-bold text-dark">Zakat Uang dan Surat Berharga Lainnya</h4>
                        <p class="small text-muted">
                            Untuk menghitung zakat harta yang telah tersimpan selama <strong>1 tahun hijriyah</strong> dengan nishab setara <strong>85 gram emas</strong> atau <strong>595 gram perak</strong>. Zakat sebesar <strong>2,5%</strong>.
                        </p>
                        <div class="zakat-header-bar mb-2">Nishab, Harta & Kewajiban</div>
                        <div class="bg-white border rounded p-3 mb-3">
                            <div class="form-row mb-2">
                                <div class="col-md-6">
                                    <label class="small font-weight-bold">Harga 1 Gram Emas (Rp)</label>
                                    <input type="number" id="uang_harga_emas" class="form-control form-control-sm" value="1300000" oninput="hitungUang()">
                                </div>
                                <div class="col-md-6">
                                    <label class="small font-weight-bold">Nishab (85 Gram Emas)</label>
                                    <input type="text" id="uang_nishab_info" class="form-control form-control-sm bg-light" value="Rp 110.500.000" readonly>
                                </div>
                            </div>
                            <div class="form-row mb-2">
                                <div class="col-md-4">
                                    <label class="small font-weight-bold">Uang Tunai & Tabungan (Rp)</label>
                                    <input type="number" id="uang_tunai" class="form-control form-control-sm" placeholder="0" oninput="hitungUang()">
                                </div>
                                <div class="col-md-4">
                                    <label class="small font-weight-bold">Saham / Surat Berharga / Piutang (Rp)</label>
                                    <input type="number" id="uang_lain" class="form-control form-control-sm" placeholder="0" oninput="hitungUang()">
                                </div>
                                <div class="col-md-4">
                                    <label class="small font-weight-bold">Hutang Jatuh Tempo (Rp)</label>
                                    <input type="number" id="uang_hutang" class="form-control form-control-sm" placeholder="0" oninput="hitungUang()">
                                </div>
                            </div>
                            <div class="p-3 rounded bg-nu-soft mt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-nu">Estimasi Zakat Uang (2,5%):</span>
                                    <strong id="hasil_uang_rp" class="text-nu" style="font-size: 1.15rem;">Rp 0</strong>
                                </div>
                                <small id="status_uang" class="text-muted d-block mt-1">Masukkan harta bersih untuk mengecek nishab.</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-main-2 btn-sm px-4 py-2" onclick="pakaiKeDonasi('Zakat Mal (Uang)', rawUangNominal)">
                            Salin Hasil ke Form Donasi ↓
                        </button>
                    </div>

                    <!-- C. Zakat Hasil Pertanian -->
                    <div class="calc-panel d-none" id="calc-pertanian">
                        <h4 class="font-weight-bold text-dark">Zakat Hasil Pertanian dan Buah-buahan</h4>
                        <p class="small text-muted">
                            Nishab adalah <strong>750 kg</strong>. Dikeluarkan saat panen sebesar <strong>5%</strong> jika irigasi menggunakan biaya/beban, atau <strong>10%</strong> jika diairi air hujan/sungai (tanpa biaya).
                        </p>
                        <div class="zakat-header-bar mb-2">Biji-bijian dan Buah-buahan</div>
                        <div class="bg-white border rounded p-3 mb-3">
                            <div class="form-row mb-2">
                                <div class="col-md-6">
                                    <label class="small font-weight-bold">Hasil Panen (kg)</label>
                                    <input type="number" id="tani_kg" class="form-control form-control-sm" placeholder="0" oninput="hitungPertanian()">
                                </div>
                                <div class="col-md-6">
                                    <label class="small font-weight-bold">Jenis Pengairan</label>
                                    <select id="tani_irigasi" class="form-control form-control-sm" onchange="hitungPertanian()">
                                        <option value="0.10">tanpa biaya (10%)</option>
                                        <option value="0.05">dengan biaya (5%)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="p-3 rounded bg-nu-soft mt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-nu">Estimasi Zakat Hasil Panen:</span>
                                    <strong id="hasil_tani_kg" class="text-nu" style="font-size: 1.1rem;">0 kg</strong>
                                </div>
                                <small id="status_tani" class="text-muted d-block mt-1">Nishab minimal 750 kg.</small>
                            </div>
                        </div>
                    </div>

                    <!-- D. Zakat Hewan Ternak -->
                    <div class="calc-panel d-none" id="calc-ternak">
                        <h4 class="font-weight-bold text-dark">Zakat Hewan Ternak</h4>
                        <p class="small text-muted">
                            Untuk zakat kambing/domba: nishab adalah <strong>40 ekor</strong> dan telah mencapai <strong>haul 1 tahun hijriyah</strong> (40–120 ekor = 1 ekor kambing).
                        </p>
                        <div class="zakat-header-bar mb-2">Kambing / Domba</div>
                        <div class="bg-white border rounded p-3 mb-3">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Jumlah Kambing / Domba (ekor)</label>
                                <input type="number" id="ternak_ekor" class="form-control form-control-sm" placeholder="0" oninput="hitungTernak()">
                            </div>
                            <div class="p-3 rounded bg-nu-soft mt-2">
                                <strong id="hasil_ternak_info" class="text-nu">Masukkan jumlah hewan ternak untuk melihat kewajiban zakat.</strong>
                            </div>
                        </div>
                    </div>

                    <!-- E. Zakat Harta Temuan -->
                    <div class="calc-panel d-none" id="calc-temuan">
                        <h4 class="font-weight-bold text-dark">Zakat Harta Karun (Temuan)</h4>
                        <p class="small text-muted">
                            Zakatnya sebesar <strong>20% atau 1/5</strong>, langsung dibayarkan tanpa mensyaratkan nishab dan haul.
                        </p>
                        <div class="zakat-header-bar mb-2">Harta Karun (Temuan)</div>
                        <div class="bg-white border rounded p-3 mb-3">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Nilai Harta Temuan (Rp)</label>
                                <input type="number" id="temuan_nilai" class="form-control form-control-sm" placeholder="0" oninput="hitungTemuan()">
                            </div>
                            <div class="p-3 rounded bg-nu-soft mt-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-nu">Zakat Temuan (20%):</span>
                                    <strong id="hasil_temuan_rp" class="text-nu" style="font-size: 1.15rem;">Rp 0</strong>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-main-2 btn-sm px-4 py-2" onclick="pakaiKeDonasi('Zakat Harta Temuan', rawTemuanNominal)">
                            Salin Hasil ke Form Donasi ↓
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. TENTANG KAMI, VISI & MISI -->
<section class="section py-5 bg-nu-dark text-white" id="tentang-kami">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="gold-ribbon mb-3">TENTANG KAMI</div>
                <h2 class="text-white font-weight-bold mb-3">LAZISNU PCNU Kabupaten Magetan</h2>
                <p class="text-white" style="opacity: 0.92; line-height: 1.8;">
                    <strong>LAZISNU PCNU Magetan</strong> merupakan lembaga nirlaba di bawah naungan Nahdlatul Ulama (NU) yang bergerak dalam pengelolaan Zakat, Infak, Sedekah, dan Wakaf (ZISWAF). Dengan legalitas berdasarkan <strong>SK Menteri Agama Nomor 65 Tahun 2005</strong> serta menjadi bagian dari jaringan nasional <strong>NU CARE - LAZISNU</strong>, kami berkomitmen untuk menghimpun, mengelola, dan menyalurkan dana umat secara amanah, transparan, dan tepat sasaran.
                </p>
                <p class="text-white mb-0" style="opacity: 0.92; line-height: 1.8;">
                    Melalui berbagai program sosial, keagamaan, dan pemberdayaan masyarakat, LAZISNU PCNU Magetan terus berupaya meningkatkan kesejahteraan umat, khususnya di Kabupaten Magetan.
                </p>
            </div>

            <div class="col-lg-6" id="visi-misi">
                <div class="gold-ribbon mb-3">VISI & MISI</div>
                <div class="p-3 rounded mb-3" style="background: rgba(255,255,255,0.08); border-left: 4px solid #FBBF24;">
                    <h6 class="text-warning font-weight-bold mb-1">VISI</h6>
                    <p class="small mb-0 text-white">
                        “Menjadi pengelola ZIS dan dana sosial keagamaan yang amanah, professional, transparan, dan berdaya guna untuk kemaslahatan serta kemandirian umat di Kabupaten Magetan.”
                    </p>
                </div>
                <h6 class="text-warning font-weight-bold mb-2">MISI</h6>
                <ul class="list-unstyled small text-white" style="line-height: 1.8; opacity: 0.92;">
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Memperkuat tata kelola kelembagaan dan kepatuhan terhadap ketentuan lembaga induk.</li>
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Mengembangkan edukasi dan penghimpunan ZIS melalui jaringan NU dan masyarakat.</li>
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Memberikan layanan muzaki dan donatur yang mudah, ramah, dan terpercaya.</li>
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Menyalurkan dana secara tepat sasaran sesuai ketentuan Syariah dan peruntukan.</li>
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Mengembangkan program Pendidikan, kesehatan, kemanusiaan, dan pemberdayaan ekonomi.</li>
                    <li><i class="icofont-check-circled text-warning mr-1"></i> Membangun kemitraan dengan BAZNAS, pemerintah, lembaga sosial, dan masyarakat.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 5. FORMULIR CALON DONATUR & REKENING RESMI -->
<section class="section py-5 bg-light" id="form-donatur">
    <div class="container">
        <div class="row">
            <!-- Form Calon Donatur (Sesuai Layout Formulir) -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
                    <div class="p-4 p-md-5 bg-white">
                        <div class="text-center border-bottom pb-3 mb-4">
                            <h4 class="font-weight-bold text-dark mb-1">FORMULIR CALON DONATUR</h4>
                            <p class="text-muted small mb-0 font-weight-semibold">
                                Bergabung menjadi donatur<br>
                                <strong class="text-nu">LAZISNU PCNU Magetan</strong>
                            </p>
                        </div>

                        <form id="donasiForm">
                            <div class="form-group row align-items-center mb-3">
                                <label for="donor_name" class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    Nama <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-8">
                                    <input type="text" id="donor_name" class="form-control form-line-input" placeholder="Nama lengkap atau Hamba Allah" required>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="donor_address" class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    Alamat
                                </label>
                                <div class="col-sm-8">
                                    <input type="text" id="donor_address" class="form-control form-line-input" placeholder="Alamat / Kecamatan di Magetan">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="donor_wa" class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    No WhatsApp <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-8">
                                    <input type="tel" id="donor_wa" class="form-control form-line-input" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    Jenis Donasi
                                </label>
                                <div class="col-sm-8">
                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input jenis-cb" id="cbZakatMal" value="[Zakat Mal]" checked>
                                                <label class="custom-control-label small font-weight-semibold" for="cbZakatMal">[Zakat Mal]</label>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input jenis-cb" id="cbInfak" value="[Infak]">
                                                <label class="custom-control-label small font-weight-semibold" for="cbInfak">[Infak]</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input jenis-cb" id="cbSedekah" value="[Sedekah]">
                                                <label class="custom-control-label small font-weight-semibold" for="cbSedekah">[Sedekah]</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input jenis-cb" id="cbKoinNU" value="[Koin NU]">
                                                <label class="custom-control-label small font-weight-semibold" for="cbKoinNU">[Koin NU]</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="selected_program" class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    Program
                                </label>
                                <div class="col-sm-8">
                                    <input type="text" id="selected_program" class="form-control form-control-sm bg-light" value="Program Umum LAZISNU Magetan" readonly>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="donor_amount" class="col-sm-4 col-form-label font-weight-bold small text-dark mb-1 mb-sm-0">
                                    Nominal Donasi <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-8">
                                    <div class="row mb-2">
                                        <div class="col-4"><button type="button" class="nominal-btn btn-block btn-sm" data-amount="50000">Rp 50.000</button></div>
                                        <div class="col-4"><button type="button" class="nominal-btn btn-block btn-sm active" data-amount="100000">Rp 100.000</button></div>
                                        <div class="col-4"><button type="button" class="nominal-btn btn-block btn-sm" data-amount="250000">Rp 250.000</button></div>
                                    </div>
                                    <input type="number" id="donor_amount" class="form-control form-line-input font-weight-bold" value="100000" min="1000" required>
                                </div>
                            </div>

                            <div class="text-right small text-muted mb-3">
                                Magetan, .............................. {{ date('Y') }}
                            </div>

                            <button type="submit" class="btn btn-main-2 btn-block py-3 mt-2">
                                <i class="icofont-whatsapp mr-1"></i> Konfirmasi Donasi ke WhatsApp Admin
                            </button>
                        </form>
                    </div>

                    <div class="py-3 px-4 text-center" style="background: linear-gradient(120deg, #004D25 58%, #F59E0B 58%);">
                        <span class="badge badge-warning text-dark px-3 py-2 font-weight-bold shadow-sm" style="border-radius: 50px; font-size: 0.82rem;">
                            ✉ nucare.lazisnumagetan@gmail.com
                        </span>
                    </div>
                </div>
            </div>

            <!-- Rekening Resmi & Contact Person -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px;">
                    <h5 class="font-weight-bold text-nu mb-1">Salurkan Donasi Melalui</h5>
                    <p class="small text-muted mb-3">Rekening NU CARE - LAZISNU PCNU Magetan</p>

                    <div class="bank-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-primary">BRI</span>
                            <span class="badge bg-nu-soft text-nu">Untuk: Infak & Sedekah</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <h6 class="font-weight-bold mb-0">0049-01-016226-53-3</h6>
                                <small class="text-muted">A.N: <strong>LAZISNU MAGETAN</strong></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="copyRek('004901016226533', this)">Salin</button>
                        </div>
                    </div>

                    <div class="bank-card p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-success">BSI</span>
                            <span class="badge badge-warning text-dark">Untuk: Zakat</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <h6 class="font-weight-bold mb-0">7776555651</h6>
                                <small class="text-muted">A.N: <strong>UPZIS LAZISNU KABUPATEN MAGETAN</strong></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="copyRek('7776555651', this)">Salin</button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4 bg-nu text-white" style="border-radius: 16px;">
                    <h6 class="text-white font-weight-bold mb-2">Contact Person</h6>
                    <p class="small mb-1"><strong>Hanif:</strong> 0813-3369-3523</p>
                    <p class="small mb-3"><strong>Nur Kholis:</strong> 0857-3266-6747</p>
                    <p class="small mb-2">
                        <strong>Sekretariat:</strong> Jl. MT Haryono Permai IX, No. 09 Kab. Magetan, 63311, Jawa Timur
                    </p>
                    <p class="small font-italic mb-0" style="opacity: 0.92;">
                        Terimakasih atas kepedulian dan kepercayaan anda. Setiap donasi anda membawa manfaat bagi umat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KONTEN DARI SUPER ADMIN -->
@foreach(['pengurus' => 'Struktur Pengurus', 'berita' => 'Berita & Kegiatan', 'galeri' => 'Galeri Dokumentasi'] as $tipe => $judul)
    @if($konten->has($tipe))
    <section class="py-5" id="{{ $tipe }}" style="background:#f4f9f6">
        <div class="wrap">
            <div class="judul-lz"><div class="gold-ribbon">{{ strtoupper($judul) }}</div></div>
            <div class="kotak">
                @foreach($konten[$tipe] as $c)
                    <article class="muncul">
                        @if($c->image)<img src="{{ asset('storage/'.$c->image) }}" alt="{{ $c->title }}">@endif
                        <div class="badan"><h6 class="font-weight-bold">{{ $c->title }}</h6><small class="text-muted">{{ $c->subtitle }}</small><p class="small mb-0 mt-2">{{ $c->body }}</p></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endforeach

<!-- 6. TESTIMONI & MEDIA SOSIAL -->
<section class="section py-5 bg-nu-dark text-white" id="testimoni">
    <div class="container text-center">
        <h3 class="text-white font-weight-bold mb-3">Testimonial</h3>
        @forelse($konten->get('testimoni', collect()) as $t)
        <blockquote class="blockquote mx-auto muncul">
            <p style="font-size:1.05rem">“{{ $t->body }}”</p>
            <footer class="blockquote-footer text-warning font-weight-bold">{{ $t->title }} <cite class="text-white-50">{{ $t->subtitle }}</cite></footer>
        </blockquote>
        @empty
        <blockquote class="blockquote max-width-md mx-auto">
            <p class="mb-4" style="font-size: 1.05rem; opacity: 0.95;">
                “Saya merasa senang dan puas bisa berdonasi melalui LAZISNU. Transparansi pengelolaan dana dan penyaluran yang tepat sasaran membuat saya yakin bahwa amanah donasi benar-benar sampai kepada yang membutuhkan di Magetan.”
            </p>
            <footer class="blockquote-footer text-warning font-weight-bold">Muzaki & Donatur <cite class="text-white-50">Kabupaten Magetan</cite></footer>
        </blockquote>
        @endforelse
    </div>
</section>

@if($konten->has('faq'))
<section class="py-5" id="faq" style="background:#f4f9f6">
    <div class="wrap" style="max-width:820px">
        <div class="judul-lz"><div class="gold-ribbon">PERTANYAAN UMUM</div></div>
        @foreach($konten['faq'] as $f)
            <details class="tanya"><summary>{{ $f->title }}</summary><p class="mb-0 mt-2">{{ $f->body }}</p></details>
        @endforeach
    </div>
</section>
@endif

<section class="py-4 bg-white border-bottom" id="faq-section">
    <div class="container text-center">
        <h5 class="font-weight-bold text-nu mb-3">Media Sosial & Kanal Resmi NU CARE - LAZISNU Magetan</h5>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
            <a href="https://wa.me/6281333693523" target="_blank" class="sosmed-btn" style="background: #25D366;">
                <i class="icofont-whatsapp"></i> WhatsApp
            </a>
            <a href="mailto:nucare.lazisnumagetan@gmail.com" class="sosmed-btn" style="background: #007A3D;">
                <i class="icofont-envelope"></i> Email Resmi
            </a>
            <a href="#form-donatur" class="sosmed-btn" style="background: #D97706;">
                <i class="icofont-bank-transfer-alt"></i> Rekening ZISWAF
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Filter 5 Pilar Program
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('btn-nu', 'active');
                btn.classList.add('btn-outline-nu');
            });
            this.classList.remove('btn-outline-nu');
            this.classList.add('btn-nu', 'active');

            const filter = this.getAttribute('data-filter');
            document.querySelectorAll('.campaign-item').forEach(item => {
                item.style.display = (filter === 'all' || item.getAttribute('data-category') === filter) ? 'block' : 'none';
            });
        });
    });

    // Navigasi Kalkulator Zakat
    document.querySelectorAll('#zakat-menu .list-group-item').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#zakat-menu .list-group-item').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const target = this.getAttribute('data-calc');
            document.querySelectorAll('.calc-panel').forEach(p => p.classList.add('d-none'));
            document.getElementById('calc-' + target).classList.remove('d-none');
        });
    });

    let rawEmasNominal = 0;
    let rawUangNominal = 0;
    let rawTemuanNominal = 0;

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    // 1. Hitung Zakat Emas & Perak
    function hitungEmas() {
        const emasGr = parseFloat(document.getElementById('emas_gram').value) || 0;
        const perakGr = parseFloat(document.getElementById('perak_gram').value) || 0;
        const hargaEmas = parseFloat(document.getElementById('harga_emas').value) || 0;
        const hargaPerak = parseFloat(document.getElementById('harga_perak').value) || 0;

        const zakatEmasRp = emasGr >= 85 ? (emasGr * 0.025) * hargaEmas : 0;
        const zakatPerakRp = perakGr >= 595 ? (perakGr * 0.025) * hargaPerak : 0;
        const totalRp = zakatEmasRp + zakatPerakRp;

        rawEmasNominal = Math.round(totalRp);
        document.getElementById('hasil_emas_rp').value = formatRupiah(rawEmasNominal);

        let catatan = [];
        catatan.push(emasGr >= 85 ? 'Emas memenuhi nishab (>= 85g)' : 'Emas belum mencapai nishab (85g)');
        catatan.push(perakGr >= 595 ? 'Perak memenuhi nishab (>= 595g)' : 'Perak belum mencapai nishab (595g)');
        document.getElementById('status_emas').innerText = catatan.join(' • ');
    }

    // 2. Hitung Zakat Uang & Surat Berharga
    function hitungUang() {
        const hargaEmas = parseFloat(document.getElementById('uang_harga_emas').value) || 0;
        const nishab = 85 * hargaEmas;
        document.getElementById('uang_nishab_info').value = formatRupiah(nishab);

        const tunai = parseFloat(document.getElementById('uang_tunai').value) || 0;
        const lain = parseFloat(document.getElementById('uang_lain').value) || 0;
        const hutang = parseFloat(document.getElementById('uang_hutang').value) || 0;

        const hartaBersih = Math.max(0, (tunai + lain) - hutang);
        if (hartaBersih >= nishab && nishab > 0) {
            rawUangNominal = Math.round(hartaBersih * 0.025);
            document.getElementById('status_uang').innerText = `Harta bersih (${formatRupiah(hartaBersih)}) telah mencapai nishab (${formatRupiah(nishab)}).`;
        } else {
            rawUangNominal = 0;
            document.getElementById('status_uang').innerText = `Harta bersih (${formatRupiah(hartaBersih)}) belum mencapai nishab (${formatRupiah(nishab)}).`;
        }
        document.getElementById('hasil_uang_rp').innerText = formatRupiah(rawUangNominal);
    }

    // 3. Hitung Zakat Hasil Pertanian
    function hitungPertanian() {
        const kg = parseFloat(document.getElementById('tani_kg').value) || 0;
        const tarif = parseFloat(document.getElementById('tani_irigasi').value) || 0.10;

        if (kg >= 750) {
            const hasilKg = (kg * tarif).toFixed(2);
            document.getElementById('hasil_tani_kg').innerText = `${hasilKg} kg`;
            document.getElementById('status_tani').innerText = `Memenuhi nishab (>= 750 kg). Tarif zakat: ${(tarif * 100)}%.`;
        } else {
            document.getElementById('hasil_tani_kg').innerText = '0 kg';
            document.getElementById('status_tani').innerText = 'Hasil panen belum mencapai nishab 750 kg.';
        }
    }

    // 4. Hitung Zakat Hewan Ternak (Kambing)
    function hitungTernak() {
        const ekor = parseInt(document.getElementById('ternak_ekor').value) || 0;
        const el = document.getElementById('hasil_ternak_info');
        if (ekor < 40) {
            el.innerText = 'Belum mencapai nishab zakat kambing (minimal 40 ekor).';
        } else if (ekor <= 120) {
            el.innerText = 'Kewajiban Zakat: 1 ekor kambing/domba usia minimal 1 tahun (haul 1 tahun hijriyah).';
        } else if (ekor <= 200) {
            el.innerText = 'Kewajiban Zakat: 2 ekor kambing/domba usia minimal 1 tahun.';
        } else {
            const tambahan = Math.floor(ekor / 100);
            el.innerText = `Kewajiban Zakat: ${tambahan} ekor kambing/domba (1 ekor per 100 ekor berikutnya).`;
        }
    }

    // 5. Hitung Zakat Harta Temuan
    function hitungTemuan() {
        const nilai = parseFloat(document.getElementById('temuan_nilai').value) || 0;
        rawTemuanNominal = Math.round(nilai * 0.20);
        document.getElementById('hasil_temuan_rp').innerText = formatRupiah(rawTemuanNominal);
    }

    // Salin hasil kalkulator ke Form Donasi
    function pakaiKeDonasi(labelProgram, nominal) {
        document.getElementById('selected_program').value = labelProgram;
        if (nominal > 0) {
            document.getElementById('donor_amount').value = nominal;
            document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('active'));
        }
        document.getElementById('form-donatur').scrollIntoView({ behavior: 'smooth' });
    }

    // Pilih program dari card
    function pilihProgram(namaProgram) {
        document.getElementById('selected_program').value = namaProgram;
    }

    // Preset nominal donasi
    document.querySelectorAll('.nominal-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('donor_amount').value = this.getAttribute('data-amount');
        });
    });

    // Salin rekening
    function copyRek(nomor, btnElement) {
        navigator.clipboard.writeText(nomor);
        const original = btnElement.innerText;
        btnElement.innerText = 'Tersalin!';
        setTimeout(() => { btnElement.innerText = original; }, 2000);
    }

    // Kirim form ke WhatsApp
    document.getElementById('donasiForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const nama = document.getElementById('donor_name').value;
        const wa = document.getElementById('donor_wa').value;
        const alamat = document.getElementById('donor_address').value || '-';
        const program = document.getElementById('selected_program').value;
        const nominal = Number(document.getElementById('donor_amount').value).toLocaleString('id-ID');

        const dipilih = [];
        document.querySelectorAll('.jenis-cb:checked').forEach(cb => dipilih.push(cb.value));
        const jenis = dipilih.length ? dipilih.join(', ') : '-';

        const pesan = `Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan.%0A%0A*FORMULIR CALON DONATUR*%0A• *Nama:* ${nama}%0A• *No. WA:* ${wa}%0A• *Alamat:* ${alamat}%0A• *Jenis Donasi:* ${jenis}%0A• *Program:* ${program}%0A• *Nominal:* Rp ${nominal}%0A%0ATerima kasih.`;
        window.open(`https://wa.me/6281333693523?text=${pesan}`, '_blank');
    });

    // Ayat berganti
    const daftarAyat = [
        ['خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا', 'Ambillah zakat dari harta mereka untuk membersihkan dan menyucikan mereka.', 'QS. At-Taubah: 103'],
        ['مَثَلُ الَّذِيْنَ يُنْفِقُوْنَ اَمْوَالَهُمْ فِيْ سَبِيْلِ اللّٰهِ كَمَثَلِ حَبَّةٍ اَنْبَتَتْ سَبْعَ سَنَابِلَ', 'Perumpamaan orang yang berinfak di jalan Allah seperti sebutir biji yang menumbuhkan tujuh tangkai.', 'QS. Al-Baqarah: 261'],
        ['وَاَقِيْمُوا الصَّلٰوةَ وَاٰتُوا الزَّكٰوةَ وَارْكَعُوْا مَعَ الرّٰكِعِيْنَ', 'Dirikanlah salat, tunaikanlah zakat, dan rukuklah bersama orang-orang yang rukuk.', 'QS. Al-Baqarah: 43']
    ];
    let urutan = 0;
    setInterval(() => {
        const kotak = document.getElementById('ayat-kotak');
        kotak.style.opacity = 0;
        setTimeout(() => {
            const [a, t, n] = daftarAyat[urutan = (urutan + 1) % daftarAyat.length];
            document.getElementById('ayat').textContent = a;
            document.getElementById('arti').textContent = t;
            document.getElementById('surat').textContent = n;
            kotak.style.opacity = 1;
        }, 500);
    }, 7000);

    // Muncul saat di-scroll
    const pengamat = new IntersectionObserver(list => list.forEach(x => {
        if (x.isIntersecting) { x.target.classList.add('tampil'); pengamat.unobserve(x.target); }
    }), { threshold: 0.12 });
    document.querySelectorAll('.muncul, .campaign-item').forEach(el => { el.classList.add('muncul'); pengamat.observe(el); });

    // Angka berhitung
    document.querySelectorAll('[data-hitung]').forEach(el => {
        const target = Number(el.dataset.hitung);
        let n = 0;
        const t = setInterval(() => { n += Math.max(1, Math.round(target / 30)); if (n >= target) { n = target; clearInterval(t); } el.textContent = n; }, 40);
    });

    // Hujan koin
    function hujanKoin(jumlah) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        for (let i = 0; i < jumlah; i++) {
            const k = document.createElement('div');
            k.className = 'koin';
            k.style.left = Math.random() * 100 + 'vw';
            k.style.animationDelay = Math.random() * 0.8 + 's';
            document.body.appendChild(k);
            setTimeout(() => k.remove(), 3500);
        }
    }
    hujanKoin(25);

    // Bintang emas melayang
    for (let i = 0; i < 18; i++) {
        const b = document.createElement('span');
        b.className = 'bintang-naik';
        b.textContent = i % 3 ? '✦' : '☪';
        b.style.left = Math.random() * 100 + 'vw';
        b.style.fontSize = 8 + Math.random() * 12 + 'px';
        b.style.animationDuration = 9 + Math.random() * 12 + 's';
        b.style.animationDelay = -Math.random() * 20 + 's';
        document.body.appendChild(b);
    }
    document.getElementById('tombol-zakat').addEventListener('click', () => hujanKoin(45));

    hitungUang();
</script>
@endpush