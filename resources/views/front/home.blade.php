@extends('app')

@section('title', 'Beranda & Kalkulator Zakat - NU CARE LAZISNU PCNU Magetan')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap');
    :root{--hj:#007a3d;--tua:#00351f;--kn:#ffc107;--ht:#0f1713;--bayang:0 6px 12px rgba(0,0,0,.10),0 18px 34px rgba(0,0,0,.14)}
    html{scroll-behavior:smooth}
    .arab{font-family:'Amiri',serif;direction:rtl;line-height:1.9}
    .pola{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.13'%3E%3Cpath d='M14 14h28v28H14z'/%3E%3Cpath d='M28 8l20 20-20 20L8 28z'/%3E%3C/g%3E%3C/svg%3E")}
    .hero-lz{position:relative;overflow:hidden;color:#fff;padding:70px 0 110px;background:radial-gradient(circle at 80% 15%,#0b8a4b 0,#00512d 35%,transparent 72%),#020d08}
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
    .bulan{position:absolute;left:22%;right:auto;top:18px;width:66px;height:66px;border-radius:50%;box-shadow:-15px 9px 0 0 var(--kn);transform:rotate(-14deg);animation:ayun 6s ease-in-out infinite;z-index:1;pointer-events:none}
    .bintang{position:absolute;color:var(--kn);animation:kedip 2.4s ease-in-out infinite;z-index:1}
    .lentera{position:absolute;top:0;width:2px;height:70px;background:var(--kn);transform-origin:top;animation:goyang 4s ease-in-out infinite;z-index:1}
    .lentera:after{content:"";position:absolute;bottom:-38px;left:-13px;width:28px;height:40px;border-radius:50% 50% 35% 35%;background:radial-gradient(#fff6c2,#ffc107 60%,#b87900);box-shadow:0 0 28px 8px rgba(255,193,7,.5)}
    .ombak{position:absolute;left:0;right:0;bottom:-1px;height:45px;background:#020604;clip-path:ellipse(75% 100% at 50% 100%)}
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
    .kotak article{background:#fff;color:var(--ht);border-radius:16px;overflow:hidden;box-shadow:var(--bayang);text-align:left;display:flex;flex-direction:column}
    .kotak img{width:100%;height:200px;object-fit:cover;display:block}
    .kotak .badan{padding:16px;flex:1}
    .gold-ribbon{background:linear-gradient(90deg,#ffd54a,#ffb300);color:var(--ht);font-weight:800;padding:7px 22px;border-radius:30px;display:inline-block;box-shadow:0 6px 14px rgba(255,179,0,.35)}
    #katalog-donasi,#form-donatur{background:#f4f9f6!important}

    /* ===== KARTU 5 PILAR PROGRAM ===== */
    .campaign-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px;align-items:stretch}
    .campaign-item{width:100%;min-width:0;padding:0;margin:0}
    .campaign-grid:not(.is-filtered) .campaign-item:last-child:nth-child(odd){grid-column:1 / -1;max-width:calc(50% - 14px);width:100%;justify-self:center}
    .campaign-grid.is-filtered .campaign-item.single-match{grid-column:1 / -1;max-width:640px;width:100%;justify-self:center}
    .campaign-card{border:1px solid rgba(255,193,7,.35);border-radius:22px;overflow:hidden;box-shadow:var(--bayang)!important;transition:.35s;border-bottom:5px solid var(--kn)}
    .campaign-card:hover{transform:translateY(-8px);box-shadow:0 18px 38px rgba(0,0,0,.32)!important}
    .campaign-media{position:relative;width:100%;height:350px;background:#041e12;overflow:hidden;border-bottom:3px solid rgba(255,193,7,.45)}
    .campaign-media:after{content:"";position:absolute;left:0;right:0;bottom:0;height:56px;background:linear-gradient(to top,rgba(2,13,8,.58),transparent);pointer-events:none;z-index:2}
    .campaign-media .media-frame{position:absolute;inset:0;opacity:0;transition:opacity .75s ease}
    .campaign-media .media-frame.aktif{opacity:1;z-index:1}
    .campaign-media img{width:100%;height:100%;object-fit:cover;object-position:center 22%;display:block;transition:transform .55s ease}
    .campaign-card:hover .campaign-media .media-frame.aktif img{transform:scale(1.04)}
    .media-dots{position:absolute;right:14px;bottom:12px;z-index:3;display:flex;align-items:center;gap:6px}
    .media-dot{width:8px;height:8px;padding:0;border:0;border-radius:999px;background:rgba(255,255,255,.5);cursor:pointer;transition:width .25s,background .25s}
    .media-dot.aktif{width:22px;background:var(--kn)}
    .campaign-card .card-body{position:relative;background:#fff;padding:1.45rem}
    .progress{border-radius:10px;background:#e3efe8}
    .progress-bar-nu{background:repeating-linear-gradient(45deg,#007a3d,#007a3d 10px,#0a9a50 10px,#0a9a50 20px)!important;animation:isi 1.8s ease}
    .indikator-box{background:#fff6d6;border-left:4px solid var(--kn);color:#6b4c00;font-size:.84rem;padding:8px 12px;border-radius:6px;font-weight:600}
    #katalog-donasi .btn-main-2,#form-donatur .btn-main-2{background:linear-gradient(90deg,#007a3d,#00512d);border:0;color:#fff;border-radius:30px;transition:.25s}
    #katalog-donasi .btn-main-2:hover,#form-donatur .btn-main-2:hover{background:var(--kn);color:var(--ht);transform:translateY(-2px)}
    @media(max-width:767.98px){
        .campaign-grid{grid-template-columns:1fr;gap:22px}
        .campaign-grid:not(.is-filtered) .campaign-item:last-child:nth-child(odd){max-width:100%}
        .campaign-media{height:260px}
    }

    /* ===== SLIDER DOKUMENTASI BERJALAN OTOMATIS (06. GALERI DOKUMENTASI) ===== */
    #dokumentasi-kegiatan{
        position:relative;overflow:hidden;padding:58px 0 66px;border:0;scroll-margin-top:90px;
        background:linear-gradient(135deg,#020604,#062a1a,#0a5c36,#041a10,#010302);
        background-size:300% 300%;animation:aurora 16s ease infinite;animation-delay:-6s}
    #dokumentasi-kegiatan:before{
        content:"";position:absolute;inset:0;pointer-events:none;
        background:radial-gradient(circle at 18% 25%,rgba(18,210,122,.20),transparent 34%),radial-gradient(circle at 85% 75%,rgba(255,193,7,.15),transparent 32%),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.09'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E")}
    #dokumentasi-kegiatan>.dok-head{position:relative;z-index:1;text-align:center;max-width:740px;margin:0 auto 30px;padding:0 18px}
    #dokumentasi-kegiatan>.dok-head h2{color:#fff;font-weight:800;margin-bottom:6px}
    #dokumentasi-kegiatan>.dok-head p{color:#bcd8ca;margin:0}
    .dok-marquee{
        position:relative;z-index:1;width:100%;overflow:hidden;
        mask-image:linear-gradient(to right,transparent 0%,#000 4%,#000 96%,transparent 100%);
        -webkit-mask-image:linear-gradient(to right,transparent 0%,#000 4%,#000 96%,transparent 100%)}
    .dok-track{display:flex;gap:22px;width:max-content;animation:dokJalan 48s linear infinite}
    .dok-marquee:hover .dok-track{animation-play-state:paused}
    .dok-item{
        position:relative;flex:none;width:440px;height:310px;border-radius:18px;overflow:hidden;
        border:2px solid rgba(255,193,7,.45);background:#041a10;
        box-shadow:0 14px 30px rgba(0,0,0,.38)}
    .dok-item img{width:100%;height:100%;object-fit:cover;object-position:center 22%;display:block;transition:transform .45s ease}
    .dok-item:hover img{transform:scale(1.05)}
    .dok-badge{
        position:absolute;top:12px;left:12px;z-index:2;
        padding:4px 11px;border-radius:999px;
        background:var(--kn);color:var(--ht);
        font-size:.7rem;font-weight:800;letter-spacing:.4px;
        box-shadow:0 4px 12px rgba(0,0,0,.35)}
    .dok-caption{
        position:absolute;left:0;right:0;bottom:0;z-index:2;
        padding:34px 16px 14px;
        background:linear-gradient(to top,rgba(2,13,8,.94) 0%,rgba(2,13,8,.72) 62%,transparent 100%);
        color:#fff;text-align:left}
    .dok-caption h6{margin:0 0 2px;color:#ffe08a;font-weight:800;font-size:.96rem;line-height:1.3}
    .dok-caption small{display:block;color:#a7f3d0;font-size:.76rem;font-weight:600;margin-bottom:3px}
    .dok-caption p{margin:0;color:#e5f3eb;font-size:.8rem;line-height:1.45}
    @keyframes dokJalan{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
    @media(max-width:575.98px){.dok-item{width:310px;height:225px}}

    .nominal-btn{border:1.5px solid #d1d5db;background:#fff;font-weight:700;border-radius:20px;padding:8px;cursor:pointer;transition:.2s}
    .nominal-btn:hover,.nominal-btn.active{border-color:var(--hj);background:var(--hj);color:#fff}
    #form-donatur .card{box-shadow:var(--bayang)!important}
    #tentang-kami,#testimoni{background-color:var(--tua)!important}
    .sosmed-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:30px;font-weight:700;font-size:.86rem;color:#fff;transition:.2s}
    .sosmed-btn:hover{transform:translateY(-3px);color:#fff;text-decoration:none}

    /* Animasi Scroll & Koin */
    .muncul{opacity:0;transform:translateY(22px);transition:opacity .6s ease,transform .6s ease}
    .muncul.tampil{opacity:1;transform:none}
    .koin{position:fixed;top:-24px;width:16px;height:16px;border-radius:50%;background:radial-gradient(circle at 35% 35%,#fff3b0,#ffc107 60%,#b87900);box-shadow:0 0 10px rgba(255,193,7,.65);pointer-events:none;z-index:60;animation:jatuh 2.8s linear forwards}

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
    .dalam{position:relative;overflow:hidden;border-radius:187px 187px 25px 25px;background:linear-gradient(165deg,#0a5c36,#032416 55%,#020805);padding:36px 30px 26px;text-align:center;color:#fff}
    .dalam>.pola{position:absolute;inset:0;animation:geser 25s linear infinite}
    .dalam>*:not(.pola){position:relative}
    .dalam .arab{font-size:1.45rem;color:#ffe08a;min-height:92px;display:flex;align-items:center;justify-content:center;text-shadow:0 0 18px rgba(255,193,7,.55)}
    .waktu{height:4px;border-radius:4px;background:rgba(255,255,255,.12);margin:12px 0;overflow:hidden}
    .waktu i{display:block;height:100%;background:linear-gradient(90deg,#12d27a,#ffc107);animation:jalan 7s linear infinite}
    .layanan{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
    .layanan span{border:1px solid rgba(255,193,7,.5);background:rgba(255,255,255,.07);border-radius:30px;padding:6px 14px;font-size:.8rem;font-weight:700}

    /* ===== Latar gradasi hitam hijau ===== */
    .malam,#katalog-donasi,#form-donatur,#pengurus,#berita,#galeri,#media-sosial{
        position:relative;overflow:hidden;border:0!important;
        background:linear-gradient(135deg,#020604,#062a1a,#0a5c36,#041a10,#010302)!important;
        background-size:300% 300%!important;animation:aurora 16s ease infinite}
    #berita,#media-sosial{animation-delay:-8s}
    .malam:before,#katalog-donasi:before,#form-donatur:before,#berita:before{
        content:"";position:absolute;inset:0;pointer-events:none;
        background:radial-gradient(circle at 12% 20%,rgba(18,210,122,.22),transparent 32%),radial-gradient(circle at 88% 75%,rgba(255,193,7,.16),transparent 30%),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.09'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E")}
    .malam:after{content:"";position:absolute;left:0;right:0;top:0;height:140px;background:linear-gradient(#020604,transparent);pointer-events:none}
    .malam>*,#katalog-donasi>.container,#form-donatur>.container,#berita>.wrap{position:relative;z-index:1}
    #berita{scroll-margin-top:90px}
    #berita .judul-lz h2{color:#fff!important}
    #berita .judul-lz p{color:#bcd8ca!important}
    .malam .angka{margin-top:0;padding-top:10px}
    .malam .angka div,.asnaf article{background:rgba(255,255,255,.06)!important;border:1px solid rgba(255,193,7,.25);border-bottom:5px solid #ffc107;color:#e5f3eb;backdrop-filter:blur(6px)}
    .malam .angka b,.asnaf h6{color:#ffc107!important}
    .asnaf p{color:#cfe6da!important}
    .asnaf article:hover{background:linear-gradient(160deg,#0a7a46,#03150d)!important;box-shadow:0 0 30px rgba(255,193,7,.35)}
    .malam .judul-lz h2,#katalog-donasi h2{color:#fff!important}
    .malam .judul-lz p,#katalog-donasi .text-center p{color:#bcd8ca!important}
    .malam .judul-lz .arab{color:#ffe08a;text-shadow:0 0 16px rgba(255,193,7,.5)}
    #katalog-donasi .filter-btn{border-radius:30px;border:1px solid #ffc107!important;color:#ffe08a!important;background:transparent!important}
    #katalog-donasi .filter-btn.active,#katalog-donasi .filter-btn:hover{background:#ffc107!important;color:#0f1713!important}
    #media-sosial h5{color:#ffc107!important}
    .bintang-naik{position:fixed;bottom:-20px;color:#ffc107;pointer-events:none;z-index:50;opacity:0;animation:terbang linear infinite}

    @keyframes aurora{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
    @keyframes putar{to{transform:rotate(360deg)}}
    @keyframes apung{50%{transform:translateY(-12px)}}
    @keyframes jalan{from{width:0}to{width:100%}}
    @keyframes terbang{10%{opacity:.8}90%{opacity:.5}100%{transform:translate(60px,-105vh) rotate(360deg);opacity:0}}

    .kop small{display:block;letter-spacing:7px;color:#d9efe3;font-weight:700}
    .kop strong{display:block;font-size:2.1rem;line-height:1.2;font-weight:800;color:#ffc107;text-shadow:0 3px 0 #6b4c00,0 0 22px rgba(255,193,7,.45)}
    .takaran{display:inline-block;background:linear-gradient(90deg,#ffd54a,#e5a100);color:#0f1713;border-radius:30px;padding:6px 18px;margin-bottom:12px}
    @keyframes angkat{50%{transform:translateY(-7px)}}
    .foto3d{display:block;width:100%;height:300px;object-fit:cover;border-radius:18px;margin:12px 0;box-shadow:0 14px 30px rgba(0,0,0,.5),0 0 0 2px rgba(255,193,7,.6);animation:angkat 5s ease-in-out infinite}

    /* ===== Program Khas & Layanan Jemput Zakat ===== */
    #program-khas{position:relative;overflow:hidden;scroll-margin-top:90px;border:0;
        background:linear-gradient(135deg,#010302,#041a10,#0a5c36,#062a1a,#020604);
        background-size:300% 300%;animation:aurora 16s ease infinite;animation-delay:-4s}
    #program-khas:before{content:"";position:absolute;inset:0;pointer-events:none;
        background:radial-gradient(circle at 86% 18%,rgba(18,210,122,.20),transparent 32%),radial-gradient(circle at 10% 82%,rgba(255,193,7,.14),transparent 30%),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.09'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E")}
    #program-khas>.container{position:relative;z-index:1}
    .khas-judul h2{color:#fff;font-weight:800}
    .khas-judul p{color:#bcd8ca;margin-bottom:0}
    .khas-card{display:flex;flex-direction:column;align-items:center;text-align:center;height:100%;padding:34px 22px 26px;border-radius:90px 90px 18px 18px;background:rgba(255,255,255,.06);border:1px solid rgba(255,193,7,.25);border-bottom:5px solid var(--kn);color:#e5f3eb;backdrop-filter:blur(6px);box-shadow:var(--bayang);transition:.35s}
    .khas-card:hover{transform:translateY(-10px);background:linear-gradient(160deg,#0a7a46,#03150d);box-shadow:0 0 30px rgba(255,193,7,.35)}
    .khas-no{display:inline-flex;width:48px;height:48px;align-items:center;justify-content:center;background:var(--kn);color:var(--ht);font-style:normal;font-weight:800;transform:rotate(45deg);border-radius:10px;margin-bottom:18px;transition:.6s}
    .khas-no span{transform:rotate(-45deg)}
    .khas-card:hover .khas-no{transform:rotate(405deg)}
    .khas-card h5{color:var(--kn);font-weight:800;margin-bottom:2px}
    .khas-sub{display:block;color:#ffe08a;font-weight:700;font-size:.78rem;letter-spacing:.5px;margin-bottom:12px}
    .khas-card p{color:#cfe6da;font-size:.92rem;line-height:1.7;margin-bottom:0}
    .khas-aksi{margin-top:auto;padding-top:20px;display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
    .khas-btn{display:inline-block;padding:10px 22px;border-radius:30px;font-weight:800;font-size:.86rem;background:var(--kn);color:var(--ht);border:2px solid var(--kn);text-decoration:none;transition:.25s}
    .khas-btn:hover{transform:translateY(-3px);color:var(--ht);text-decoration:none;box-shadow:0 10px 22px rgba(255,193,7,.35)}
    .khas-btn.garis{background:transparent;color:#fff}
    .khas-btn.garis:hover{background:var(--kn);color:var(--ht)}
    @media(max-width:575px){.khas-card{border-radius:60px 60px 18px 18px}}

    /* ===== KALKULATOR ZAKAT ===== */
    #kalkulator-zakat{
        position:relative;padding:72px 0 80px!important;border:0!important;overflow:visible;
        background:#f3f6f3!important;animation:none!important;color:#1f2937}
    #kalkulator-zakat:before,#kalkulator-zakat:after{display:none!important}
    #kalkulator-zakat .kz-wrap{max-width:1040px;margin:0 auto;padding:0 18px}
    #kalkulator-zakat .kz-head{max-width:620px;margin:0 0 28px}
    #kalkulator-zakat .kz-title{margin:0 0 8px;color:#0f1713;font-size:2rem;font-weight:800;line-height:1.2}
    #kalkulator-zakat .kz-lead{margin:0;color:#52605a;font-size:1rem;line-height:1.7}
    #kalkulator-zakat .kz-shell{background:#fff;border:1px solid #dde5df;border-radius:12px;overflow:hidden;box-shadow:0 1px 2px rgba(15,23,19,.04),0 12px 32px rgba(15,23,19,.06)}
    #kalkulator-zakat .kz-tabs{display:flex;gap:0;margin:0;padding:0 12px;overflow-x:auto;background:#fafcfb;border-bottom:1px solid #dde5df;scrollbar-width:none;-webkit-overflow-scrolling:touch}
    #kalkulator-zakat .kz-tabs::-webkit-scrollbar{display:none}
    #kalkulator-zakat .kz-tabs .kz-tab{flex:0 0 auto;position:relative;margin:0;padding:16px 16px 14px;border:0;border-bottom:3px solid transparent;border-radius:0;background:transparent;color:#5b6962;font-family:inherit;font-size:.9rem;font-weight:600;line-height:1.2;white-space:nowrap;cursor:pointer;transition:color .15s,border-color .15s}
    #kalkulator-zakat .kz-tabs .kz-tab:hover{color:#00351f;background:transparent}
    #kalkulator-zakat .kz-tabs .kz-tab.active{background:transparent;color:#00351f;font-weight:800;border-bottom-color:#007a3d}
    #kalkulator-zakat .kz-panel{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr)}
    #kalkulator-zakat .kz-panel.d-none{display:none!important}
    #kalkulator-zakat .kz-form{padding:32px 36px 36px}
    #kalkulator-zakat .kz-judul{margin:0 0 6px;color:#0f1713;font-size:1.35rem;font-weight:800;line-height:1.3}
    #kalkulator-zakat .kz-desc{margin:0 0 6px;color:#52605a;font-size:.95rem;line-height:1.7}
    #kalkulator-zakat .kz-info{margin:0 0 26px;color:#007a3d;font-size:.88rem;font-weight:700;line-height:1.6}
    #kalkulator-zakat .kz-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
    #kalkulator-zakat .kz-full{grid-column:1/-1}
    #kalkulator-zakat .kz-field label{display:block;margin:0 0 6px;color:#1f2937;font-size:.9rem;font-weight:700}
    #kalkulator-zakat .kz-box{display:flex;align-items:stretch;border:1px solid #c5d0c9;border-radius:8px;background:#fff;overflow:hidden;transition:border-color .15s,box-shadow .15s}
    #kalkulator-zakat .kz-box:focus-within{border-color:#007a3d;box-shadow:0 0 0 3px rgba(0,122,61,.14)}
    #kalkulator-zakat .kz-aff{display:flex;align-items:center;padding:0 14px;background:#f3f6f3;color:#3f4f47;font-size:.9rem;font-weight:700;white-space:nowrap}
    #kalkulator-zakat .kz-aff.pre{border-right:1px solid #dde5df}
    #kalkulator-zakat .kz-aff.suf{border-left:1px solid #dde5df}
    #kalkulator-zakat .kz-input{flex:1;min-width:0;width:100%;height:48px;margin:0;padding:0 14px;border:0;border-radius:0;outline:0;box-shadow:none;background:#fff;color:#111827;font-family:inherit;font-size:1rem;font-weight:600}
    #kalkulator-zakat .kz-input::placeholder{color:#9aa6a0;font-weight:500}
    #kalkulator-zakat .kz-input[readonly]{background:#f6f8f7;color:#374151}
    #kalkulator-zakat select.kz-input{cursor:pointer}
    #kalkulator-zakat .kz-field small{display:block;margin-top:6px;color:#6b7872;font-size:.8rem;line-height:1.5}
    #kalkulator-zakat .kz-result{display:flex;flex-direction:column;padding:32px 32px 36px;background:#f6f9f7;border-left:1px solid #dde5df}
    #kalkulator-zakat .kz-r-label{display:block;margin:0 0 10px;color:#52605a;font-size:.82rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
    #kalkulator-zakat .kz-amount{display:block;width:100%;height:auto;margin:0;padding:0;border:0;outline:0;box-shadow:none;background:transparent;color:#00351f;font-family:inherit;font-size:2.4rem;font-weight:800;line-height:1.15;word-break:break-word}
    #kalkulator-zakat .kz-result.kz-text .kz-amount{font-size:1.1rem;font-weight:700;line-height:1.65}
    #kalkulator-zakat .kz-status{display:block;margin-top:14px;padding-top:14px;border-top:1px solid #dde5df;color:#52605a;font-size:.9rem;line-height:1.65}
    #kalkulator-zakat .kz-cta{display:block;width:100%;margin:24px 0 0;padding:14px 18px;border:0;border-radius:8px;background:#ffc107;color:#0f1713;font-family:inherit;font-size:.95rem;font-weight:800;text-align:center;cursor:pointer;transition:background .15s}
    #kalkulator-zakat .kz-cta:hover{background:#f0b400}
    #kalkulator-zakat .kz-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px 20px;padding:16px 36px;border-top:1px solid #dde5df;background:#fafcfb;color:#52605a;font-size:.88rem}
    #kalkulator-zakat .kz-foot a{color:#007a3d;font-weight:700;text-decoration:underline;text-underline-offset:3px}
    #kalkulator-zakat .kz-foot a:hover{color:#00351f}
    @media(max-width:991.98px){
        #kalkulator-zakat{padding:56px 0 60px!important}
        #kalkulator-zakat .kz-panel{grid-template-columns:1fr}
        #kalkulator-zakat .kz-result{border-left:0;border-top:1px solid #dde5df;padding:26px 24px 30px}
        #kalkulator-zakat .kz-form{padding:26px 24px 28px}
        #kalkulator-zakat .kz-foot{padding:14px 24px}
    }
    @media(max-width:575.98px){
        #kalkulator-zakat{padding:44px 0 48px!important}
        #kalkulator-zakat .kz-wrap{padding:0 12px}
        #kalkulator-zakat .kz-title{font-size:1.55rem}
        #kalkulator-zakat .kz-tabs{padding:0 4px}
        #kalkulator-zakat .kz-tabs .kz-tab{padding:14px 12px 12px;font-size:.85rem}
        #kalkulator-zakat .kz-form,#kalkulator-zakat .kz-result{padding:22px 16px 26px}
        #kalkulator-zakat .kz-grid{grid-template-columns:1fr;gap:16px}
        #kalkulator-zakat .kz-amount{font-size:2rem}
        #kalkulator-zakat .kz-foot{padding:14px 16px}
    }

    /* ===== Formulir Donasi ===== */
    #form-donatur{padding-top:56px!important;padding-bottom:56px!important}
    #form-donatur .fd-head{max-width:720px;margin:0 auto 30px}
    #form-donatur .fd-head h2{color:#fff;font-weight:800;font-size:1.9rem;margin-bottom:6px}
    #form-donatur .fd-head p{color:#bcd8ca;margin:0}
    #form-donatur .fd-card{background:#fff;color:#1f2937;border-radius:18px;overflow:hidden;border-top:6px solid var(--kn);box-shadow:0 30px 70px rgba(0,0,0,.45),0 0 40px rgba(18,210,122,.18)}
    #form-donatur .fd-top{padding:22px 28px;text-align:center;color:#fff;background:linear-gradient(135deg,#00351f,#007a3d)}
    #form-donatur .fd-top small{display:block;letter-spacing:4px;color:#ffe08a;font-weight:700;font-size:.72rem;margin-bottom:4px}
    #form-donatur .fd-top h3{margin:0;color:var(--kn);font-weight:800;font-size:1.35rem;letter-spacing:.5px}
    #form-donatur .fd-top p{margin:4px 0 0;color:#d9efe3;font-size:.86rem}
    #form-donatur .fd-body{padding:24px 28px 20px}
    #form-donatur .fd-sec{display:flex;align-items:center;gap:10px;margin:0 0 14px;padding-bottom:8px;border-bottom:2px solid #e5efe9;color:#00351f;font-weight:800;font-size:.95rem;letter-spacing:.3px;text-transform:uppercase}
    #form-donatur .fd-sec+.fd-grid,#form-donatur .fd-sec+.fd-tiles{margin-top:0}
    #form-donatur .fd-sec b{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:24px;padding:0 6px;border-radius:6px;background:#00351f;color:var(--kn);font-size:.78rem}
    #form-donatur .fd-blok{margin-bottom:22px}
    #form-donatur .fd-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px 16px}
    #form-donatur .fd-full{grid-column:1/-1}
    #form-donatur .fd-label{display:block;margin:0 0 5px;color:#111827;font-weight:800;font-size:.82rem}
    #form-donatur .fd-label i{color:#dc2626;font-style:normal}
    #form-donatur .fd-input{display:block;width:100%;height:46px;padding:0 14px;border:2px solid #c9d6cf;border-radius:10px;background:#fff;color:#111827;font-size:.95rem;font-weight:600;outline:0;transition:.2s}
    #form-donatur .fd-input::placeholder{color:#9ca3af;font-weight:500}
    #form-donatur .fd-input:focus{border-color:var(--hj);box-shadow:0 0 0 4px rgba(0,122,61,.14)}
    #form-donatur .fd-input[readonly]{background:#f3f4f6;color:#374151}
    #form-donatur .fd-tiles{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
    #form-donatur .fd-tile{position:relative;margin:0;cursor:pointer}
    #form-donatur .fd-tile input{position:absolute;opacity:0;pointer-events:none}
    #form-donatur .fd-tile span{display:flex;align-items:center;gap:8px;min-height:46px;padding:8px 12px;border:2px solid #c9d6cf;border-radius:10px;background:#fff;color:#1f2937;font-weight:800;font-size:.84rem;transition:.2s}
    #form-donatur .fd-tile span:before{content:"";flex-shrink:0;width:18px;height:18px;border:2px solid #9ca3af;border-radius:5px;background:#fff;transition:.2s}
    #form-donatur .fd-tile:hover span{border-color:var(--hj)}
    #form-donatur .fd-tile input:checked+span{border-color:var(--hj);background:#ecfdf5;color:#00351f}
    #form-donatur .fd-tile input:checked+span:before{border-color:var(--hj);background:var(--hj) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 8.5l3 3 6-7' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/12px no-repeat}
    #form-donatur .fd-tile input:focus-visible+span{box-shadow:0 0 0 4px rgba(0,122,61,.2)}
    #form-donatur .fd-tile input[type=radio]+span:before{border-radius:50%}
    #form-donatur .fd-presets{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:10px}
    #form-donatur .fd-presets .nominal-btn{height:44px;padding:0 8px;border:2px solid #c9d6cf;border-radius:10px;background:#fff;color:#1f2937;font-weight:800;font-size:.9rem;cursor:pointer;transition:.2s}
    #form-donatur .fd-presets .nominal-btn:hover,#form-donatur .fd-presets .nominal-btn.active{border-color:var(--hj);background:var(--hj);color:#fff}
    #form-donatur .fd-rp{display:flex;align-items:stretch;border:2px solid #c9d6cf;border-radius:10px;overflow:hidden;background:#fff;transition:.2s}
    #form-donatur .fd-rp:focus-within{border-color:var(--hj);box-shadow:0 0 0 4px rgba(0,122,61,.14)}
    #form-donatur .fd-rp span{display:flex;align-items:center;padding:0 16px;background:#00351f;color:var(--kn);font-weight:800}
    #form-donatur .fd-rp input{flex:1;min-width:0;height:50px;padding:0 14px;border:0;outline:0;background:#fff;color:#111827;font-size:1.25rem;font-weight:800}
    #form-donatur .fd-tanggal{margin:4px 0 14px;text-align:right;color:#6b7280;font-size:.82rem}
    #form-donatur .fd-submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:15px 20px;border:0;border-radius:12px;background:linear-gradient(90deg,#ffd54a,#ffb300);color:var(--ht);font-weight:800;font-size:1rem;cursor:pointer;box-shadow:0 10px 24px rgba(255,179,0,.35);transition:.25s}
    #form-donatur .fd-submit:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(255,179,0,.5)}
    #form-donatur .fd-note{margin:10px 0 0;text-align:center;color:#6b7280;font-size:.76rem}
    #form-donatur .fd-pesan{display:none;margin:12px 0 0;padding:10px 14px;border-radius:10px;font-size:.84rem;font-weight:700;line-height:1.5}
    #form-donatur .fd-pesan.ok{background:#ecfdf5;border:1px solid #86efac;color:#166534}
    #form-donatur .fd-pesan.err{background:#fef2f2;border:1px solid #fca5a5;color:#991b1b}
    #form-donatur .fd-submit:disabled{opacity:.7;cursor:wait;transform:none}
    #form-donatur .fd-mail{padding:12px 20px;text-align:center;background:#00351f;color:#ffe08a;font-weight:700;font-size:.86rem}

    /* Kolom kanan: QRIS, rekening, kontak */
    #form-donatur .fd-pay-top{padding:18px 24px;text-align:center;color:#fff;background:linear-gradient(135deg,#00351f,#007a3d)}
    #form-donatur .fd-pay-top h3{margin:0;color:var(--kn);font-weight:800;font-size:1.15rem;letter-spacing:.5px}
    #form-donatur .fd-pay-top p{margin:3px 0 0;color:#d9efe3;font-size:.82rem}
    #form-donatur .fd-pay-body{padding:20px 24px 22px}
    #form-donatur .fd-pay-label{display:flex;align-items:center;gap:8px;margin:0 0 10px;color:#00351f;font-weight:800;font-size:.82rem;letter-spacing:1px;text-transform:uppercase}
    #form-donatur .fd-pay-label:after{content:"";flex:1;height:2px;background:#e5efe9}
    #form-donatur .fd-qris{display:flex;flex-direction:column;align-items:center;margin-bottom:20px;padding:16px;border:2px solid #dbe7e0;border-radius:14px;background:#f4f9f6}
    #form-donatur .fd-qris-box{display:flex;align-items:center;justify-content:center;width:100%;max-width:300px;border-radius:12px;background:#fff;border:2px dashed #9bc9b0;overflow:hidden;text-align:center;color:#6b7280;font-size:.8rem;font-weight:700;line-height:1.5}
    #form-donatur .fd-qris-box img{display:block;width:100%;height:auto}
    #form-donatur .fd-qris-box.kosong{max-width:230px;aspect-ratio:1/1}
    #form-donatur .fd-qris-box em{font-style:normal;padding:12px}
    #form-donatur .fd-qris-box em b{display:block;margin-bottom:4px;color:#00351f;font-size:1.05rem}
    #form-donatur .fd-qris-cap{margin:10px 0 0;text-align:center;color:#4b5563;font-size:.78rem;line-height:1.5}
    #form-donatur .fd-bank{display:flex;align-items:center;gap:12px;margin-bottom:10px;padding:12px 14px;border:1.5px solid #dbe7e0;border-left:5px solid var(--hj);border-radius:12px;background:#fff}
    #form-donatur .fd-bank-logo{flex-shrink:0;display:flex;align-items:center;justify-content:center;min-width:52px;height:36px;padding:0 8px;border-radius:8px;background:#00351f;color:var(--kn);font-weight:800;font-size:.85rem}
    #form-donatur .fd-bank-info{flex:1;min-width:0}
    #form-donatur .fd-bank-info small{display:block;color:#6b7280;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
    #form-donatur .fd-bank-info strong{display:block;color:#111827;font-size:1.02rem;letter-spacing:.5px;word-break:break-all}
    #form-donatur .fd-bank-info span{display:block;color:#4b5563;font-size:.76rem;line-height:1.35}
    #form-donatur .fd-salin{flex-shrink:0;padding:8px 14px;border:2px solid var(--hj);border-radius:8px;background:#fff;color:var(--hj);font-weight:800;font-size:.8rem;cursor:pointer;transition:.2s}
    #form-donatur .fd-salin:hover{background:var(--hj);color:#fff}
    #form-donatur .fd-kontak{margin-top:20px;padding:20px 24px;border-radius:18px;border-top:6px solid var(--kn);color:#e5f3eb;background:rgba(255,255,255,.07);backdrop-filter:blur(6px);box-shadow:0 20px 50px rgba(0,0,0,.35)}
    #form-donatur .fd-kontak h4{margin:0 0 10px;color:var(--kn);font-weight:800;font-size:1rem;letter-spacing:.5px;text-transform:uppercase}
    #form-donatur .fd-kontak p{margin:0 0 4px;font-size:.88rem}
    #form-donatur .fd-kontak p b{color:#fff}
    #form-donatur .fd-kontak .fd-alamat{margin:12px 0;padding-top:12px;border-top:1px solid rgba(255,193,7,.3);color:#cfe6da}
    #form-donatur .fd-kontak .fd-doa{margin:0;color:#ffe08a;font-style:italic;font-size:.84rem}
    @media(max-width:575px){
        #form-donatur .fd-body,#form-donatur .fd-pay-body{padding:18px 16px}
        #form-donatur .fd-grid{grid-template-columns:1fr}
        #form-donatur .fd-presets{grid-template-columns:repeat(2,1fr)}
        #form-donatur .fd-presets .nominal-btn{font-size:.85rem}
        #form-donatur .fd-bank{flex-wrap:wrap}
        #form-donatur .fd-salin{width:100%}
    }
    @media(min-width:576px){#form-donatur .fd-tiles{grid-template-columns:repeat(4,1fr)}}

    @media(max-width:991px){.hero-grid{grid-template-columns:1fr}.angka,.asnaf{grid-template-columns:repeat(2,1fr)}.kotak{grid-template-columns:1fr}.hero-lz h1{font-size:2rem}.lentera,.bulan{display:none}}
    @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.muncul{opacity:1;transform:none}}

    /* ===== HERO SLIDER ===== */
    .hs-track{display:grid}
    .hs-slide{grid-area:1/1;min-width:0;opacity:0;visibility:hidden;transform:translateY(10px);transition:opacity .6s ease,transform .6s ease,visibility 0s linear .6s}
    .hs-slide.aktif{opacity:1;visibility:visible;transform:none;transition:opacity .6s ease,transform .6s ease,visibility 0s}
    .hs-slide:not(.aktif) *{animation-play-state:paused!important}
    .hs-slide .waktu i{animation:none;width:0}
    .hs-slide.aktif .waktu i{animation:jalan var(--hs-dur,8s) linear 1 forwards}
    .hs-paused .hs-slide.aktif .waktu i{animation-play-state:paused}
    .dalam .hs-ayat{border-top:1px solid rgba(255,193,7,.35);padding-top:8px}
    .dalam .hs-arti{color:#d9efe3;min-height:58px;margin:4px 0 8px;font-size:.88rem;line-height:1.7}
    .dalam .hs-sumber{display:block;color:#ffc107;letter-spacing:.5px}
    .hs-ctrl{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:26px}
    .hs-nav{width:42px;height:42px;padding:0;border-radius:50%;border:2px solid var(--kn);background:rgba(0,0,0,.25);color:var(--kn);font-size:1.5rem;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s}
    .hs-nav:hover{background:var(--kn);color:var(--ht)}
    .hs-dots{display:flex;align-items:center;gap:8px}
    .hs-dot{position:relative;width:10px;height:10px;padding:0;border:0;border-radius:999px;background:rgba(255,255,255,.35);cursor:pointer;transition:width .25s,background .25s}
    .hs-dot:after{content:"";position:absolute;inset:-10px}
    .hs-dot.aktif{width:30px;background:var(--kn)}
    .hs-single .hs-ctrl,.hs-single .waktu{display:none}
    @media(max-width:575px){.hs-ctrl{margin-top:20px;gap:10px}.hs-nav{width:38px;height:38px}}
</style>
@endpush

@section('content')

@php
    // Ambil konten dari controller atau fallback query langsung bila dibuka lewat route lain
    $konten = $konten ?? (
        \Illuminate\Support\Facades\Schema::hasTable('contents')
            ? \App\Models\Content::orderByDesc('id')->get()->groupBy('type')
            : collect()
    );

    // Harga & nishab dari Pengaturan admin (nilai awal dipakai bila belum diisi)
    $pengaturan = $setting ?? null;
    $hargaEmas  = (int) optional($pengaturan)->gold_price        ?: 1300000;
    $hargaPerak = (int) optional($pengaturan)->silver_price      ?: 15000;
    $nisabEmas  = (int) optional($pengaturan)->nisab_gold_gram   ?: 85;
    $nisabPerak = (int) optional($pengaturan)->nisab_silver_gram ?: 595;

    // Rekening, kontak, dan gambar dari Pengaturan admin
    $isi = fn ($nilai, $awal) => filled($nilai) ? $nilai : $awal;
    $briNo     = $isi(optional($pengaturan)->bri_account, '0049-01-016226-53-3');
    $bsiNo     = $isi(optional($pengaturan)->bsi_account, '7776555651');
    $briAn     = $isi(optional($pengaturan)->bri_holder, 'LAZISNU MAGETAN');
    $bsiAn     = $isi(optional($pengaturan)->bsi_holder, 'UPZIS LAZISNU KABUPATEN MAGETAN');
    $cpHanif   = $isi(optional($pengaturan)->cp_hanif, '0813-3369-3523');
    $cpKholis  = $isi(optional($pengaturan)->cp_kholis, '0857-3266-6747');
    $alamatSek = $isi(optional($pengaturan)->secretariat, 'Jl. MT Haryono Permai IX, No. 09 Kab. Magetan, 63311, Jawa Timur');

    // Nomor WhatsApp admin (dari CP Hanif) dalam format internasional
    $digitWa = preg_replace('/\D/', '', $cpHanif);
    $waAdmin = str_starts_with($digitWa, '0') ? '62' . substr($digitWa, 1) : $digitWa;

    $qrUrl = filled(optional($pengaturan)->qr_image)
        ? asset('storage/' . $pengaturan->qr_image)
        : (file_exists(public_path('images/qris.png')) ? asset('images/qris.png') : null);
    $heroUrl = filled(optional($pengaturan)->hero_image)
        ? asset('storage/' . $pengaturan->hero_image)
        : (file_exists(public_path('images/zakat.png')) ? asset('images/zakat.png') : null);

    // Helper pencari foto di public/front/images/ (dan fallback public/images/)
    $cariFotoLokal = function (array $prefixes) {
        $hasil = [];
        $folderList = ['front/images', 'images'];
        foreach ($prefixes as $prefix) {
            foreach ($folderList as $folder) {
                $matches = glob(public_path($folder . '/' . $prefix . '*')) ?: [];
                usort($matches, fn ($a, $b) => strlen($a) <=> strlen($b));
                foreach ($matches as $fullPath) {
                    if (is_file($fullPath)) {
                        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                            $hasil[] = asset($folder . '/' . basename($fullPath));
                            break 2;
                        }
                    }
                }
            }
        }
        return array_values(array_unique($hasil));
    };

    // Pemetaan foto asli untuk masing-masing 5 Pilar Program
    $fotoPilarLokal = [
        'kemanusiaan' => $cariFotoLokal(['IMG_0508', 'IMG_0509', 'IMG_0515', 'IMG_0519']),
        'cerdas'      => $cariFotoLokal(['nu-carecerdas', 'nu-carecerdas2', 'IMG_0547']),
        'sehat'       => $cariFotoLokal(['IMG_0512', 'IMG_0513']),
        'berdaya'     => $cariFotoLokal(['IMG_0520', 'IMG_0514']),
        'hijau'       => $cariFotoLokal(['IMG_0510', 'IMG_0516', 'IMG_0517']),
    ];

    // Gabungkan Galeri dari Super Admin (urutan paling depan + keterangan) & foto dokumentasi lokal
    $daftarGaleri = collect();

    if ($konten->has('galeri')) {
        foreach ($konten['galeri'] as $itemGaleri) {
            $imgGaleri = filled($itemGaleri->image)
                ? asset('storage/' . $itemGaleri->image)
                : asset('images/logo1.png');

            $daftarGaleri->push([
                'img'      => $imgGaleri,
                'title'    => $itemGaleri->title,
                'subtitle' => $itemGaleri->subtitle,
                'body'     => $itemGaleri->body,
                'is_admin' => true,
            ]);
        }
    }

    $sudahAdaFoto = $daftarGaleri->pluck('img')->all();
    foreach (['front/images', 'images'] as $folderDok) {
        $filesDok = glob(public_path($folderDok . '/*')) ?: [];
        natsort($filesDok);
        foreach ($filesDok as $fileDok) {
            if (!is_file($fileDok)) {
                continue;
            }
            $namaFile = basename($fileDok);
            if (!preg_match('/^(img_|nu-care|dok|kegiatan|galeri)/i', $namaFile)) {
                continue;
            }
            $ext = strtolower(pathinfo($fileDok, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }
            $urlDok = asset($folderDok . '/' . $namaFile);
            if (!in_array($urlDok, $sudahAdaFoto, true)) {
                $sudahAdaFoto[] = $urlDok;
                $daftarGaleri->push([
                    'img'      => $urlDok,
                    'title'    => null,
                    'subtitle' => null,
                    'body'     => null,
                    'is_admin' => false,
                ]);
            }
        }
    }
@endphp

@php
    $heroList = collect($heroSlides ?? [])->map(fn ($s) => [
        'theme'  => $s->theme,
        'tag'    => $s->tag,
        'title'  => $s->title,
        'h1'     => $s->headline_1,
        'h2'     => $s->headline_2,
        'desc'   => $s->description,
        'badge'  => $s->badge,
        'arab'   => $s->arabic,
        'arti'   => $s->translation,
        'sumber' => $s->source,
        'img'    => $s->image ? asset('storage/' . $s->image) : null,
        'b1'     => $s->btn1_text,
        'jenis'  => $s->jenis_checkbox,
        'b2'     => $s->btn2_text,
        'l2'     => $s->btn2_link ?: '#kalkulator-zakat',
        'chips'  => $s->chip_list,
    ])->values();

    if ($heroList->isEmpty()) {
        $heroList = collect([[
            'theme'  => 'zakat',
            'tag'    => 'TUNAIKAN',
            'title'  => 'Zakat Fitrah',
            'h1'     => 'Sucikan Harta,',
            'h2'     => 'Kuatkan Umat',
            'desc'   => 'NU CARE - LAZISNU PCNU Kabupaten Magetan. Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama (SK Menteri Agama Nomor 65 Tahun 2005). Amanah, profesional, transparan, dan berdaya guna.',
            'badge'  => 'Beras **2,5 kg** per jiwa',
            'arab'   => 'خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا',
            'arti'   => 'Ambillah zakat dari harta mereka untuk membersihkan dan menyucikan mereka.',
            'sumber' => 'QS. At-Taubah: 103',
            'img'    => $heroUrl,
            'b1'     => 'Tunaikan Zakat',
            'jenis'  => 'cbZakatMal',
            'b2'     => 'Hitung Zakat',
            'l2'     => '#kalkulator-zakat',
            'chips'  => ['Koin NU', 'Jemput ZIS', 'Konsultasi Zakat'],
        ]]);
    }
    $jumlahSlide = $heroList->count();
@endphp

<!-- 1. HERO SECTION -->
<section class="hero-lz {{ $jumlahSlide < 2 ? 'hs-single' : '' }}" aria-roledescription="carousel" aria-label="Banner utama">
    <div class="pola"></div>
    <div class="bulan"></div>
    <div class="lentera" style="left:4%"></div>
    <div class="lentera" style="left:52%;height:45px;animation-delay:-2s"></div>
    <span class="bintang" style="top:12%;left:30%">&#10022;</span>
    <span class="bintang" style="top:22%;right:24%;font-size:22px;animation-delay:-1s">&#10022;</span>
    <span class="bintang" style="bottom:22%;left:46%;animation-delay:-1.6s">&#10022;</span>

    <div class="wrap hs" id="heroSlider" style="--hs-dur:8s">
        <div class="hs-track">
            @foreach($heroList as $i => $s)
            <div class="hs-slide hero-grid {{ $i === 0 ? 'aktif' : '' }}" data-tema="{{ $s['theme'] }}" aria-hidden="{{ $i === 0 ? 'false' : 'true' }}" role="group" aria-label="Slide {{ $i + 1 }} dari {{ $jumlahSlide }}">
                <div>
                    <div class="arab bismillah">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                    <h1>{{ $s['h1'] }}@if($s['h2'])<br><span>{{ $s['h2'] }}</span>@endif</h1>
                    <p>{{ $s['desc'] }}</p>
                    <div class="aksi">
                        <a href="#form-donatur" class="tbl isi js-tombol-utama" data-jenis="{{ $s['jenis'] }}">{{ $s['b1'] }}</a>
                        @if($s['b2'])<a href="{{ $s['l2'] }}" class="tbl">{{ $s['b2'] }}</a>@endif
                    </div>
                </div>
                <div class="mihrab">
                    <div class="cincin"></div>
                    <div class="dalam">
                        <div class="pola"></div>
                        <div class="kop">@if($s['tag'])<small>{{ $s['tag'] }}</small>@endif<strong>{{ $s['title'] }}</strong></div>
                        @if($s['img'])
                            <img class="foto3d" src="{{ $s['img'] }}" alt="{{ $s['title'] }}" @if($i > 0) loading="lazy" @endif>
                        @endif
                        @if($s['badge'])
                            <div class="takaran">{!! preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', e($s['badge'])) !!}</div>
                        @endif
                        @if($s['arab'])
                            <div class="hs-ayat">
                                <div class="arab">{{ $s['arab'] }}</div>
                                @if($s['arti'])<div class="hs-arti">{{ $s['arti'] }}</div>@endif
                                @if($s['sumber'])<strong class="hs-sumber">{{ $s['sumber'] }}</strong>@endif
                            </div>
                        @endif
                        <div class="waktu"><i></i></div>
                        @if(!empty($s['chips']))
                            <div class="layanan">@foreach($s['chips'] as $c)<span>{{ $c }}</span>@endforeach</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="hs-ctrl">
            <button type="button" class="hs-nav" data-arah="-1" aria-label="Slide sebelumnya">&lsaquo;</button>
            <div class="hs-dots">
                @foreach($heroList as $i => $s)
                    <button type="button" class="hs-dot {{ $i === 0 ? 'aktif' : '' }}" data-ke="{{ $i }}" aria-label="Ke slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
            <button type="button" class="hs-nav" data-arah="1" aria-label="Slide berikutnya">&rsaquo;</button>
        </div>
    </div>
    <div class="ombak"></div>
</section>

<div class="malam">
    <div class="wrap angka">
        <div><b data-hitung="5">5</b>Pilar Program</div>
        <div><b data-hitung="8">8</b>Golongan Penerima Zakat</div>
        <div><b>2,5%</b>Kadar Zakat Mal</div>
        <div><b><span data-hitung="{{ $nisabEmas }}">{{ $nisabEmas }}</span> gr</b>Nishab Emas</div>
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
            <article class="muncul"><i><span>2</span></i><h6 class="font-weight-bold">Miskin</h6><p class="text-muted">Punya penghasilan, tetapi belum mencupi kebutuhan.</p></article>
            <article class="muncul"><i><span>3</span></i><h6 class="font-weight-bold">Amil</h6><p class="text-muted">Petugas yang menghimpun dan menyalurkan zakat.</p></article>
            <article class="muncul"><i><span>4</span></i><h6 class="font-weight-bold">Muallaf</h6><p class="text-muted">Orang yang dikuatkan hatinya dalam Islam.</p></article>
            <article class="muncul"><i><span>5</span></i><h6 class="font-weight-bold">Riqab</h6><p class="text-muted">Pembebasan dari perbudakan.</p></article>
            <article class="muncul"><i><span>6</span></i><h6 class="font-weight-bold">Gharimin</h6><p class="text-muted">Orang yang terlilit utang untuk kebutuhan yang dibenarkan.</p></article>
            <article class="muncul"><i><span>7</span></i><h6 class="font-weight-bold">Fisabilillah</h6><p class="text-muted">Pejuang di jalan Allah.</p></article>
            <article class="muncul"><i><span>8</span></i><h6 class="font-weight-bold">Ibnu Sabil</h6><p class="text-muted">Musafir yang kehabisan bekal.</p></article>
        </div>
    </div>
</div>

<!-- 2. KATALOG 5 PILAR PROGRAM KAMI -->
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
            <button type="button" class="btn btn-nu btn-sm m-1 filter-btn active" data-filter="all">Semua Program ({{ ($programs ?? collect())->count() }})</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="kemanusiaan">1. NU Peduli Kemanusiaan</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="cerdas">2. NU Cerdas</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="sehat">3. NU Sehat</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="berdaya">4. NU Berdaya</button>
            <button type="button" class="btn btn-outline-nu btn-sm m-1 filter-btn" data-filter="hijau">5. NU Hijau / Pangan</button>
        </div>

        @php
            $pilar = [
                'kemanusiaan' => ['1. NU PEDULI KEMANUSIAAN', 'badge-danger',  'service-1'],
                'cerdas'      => ['2. NU CERDAS',             'badge-success', 'service-2'],
                'sehat'       => ['3. NU SEHAT',              'badge-info',    'service-3'],
                'berdaya'     => ['4. NU BERDAYA',            'badge-primary', 'service-4'],
                'hijau'       => ['5. NU HIJAU / PANGAN',     'badge-success', 'service-6'],
            ];
            $daftarProgram = $programs ?? collect();
        @endphp
        <div class="campaign-grid" id="campaign-list">
            @forelse($daftarProgram as $p)
                @php
                    $meta = $pilar[$p->pilar_code] ?? [strtoupper($p->pilar_code), 'badge-secondary', 'service-1'];
                    $fotoSlideKartu = [];
                    if (!empty($p->image)) {
                        $fotoSlideKartu[] = asset('storage/' . $p->image);
                    }
                    $fotoLokalPilar = $fotoPilarLokal[$p->pilar_code] ?? ($fotoPilarLokal['kemanusiaan'] ?? []);
                    $fotoSlideKartu = array_values(array_unique(array_merge($fotoSlideKartu, $fotoLokalPilar)));
                    if (empty($fotoSlideKartu)) {
                        $fotoSlideKartu[] = asset('front/images/service/' . $meta[2] . '.jpg');
                    }
                @endphp
                <div class="campaign-item" data-category="{{ $p->pilar_code }}">
                    <div class="card h-100 shadow-sm campaign-card bg-white">
                        <div class="campaign-media" data-autoslide>
                            @foreach($fotoSlideKartu as $idxFoto => $srcFoto)
                                <div class="media-frame {{ $idxFoto === 0 ? 'aktif' : '' }}">
                                    <img src="{{ $srcFoto }}" alt="{{ $p->title }}" loading="lazy">
                                </div>
                            @endforeach
                            @if(count($fotoSlideKartu) > 1)
                                <div class="media-dots">
                                    @foreach($fotoSlideKartu as $idxFoto => $srcFoto)
                                        <button type="button" class="media-dot {{ $idxFoto === 0 ? 'aktif' : '' }}" data-slide-to="{{ $idxFoto }}" aria-label="Foto {{ $idxFoto + 1 }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge {{ $meta[1] }} mb-2" style="width: fit-content;">{{ $meta[0] }}</span>
                            <h5 class="card-title font-weight-bold text-dark">{{ $p->title }}</h5>
                            <p class="card-text text-muted small">{{ $p->description }}</p>
                            <div class="indikator-box mb-3">Indikator Manfaat: {{ $p->indicator }}</div>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Terkumpul: <strong>Rp {{ number_format($p->collected_amount, 0, ',', '.') }}</strong></span>
                                    <span class="font-weight-bold text-nu">{{ $p->progress_percent }}%</span>
                                </div>
                                <div class="progress mb-1" style="height: 8px;">
                                    <div class="progress-bar progress-bar-nu" style="width: {{ $p->progress_percent }}%;"></div>
                                </div>
                                <div class="small text-muted mb-3">Target: Rp {{ number_format($p->target_amount, 0, ',', '.') }}</div>
                                <a href="#form-donatur"
                                   class="btn btn-main-2 btn-block py-2"
                                   data-program-id="{{ $p->id }}"
                                   data-program-title="{{ $p->title }}"
                                   onclick="pilihProgram(this.dataset.programId, this.dataset.programTitle)">Donasi Program Ini</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4" style="grid-column:1/-1;color:#bcd8ca">
                    Program donasi akan segera ditampilkan. Sementara itu Anda tetap dapat berdonasi lewat formulir di bawah.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 2A. DOKUMENTASI KEGIATAN BERJALAN OTOMATIS (TARGET NAVBAR 06. GALERI DOKUMENTASI) -->
<div id="galeri" style="scroll-margin-top:90px"></div>
@if($daftarGaleri->isNotEmpty())
<section id="dokumentasi-kegiatan" aria-label="Dokumentasi Kegiatan LAZISNU Magetan">
    <div class="dok-head">
        <div class="gold-ribbon mb-3">GALERI DOKUMENTASI</div>
        <h2>Jejak Pentasyarufan &amp; Aksi Nyata</h2>
        <p>Dokumentasi penyaluran amanah zakat, infak, dan sedekah kepada masyarakat Kabupaten Magetan.</p>
    </div>

    <div class="dok-marquee">
        <div class="dok-track">
            @foreach($daftarGaleri as $dok)
                <div class="dok-item">
                    @if($dok['is_admin'])
                        <span class="dok-badge">BARU</span>
                    @endif
                    <img src="{{ $dok['img'] }}" alt="{{ $dok['title'] ?? 'Dokumentasi Kegiatan LAZISNU Magetan' }}" loading="lazy">
                    @if($dok['title'] || $dok['subtitle'] || $dok['body'])
                        <div class="dok-caption">
                            @if($dok['title'])<h6>{{ $dok['title'] }}</h6>@endif
                            @if($dok['subtitle'])<small>{{ $dok['subtitle'] }}</small>@endif
                            @if($dok['body'])<p>{{ \Illuminate\Support\Str::limit($dok['body'], 110) }}</p>@endif
                        </div>
                    @endif
                </div>
            @endforeach
            @foreach($daftarGaleri as $dok)
                <div class="dok-item" aria-hidden="true">
                    @if($dok['is_admin'])
                        <span class="dok-badge">BARU</span>
                    @endif
                    <img src="{{ $dok['img'] }}" alt="" loading="lazy">
                    @if($dok['title'] || $dok['subtitle'] || $dok['body'])
                        <div class="dok-caption">
                            @if($dok['title'])<h6>{{ $dok['title'] }}</h6>@endif
                            @if($dok['subtitle'])<small>{{ $dok['subtitle'] }}</small>@endif
                            @if($dok['body'])<p>{{ \Illuminate\Support\Str::limit($dok['body'], 110) }}</p>@endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 2B. PROGRAM KHAS & LAYANAN JEMPUT ZAKAT -->
@php
    $pesanJemput = "Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan. Saya ingin menggunakan layanan Jemput ZIS (zakat, infak, atau sedekah). Mohon informasi jadwal dan prosedurnya. Terima kasih.";
    $pesanKonsultasi = "Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan. Saya ingin berkonsultasi mengenai perhitungan zakat. Mohon bantuannya. Terima kasih.";
@endphp
<section class="section py-5" id="program-khas">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 khas-judul">
            <div class="col-lg-8">
                <div class="gold-ribbon mb-3">PROGRAM KHAS</div>
                <h2>Program Khas &amp; Layanan Jemput Zakat</h2>
                <p>Kemudahan bagi muzaki dan donatur untuk menunaikan zakat, infak, dan sedekah bersama NU CARE - LAZISNU PCNU Magetan.</p>
            </div>
        </div>

        <div class="row">
            <!-- 1. Koin NU -->
            <div class="col-lg-4 col-md-6 mb-4">
                <article class="khas-card muncul">
                    <i class="khas-no"><span>1</span></i>
                    <h5>Koin NU</h5>
                    <span class="khas-sub">Kotak Infak Nahdlatul Ulama</span>
                    <p>Gerakan sedekah harian berbasis ranting/desa untuk kemandirian umat di tingkat lokal.</p>
                    <div class="khas-aksi">
                        <a href="#form-donatur" class="khas-btn" onclick="pilihJenisDonasi('cbKoinNU')">Donasi Koin NU</a>
                    </div>
                </article>
            </div>

            <!-- 2. Layanan Jemput ZIS -->
            <div class="col-lg-4 col-md-6 mb-4">
                <article class="khas-card muncul">
                    <i class="khas-no"><span>2</span></i>
                    <h5>Layanan Jemput ZIS</h5>
                    <span class="khas-sub">Zakat, Infak, dan Sedekah</span>
                    <p>Tim amil siap menjemput zakat, infak, atau sedekah langsung ke rumah maupun kantor Anda.</p>
                    <div class="khas-aksi">
                        <a href="https://wa.me/{{ $waAdmin }}?text={{ rawurlencode($pesanJemput) }}" target="_blank" rel="noopener noreferrer" class="khas-btn">
                            <i class="icofont-whatsapp mr-1"></i> Minta Dijemput
                        </a>
                    </div>
                </article>
            </div>

            <!-- 3. Kalkulator & Konsultasi Zakat -->
            <div class="col-lg-4 col-md-12 mb-4">
                <article class="khas-card muncul">
                    <i class="khas-no"><span>3</span></i>
                    <h5>Kalkulator &amp; Konsultasi Zakat</h5>
                    <span class="khas-sub">Hitung dan Tanyakan</span>
                    <p>Layanan konsultasi perhitungan zakat maal, zakat profesi, maupun zakat pertanian.</p>
                    <div class="khas-aksi">
                        <a href="#kalkulator-zakat" class="khas-btn">Hitung Zakat</a>
                        <a href="https://wa.me/{{ $waAdmin }}?text={{ rawurlencode($pesanKonsultasi) }}" target="_blank" rel="noopener noreferrer" class="khas-btn garis">
                            <i class="icofont-whatsapp mr-1"></i> Konsultasi
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- 3. KALKULATOR ZAKAT MULTI-JENIS -->
@php
    $pesanKonsultasiKz = "Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan. Saya ingin berkonsultasi mengenai perhitungan zakat. Mohon bantuannya. Terima kasih.";
@endphp
<section id="kalkulator-zakat">
    <div class="kz-wrap">
        <div class="kz-head">
            <h2 class="kz-title">Hitung Kewajiban Zakat Anda</h2>
            <p class="kz-lead">Pilih jenis zakat, isi data harta, lalu lihat estimasinya. Perhitungan mengikuti ketentuan nisab, haul, dan tarif yang berlaku.</p>
        </div>

        <div class="kz-shell">
            <div class="kz-tabs" id="zakat-menu">
                <button type="button" class="kz-tab list-group-item active" data-calc="emas">Emas &amp; Perak</button>
                <button type="button" class="kz-tab list-group-item" data-calc="uang">Uang &amp; Surat Berharga</button>
                <button type="button" class="kz-tab list-group-item" data-calc="penghasilan">Penghasilan / Profesi</button>
                <button type="button" class="kz-tab list-group-item" data-calc="perniagaan">Perniagaan</button>
                <button type="button" class="kz-tab list-group-item" data-calc="pertanian">Hasil Pertanian</button>
                <button type="button" class="kz-tab list-group-item" data-calc="ternak">Hewan Ternak</button>
                <button type="button" class="kz-tab list-group-item" data-calc="temuan">Harta Temuan</button>
            </div>

            <!-- A. Emas & Perak -->
            <div class="calc-panel kz-panel" id="calc-emas">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Emas dan Perak</h3>
                    <p class="kz-desc">Untuk emas dan perak yang sudah tersimpan selama 1 tahun hijriyah.</p>
                    <p class="kz-info">Nisab emas {{ $nisabEmas }} gram &middot; nisab perak {{ $nisabPerak }} gram &middot; tarif 2,5%</p>
                    <div class="kz-grid">
                        <div class="kz-field">
                            <label for="emas_gram">Emas yang dimiliki</label>
                            <div class="kz-box"><input type="number" step="0.1" id="emas_gram" class="kz-input" placeholder="0" oninput="hitungEmas()"><span class="kz-aff suf">gram</span></div>
                            <small>Isi 0 jika tidak punya emas.</small>
                        </div>
                        <div class="kz-field">
                            <label for="perak_gram">Perak yang dimiliki</label>
                            <div class="kz-box"><input type="number" step="0.1" id="perak_gram" class="kz-input" placeholder="0" oninput="hitungEmas()"><span class="kz-aff suf">gram</span></div>
                            <small>Isi 0 jika tidak punya perak.</small>
                        </div>
                        <div class="kz-field">
                            <label for="harga_emas">Harga 1 gram emas</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="harga_emas" class="kz-input" value="{{ $hargaEmas }}" oninput="hitungEmas()"></div>
                            <small>Sesuaikan dengan harga emas hari ini.</small>
                        </div>
                        <div class="kz-field">
                            <label for="harga_perak">Harga 1 gram perak</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="harga_perak" class="kz-input" value="{{ $hargaPerak }}" oninput="hitungEmas()"></div>
                            <small>Sesuaikan dengan harga perak hari ini.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Total zakat emas &amp; perak</span>
                    <input type="text" id="hasil_emas_rp" class="kz-amount" value="Rp 0" readonly>
                    <small id="status_emas" class="kz-status">Isi berat emas atau perak untuk melihat hasil.</small>
                    <button type="button" class="kz-cta" onclick="pakaiKeDonasi('Zakat Mal (Emas & Perak)', rawEmasNominal)">Salin hasil ke form donasi</button>
                </aside>
            </div>

            <!-- B. Uang & Surat Berharga -->
            <div class="calc-panel kz-panel d-none" id="calc-uang">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Uang dan Surat Berharga</h3>
                    <p class="kz-desc">Untuk uang tunai, tabungan, deposito, saham, dan piutang yang sudah tersimpan 1 tahun hijriyah.</p>
                    <p class="kz-info">Nisab setara {{ $nisabEmas }} gram emas &middot; haul 1 tahun &middot; tarif 2,5%</p>
                    <div class="kz-grid">
                        <div class="kz-field">
                            <label for="uang_harga_emas">Harga 1 gram emas</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="uang_harga_emas" class="kz-input" value="{{ $hargaEmas }}" oninput="hitungUang()"></div>
                            <small>Dipakai untuk menentukan batas nisab.</small>
                        </div>
                        <div class="kz-field">
                            <label for="uang_nishab_info">Nisab ({{ $nisabEmas }} gram emas)</label>
                            <div class="kz-box"><input type="text" id="uang_nishab_info" class="kz-input" value="Rp {{ number_format($nisabEmas * $hargaEmas, 0, ',', '.') }}" readonly></div>
                            <small>Terisi otomatis.</small>
                        </div>
                        <div class="kz-field">
                            <label for="uang_tunai">Uang tunai &amp; tabungan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="uang_tunai" class="kz-input" placeholder="0" oninput="hitungUang()"></div>
                            <small>Total uang tunai, tabungan, dan deposito.</small>
                        </div>
                        <div class="kz-field">
                            <label for="uang_lain">Saham / surat berharga / piutang</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="uang_lain" class="kz-input" placeholder="0" oninput="hitungUang()"></div>
                            <small>Isi 0 jika tidak ada.</small>
                        </div>
                        <div class="kz-field kz-full">
                            <label for="uang_hutang">Hutang jatuh tempo</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="uang_hutang" class="kz-input" placeholder="0" oninput="hitungUang()"></div>
                            <small>Hutang yang harus dibayar dalam waktu dekat akan mengurangi harta yang dizakati.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Estimasi zakat uang (2,5%)</span>
                    <strong id="hasil_uang_rp" class="kz-amount">Rp 0</strong>
                    <small id="status_uang" class="kz-status">Masukkan harta bersih untuk mengecek nisab.</small>
                    <button type="button" class="kz-cta" onclick="pakaiKeDonasi('Zakat Mal (Uang)', rawUangNominal)">Salin hasil ke form donasi</button>
                </aside>
            </div>

            <!-- C. Penghasilan / Profesi -->
            <div class="calc-panel kz-panel d-none" id="calc-penghasilan">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Penghasilan / Profesi</h3>
                    <p class="kz-desc">Untuk gaji, honor, atau penghasilan profesi lainnya, dihitung per bulan.</p>
                    <p class="kz-info">Nisab {{ $nisabEmas }} gram emas per tahun (seperduabelasnya per bulan) &middot; tarif 2,5%</p>
                    <div class="kz-grid">
                        <div class="kz-field">
                            <label for="peng_harga_emas">Harga 1 gram emas</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="peng_harga_emas" class="kz-input" value="{{ $hargaEmas }}" oninput="hitungPenghasilan()"></div>
                            <small>Dipakai untuk menentukan batas nisab.</small>
                        </div>
                        <div class="kz-field">
                            <label for="peng_nishab_info">Nisab per bulan</label>
                            <div class="kz-box"><input type="text" id="peng_nishab_info" class="kz-input" value="" readonly></div>
                            <small>Terisi otomatis (nisab setahun dibagi 12).</small>
                        </div>
                        <div class="kz-field">
                            <label for="peng_gaji">Gaji / penghasilan per bulan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="peng_gaji" class="kz-input" placeholder="0" oninput="hitungPenghasilan()"></div>
                            <small>Gaji pokok, tunjangan, dan honor tetap.</small>
                        </div>
                        <div class="kz-field">
                            <label for="peng_lain">Penghasilan lain per bulan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="peng_lain" class="kz-input" placeholder="0" oninput="hitungPenghasilan()"></div>
                            <small>Bonus, usaha sampingan, dan lainnya. Isi 0 jika tidak ada.</small>
                        </div>
                        <div class="kz-field kz-full">
                            <label for="peng_kebutuhan">Kebutuhan pokok &amp; cicilan utang per bulan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="peng_kebutuhan" class="kz-input" placeholder="0" oninput="hitungPenghasilan()"></div>
                            <small>Opsional. Isi 0 jika zakat dihitung dari penghasilan kotor.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Zakat penghasilan per bulan (2,5%)</span>
                    <strong id="hasil_peng_rp" class="kz-amount">Rp 0</strong>
                    <small id="status_peng" class="kz-status">Masukkan penghasilan untuk mengecek nisab.</small>
                    <button type="button" class="kz-cta" onclick="pakaiKeDonasi('Zakat Penghasilan', rawPengNominal)">Salin hasil ke form donasi</button>
                </aside>
            </div>

            <!-- D. Perniagaan -->
            <div class="calc-panel kz-panel d-none" id="calc-perniagaan">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Perniagaan</h3>
                    <p class="kz-desc">Untuk usaha dagang yang sudah berjalan 1 tahun hijriyah, dihitung dari harta usaha bersih.</p>
                    <p class="kz-info">Nisab setara {{ $nisabEmas }} gram emas &middot; haul 1 tahun &middot; tarif 2,5%</p>
                    <div class="kz-grid">
                        <div class="kz-field">
                            <label for="niaga_harga_emas">Harga 1 gram emas</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="niaga_harga_emas" class="kz-input" value="{{ $hargaEmas }}" oninput="hitungPerniagaan()"></div>
                            <small>Dipakai untuk menentukan batas nisab.</small>
                        </div>
                        <div class="kz-field">
                            <label for="niaga_nishab_info">Nisab ({{ $nisabEmas }} gram emas)</label>
                            <div class="kz-box"><input type="text" id="niaga_nishab_info" class="kz-input" value="" readonly></div>
                            <small>Terisi otomatis.</small>
                        </div>
                        <div class="kz-field">
                            <label for="niaga_modal">Modal yang diputar</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="niaga_modal" class="kz-input" placeholder="0" oninput="hitungPerniagaan()"></div>
                            <small>Kas usaha dan nilai barang dagangan.</small>
                        </div>
                        <div class="kz-field">
                            <label for="niaga_untung">Keuntungan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="niaga_untung" class="kz-input" placeholder="0" oninput="hitungPerniagaan()"></div>
                            <small>Keuntungan yang belum dibagikan atau dipakai.</small>
                        </div>
                        <div class="kz-field">
                            <label for="niaga_piutang">Piutang lancar</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="niaga_piutang" class="kz-input" placeholder="0" oninput="hitungPerniagaan()"></div>
                            <small>Piutang yang diperkirakan dapat ditagih.</small>
                        </div>
                        <div class="kz-field">
                            <label for="niaga_hutang">Hutang jatuh tempo</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="niaga_hutang" class="kz-input" placeholder="0" oninput="hitungPerniagaan()"></div>
                            <small>Hutang usaha yang harus dibayar dalam waktu dekat.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Estimasi zakat perniagaan (2,5%)</span>
                    <strong id="hasil_niaga_rp" class="kz-amount">Rp 0</strong>
                    <small id="status_niaga" class="kz-status">Masukkan data usaha untuk mengecek nisab.</small>
                    <button type="button" class="kz-cta" onclick="pakaiKeDonasi('Zakat Perniagaan', rawNiagaNominal)">Salin hasil ke form donasi</button>
                </aside>
            </div>

            <!-- E. Pertanian -->
            <div class="calc-panel kz-panel d-none" id="calc-pertanian">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Hasil Pertanian dan Buah-buahan</h3>
                    <p class="kz-desc">Dikeluarkan saat panen. Tarifnya 10% jika diairi air hujan atau sungai, dan 5% jika pengairan memakai biaya.</p>
                    <p class="kz-info">Nisab 750 kg &middot; tarif 10% (tanpa biaya) atau 5% (dengan biaya)</p>
                    <div class="kz-grid">
                        <div class="kz-field">
                            <label for="tani_kg">Hasil panen</label>
                            <div class="kz-box"><input type="number" id="tani_kg" class="kz-input" placeholder="0" oninput="hitungPertanian()"><span class="kz-aff suf">kg</span></div>
                            <small>Total hasil panen biji-bijian atau buah-buahan.</small>
                        </div>
                        <div class="kz-field">
                            <label for="tani_irigasi">Jenis pengairan</label>
                            <div class="kz-box">
                                <select id="tani_irigasi" class="kz-input" onchange="hitungPertanian()">
                                    <option value="0.10">Tanpa biaya (10%)</option>
                                    <option value="0.05">Dengan biaya (5%)</option>
                                </select>
                            </div>
                            <small>Pilih sesuai cara sawah atau kebun diairi.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Estimasi zakat hasil panen</span>
                    <strong id="hasil_tani_kg" class="kz-amount">0 kg</strong>
                    <small id="status_tani" class="kz-status">Nisab minimal 750 kg.</small>
                </aside>
            </div>

            <!-- F. Ternak -->
            <div class="calc-panel kz-panel d-none" id="calc-ternak">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Hewan Ternak</h3>
                    <p class="kz-desc">Perhitungan untuk kambing / domba yang sudah mencapai haul 1 tahun hijriyah.</p>
                    <p class="kz-info">Nisab 40 ekor &middot; 40 sampai 120 ekor = 1 ekor kambing</p>
                    <div class="kz-grid">
                        <div class="kz-field kz-full">
                            <label for="ternak_ekor">Jumlah kambing / domba</label>
                            <div class="kz-box"><input type="number" id="ternak_ekor" class="kz-input" placeholder="0" oninput="hitungTernak()"><span class="kz-aff suf">ekor</span></div>
                            <small>Hitung seluruh kambing atau domba yang Anda miliki.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result kz-text">
                    <span class="kz-r-label">Kewajiban zakat ternak</span>
                    <strong id="hasil_ternak_info" class="kz-amount">Masukkan jumlah hewan ternak untuk melihat kewajiban zakat.</strong>
                </aside>
            </div>

            <!-- G. Harta temuan -->
            <div class="calc-panel kz-panel d-none" id="calc-temuan">
                <div class="kz-form">
                    <h3 class="kz-judul">Zakat Harta Karun (Temuan)</h3>
                    <p class="kz-desc">Dibayarkan langsung tanpa syarat nisab dan haul.</p>
                    <p class="kz-info">Tarif 20% (1/5)</p>
                    <div class="kz-grid">
                        <div class="kz-field kz-full">
                            <label for="temuan_nilai">Nilai harta temuan</label>
                            <div class="kz-box"><span class="kz-aff pre">Rp</span><input type="number" id="temuan_nilai" class="kz-input" placeholder="0" oninput="hitungTemuan()"></div>
                            <small>Perkiraan nilai harta temuan dalam rupiah.</small>
                        </div>
                    </div>
                </div>
                <aside class="kz-result">
                    <span class="kz-r-label">Zakat temuan (20%)</span>
                    <strong id="hasil_temuan_rp" class="kz-amount">Rp 0</strong>
                    <button type="button" class="kz-cta" onclick="pakaiKeDonasi('Zakat Harta Temuan', rawTemuanNominal)">Salin hasil ke form donasi</button>
                </aside>
            </div>

            <div class="kz-foot">
                <span>Hasil di atas berupa estimasi. Masih bingung cara mengisi?</span>
                <a href="https://wa.me/{{ $waAdmin }}?text={{ rawurlencode($pesanKonsultasiKz) }}" target="_blank" rel="noopener noreferrer">
                    <i class="icofont-whatsapp"></i> Tanya tim amil via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. TENTANG KAMI, VISI & MISI -->
@php
    $profilData = $konten->get('profil', collect());
    $cariProfil = fn ($awalan) => $profilData->first(fn ($c) => \Illuminate\Support\Str::startsWith(\Illuminate\Support\Str::lower(trim($c->title)), $awalan));

    $visiData = $cariProfil('visi');
    $misiData = $cariProfil('misi');

    $visiTeks = filled(optional($visiData)->body)
        ? trim($visiData->body)
        : 'Menjadi pengelola ZIS dan dana sosial keagamaan yang amanah, professional, transparan, dan berdaya guna untuk kemaslahatan serta kemandirian umat di Kabupaten Magetan.';

    $misiBawaan = [
        'Memperkuat tata kelola kelembagaan dan kepatuhan terhadap ketentuan lembaga induk.',
        'Mengembangkan edukasi dan penghimpunan ZIS melalui jaringan NU dan masyarakat.',
        'Memberikan layanan muzaki dan donatur yang mudah, ramah, dan terpercaya.',
        'Menyalurkan dana secara tepat sasaran sesuai ketentuan Syariah dan peruntukan.',
        'Mengembangkan program Pendidikan, kesehatan, kemanusiaan, dan pemberdayaan ekonomi.',
        'Membangun kemitraan dengan BAZNAS, pemerintah, lembaga sosial, dan masyarakat.',
    ];
    $misiList = filled(optional($misiData)->body)
        ? collect(preg_split('/\r\n|\r|\n/', $misiData->body))
            ->map(fn ($baris) => trim(preg_replace('/^\s*(?:[-•*]|\d+[.)])\s*/u', '', $baris)))
            ->filter()
            ->values()
            ->all()
        : $misiBawaan;
@endphp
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
                <div class="gold-ribbon mb-3">VISI &amp; MISI</div>
                <div class="p-3 rounded mb-3" style="background: rgba(255,255,255,0.08); border-left: 4px solid #FBBF24;">
                    <h6 class="text-warning font-weight-bold mb-1">VISI</h6>
                    <p class="small mb-0 text-white" style="white-space: pre-line;">&ldquo;{{ $visiTeks }}&rdquo;</p>
                </div>
                <h6 class="text-warning font-weight-bold mb-2">MISI</h6>
                <ul class="list-unstyled small text-white" style="line-height: 1.8; opacity: 0.92;">
                    @foreach($misiList as $misi)
                        <li><i class="icofont-check-circled text-warning mr-1"></i> {{ $misi }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 4B. STRUKTUR ORGANISASI & PENGURUS -->
@includeFirst(['front.partials.struktur-organisasi', 'admin.partials.struktur-organisasi'])

<!-- 5. FORMULIR CALON DONATUR & REKENING RESMI -->
<section class="section py-5" id="form-donatur">
    <div class="container">
        <div class="fd-head text-center">
            <div class="gold-ribbon mb-3">FORMULIR DONASI</div>
            <h2>Bergabung Menjadi Donatur</h2>
            <p>Lengkapi formulir berikut, lalu salurkan donasi Anda melalui rekening atau QRIS resmi NU CARE - LAZISNU PCNU Magetan.</p>
        </div>

        <div class="row">
            <!-- Form Calon Donatur -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="fd-card">
                    <div class="fd-top">
                        <small>NU CARE - LAZISNU</small>
                        <h3>FORMULIR CALON DONATUR</h3>
                        <p>Bergabung menjadi donatur LAZISNU PCNU Magetan</p>
                    </div>

                    <form id="donasiForm" class="fd-body">
                        <!-- 01 Data donatur -->
                        <div class="fd-blok">
                            <div class="fd-sec"><b>01</b> Data Donatur</div>
                            <div class="fd-grid">
                                <div class="fd-full">
                                    <label class="fd-label" for="donor_name">Nama <i>*</i></label>
                                    <input type="text" id="donor_name" class="fd-input" placeholder="Nama lengkap atau Hamba Allah" required>
                                </div>
                                <div class="fd-full">
                                    <label class="fd-label" for="donor_address">Alamat</label>
                                    <input type="text" id="donor_address" class="fd-input" placeholder="Alamat / Kecamatan di Magetan">
                                </div>
                                <div class="fd-full">
                                    <label class="fd-label" for="donor_wa">No WhatsApp <i>*</i></label>
                                    <input type="tel" id="donor_wa" class="fd-input" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>
                        </div>

                        <!-- 02 Jenis donasi (hanya boleh memilih satu) -->
                        <div class="fd-blok">
                            <div class="fd-sec"><b>02</b> Jenis Donasi</div>
                            <div class="fd-tiles">
                                <label class="fd-tile"><input type="radio" name="jenis_donasi" class="jenis-cb" id="cbZakatMal" value="[Zakat Mal]"><span>Zakat Mal</span></label>
                                <label class="fd-tile"><input type="radio" name="jenis_donasi" class="jenis-cb" id="cbInfak" value="[Infak]"><span>Infak</span></label>
                                <label class="fd-tile"><input type="radio" name="jenis_donasi" class="jenis-cb" id="cbSedekah" value="[Sedekah]"><span>Sedekah</span></label>
                                <label class="fd-tile"><input type="radio" name="jenis_donasi" class="jenis-cb" id="cbKoinNU" value="[Koin NU]"><span>Koin NU</span></label>
                            </div>
                        </div>

                        <!-- 03 Program & nominal -->
                        <div class="fd-blok">
                            <div class="fd-sec"><b>03</b> Program &amp; Nominal Donasi</div>
                            <div class="fd-grid">
                                <div class="fd-full">
                                    <label class="fd-label" for="selected_program">Program</label>
                                    <input type="text" id="selected_program" class="fd-input" value="Program Umum LAZISNU Magetan" readonly>
                                    <input type="hidden" id="program_id" value="">
                                </div>
                                <div class="fd-full">
                                    <label class="fd-label" for="donor_amount">Nominal Donasi <i>*</i></label>
                                    <div class="fd-presets">
                                        <button type="button" class="nominal-btn" data-amount="50000">Rp 50.000</button>
                                        <button type="button" class="nominal-btn active" data-amount="100000">Rp 100.000</button>
                                        <button type="button" class="nominal-btn" data-amount="250000">Rp 250.000</button>
                                        <button type="button" class="nominal-btn" id="nominal-lain" data-amount="">Lainnya</button>
                                    </div>
                                    <div class="fd-rp">
                                        <span>Rp</span>
                                        <input type="number" id="donor_amount" value="100000" min="1000" placeholder="Ketik nominal lain" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="fd-tanggal">Magetan, <span id="tanggal-isi">{{ date('d-m-Y') }}</span></div>

                        <button type="submit" class="fd-submit">
                            <i class="icofont-whatsapp"></i> Konfirmasi Donasi ke WhatsApp Admin
                        </button>
                        <p class="fd-note">Data Anda hanya dapat dilihat oleh admin LAZISNU PCNU Magetan.</p>
                        <p id="fd-pesan" class="fd-pesan" role="status"></p>
                    </form>

                    <div class="fd-mail">&#9993; nucare.lazisnumagetan@gmail.com</div>
                </div>
            </div>

            <!-- Rekening Resmi, QRIS & Contact Person -->
            <div class="col-lg-5">
                <div class="fd-card">
                    <div class="fd-pay-top">
                        <h3>SALURKAN DONASI MELALUI</h3>
                        <p>Rekening &amp; QRIS NU CARE - LAZISNU PCNU Magetan</p>
                    </div>
                    <div class="fd-pay-body">
                        <div class="fd-pay-label">QRIS</div>
                        <div class="fd-qris">
                            <div class="fd-qris-box {{ $qrUrl ? '' : 'kosong' }}">
                                @if($qrUrl)
                                    <img src="{{ $qrUrl }}" alt="QRIS NU CARE - LAZISNU PCNU Magetan">
                                @else
                                    <em><b>QRIS</b>Belum tersedia.<br>Silakan transfer lewat rekening di bawah.</em>
                                @endif
                            </div>
                            <p class="fd-qris-cap">Scan dengan e-wallet atau mobile banking apa pun yang mendukung QRIS.</p>
                        </div>

                        <div class="fd-pay-label">Transfer Bank</div>
                        <div class="fd-bank">
                            <div class="fd-bank-logo">BRI</div>
                            <div class="fd-bank-info">
                                <small>Untuk: Infak &amp; Sedekah</small>
                                <strong>{{ $briNo }}</strong>
                                <span>A.N: <b>{{ $briAn }}</b></span>
                            </div>
                            <button type="button" class="fd-salin" onclick="copyRek('{{ preg_replace('/\D/', '', $briNo) }}', this)">Salin</button>
                        </div>

                        <div class="fd-bank mb-0">
                            <div class="fd-bank-logo">BSI</div>
                            <div class="fd-bank-info">
                                <small>Untuk: Zakat</small>
                                <strong>{{ $bsiNo }}</strong>
                                <span>A.N: <b>{{ $bsiAn }}</b></span>
                            </div>
                            <button type="button" class="fd-salin" onclick="copyRek('{{ preg_replace('/\D/', '', $bsiNo) }}', this)">Salin</button>
                        </div>
                    </div>
                </div>

                <div class="fd-kontak">
                    <h4>Contact Person</h4>
                    <p><b>Hanif:</b> {{ $cpHanif }}</p>
                    <p><b>Nur Kholis:</b> {{ $cpKholis }}</p>
                    <p class="fd-alamat"><b>Sekretariat:</b> {{ $alamatSek }}</p>
                    <p class="fd-doa">Terimakasih atas kepedulian dan kepercayaan anda. Setiap donasi anda membawa manfaat bagi umat.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BERITA & KEGIATAN DARI SUPER ADMIN (TARGET NAVBAR 05. BERITA & KEGIATAN) -->
<section class="py-5" id="berita">
    <div class="wrap">
        <div class="judul-lz text-center mb-4">
            <div class="gold-ribbon mb-2">BERITA &amp; KEGIATAN</div>
            <h2 class="font-weight-bold">Kabar Terbaru LAZISNU Magetan</h2>
            <p>Informasi kegiatan, liputan lapangan, dan laporan penyaluran program.</p>
        </div>

        @if($konten->has('berita') && $konten['berita']->isNotEmpty())
            <div class="kotak">
                @foreach($konten['berita'] as $c)
                    <article class="muncul">
                        @if($c->image)
                            <img src="{{ asset('storage/' . $c->image) }}" alt="{{ $c->title }}" loading="lazy">
                        @endif
                        <div class="badan">
                            <h6 class="font-weight-bold">{{ $c->title }}</h6>
                            @if($c->subtitle)<small class="text-muted d-block">{{ $c->subtitle }}</small>@endif
                            <p class="small mb-0 mt-2">{{ $c->body }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-center mb-0" style="color:#bcd8ca">Belum ada berita kegiatan yang dipublikasikan.</p>
        @endif
    </div>
</section>

<!-- 6. TANYA JAWAB PILIHAN -->
@php $tanyaJawab = $konten->get('faq', collect())->take(6); @endphp
<section class="section py-5 bg-nu-dark text-white" id="testimoni">
    <style>
        #testimoni .tj-card{height:100%;display:flex;flex-direction:column;padding:20px;border-radius:16px;text-align:left;background:rgba(255,255,255,.06);border:1px solid rgba(255,193,7,.25);border-left:5px solid #ffc107;box-shadow:0 8px 20px rgba(0,0,0,.25);transition:.25s}
        #testimoni .tj-card:hover{transform:translateY(-6px);background:rgba(255,255,255,.1)}
        #testimoni .tj-tag{align-self:flex-start;margin-bottom:8px;padding:2px 10px;border-radius:999px;background:#ffc107;color:#0f1713;font-size:.72rem;font-weight:800}
        #testimoni .tj-q{color:#ffc107;font-weight:800;line-height:1.4}
        #testimoni .tj-a{flex:1;color:#e5f3eb;font-size:.9rem;line-height:1.7;margin-bottom:10px}
        #testimoni .tj-more{color:#ffe08a;font-weight:700;font-size:.84rem}
        #testimoni .tj-more:hover{color:#fff;text-decoration:none}
    </style>
    <div class="container">
        <div class="text-center mb-4">
            <div class="gold-ribbon mb-3">TANYA JAWAB</div>
            <h3 class="text-white font-weight-bold mb-2">Pertanyaan dari Muzaki &amp; Donatur</h3>
            <p class="mb-0" style="color:#bcd8ca">Pertanyaan yang pernah diajukan pengunjung dan sudah dijawab oleh admin LAZISNU.</p>
        </div>

        @if($tanyaJawab->isNotEmpty())
            <div class="row">
                @foreach($tanyaJawab as $t)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="tj-card muncul">
                            @if($t->subtitle)<span class="tj-tag">{{ $t->subtitle }}</span>@endif
                            <h6 class="tj-q">{{ $t->title }}</h6>
                            <p class="tj-a">{{ \Illuminate\Support\Str::limit($t->body, 180) }}</p>
                            <a href="#faq-section" class="tj-more">Baca selengkapnya &rarr;</a>
                        </article>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center mb-0" style="color:#bcd8ca">Belum ada tanya jawab. Punya pertanyaan? Tulis lewat form di bagian FAQ di bawah.</p>
        @endif
    </div>
</section>

<!-- 7. FAQ PUBLIK -->
@include('front.faq-public')

<!-- 8. MEDIA SOSIAL -->
<section class="py-4 bg-white border-bottom" id="media-sosial">
    <div class="container text-center">
        <h5 class="font-weight-bold text-nu mb-3">Media Sosial &amp; Kanal Resmi NU CARE - LAZISNU Magetan</h5>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
            <a href="https://wa.me/{{ $waAdmin }}" target="_blank" rel="noopener noreferrer" class="sosmed-btn" style="background: #25D366;">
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

{{-- Bilah melayang "Kembali ke Halaman Super Admin" + Logout --}}
@includeIf('admin.partials.admin-return')

@endsection

@push('scripts')
<script>
    // Pergantian foto otomatis + klik titik indikator di dalam masing-masing kartu 5 Pilar Program
    document.querySelectorAll('[data-autoslide]').forEach((box, boxIdx) => {
        const frames = box.querySelectorAll('.media-frame');
        const dots = box.querySelectorAll('.media-dot');
        if (frames.length <= 1) return;
        let idx = 0;

        const pindahFoto = (targetIdx) => {
            frames[idx].classList.remove('aktif');
            if (dots[idx]) dots[idx].classList.remove('aktif');
            idx = targetIdx % frames.length;
            frames[idx].classList.add('aktif');
            if (dots[idx]) dots[idx].classList.add('aktif');
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                pindahFoto(Number(dot.dataset.slideTo));
            });
        });

        setTimeout(() => {
            setInterval(() => pindahFoto(idx + 1), 3800);
        }, boxIdx * 500);
    });

    // Filter 5 Pilar Program
    const campaignGrid = document.getElementById('campaign-list');
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('btn-nu', 'active');
                btn.classList.add('btn-outline-nu');
            });
            this.classList.remove('btn-outline-nu');
            this.classList.add('btn-nu', 'active');

            const filter = this.getAttribute('data-filter');
            const items = [...document.querySelectorAll('.campaign-item')];
            const cocok = [];

            items.forEach(item => {
                item.classList.remove('single-match');
                const tampil = (filter === 'all' || item.getAttribute('data-category') === filter);
                item.style.display = tampil ? 'block' : 'none';
                if (tampil) cocok.push(item);
            });

            if (campaignGrid) {
                campaignGrid.classList.toggle('is-filtered', filter !== 'all');
                if (filter !== 'all' && cocok.length === 1) {
                    cocok[0].classList.add('single-match');
                }
            }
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
    let rawPengNominal = 0;
    let rawNiagaNominal = 0;

    // Nishab dari Pengaturan admin
    const NISAB_EMAS = {{ $nisabEmas }};
    const NISAB_PERAK = {{ $nisabPerak }};

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    // 1. Hitung Zakat Emas & Perak
    function hitungEmas() {
        const emasGr = parseFloat(document.getElementById('emas_gram').value) || 0;
        const perakGr = parseFloat(document.getElementById('perak_gram').value) || 0;
        const hargaEmas = parseFloat(document.getElementById('harga_emas').value) || 0;
        const hargaPerak = parseFloat(document.getElementById('harga_perak').value) || 0;

        const zakatEmasRp = emasGr >= NISAB_EMAS ? (emasGr * 0.025) * hargaEmas : 0;
        const zakatPerakRp = perakGr >= NISAB_PERAK ? (perakGr * 0.025) * hargaPerak : 0;
        const totalRp = zakatEmasRp + zakatPerakRp;

        rawEmasNominal = Math.round(totalRp);
        document.getElementById('hasil_emas_rp').value = formatRupiah(rawEmasNominal);

        const catatan = [];
        catatan.push(emasGr >= NISAB_EMAS ? `Emas memenuhi nishab (>= ${NISAB_EMAS}g)` : `Emas belum mencapai nishab (${NISAB_EMAS}g)`);
        catatan.push(perakGr >= NISAB_PERAK ? `Perak memenuhi nishab (>= ${NISAB_PERAK}g)` : `Perak belum mencapai nishab (${NISAB_PERAK}g)`);
        document.getElementById('status_emas').innerText = catatan.join(' • ');
    }

    // 2. Hitung Zakat Uang & Surat Berharga
    function hitungUang() {
        const hargaEmas = parseFloat(document.getElementById('uang_harga_emas').value) || 0;
        const nishab = NISAB_EMAS * hargaEmas;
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

    // 2B. Hitung Zakat Penghasilan / Profesi (per bulan)
    function hitungPenghasilan() {
        const hargaEmas = parseFloat(document.getElementById('peng_harga_emas').value) || 0;
        const nishabBulan = (NISAB_EMAS * hargaEmas) / 12;
        document.getElementById('peng_nishab_info').value = formatRupiah(nishabBulan);

        const gaji = parseFloat(document.getElementById('peng_gaji').value) || 0;
        const lain = parseFloat(document.getElementById('peng_lain').value) || 0;
        const kebutuhan = parseFloat(document.getElementById('peng_kebutuhan').value) || 0;

        const bersih = Math.max(0, (gaji + lain) - kebutuhan);
        if (nishabBulan > 0 && bersih >= nishabBulan) {
            rawPengNominal = Math.round(bersih * 0.025);
            document.getElementById('status_peng').innerText = `Penghasilan (${formatRupiah(bersih)}) telah mencapai nishab bulanan (${formatRupiah(nishabBulan)}).`;
        } else {
            rawPengNominal = 0;
            document.getElementById('status_peng').innerText = `Penghasilan (${formatRupiah(bersih)}) belum mencapai nishab bulanan (${formatRupiah(nishabBulan)}).`;
        }
        document.getElementById('hasil_peng_rp').innerText = formatRupiah(rawPengNominal);
    }

    // 2C. Hitung Zakat Perniagaan
    function hitungPerniagaan() {
        const hargaEmas = parseFloat(document.getElementById('niaga_harga_emas').value) || 0;
        const nishab = NISAB_EMAS * hargaEmas;
        document.getElementById('niaga_nishab_info').value = formatRupiah(nishab);

        const modal = parseFloat(document.getElementById('niaga_modal').value) || 0;
        const untung = parseFloat(document.getElementById('niaga_untung').value) || 0;
        const piutang = parseFloat(document.getElementById('niaga_piutang').value) || 0;
        const hutang = parseFloat(document.getElementById('niaga_hutang').value) || 0;

        const hartaBersih = Math.max(0, (modal + untung + piutang) - hutang);
        if (nishab > 0 && hartaBersih >= nishab) {
            rawNiagaNominal = Math.round(hartaBersih * 0.025);
            document.getElementById('status_niaga').innerText = `Harta usaha bersih (${formatRupiah(hartaBersih)}) telah mencapai nishab (${formatRupiah(nishab)}).`;
        } else {
            rawNiagaNominal = 0;
            document.getElementById('status_niaga').innerText = `Harta usaha bersih (${formatRupiah(hartaBersih)}) belum mencapai nishab (${formatRupiah(nishab)}).`;
        }
        document.getElementById('hasil_niaga_rp').innerText = formatRupiah(rawNiagaNominal);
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
        const ekor = parseInt(document.getElementById('ternak_ekor').value, 10) || 0;
        const el = document.getElementById('hasil_ternak_info');
        if (ekor < 40) {
            el.innerText = 'Belum mencapai nishab zakat kambing (minimal 40 ekor).';
        } else if (ekor <= 120) {
            el.innerText = 'Kewajiban Zakat: 1 ekor kambing/domba usia minimal 1 tahun (haul 1 tahun hijriyah).';
        } else if (ekor <= 200) {
            el.innerText = 'Kewajiban Zakat: 2 ekor kambing/domba usia minimal 1 tahun.';
        } else if (ekor <= 399) {
            el.innerText = 'Kewajiban Zakat: 3 ekor kambing/domba usia minimal 1 tahun.';
        } else {
            const tambahan = Math.floor(ekor / 100);
            el.innerText = `Kewajiban Zakat: ${tambahan} ekor kambing/domba (1 ekor per 100 ekor).`;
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
        document.getElementById('program_id').value = '';
        document.getElementById('selected_program').value = labelProgram;
        if (nominal > 0) {
            document.getElementById('donor_amount').value = nominal;
            document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('active'));
            sinkronNominal();
        }
        document.getElementById('form-donatur').scrollIntoView({ behavior: 'smooth' });
    }

    // Pilih program dari card
    function pilihProgram(id, namaProgram) {
        document.getElementById('program_id').value = id;
        document.getElementById('selected_program').value = namaProgram;
    }

    // Pilih jenis donasi dari kartu Program Khas
    function pilihJenisDonasi(idCheckbox) {
        document.querySelectorAll('.jenis-cb').forEach(cb => { cb.checked = false; });
        const target = document.getElementById(idCheckbox);
        if (target) target.checked = true;
    }

    // Preset nominal donasi
    document.querySelectorAll('.nominal-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('donor_amount').value = this.getAttribute('data-amount');
        });
    });

    function sinkronNominal() {
        const nilai = String(document.getElementById('donor_amount').value);
        let cocok = false;
        document.querySelectorAll('.nominal-btn').forEach(b => {
            const sama = b.id !== 'nominal-lain' && b.getAttribute('data-amount') === nilai;
            b.classList.toggle('active', sama);
            if (sama) cocok = true;
        });
        document.getElementById('nominal-lain').classList.toggle('active', !cocok);
    }
    document.getElementById('nominal-lain').addEventListener('click', function () {
        const input = document.getElementById('donor_amount');
        input.value = '';
        input.focus();
        sinkronNominal();
    });
    document.getElementById('donor_amount').addEventListener('input', sinkronNominal);

    function tanggalHariIni() {
        return new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }
    document.getElementById('tanggal-isi').textContent = tanggalHariIni();

    function copyRek(nomor, btnElement) {
        navigator.clipboard.writeText(nomor);
        const original = btnElement.innerText;
        btnElement.innerText = 'Tersalin!';
        setTimeout(() => { btnElement.innerText = original; }, 2000);
    }

    // Kirim form: simpan ke database, lalu buka WhatsApp admin
    document.getElementById('donasiForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = this;
        const pesanEl = document.getElementById('fd-pesan');
        const tombol = form.querySelector('.fd-submit');
        const tampil = (teks, jenis) => {
            pesanEl.textContent = teks;
            pesanEl.className = 'fd-pesan ' + jenis;
            pesanEl.style.display = 'block';
        };

        const nama = document.getElementById('donor_name').value.trim();
        const wa = document.getElementById('donor_wa').value.trim();
        const alamatAsli = document.getElementById('donor_address').value.trim();
        const program = document.getElementById('selected_program').value;
        const nominalAngka = Number(document.getElementById('donor_amount').value);

        const dipilih = [];
        document.querySelectorAll('.jenis-cb:checked').forEach(cb => dipilih.push(cb.value));
        if (!dipilih.length) {
            tampil('Pilih salah satu jenis donasi.', 'err');
            document.querySelector('#form-donatur .fd-tiles').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        if (!nominalAngka || nominalAngka < 1000) {
            tampil('Nominal donasi minimal Rp 1.000.', 'err');
            return;
        }
        const jenis = dipilih.map(v => v.replace(/[\[\]]/g, '')).join(', ');

        const pesan = [
            "Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan.",
            'Saya ingin berdonasi. Berikut data formulir saya:',
            '',
            'Nama: ' + nama,
            'No. WhatsApp: ' + wa,
            'Alamat: ' + (alamatAsli || '-'),
            'Jenis Donasi: ' + jenis,
            'Program: ' + program,
            'Nominal: Rp ' + nominalAngka.toLocaleString('id-ID'),
            'Tanggal: ' + tanggalHariIni(),
            '',
            'Terima kasih.'
        ].join('\n');
        const urlWa = 'https://wa.me/{{ $waAdmin }}?text=' + encodeURIComponent(pesan);

        tombol.disabled = true;
        const jendelaWa = window.open('', '_blank');
        let tersimpan = false;
        try {
            const res = await fetch("{{ route('donation.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    donor_name: nama,
                    address: alamatAsli,
                    whatsapp: wa,
                    donation_types: jenis,
                    program_id: document.getElementById('program_id').value || null,
                    program_name: program,
                    amount: nominalAngka
                })
            });
            tersimpan = res.ok;
        } catch (err) {
            tersimpan = false;
        }

        if (jendelaWa) {
            jendelaWa.location.href = urlWa;
        } else {
            window.location.href = urlWa;
        }

        if (tersimpan) {
            tampil('Data donasi tersimpan. Lanjutkan konfirmasi lewat WhatsApp yang terbuka.', 'ok');
            form.reset();
            sinkronNominal();
        } else {
            tampil('Data belum tersimpan di sistem, tetapi Anda tetap dapat konfirmasi lewat WhatsApp.', 'err');
        }
        tombol.disabled = false;
    });

    // Slider banner hero
    (function () {
        const root = document.getElementById('heroSlider');
        if (!root) return;
        const hero = root.closest('.hero-lz');
        const slides = [...root.querySelectorAll('.hs-slide')];
        const dots = [...root.querySelectorAll('.hs-dot')];
        let i = 0;

        root.addEventListener('click', e => {
            const a = e.target.closest('.js-tombol-utama');
            if (!a) return;
            if (a.dataset.jenis) pilihJenisDonasi(a.dataset.jenis);
            hujanKoin(45);
        });

        if (slides.length < 2) return;

        function tampil(n) {
            i = (n + slides.length) % slides.length;
            slides.forEach((s, k) => {
                s.classList.toggle('aktif', k === i);
                s.setAttribute('aria-hidden', k === i ? 'false' : 'true');
            });
            dots.forEach((d, k) => {
                d.classList.toggle('aktif', k === i);
                d.setAttribute('aria-current', k === i ? 'true' : 'false');
            });
        }

        root.querySelectorAll('.hs-nav').forEach(b => b.addEventListener('click', () => tampil(i + Number(b.dataset.arah))));
        dots.forEach(d => d.addEventListener('click', () => tampil(Number(d.dataset.ke))));

        root.addEventListener('animationend', e => {
            if (e.animationName === 'jalan' && e.target.closest('.hs-slide.aktif')) tampil(i + 1);
        });

        root.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') hero.classList.add('hs-paused'); });
        root.addEventListener('pointerleave', () => hero.classList.remove('hs-paused'));

        let x0 = null, y0 = 0;
        root.addEventListener('touchstart', e => {
            x0 = e.touches[0].clientX;
            y0 = e.touches[0].clientY;
            hero.classList.add('hs-paused');
        }, { passive: true });
        root.addEventListener('touchend', e => {
            hero.classList.remove('hs-paused');
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
            x0 = null;
            if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) tampil(i + (dx < 0 ? 1 : -1));
        }, { passive: true });
        root.addEventListener('touchcancel', () => { x0 = null; hero.classList.remove('hs-paused'); }, { passive: true });
    })();

    // Muncul saat di-scroll
    const pengamat = new IntersectionObserver(list => list.forEach(x => {
        if (x.isIntersecting) {
            x.target.classList.add('tampil');
            pengamat.unobserve(x.target);
        }
    }), { threshold: 0.12 });
    document.querySelectorAll('.muncul, .campaign-item').forEach(el => {
        el.classList.add('muncul');
        pengamat.observe(el);
    });

    // Angka berhitung
    document.querySelectorAll('[data-hitung]').forEach(el => {
        const target = Number(el.dataset.hitung);
        let n = 0;
        const t = setInterval(() => {
            n += Math.max(1, Math.round(target / 30));
            if (n >= target) {
                n = target;
                clearInterval(t);
            }
            el.textContent = n;
        }, 40);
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

    hitungUang();
    hitungPenghasilan();
    hitungPerniagaan();
</script>
@endpush