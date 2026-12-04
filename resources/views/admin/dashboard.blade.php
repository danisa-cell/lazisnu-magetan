<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Super Admin - LAZISNU Magetan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
<style>
:root{--hijau:#007a3d;--tua:#00462a;--muda:#e8f5ee;--kuning:#ffc107;--hitam:#0f1713;--garis:#dde8e1;--bayang:0 3px 6px rgba(0,0,0,.10),0 10px 22px rgba(0,0,0,.14)}
*{box-sizing:border-box;margin:0;padding:0}
html{font-size:12.5px}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:linear-gradient(180deg,#dde7e1 0%,#e7efe9 100%);color:var(--hitam);line-height:1.5}
a{color:inherit;text-decoration:none}
.arab{font-family:'Amiri',serif}
.pola{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.16'%3E%3Cpath d='M12 12h24v24H12z'/%3E%3Cpath d='M24 7l17 17-17 17L7 24z'/%3E%3C/g%3E%3C/svg%3E")}

.side{position:fixed;top:0;bottom:0;left:0;width:224px;background-color:var(--hitam);color:#fff;overflow-y:auto;padding:12px;z-index:20;transition:left .2s}
.brand{display:flex;gap:10px;align-items:center;padding:10px;border:1px solid rgba(255,193,7,.35);border-radius:12px;margin-bottom:12px}
.logo{width:38px;height:38px;border-radius:10px;background:var(--kuning);color:var(--tua);font-weight:800;display:flex;align-items:center;justify-content:center;overflow:hidden;flex:none}
.logo img{width:100%;height:100%;object-fit:cover}
.brand small{display:block;color:var(--kuning)}
.grup{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.09);border-radius:12px;padding:6px;margin-bottom:10px}
.grup h6{font-size:.78rem;letter-spacing:.08em;color:var(--kuning);padding:5px 8px 7px;border-bottom:1px solid rgba(255,255,255,.12);margin-bottom:4px}
.grup a{display:flex;align-items:center;gap:9px;padding:7px 8px;border-radius:8px;color:#d3ddd7;border-bottom:1.5px solid rgba(255,193,7,.35)}
.grup a:last-child{border-bottom:1.5px solid rgba(255,193,7,.35)}
.grup a i{width:16px;text-align:center}
.grup a:hover{background:rgba(255,255,255,.08)}
.grup a.aktif{background:var(--hijau);color:#fff;font-weight:700}

.top{position:fixed;top:0;left:224px;right:0;height:56px;background:linear-gradient(90deg,#181f1b 0%,#242e28 100%);color:#f3f7f4;border-bottom:3px solid var(--kuning);display:flex;align-items:center;gap:12px;padding:0 16px;box-shadow:0 6px 18px rgba(0,0,0,.28);z-index:10}
.top .judul{font-weight:800;font-size:1.15rem;color:#ffffff}
.top .tgl{color:#aebbb3;font-size:.85rem}
.kanan{margin-left:auto;display:flex;align-items:center;gap:8px}
.lonceng{position:relative;width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,.10);border:1px solid rgba(255,193,7,.35);color:#ffc107;display:flex;align-items:center;justify-content:center}
.lonceng b{position:absolute;top:-5px;right:-5px;background:#c62828;color:#fff;border-radius:9px;font-size:.7rem;padding:0 5px}
.user{display:flex;align-items:center;gap:7px;padding-left:10px;border-left:1px solid rgba(255,255,255,.16);font-weight:700;color:#ffffff}
.avatar{width:30px;height:30px;border-radius:50%;background:var(--hijau);color:#fff;display:flex;align-items:center;justify-content:center}
#toggle{display:none}

.main{margin-left:224px;padding:72px 16px 16px}
.hero{position:relative;background-color:var(--tua);color:#fff;border-radius:16px;padding:18px 22px;margin-bottom:14px;box-shadow:var(--bayang);border-bottom:4px solid var(--kuning)}
.hero .arab{font-size:1.55rem;color:var(--kuning)}
.hero h1{font-size:1.45rem}
.ayat{margin-top:10px;padding-top:10px;border-top:1px solid rgba(255,255,255,.2)}
.ayat .arab{color:#fff;font-size:1.25rem;direction:rtl;text-align:right}

.grid{display:grid;gap:14px;margin-bottom:14px}
.g4{grid-template-columns:repeat(4,1fr)}
.g2{grid-template-columns:repeat(2,1fr);align-items:start}

.card{
    background:linear-gradient(160deg,#ffffff 0%,#f6faf7 72%,#e6efe9 100%);
    border:1.5px solid #b4c8bc;
    border-radius:15px;
    box-shadow:0 10px 24px rgba(15,23,19,.16),0 3px 8px rgba(15,23,19,.10),inset 0 0 18px rgba(15,23,19,.08),inset 0 1px 0 rgba(255,255,255,.95);
    overflow:hidden;
    margin-bottom:14px;
    transition:transform .2s ease,box-shadow .2s ease;
}
.card:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 30px rgba(15,23,19,.22),0 4px 10px rgba(0,122,61,.12),inset 0 0 22px rgba(15,23,19,.10);
}
.grid>.card{margin-bottom:0}
.card>h3{
    font-size:1rem;
    padding:11px 14px;
    background:linear-gradient(90deg,#eef5f0 0%,#ffffff 100%);
    border-bottom:1.5px solid #c6d7cd;
    display:flex;
    gap:8px;
    align-items:center;
}
.card>h3:before{
    content:"";
    width:9px;
    height:9px;
    background:var(--kuning);
    border:1px solid #9a7000;
    transform:rotate(45deg);
}
.isi{padding:14px}
.stat{
    padding:14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(145deg,#ffffff 0%,#f1f7f3 65%,#dfece4 100%);
    border:1.5px solid #adc2b6;
    border-bottom:4.5px solid var(--hijau);
    box-shadow:0 10px 22px rgba(15,23,19,.18),inset 0 0 16px rgba(15,23,19,.09);
}
.stat b{display:block;font-size:1.5rem}
.stat i{
    font-size:1.4rem;
    width:44px;
    height:44px;
    border-radius:50% 50% 10px 10px;
    background:var(--muda);
    color:var(--hijau);
    border:1px solid rgba(0,122,61,.22);
    display:flex;
    align-items:center;
    justify-content:center;
}
.stat.k{border-bottom-color:var(--kuning)}
.stat.k i{background:#fff3c9;color:#9a7000;border-color:rgba(255,193,7,.45)}
.stat.h{
    background:linear-gradient(145deg,#070d0a 0%,#0f1f17 65%,#003b22 100%);
    color:#fff;
    border:1.5px solid rgba(255,193,7,.45);
    border-bottom:4.5px solid var(--kuning);
    box-shadow:0 12px 26px rgba(0,0,0,.34),inset 0 0 20px rgba(0,0,0,.55);
}
.stat.h b{color:var(--kuning);font-size:1.25rem}

.tabel{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{background:var(--hitam);color:var(--kuning);text-align:left;padding:8px 10px;font-size:.88rem}
td{padding:8px 10px;border-bottom:1px solid var(--garis);vertical-align:middle}
tr:hover td{background:#fffaea}
.kosong{text-align:center;color:#75837b;padding:22px}
label{display:block;font-weight:700;margin-bottom:4px;font-size:.9rem}
input,select,textarea{width:100%;font:inherit;padding:7px 10px;border:1px solid #cbdad1;border-radius:8px;background:#fcfefd;margin-bottom:10px}
input:focus,select:focus,textarea:focus{outline:2px solid var(--hijau);outline-offset:0}
.btn{display:inline-flex;gap:6px;align-items:center;justify-content:center;font:inherit;font-weight:700;border:0;border-radius:8px;padding:7px 12px;cursor:pointer;background:var(--hijau);color:#fff}
.btn.k{background:var(--kuning);color:var(--hitam)} .btn.h{background:var(--hitam);color:#fff} .btn.m{background:#c62828}
form.satu{display:inline}
.pill{padding:3px 9px;border-radius:20px;font-size:.78rem;font-weight:700;background:var(--muda);color:var(--hijau)}
.pill.k{background:#fff3c9;color:#805e00}
.bar{height:6px;background:var(--muda);border-radius:6px;margin:4px 0} .bar i{display:block;height:100%;background:var(--hijau);border-radius:6px}
.thumb{width:60px;height:44px;object-fit:cover;border-radius:6px}
details summary{cursor:pointer;color:var(--hijau);font-weight:700;margin:4px 0}
.alert{padding:10px 14px;border-radius:10px;margin-bottom:14px;background:#dcf3e5;border:1px solid var(--hijau)}
.alert.m{background:#fde8e8;border-color:#c62828}
.hal{display:none} .hal.aktif{display:block}
.side{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.2) transparent}
.g3{grid-template-columns:1.5fr 1fr 1fr;align-items:stretch}
.grafik{display:flex;align-items:flex-end;gap:10px;height:190px}
.kolom{flex:1;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:4px}
.kolom small{font-size:.75rem;white-space:nowrap}
.batang{width:70%;max-width:38px;border-radius:7px 7px 0 0;background:linear-gradient(#0a9a50,var(--tua));box-shadow:0 4px 8px rgba(0,0,0,.18)}
.jam{background:var(--hitam);color:#fff;text-align:center;border-radius:12px;padding:10px;margin-bottom:10px;border-bottom:4px solid var(--kuning)}
.jam b{display:block;font-size:2rem;color:var(--kuning);font-variant-numeric:tabular-nums}
.kalhead{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.kalhead button{padding:2px 10px}
.kal{display:grid;grid-template-columns:repeat(7,1fr);gap:3px;text-align:center}
.kal span{padding:3px 0;border-radius:6px;font-size:.85rem}
.kal .h{font-weight:800;color:var(--hijau)}
.kal .jumat{background:var(--muda)}
.kal .ini{background:var(--kuning);color:var(--hitam);font-weight:800}
.donat{width:130px;height:130px;border-radius:50%;margin:6px auto 14px;display:flex;align-items:center;justify-content:center}
.donat div{width:86px;height:86px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}
.donat b{font-size:1.4rem}
.legenda{display:flex;justify-content:space-between;padding:5px 0;border-top:1px solid var(--garis)}

@media(max-width:1000px){.g4{grid-template-columns:repeat(2,1fr)}.g2,.g3{grid-template-columns:1fr}.top .tgl,.user span{display:none}}
@media(max-width:760px){.side{left:-240px}.side.buka{left:0}.top{left:0}.main{margin-left:0}#toggle{display:inline-flex}.g4{grid-template-columns:1fr}.kanan .teks{display:none}}
@media print{.side,.top,.btn{display:none}.main{margin:0;padding:0}}
</style>
</head>
<body>
@php
    $jenis = [
        'profil'    => ['Profil, Visi & Misi', 'fa-mosque', 'Judul (mis. Visi)', 'Keterangan singkat'],
        'pengurus'  => ['Struktur Pengurus', 'fa-user-tie', 'Nama Pengurus', 'Jabatan'],
        'berita'    => ['Berita & Kegiatan', 'fa-newspaper', 'Judul Berita', 'Tanggal / Lokasi'],
        'galeri'    => ['Galeri Dokumentasi', 'fa-images', 'Judul Foto', 'Tanggal / Lokasi'],
        'testimoni' => ['Testimoni', 'fa-comment-dots', 'Nama', 'Asal / Peran'],
        'faq'       => ['FAQ', 'fa-question-circle', 'Pertanyaan', 'Kategori'],
    ];
    $siap = \Illuminate\Support\Facades\Schema::hasTable('contents') && \Illuminate\Support\Facades\Route::has('admin.contents.store');
    $contents = $siap ? \App\Models\Content::latest()->get()->groupBy('type') : collect();
    $nama = auth()->user()->name ?? 'Admin';
@endphp

<aside class="side pola" id="side">
    <div class="brand">
        <div class="logo">@if($setting->logo_image)<img src="{{ asset('storage/'.$setting->logo_image) }}" alt="Logo">@else NU @endif</div>
        <div><strong>LAZISNU</strong><small>PCNU Magetan</small></div>
    </div>
    <div class="grup">
        <h6>UTAMA</h6>
        <a href="#beranda"><i class="fas fa-home"></i>Beranda</a>
        <a href="#donatur"><i class="fas fa-hand-holding-heart"></i>Data Donatur</a>
        <a href="#program"><i class="fas fa-seedling"></i>Program Donasi</a>
        <a href="#laporan"><i class="fas fa-chart-pie"></i>Laporan</a>
    </div>
    <div class="grup">
        <h6>COMPANY PROFILE</h6>
        @foreach($jenis as $key => $j)
            <a href="#{{ $key }}"><i class="fas {{ $j[1] }}"></i>{{ $j[0] }}</a>
        @endforeach
    </div>
    <div class="grup">
        <h6>SISTEM</h6>
        <a href="#pengaturan"><i class="fas fa-cog"></i>Pengaturan</a>
    </div>
</aside>

<header class="top">
    <button class="btn h" id="toggle" type="button" aria-label="Menu">&#9776;</button>
    <div><div class="judul" id="judul">Beranda</div><div class="tgl" id="tanggal"></div></div>
    <div class="kanan">
        <a href="#donatur" class="lonceng" title="Menunggu verifikasi"><i class="fas fa-bell"></i>@if($stats['pending_count'] > 0)<b>{{ $stats['pending_count'] }}</b>@endif</a>
        <a href="{{ route('home') }}" target="_blank" class="btn k"><i class="fas fa-globe"></i><span class="teks">Lihat Website</span></a>
        <form method="POST" action="{{ route('admin.logout') }}" class="satu">@csrf<button class="btn h">Logout</button></form>
        <div class="user"><div class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div><span>{{ $nama }}</span></div>
    </div>
</header>

<main class="main">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert m">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    <section class="hal" id="beranda" data-judul="Beranda">
        <div class="hero pola">
            <div class="arab">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            <h1>Assalamu'alaikum, {{ $nama }}</h1>
            <div>Selamat berkhidmat mengelola amanah umat di NU Care - LAZISNU Kabupaten Magetan.</div>
            <div class="ayat">
                <div class="arab">خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا</div>
                <small>QS. At-Taubah: 103, tentang zakat yang membersihkan dan menyucikan.</small>
            </div>
        </div>
        <div class="grid g4">
            <div class="card stat"><div>Total Program<b>{{ $stats['total_programs'] }}</b></div><i class="fas fa-seedling"></i></div>
            <div class="card stat k"><div>Form Masuk<b>{{ $stats['total_donations'] }}</b></div><i class="fas fa-envelope"></i></div>
            <div class="card stat k"><div>Menunggu Verifikasi<b>{{ $stats['pending_count'] }}</b></div><i class="fas fa-hourglass-half"></i></div>
            <div class="card stat h"><div>Donasi Terverifikasi<b>Rp {{ number_format($stats['verified_amount'], 0, ',', '.') }}</b></div><i class="fas fa-wallet"></i></div>
        </div>
        @php
            $bulanan = collect(range(5, 0))->map(function ($i) use ($donations) {
                $b = now('Asia/Jakarta')->startOfMonth()->subMonths($i);
                $total = $donations->filter(fn ($d) => $d->status === 'verified' && $d->created_at && $d->created_at->copy()->timezone('Asia/Jakarta')->format('Y-m') === $b->format('Y-m'))->sum('amount');
                return ['label' => $b->locale('id')->translatedFormat('M y'), 'total' => $total];
            });
            $puncak = max(1, $bulanan->max('total'));
            $semua = $stats['total_donations'];
            $ok = $semua - $stats['pending_count'];
            $persenOk = $semua > 0 ? round($ok / $semua * 100) : 0;
            $warna = $semua > 0 ? "conic-gradient(#007a3d 0 {$persenOk}%, #ffc107 {$persenOk}% 100%)" : '#e3ece6';
        @endphp
        <div class="grid g3">
            <div class="card"><h3>Grafik Donasi Terverifikasi (6 Bulan)</h3><div class="isi">
                <div class="grafik">
                    @foreach($bulanan as $b)
                        <div class="kolom" title="Rp {{ number_format($b['total'], 0, ',', '.') }}">
                            <small>{{ $b['total'] > 0 ? number_format($b['total'] / 1000, 0, ',', '.').' rb' : '0' }}</small>
                            <div class="batang" style="height: {{ max(2, round($b['total'] / $puncak * 150)) }}px"></div>
                            <small><b>{{ $b['label'] }}</b></small>
                        </div>
                    @endforeach
                </div>
            </div></div>
            <div class="card"><h3>Status Formulir</h3><div class="isi">
                <div class="donat" style="background: {{ $warna }}"><div><b>{{ $semua }}</b><small>formulir</small></div></div>
                <div class="legenda"><span class="pill">Terverifikasi</span><b>{{ $ok }}</b></div>
                <div class="legenda"><span class="pill k">Pending</span><b>{{ $stats['pending_count'] }}</b></div>
            </div></div>
            <div class="card"><h3>Waktu & Kalender</h3><div class="isi">
                <div class="jam"><b id="jam">--:--:--</b><small>WIB</small></div>
                <div class="kalhead"><button type="button" class="btn h" id="mundur">&lsaquo;</button><strong id="bulan"></strong><button type="button" class="btn h" id="maju">&rsaquo;</button></div>
                <div class="kal" id="kalender"></div>
            </div></div>
        </div>
        <div class="grid g2">
            <div class="card"><h3>Donatur Terbaru</h3><div class="tabel"><table>
                <tr><th>Nama</th><th>Nominal</th><th>Status</th></tr>
                @forelse($donations->take(5) as $d)
                    <tr><td>{{ $d->donor_name }}</td><td>Rp {{ number_format($d->amount, 0, ',', '.') }}</td><td><span class="pill {{ $d->status === 'verified' ? '' : 'k' }}">{{ $d->status === 'verified' ? 'Terverifikasi' : 'Pending' }}</span></td></tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada donatur masuk.</td></tr>
                @endforelse
            </table></div></div>
            <div class="card"><h3>Aksi Cepat</h3><div class="isi grid g2" style="margin:0">
                <a href="#program" class="btn">Tambah Program</a>
                <a href="#berita" class="btn k">Tulis Berita</a>
                <a href="#galeri" class="btn h">Unggah Foto</a>
                <a href="#pengaturan" class="btn">Atur Rekening & QR</a>
            </div></div>
        </div>
    </section>

    <section class="hal" id="donatur" data-judul="Data Donatur">
        <div class="card"><h3>Formulir Calon Donatur</h3>
            <div class="isi"><input type="search" id="cari" placeholder="Cari nama, nomor WA, atau jenis donasi..." style="margin:0"></div>
            <div class="tabel"><table id="tdonatur">
                <thead><tr><th>Donatur</th><th>Jenis & Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($donations as $d)
                    @php $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $d->whatsapp)); @endphp
                    <tr>
                        <td><strong>{{ $d->donor_name }}</strong><br><a href="https://wa.me/{{ $wa }}" target="_blank">{{ $d->whatsapp }}</a></td>
                        <td>{{ $d->donation_types }}<br><strong>Rp {{ number_format($d->amount, 0, ',', '.') }}</strong></td>
                        <td><span class="pill {{ $d->status === 'verified' ? '' : 'k' }}">{{ $d->status === 'verified' ? 'Terverifikasi' : 'Pending' }}</span></td>
                        <td>@if($d->status !== 'verified')<form method="POST" action="{{ route('admin.donations.verify', $d->id) }}" class="satu">@csrf @method('PATCH')<button class="btn">Verifikasi</button></form>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Belum ada formulir donatur masuk.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </section>

    <section class="hal" id="program" data-judul="Program Donasi">
        <div class="grid g2">
            <div class="card"><h3>Tambah Program</h3><div class="isi">
                <form method="POST" action="{{ route('admin.programs.store') }}" enctype="multipart/form-data">@csrf
                    <label>Pilar Program</label>
                    <select name="pilar_code" required>
                        <option value="kemanusiaan">NU Peduli Kemanusiaan</option><option value="cerdas">NU Cerdas</option><option value="sehat">NU Sehat</option><option value="berdaya">NU Berdaya</option><option value="hijau">NU Hijau / Pangan</option>
                    </select>
                    <label>Judul Program</label><input name="title" required>
                    <label>Indikator Manfaat</label><input name="indicator" required>
                    <label>Deskripsi</label><textarea name="description" rows="3" required></textarea>
                    <label>Target (Rp)</label><input type="number" name="target_amount" value="50000000" required>
                    <label>Terkumpul (Rp)</label><input type="number" name="collected_amount" value="0" required>
                    <label>Gambar</label><input type="file" name="image" accept="image/*">
                    <button class="btn">Simpan Program</button>
                </form>
            </div></div>
            <div class="card"><h3>Daftar Program Aktif</h3><div class="tabel"><table>
                <tr><th>Gambar</th><th>Program</th><th>Aksi</th></tr>
                @forelse($programs as $p)
                    @php $persen = $p->target_amount > 0 ? min(100, round($p->collected_amount / $p->target_amount * 100)) : 0; @endphp
                    <tr>
                        <td>@if($p->image)<img class="thumb" src="{{ asset('storage/'.$p->image) }}" alt="">@else - @endif</td>
                        <td><strong>{{ $p->title }}</strong><div class="bar"><i style="width:{{ $persen }}%"></i></div><small>Rp {{ number_format($p->collected_amount, 0, ',', '.') }} ({{ $persen }}%)</small>
                            @if(\Illuminate\Support\Facades\Route::has('admin.programs.ubah'))
                            <details><summary>Ubah</summary>
                                <form method="POST" action="{{ route('admin.programs.ubah', $p->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                    <input name="title" value="{{ $p->title }}" required><input name="indicator" value="{{ $p->indicator }}" required>
                                    <input type="number" name="target_amount" value="{{ (int) $p->target_amount }}" required><input type="number" name="collected_amount" value="{{ (int) $p->collected_amount }}" required>
                                    <input type="file" name="image" accept="image/*"><button class="btn">Simpan</button>
                                </form>
                            </details>
                            @endif
                        </td>
                        <td><form method="POST" action="{{ route('admin.programs.destroy', $p->id) }}" onsubmit="return confirm('Hapus program ini?')" class="satu">@csrf @method('DELETE')<button class="btn m">Hapus</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada program.</td></tr>
                @endforelse
            </table></div></div>
        </div>
    </section>

    <section class="hal" id="laporan" data-judul="Laporan Donasi">
        <div class="card"><h3>Rekap per Jenis Donasi</h3><div class="tabel"><table>
            <tr><th>Jenis</th><th>Jumlah Form</th><th>Terverifikasi</th><th>Pending</th></tr>
            @forelse($donations->groupBy('donation_types') as $tipe => $list)
                <tr><td>{{ $tipe }}</td><td>{{ $list->count() }}</td><td>Rp {{ number_format($list->where('status', 'verified')->sum('amount'), 0, ',', '.') }}</td><td>Rp {{ number_format($list->where('status', 'pending')->sum('amount'), 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="4" class="kosong">Belum ada data untuk dilaporkan.</td></tr>
            @endforelse
        </table></div><div class="isi"><button class="btn k" type="button" onclick="window.print()">Cetak Laporan</button></div></div>
    </section>

    @foreach($jenis as $key => $j)
    <section class="hal" id="{{ $key }}" data-judul="{{ $j[0] }}">
        @if(!$siap)
            <div class="alert m">Menu ini belum aktif. Salin file Model, Controller, dan migration, tambahkan route, lalu jalankan <b>php artisan migrate</b>.</div>
        @else
        <div class="grid g2">
            <div class="card"><h3>Tambah {{ $j[0] }}</h3><div class="isi">
                <form method="POST" action="{{ route('admin.contents.store') }}" enctype="multipart/form-data">@csrf
                    <input type="hidden" name="type" value="{{ $key }}">
                    <label>{{ $j[2] }}</label><input name="title" required>
                    <label>{{ $j[3] }}</label><input name="subtitle">
                    <label>Isi / Deskripsi</label><textarea name="body" rows="4"></textarea>
                    <label>Foto (maks. 2 MB)</label><input type="file" name="image" accept="image/*">
                    <button class="btn">Simpan</button>
                </form>
            </div></div>
            <div class="card"><h3>Daftar {{ $j[0] }}</h3><div class="tabel"><table>
                <tr><th>Foto</th><th>Isi</th><th>Aksi</th></tr>
                @forelse($contents->get($key, collect()) as $c)
                    <tr>
                        <td>@if($c->image)<img class="thumb" src="{{ asset('storage/'.$c->image) }}" alt="">@else - @endif</td>
                        <td><strong>{{ $c->title }}</strong><br><small>{{ $c->subtitle }}</small>
                            <details><summary>Ubah</summary>
                                <form method="POST" action="{{ route('admin.contents.update', $c->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                    <input type="hidden" name="type" value="{{ $key }}">
                                    <input name="title" value="{{ $c->title }}" required><input name="subtitle" value="{{ $c->subtitle }}">
                                    <textarea name="body" rows="3">{{ $c->body }}</textarea><input type="file" name="image" accept="image/*">
                                    <button class="btn">Simpan</button>
                                </form>
                            </details>
                        </td>
                        <td><form method="POST" action="{{ route('admin.contents.destroy', $c->id) }}" onsubmit="return confirm('Hapus data ini?')" class="satu">@csrf @method('DELETE')<button class="btn m">Hapus</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada data.</td></tr>
                @endforelse
            </table></div></div>
        </div>
        @endif
    </section>
    @endforeach

    <section class="hal" id="pengaturan" data-judul="Pengaturan Lembaga">
        <div class="card"><h3>Gambar, Rekening & Kontak</h3><div class="isi">
            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">@csrf
                <div class="grid g2">
                    <div>
                        @foreach(['hero_image' => 'Gambar Banner Hero', 'logo_image' => 'Logo Lembaga', 'qr_image' => 'QR Code Donasi'] as $f => $l)
                            <label>{{ $l }}</label><input type="file" name="{{ $f }}" accept="image/*">
                            @if($setting->$f)<img class="thumb" src="{{ asset('storage/'.$setting->$f) }}" alt="{{ $l }}">@endif
                        @endforeach
                    </div>
                    <div>
                        <label>Rekening BRI</label><input name="bri_account" value="{{ $setting->bri_account }}" required>
                        <label>Rekening BSI</label><input name="bsi_account" value="{{ $setting->bsi_account }}" required>
                        <label>CP Hanif</label><input name="cp_hanif" value="{{ $setting->cp_hanif }}" required>
                        <label>CP Nur Kholis</label><input name="cp_kholis" value="{{ $setting->cp_kholis }}" required>
                        <label>Alamat Sekretariat</label><input name="secretariat" value="{{ $setting->secretariat ?? 'Jl. MT Haryono Permai IX, No. 09 Kab. Magetan, 63311, Jawa Timur' }}">
                    </div>
                </div>
                <button class="btn k">Simpan Pengaturan</button>
            </form>
        </div></div>
    </section>
</main>

<script>
const halaman = [...document.querySelectorAll('.hal')];
function buka() {
    let id = location.hash.slice(1);
    if (!id) { try { id = sessionStorage.getItem('hal') || ''; } catch (e) {} }
    const aktif = halaman.find(h => h.id === id) || halaman[0];
    halaman.forEach(h => h.classList.toggle('aktif', h === aktif));
    document.querySelectorAll('.grup a').forEach(a => a.classList.toggle('aktif', a.hash === '#' + aktif.id));
    document.getElementById('judul').textContent = aktif.dataset.judul;
    document.getElementById('side').classList.remove('buka');
    try { sessionStorage.setItem('hal', aktif.id); } catch (e) {}
    window.scrollTo(0, 0);
    setTimeout(() => window.scrollTo(0, 0), 0);
}
window.addEventListener('hashchange', buka);
buka();
document.getElementById('toggle').onclick = () => document.getElementById('side').classList.toggle('buka');
document.getElementById('cari').oninput = e => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('#tdonatur tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
};
const kini = new Date(), opsi = { day: 'numeric', month: 'long', year: 'numeric' };
document.getElementById('tanggal').textContent =
    kini.toLocaleDateString('id-ID', { weekday: 'long', ...opsi }) + ' • ' +
    new Intl.DateTimeFormat('id-ID-u-ca-islamic-umalqura', opsi).format(kini);

const wib = () => new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
function detak() {
    document.getElementById('jam').textContent = [wib().getHours(), wib().getMinutes(), wib().getSeconds()].map(n => String(n).padStart(2, '0')).join(':');
}
detak();
setInterval(detak, 1000);

let lihat = new Date(wib().getFullYear(), wib().getMonth(), 1);
function kalender() {
    const y = lihat.getFullYear(), m = lihat.getMonth(), kinian = wib();
    document.getElementById('bulan').textContent = lihat.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    let html = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].map(h => '<span class="h">' + h + '</span>').join('');
    html += '<span></span>'.repeat(new Date(y, m, 1).getDay());
    for (let t = 1; t <= new Date(y, m + 1, 0).getDate(); t++) {
        const ini = t === kinian.getDate() && m === kinian.getMonth() && y === kinian.getFullYear();
        const jumat = new Date(y, m, t).getDay() === 5;
        html += '<span class="' + (ini ? 'ini' : jumat ? 'jumat' : '') + '">' + t + '</span>';
    }
    document.getElementById('kalender').innerHTML = html;
}
kalender();
document.getElementById('mundur').onclick = () => { lihat.setMonth(lihat.getMonth() - 1); kalender(); };
document.getElementById('maju').onclick = () => { lihat.setMonth(lihat.getMonth() + 1); kalender(); };
</script>
</body>
</html>