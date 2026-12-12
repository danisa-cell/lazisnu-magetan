<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Donasi - LAZISNU Magetan</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
<style>
:root{
    --hijau:#0b6b3a;--hijau2:#095a31;--tua:#0a2f22;--tua2:#0f4a35;--muda:#eaf4ee;
    --emas:#d4a72c;--emas2:#bf9421;--bg:#f4f6f5;--garis:#e4e9e6;--garis2:#d3dbd7;
    --teks:#14231b;--teks2:#5c6b63;--teks3:#8a978f;--merah:#b42318;--sw:248px;
    --bayang:0 1px 2px rgba(16,24,20,.05),0 4px 14px rgba(16,24,20,.05);
    --bayang2:0 2px 4px rgba(16,24,20,.06),0 12px 28px rgba(16,24,20,.09);
    --radius:12px;
    --pola-admin:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23d4a72c' stroke-opacity='.18'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E");
}
*{box-sizing:border-box;margin:0;padding:0}
html{font-size:14px;scroll-behavior:smooth}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--bg);min-height:100vh;color:var(--teks);line-height:1.55;font-weight:500;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.arab{font-family:'Amiri',serif}

/* SIDEBAR */
.side{position:fixed;top:0;bottom:0;left:0;width:var(--sw);background:#07160e var(--pola-admin);color:#fff;overflow-y:auto;padding:16px 14px 24px;z-index:30;transition:left .25s ease;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.18) transparent}
.brand{display:flex;flex-direction:column;gap:10px;align-items:center;padding:18px 10px 16px;margin-bottom:14px;text-align:center;border:1px solid rgba(212,167,44,.5);border-radius:14px;background:rgba(0,0,0,.38)}
.logo{width:100%;max-width:150px}
.logo img{width:100%;height:auto;display:block;object-fit:contain;filter:brightness(0) invert(1)}
.brand strong{display:block;letter-spacing:.14em;font-size:.95rem;font-weight:800;color:#fff}
.brand small{display:block;color:var(--emas);font-weight:700;letter-spacing:.04em;margin-top:2px}
.grup{border:1px solid rgba(255,255,255,.12);border-radius:14px;background:rgba(0,0,0,.36);padding:12px 10px 8px;margin-bottom:14px}
.grup h6{font-size:.68rem;color:var(--emas);font-weight:800;letter-spacing:.12em;padding:0 8px 9px;margin-bottom:8px;border-bottom:1px solid rgba(212,167,44,.3)}
.grup a{position:relative;display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:9px;color:#fff;font-weight:700;margin-bottom:2px;transition:background .15s}
.grup a i{width:18px;text-align:center;color:var(--emas);font-size:.95rem}
.grup a:hover{background:rgba(255,255,255,.09)}
.grup a.aktif{background:#0b7a3e}
.grup a.aktif:before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:9px 0 0 9px;background:var(--emas)}
.grup a.aktif i{color:#fff}

/* TOPBAR */
.top{position:fixed;top:0;left:var(--sw);right:0;height:64px;background:rgba(255,255,255,.92);backdrop-filter:saturate(1.4) blur(10px);border-bottom:1px solid var(--garis);display:flex;align-items:center;gap:14px;padding:0 24px;z-index:20;transition:left .25s ease}
.top .judul{font-weight:800;font-size:1.1rem;line-height:1.25;letter-spacing:-.01em}
.top .tgl{color:var(--teks2);font-size:.78rem}
.kanan{margin-left:auto;display:flex;align-items:center;gap:10px}
.lonceng{position:relative;width:38px;height:38px;border-radius:10px;background:#fff;border:1px solid var(--garis2);color:var(--teks2);display:flex;align-items:center;justify-content:center}
.lonceng:hover{background:var(--muda);color:var(--hijau)}
.lonceng b{position:absolute;top:-6px;right:-6px;background:var(--merah);color:#fff;border-radius:9px;font-size:.66rem;padding:0 5px;min-width:18px;text-align:center;border:2px solid #fff;line-height:1.35}
.user{display:flex;align-items:center;gap:10px;padding-left:14px;margin-left:4px;border-left:1px solid var(--garis);font-weight:700}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--tua);color:var(--emas);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem}
#toggle{display:inline-flex;padding:8px 12px;flex:none}
body.side-tutup{--sw:0px}
body.side-tutup .side{left:-270px}

/* MAIN */
.main{margin-left:var(--sw);padding:88px 26px 32px;max-width:1560px;transition:margin-left .25s ease}
.grid{display:grid;gap:18px;margin-bottom:18px}
.g4{grid-template-columns:repeat(4,1fr)}
.grid>*{min-width:0}
.card{background:#fff;border:1px solid var(--garis);border-radius:var(--radius);box-shadow:var(--bayang);overflow:hidden;margin-bottom:18px}
.grid>.card{margin-bottom:0}
.card>h3{font-size:.98rem;font-weight:700;padding:15px 20px;border-bottom:1px solid var(--garis);display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.card>h3:before{content:"";width:4px;height:16px;border-radius:2px;background:var(--emas);flex:none}
.isi{padding:20px}

/* STAT */
.stat{padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px}
.stat div{font-size:.8rem;font-weight:600;color:var(--teks2);min-width:0}
.stat b{display:block;font-size:1.5rem;font-weight:800;color:var(--teks);line-height:1.25;word-break:break-word;letter-spacing:-.02em;margin-top:2px}
.stat i{font-size:1.15rem;width:44px;height:44px;flex:none;border-radius:11px;background:var(--muda);color:var(--hijau);display:flex;align-items:center;justify-content:center}
.stat.k i{background:#fbf3dc;color:#9a7410}
.stat.m i{background:#fdecea;color:var(--merah)}
.stat.h{background:linear-gradient(135deg,var(--tua),var(--tua2));border-color:transparent;color:#fff}
.stat.h div{color:rgba(255,255,255,.7)}
.stat.h b{color:#fff}
.stat.h i{background:rgba(212,167,44,.18);color:var(--emas)}

/* TABEL */
.tabel{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;border-collapse:collapse}
th{background:#f7f9f8;color:var(--teks2);text-align:left;padding:11px 16px;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;border-bottom:1px solid var(--garis);white-space:nowrap}
td{padding:14px 16px;border-bottom:1px solid #edf0ee;vertical-align:middle;font-variant-numeric:tabular-nums;color:var(--teks)}
tr:last-child>td{border-bottom:0}
tr:hover>td{background:#fafcfb}
tr.total>td{font-weight:800;background:#f7f9f8}
.kosong{text-align:center;color:var(--teks3);padding:32px}
small{color:var(--teks2)}

/* FORM & TOMBOL */
label{display:block;font-weight:600;margin-bottom:6px;font-size:.84rem}
input,select{font:inherit;font-weight:500;padding:10px 13px;border:1px solid var(--garis2);border-radius:9px;background:#fff;color:var(--teks);min-height:40px}
input:focus,select:focus{outline:none;border-color:var(--hijau);box-shadow:0 0 0 3px rgba(11,107,58,.12)}
.filter{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end}
.btn{display:inline-flex;gap:7px;align-items:center;justify-content:center;font:inherit;font-weight:600;font-size:.86rem;border:1px solid transparent;border-radius:9px;padding:9px 16px;min-height:40px;cursor:pointer;background:var(--hijau);color:#fff;transition:background .15s;line-height:1.2}
.btn:hover{background:var(--hijau2)}
.btn.k{background:var(--emas);color:#1c1503}
.btn.k:hover{background:var(--emas2)}
.btn.h{background:#fff;color:var(--teks);border-color:var(--garis2)}
.btn.h:hover{background:#f3f6f4}
.btn.kecil{min-height:34px;padding:6px 14px}
.btn.bukti{min-height:32px;padding:6px 12px;font-size:.78rem;background:var(--muda);color:var(--hijau);border-color:#bfe0cd;white-space:nowrap}
.btn.bukti:hover{background:var(--hijau);color:#fff}
.btn.pdf{background:#b42318;color:#fff}
.btn.pdf:hover{background:#911b12}
.btn.excel{background:#107c41;color:#fff}
.btn.excel:hover{background:#0b5e30}
.aksi-cetak{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap}
form.satu{display:inline}
.pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;background:#e3f3ea;color:#0a5a30;border:1px solid #bfe0cd;white-space:nowrap}
.pill.k{background:#fbf3dc;color:#8a6508;border-color:#ecd99a}
.pill.m{background:#fdecea;color:#a1241a;border-color:#f3c6c1}
.alert.m{display:flex;gap:10px;padding:13px 18px;border-radius:10px;margin-bottom:18px;background:#fdf0ee;border:1px solid #f1c2bc;border-left:4px solid var(--merah);color:#7a1a12;font-weight:600}
.catatan{color:var(--teks2);font-size:.82rem}
.menu-jenis{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.nw{white-space:nowrap}

/* RESPONSIF */
@media(max-width:1000px){.g4{grid-template-columns:repeat(2,1fr)}.top .tgl,.user span{display:none}}
@media(max-width:760px){
    .side{left:-270px}
    .side.buka,body.side-tutup .side.buka{left:0;box-shadow:0 0 0 100vmax rgba(10,24,17,.5)}
    body.side-tutup .side{left:-270px}
    .top{left:0;padding:0 14px;gap:8px}
    .main{margin-left:0;padding:82px 14px 24px}
    .kanan .teks{display:none}
    .kanan .btn{padding:8px 11px}
    .user{padding-left:8px}
    .aksi-cetak{margin-left:0;width:100%}
}
@media(max-width:420px){.g4{grid-template-columns:1fr}}

/* ===== TEMA TEGAS (sama seperti dashboard; sengaja paling bawah) ===== */

/* Topbar gelap + garis emas */
.top{background:#07160e;border-bottom:3px solid var(--emas);backdrop-filter:none}
.top .judul{color:#fff;font-weight:800}
.top .tgl{color:rgba(255,255,255,.72)}
.user{color:#fff;border-left-color:rgba(255,255,255,.22)}
.avatar{background:var(--emas);color:#1c1503}
.lonceng{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.22);color:#fff}
.lonceng:hover{background:rgba(255,255,255,.16);color:var(--emas)}
.lonceng b{border-color:#07160e}
#toggle{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.22);color:#fff}
#toggle:hover{background:rgba(255,255,255,.16)}

/* Sidebar: judul grup bar hitam, menu kotak penuh */
.grup{background:transparent;border:0;padding:0;margin-bottom:16px}
.grup h6{background:#000;color:#fff;font-size:.72rem;font-weight:800;letter-spacing:.1em;padding:10px 12px;margin:0 0 8px;border:0;border-left:4px solid var(--emas);border-radius:6px}
.grup a{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.08);margin-bottom:6px}
.grup a:hover{background:rgba(255,255,255,.16)}
.grup a.aktif{background:#0b7a3e;border-color:#16a85a}

/* Kartu & judul kartu */
.card{border:1px solid #cdd7d1;box-shadow:0 2px 6px rgba(16,24,20,.08)}
.card>h3{background:#0a2f22;color:#fff;font-size:.95rem;font-weight:800;letter-spacing:.01em;padding:14px 20px;border-bottom:0}
.card>h3:before{background:var(--emas);width:5px;height:18px}

/* Kartu statistik: aksen warna di kiri, angka besar berwarna */
.card.stat{position:relative;display:block;padding:18px 20px 16px;border-left:5px solid var(--hijau);transition:box-shadow .2s,transform .2s}
.card.stat:hover{transform:translateY(-2px);box-shadow:var(--bayang2)}
.card.stat div{font-size:.9rem;font-weight:700;color:var(--teks);padding-right:46px}
.card.stat b{font-size:2rem;font-weight:800;line-height:1.15;margin:8px 0 4px;color:var(--hijau)}
.card.stat .sub{display:block;font-size:.76rem;font-weight:600;color:var(--teks2)}
.card.stat i{position:absolute;top:14px;right:14px;width:36px;height:36px;border-radius:50%;font-size:.95rem;background:#e3f3ea;color:var(--hijau)}
.card.stat.b{border-left-color:#2563eb}
.card.stat.b b{color:#2563eb}
.card.stat.b i{background:#e5edfd;color:#2563eb}
.card.stat.o{border-left-color:#ea580c}
.card.stat.o b{color:#ea580c}
.card.stat.o i{background:#fde9dc;color:#ea580c}
.card.stat.m{border-left-color:var(--merah)}
.card.stat.m b{color:var(--merah)}
.card.stat.m i{background:#fdecea;color:var(--merah)}
.card.stat.h{background:#fff;border-color:#cdd7d1;border-left:5px solid #b8860b;color:var(--teks)}
.card.stat.h div{color:var(--teks)}
.card.stat.h b{color:#8a6508;font-size:1.6rem}
.card.stat.h .sub{color:var(--teks2)}
.card.stat.h i{background:#fbf3dc;color:#8a6508}

/* Tombol & label lebih tegas */
.btn{font-weight:700}
.btn.h{border:1.5px solid #9fb0a7;color:var(--teks)}
.pill{font-weight:800;border-width:1.5px}
input,select{border:1.5px solid #9fb0a7}
input:focus,select:focus{border-color:var(--hijau)}

/* Tabel berpembatas: header gelap, garis antar baris & kolom, kolom ringkas */
.tabel table{border:1px solid #8fa198;border-left:0;border-right:0;font-size:.84rem}
.tabel th{background:var(--tua);color:#fff;border:1px solid #21503c;padding:10px 10px;font-size:.7rem;font-weight:800;letter-spacing:.06em}
.tabel td{padding:9px 10px;border:1px solid #c3cfc8;font-size:.84rem;line-height:1.4;background:#fff}
.tabel tr:last-child>td{border-bottom:1px solid #c3cfc8}
.tabel tr>*:first-child{border-left:0}
.tabel tr>*:last-child{border-right:0}
.tabel tr:nth-child(even)>td{background:#f8faf9}
.tabel tr:hover>td{background:#eef6f1}
.tabel tr.total>td{background:#e3f3ea;color:var(--tua);font-weight:800}
.tabel td.kosong{text-align:center;color:var(--teks3);padding:32px;background:#fff}
.tabel td strong{font-weight:700}
#tRincian{min-width:1000px}
#tRincian td.c{text-align:center}
#tRincian th.c{text-align:center}

/* Aksi berupa ikon */
.btn.bukti.ib{width:32px;height:32px;min-height:32px;padding:0;gap:0;border-radius:7px;font-size:.82rem;border-width:1.5px}

/* Filter laporan & filter jenis */
.rtool{display:flex;flex-wrap:wrap;gap:12px;align-items:center;padding:14px 20px;background:#fff;border-bottom:1px solid var(--garis)}
.rtool select{min-width:220px;font-weight:600;font-size:.84rem;padding:8px 12px;min-height:38px;cursor:pointer}
.rtool .catatan{margin-left:auto}
@media(max-width:760px){.rtool select{width:100%}.rtool .catatan{margin-left:0}.card.stat b{font-size:1.5rem}}

/* ===== SKALA TAMPILAN: di layar komputer, 100% browser = tampilan 80% ===== */
@media(min-width:761px){html{zoom:.8}}
@media print{html{zoom:1}}
</style>
</head>
<body>
@php
    $rp   = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $lbl  = fn ($s) => $s === 'verified' ? 'Terverifikasi' : ($s === 'rejected' ? 'Ditolak' : 'Pending');
    $cls  = fn ($s) => $s === 'verified' ? '' : ($s === 'rejected' ? 'm' : 'k');
    $nama = auth()->user()->name ?? 'Admin';
    $dash = route('admin.dashboard');
    $menuProfil = [
        'profil'   => ['Profil, Visi & Misi', 'fa-mosque'],
        'struktur' => ['Bagan Struktur', 'fa-sitemap'],
        'pengurus' => ['Struktur Pengurus', 'fa-user-tie'],
        'berita'   => ['Berita & Kegiatan', 'fa-newspaper'],
        'galeri'   => ['Galeri Dokumentasi', 'fa-images'],
        'faq'      => ['FAQ', 'fa-question-circle'],
    ];
    $pendingSemua = \App\Models\Donation::where('status', 'pending')->count();

    // Untuk filter jenis
    $namaJenis  = $rekap->pluck('jenis');
    $punyaJenis = fn ($d, $j) => str_contains(mb_strtolower($d->donation_types ?? ''), mb_strtolower($j));
@endphp

<aside class="side" id="side">
    <div class="brand">
        <div class="logo"><img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU"></div>
        <div><strong>LAZISNU</strong><small>PCNU Magetan</small></div>
    </div>
    <div class="grup">
        <h6>UTAMA</h6>
        <a href="{{ $dash }}#beranda"><i class="fas fa-home"></i>Beranda</a>
        <a href="{{ $dash }}#donatur"><i class="fas fa-hand-holding-heart"></i>Data Donatur</a>
        <a href="{{ $dash }}#program"><i class="fas fa-seedling"></i>Program Donasi</a>
        <a href="{{ route('admin.laporan') }}" class="aktif"><i class="fas fa-chart-pie"></i>Laporan</a>
        <a href="{{ $dash }}#hero"><i class="fas fa-images"></i>Banner Hero</a>
    </div>
    <div class="grup">
        <h6>COMPANY PROFILE</h6>
        @foreach($menuProfil as $key => $m)
            <a href="{{ $dash }}#{{ $key }}"><i class="fas {{ $m[1] }}"></i>{{ $m[0] }}</a>
        @endforeach
    </div>
    <div class="grup">
        <h6>SISTEM</h6>
        <a href="{{ $dash }}#pengaturan"><i class="fas fa-cog"></i>Pengaturan</a>
    </div>
</aside>

<header class="top">
    <button class="btn h" id="toggle" type="button" aria-label="Buka / tutup menu"><i class="fas fa-bars"></i></button>
    <div><div class="judul">Laporan Donasi</div><div class="tgl" id="tanggal"></div></div>
    <div class="kanan">
        <a href="{{ $dash }}#donatur" class="lonceng" title="Menunggu verifikasi"><i class="fas fa-bell"></i>@if($pendingSemua > 0)<b>{{ $pendingSemua }}</b>@endif</a>
        <a href="{{ route('home') }}" target="_blank" class="btn k"><i class="fas fa-globe"></i><span class="teks">Lihat Website</span></a>
        <form method="POST" action="{{ route('admin.logout') }}" class="satu" onsubmit="return confirm('Keluar dari akun Super Admin?')">@csrf<button type="submit" class="btn h"><i class="fas fa-sign-out-alt"></i><span class="teks">Logout</span></button></form>
        <div class="user"><div class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div><span>{{ $nama }}</span></div>
    </div>
</header>

<main class="main">
    @if($errors->any())<div class="alert m">{{ $errors->first() }}</div>@endif

    <div class="grid g4">
        <div class="card stat b"><div>Total Form<b>{{ $total['jumlah'] }}</b><span class="sub">Seluruh formulir yang masuk</span></div><i class="fas fa-envelope"></i></div>
        <div class="card stat h"><div>Terverifikasi<b>{{ $rp($total['terverifikasi']) }}</b><span class="sub">Total dana yang sudah masuk</span></div><i class="fas fa-wallet"></i></div>
        <div class="card stat o"><div>Pending<b>{{ $rp($total['pending']) }}</b><span class="sub">Menunggu verifikasi</span></div><i class="fas fa-hourglass-half"></i></div>
        <div class="card stat m"><div>Ditolak<b>{{ $total['ditolak'] }} form</b><span class="sub">Formulir tidak valid</span></div><i class="fas fa-times-circle"></i></div>
    </div>

    <div class="card"><h3>Filter Laporan</h3><div class="isi">
        <form method="GET" action="{{ route('admin.laporan') }}" class="filter">
            <div><label for="dari">Dari tanggal</label><input type="date" id="dari" name="dari" value="{{ request('dari') }}"></div>
            <div><label for="sampai">Sampai tanggal</label><input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}"></div>
            <div><label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua</option>
                    <option value="pending"  @selected(request('status') === 'pending')>Pending</option>
                    <option value="verified" @selected(request('status') === 'verified')>Terverifikasi</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>
            </div>
            <button class="btn"><i class="fas fa-filter"></i>Terapkan</button>
            <a href="{{ route('admin.laporan') }}" class="btn h">Reset</a>
            <div class="aksi-cetak">
                <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn pdf" title="Cetak PDF Semua Data"><i class="fas fa-file-pdf"></i>Cetak PDF</a>
                <a href="{{ route('admin.laporan.excel') }}" class="btn excel" title="Export Excel Semua Data"><i class="fas fa-file-excel"></i>Export Excel</a>
            </div>
        </form>
    </div></div>

    <div class="card"><h3>Rekap per Jenis Donasi</h3>
        <div class="tabel"><table>
            <tr><th>Jenis</th><th>Jumlah Form</th><th>Terverifikasi</th><th>Pending</th><th>Ditolak</th></tr>
            @foreach($rekap as $r)
                <tr>
                    <td>{{ $r['jenis'] }}</td>
                    <td>{{ $r['jumlah'] }}</td>
                    <td>{{ $rp($r['terverifikasi']) }}</td>
                    <td>{{ $rp($r['pending']) }}</td>
                    <td>{{ $r['ditolak'] }} form</td>
                </tr>
            @endforeach
            <tr class="total">
                <td>TOTAL (semua form)</td>
                <td>{{ $total['jumlah'] }}</td>
                <td>{{ $rp($total['terverifikasi']) }}</td>
                <td>{{ $rp($total['pending']) }}</td>
                <td>{{ $total['ditolak'] }} form</td>
            </tr>
        </table></div>
        <div class="isi" style="padding-top:12px"><span class="catatan">Jika satu form memilih lebih dari satu jenis, nominalnya terhitung di tiap jenis. Gunakan baris TOTAL untuk angka yang tidak dobel.</span></div>
    </div>

    {{-- Satu tabel rincian semua donasi, dengan filter jenis berupa dropdown --}}
    <div class="card"><h3><span id="judulRincian">Rincian Donasi: Semua Jenis</span><span class="pill" id="jmlBaris">{{ $donations->count() }} form</span></h3>
        <div class="rtool">
            <select id="fJenisRincian" aria-label="Filter jenis donasi">
                <option value="" data-nama="Semua Jenis">Semua Jenis ({{ $donations->count() }})</option>
                @foreach($namaJenis as $j)
                    @php $n = $donations->filter(fn ($d) => $punyaJenis($d, $j))->count(); @endphp
                    <option value="{{ mb_strtolower($j) }}" data-nama="{{ $j }}">{{ $j }} ({{ $n }})</option>
                @endforeach
            </select>
        </div>
        <div class="tabel"><table id="tRincian">
            <tr><th>Tanggal</th><th>Kode</th><th>Donatur</th><th>No WhatsApp</th><th>Jenis</th><th>Program</th><th>Nominal</th><th>Status</th><th class="c">Aksi</th></tr>
            @forelse($donations as $d)
                <tr data-jenis="{{ mb_strtolower($d->donation_types ?? '') }}">
                    <td class="nw">{{ $d->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                    <td class="nw">{{ $d->donation_code }}</td>
                    <td><strong>{{ $d->donor_name }}</strong>@if($d->address)<br><small>{{ $d->address }}</small>@endif</td>
                    <td>{{ $d->whatsapp }}</td>
                    <td>{{ $d->donation_types ?: '-' }}</td>
                    <td>{{ $d->program?->title ?? $d->program_name ?? '-' }}</td>
                    <td class="nw"><strong>{{ $rp($d->amount) }}</strong></td>
                    <td>
                        <span class="pill {{ $cls($d->status) }}">{{ $lbl($d->status) }}</span>
                        @if($d->status === 'rejected' && $d->rejection_note)<br><small>Alasan: {{ $d->rejection_note }}</small>@endif
                    </td>
                    <td class="nw c">
                        <a href="{{ route('admin.laporan.bukti', $d) }}" target="_blank" class="btn bukti ib" title="Cetak Bukti Donasi {{ $d->donor_name }}" aria-label="Cetak Bukti Donasi {{ $d->donor_name }}">
                            <i class="fas fa-print"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="kosong">Belum ada data untuk dilaporkan.</td></tr>
            @endforelse
            <tr id="barisKosong" style="display:none"><td colspan="9" class="kosong">Tidak ada form untuk jenis ini.</td></tr>
        </table></div>
    </div>
</main>

<script>
(function () {
    const kini = new Date(), opsi = { day: 'numeric', month: 'long', year: 'numeric' };
    document.getElementById('tanggal').textContent =
        kini.toLocaleDateString('id-ID', { weekday: 'long', ...opsi }) + ' • ' +
        new Intl.DateTimeFormat('id-ID-u-ca-islamic-umalqura', opsi).format(kini);
    try { if (localStorage.getItem('sideTutup') === '1') document.body.classList.add('side-tutup'); } catch (e) {}
    document.getElementById('toggle').onclick = () => {
        if (window.innerWidth <= 760) { document.getElementById('side').classList.toggle('buka'); return; }
        const t = document.body.classList.toggle('side-tutup');
        try { localStorage.setItem('sideTutup', t ? '1' : '0'); } catch (e) {}
    };

    // Filter jenis pada tabel rincian
    const sel = document.getElementById('fJenisRincian');
    sel.addEventListener('change', () => {
        const j = sel.value;
        let n = 0;
        document.querySelectorAll('#tRincian tr[data-jenis]').forEach(r => {
            const ok = !j || r.dataset.jenis.includes(j);
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        const nama = sel.options[sel.selectedIndex].dataset.nama;
        document.getElementById('judulRincian').textContent = 'Rincian Donasi: ' + (j ? nama : 'Semua Jenis');
        document.getElementById('jmlBaris').textContent = n + ' form';
        const k = document.getElementById('barisKosong');
        if (k) k.style.display = n === 0 ? '' : 'none';
    });
})();
</script>
</body>
</html>