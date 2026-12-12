<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan-Donasi-LAZISNU-Magetan-{{ now('Asia/Jakarta')->format('d-m-Y_H-i-s') }}</title>
<style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 11px;
        color: #14231b;
        background: #fff;
        padding: 20px;
    }

    /* TOOLBAR LAYAR */
    .toolbar { display: flex; justify-content: flex-end; gap: 8px; margin-bottom: 16px; }
    .btn { padding: 8px 16px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 12px; }
    .btn-hijau { background: #0b6b3a; color: #fff; }
    .btn-hijau:hover { background: #095a31; }
    .btn-abu { background: #e4e9e6; color: #14231b; }

    /* KOP SURAT RESMI */
    .kop-wrapper {
        border-bottom: 3.5px solid #0b6b3a;
        padding-bottom: 3px;
        margin-bottom: 16px;
    }
    .kop {
        display: flex;
        align-items: center;
        gap: 16px;
        border-bottom: 1.5px solid #d4a72c;
        padding-bottom: 12px;
    }
    .kop-logo {
        flex: none;
        width: 82px;
        text-align: center;
    }
    .kop-logo img {
        height: 70px;
        width: auto;
        object-fit: contain;
    }
    .kop-teks {
        flex: 1;
        text-align: center;
        padding-right: 40px;
    }
    .kop-teks .induk {
        font-size: 11.5px;
        font-weight: 700;
        color: #14231b;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .kop-teks .lembaga {
        font-size: 18px;
        font-weight: 800;
        color: #0b6b3a;
        letter-spacing: .04em;
        margin: 2px 0;
        text-transform: uppercase;
    }
    .kop-teks .sub {
        font-size: 11px;
        font-weight: 600;
        color: #8a6508;
        margin-bottom: 4px;
    }
    .kop-teks .alamat {
        font-size: 10px;
        color: #42524a;
        line-height: 1.45;
    }

    /* JUDUL DOKUMEN */
    .judul-dokumen {
        text-align: center;
        margin-bottom: 14px;
    }
    .judul-dokumen h3 {
        font-size: 13.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #14231b;
        text-decoration: underline;
        text-underline-offset: 4px;
    }
    .judul-dokumen p {
        font-size: 10px;
        color: #5c6b63;
        margin-top: 6px;
    }

    /* RINGKASAN */
    .ringkasan { display: flex; gap: 10px; margin-bottom: 14px; }
    .box { flex: 1; border: 1px solid #9aa8a0; border-radius: 6px; padding: 8px 12px; background: #f4f7f5; }
    .box.hijau { background: #e3f3ea; border-color: #0b6b3a; }
    .box span { display: block; font-size: 9.5px; color: #42524a; text-transform: uppercase; font-weight: 700; }
    .box strong { font-size: 13px; color: #14231b; }
    .box.hijau strong { color: #0b6b3a; }

    /* TABEL DATA */
    table {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #0b6b3a;
    }
    th {
        background-color: #0b6b3a !important;
        color: #ffffff !important;
        text-align: left;
        padding: 8px 9px;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        border: 1px solid #095a31;
    }
    td {
        padding: 7px 9px;
        border: 1px solid #7d8f85;
        vertical-align: top;
        color: #14231b;
    }
    tr:nth-child(even) td { background-color: #f4f8f6 !important; }
    tr.total td {
        background-color: #dff0e6 !important;
        font-weight: 800;
        border-top: 2px solid #0b6b3a;
        border-bottom: 1.5px solid #0b6b3a;
    }
    .nw { white-space: nowrap; }

    /* FOOTER & TANDA TANGAN */
    .bawah {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-top: 18px;
        page-break-inside: avoid;
    }
    .rekening-info {
        font-size: 9.5px;
        color: #42524a;
        background: #f4f7f5;
        border: 1px solid #9aa8a0;
        border-radius: 6px;
        padding: 8px 12px;
        line-height: 1.5;
    }
    .ttd {
        text-align: center;
        width: 240px;
        font-size: 10.5px;
    }
    .ttd .jabatan { font-weight: 700; margin-top: 2px; }
    .ttd .ruang-ttd { height: 54px; }
    .ttd .nama-pejabat { font-weight: 800; text-decoration: underline; }

    @media print {
        body { padding: 0; }
        .no-print { display: none !important; }
    }
</style>
</head>
<body>
@php
    $waktuCetak  = now('Asia/Jakarta');
    $kodeLaporan = 'LAP-LZN-' . $waktuCetak->format('Ymd-His');
@endphp

    <div class="toolbar no-print">
        <button class="btn btn-hijau" onclick="jalankanCetak()">Simpan PDF / Cetak</button>
        <button class="btn btn-abu" onclick="window.close()">Tutup</button>
    </div>

    <!-- KOP SURAT RESMI -->
    <div class="kop-wrapper">
        <div class="kop">
            <div class="kop-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo LAZISNU PCNU Magetan">
                @endif
            </div>
            <div class="kop-teks">
                <div class="induk">Pengurus Cabang Nahdlatul Ulama Kabupaten Magetan</div>
                <div class="lembaga">NU Care - LAZISNU PCNU Magetan</div>
                <div class="sub">Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama</div>
                <div class="alamat">
                    Sekretariat: Jl. MT. Haryono No. 09, Kabupaten Magetan, Jawa Timur<br>
                    Layanan &amp; Konfirmasi: 0852-3605-0798 / +62 857-7835-3742 &bull; Instagram: @lazisnu.pcnumagetan
                </div>
            </div>
        </div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-dokumen">
        <h3>Laporan Rekapitulasi &amp; Rincian Data Donasi</h3>
        <p>
            Kode Laporan: <strong>{{ $kodeLaporan }}</strong> &bull;
            Dicetak: {{ $waktuCetak->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB &bull;
            Total: {{ $donations->count() }} Form Donasi
        </p>
    </div>

    <!-- KARTU RINGKASAN -->
    <div class="ringkasan">
        <div class="box"><span>Total Form Masuk</span><strong>{{ $donations->count() }} Form</strong></div>
        <div class="box hijau"><span>Total Terverifikasi</span><strong>Rp {{ number_format($donations->where('status', 'verified')->sum('amount'), 0, ',', '.') }}</strong></div>
        <div class="box"><span>Total Pending</span><strong>Rp {{ number_format($donations->where('status', 'pending')->sum('amount'), 0, ',', '.') }}</strong></div>
        <div class="box"><span>Form Ditolak</span><strong>{{ $donations->where('status', 'rejected')->count() }} Form</strong></div>
    </div>

    <!-- TABEL SEMUA DATA -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Donatur</th>
                <th>No WhatsApp</th>
                <th>Jenis</th>
                <th>Program</th>
                <th>Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="nw">{{ $d->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td class="nw">{{ $d->donation_code }}</td>
                <td>
                    <strong>{{ $d->donor_name }}</strong>
                    @if($d->address)<br><small style="color:#42524a">{{ $d->address }}</small>@endif
                </td>
                <td class="nw">{{ $d->whatsapp }}</td>
                <td>{{ $d->donation_types ?: '-' }}</td>
                <td>{{ $d->program?->title ?? $d->program_name ?? '-' }}</td>
                <td class="nw"><strong>Rp {{ number_format($d->amount, 0, ',', '.') }}</strong></td>
                <td class="nw">{{ $d->status_label }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;padding:20px">Belum ada data donasi.</td></tr>
            @endforelse
            <tr class="total">
                <td colspan="7" style="text-align:right">TOTAL NOMINAL SEMUA DATA</td>
                <td colspan="2" class="nw">Rp {{ number_format($donations->sum('amount'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- KETERANGAN REKENING & TANDA TANGAN -->
    <div class="bawah">
        <div class="rekening-info">
            <strong>Rekening Resmi Donasi ZIS:</strong><br>
            &bull; BRI: 0049-01-016226-53-3 a.n. LAZISNU MAGETAN<br>
            &bull; BSI: 7776 5556 51 a.n. LAZISNU MAGETAN
        </div>
        <div class="ttd">
            <div>Magetan, {{ $waktuCetak->locale('id')->translatedFormat('d F Y') }}</div>
            <div class="jabatan">Pengurus Cabang LAZISNU Magetan</div>
            <div class="ruang-ttd"></div>
            <div class="nama-pejabat">Hanif Nur Azis</div>
            <div>Ketua PC LAZISNU Magetan</div>
        </div>
    </div>

    <script>
        function jalankanCetak() {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const tgl = `${pad(now.getDate())}-${pad(now.getMonth() + 1)}-${now.getFullYear()}_${pad(now.getHours())}-${pad(now.getMinutes())}-${pad(now.getSeconds())}`;
            document.title = 'Laporan-Donasi-LAZISNU-Magetan-' + tgl;
            window.print();
        }

        window.addEventListener('load', function () {
            setTimeout(jalankanCetak, 350);
        });
    </script>
</body>
</html>