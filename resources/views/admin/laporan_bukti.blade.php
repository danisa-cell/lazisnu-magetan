<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti-Donasi-{{ $donation->donation_code }}-{{ now('Asia/Jakarta')->format('d-m-Y_H-i') }}</title>
<style>
    @page { size: A4 portrait; margin: 14mm; }
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 12px;
        color: #14231b;
        background: #f4f6f5;
        padding: 24px;
    }

    /* TOOLBAR LAYAR */
    .toolbar {
        max-width: 740px;
        margin: 0 auto 14px;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .btn { padding: 8px 16px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 12px; }
    .btn-hijau { background: #0b6b3a; color: #fff; }
    .btn-hijau:hover { background: #095a31; }
    .btn-abu { background: #e4e9e6; color: #14231b; }

    /* LEMBAR KWITANSI */
    .lembar {
        max-width: 740px;
        margin: 0 auto;
        background: #fff;
        border: 1.5px solid #0b6b3a;
        border-radius: 8px;
        padding: 26px 30px;
    }

    /* KOP SURAT RESMI */
    .kop-wrapper {
        border-bottom: 3.5px solid #0b6b3a;
        padding-bottom: 3px;
        margin-bottom: 18px;
    }
    .kop {
        display: flex;
        align-items: center;
        gap: 14px;
        border-bottom: 1.5px solid #d4a72c;
        padding-bottom: 12px;
    }
    .kop-logo { flex: none; width: 76px; text-align: center; }
    .kop-logo img { height: 66px; width: auto; object-fit: contain; }
    .kop-teks { flex: 1; text-align: center; padding-right: 24px; }
    .kop-teks .induk { font-size: 11px; font-weight: 700; color: #14231b; letter-spacing: .05em; text-transform: uppercase; }
    .kop-teks .lembaga { font-size: 17px; font-weight: 800; color: #0b6b3a; letter-spacing: .04em; margin: 2px 0; text-transform: uppercase; }
    .kop-teks .sub { font-size: 10.5px; font-weight: 600; color: #8a6508; margin-bottom: 4px; }
    .kop-teks .alamat { font-size: 9.5px; color: #42524a; line-height: 1.45; }

    /* JUDUL & STATUS */
    .header-bukti {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 18px;
        gap: 12px;
    }
    .header-bukti h3 {
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        color: #0b6b3a;
        letter-spacing: .03em;
    }
    .header-bukti .kode {
        font-size: 11.5px;
        color: #42524a;
        margin-top: 3px;
    }
    .stempel {
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .06em;
        border: 1.5px solid #0b6b3a;
        background: #e3f3ea !important;
        color: #0b6b3a !important;
    }
    .stempel.pending {
        border-color: #bf9421;
        background: #fbf3dc !important;
        color: #8a6508 !important;
    }
    .stempel.rejected {
        border-color: #b42318;
        background: #fdecea !important;
        color: #b42318 !important;
    }

    /* TABEL RINCIAN BUKTI */
    table.detail {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 16px;
    }
    table.detail td {
        padding: 9px 12px;
        border: 1px solid #9aa8a0;
        vertical-align: top;
    }
    table.detail td.label {
        width: 34%;
        background: #f4f8f6 !important;
        font-weight: 700;
        color: #2c3e35;
    }

    /* KOTAK NOMINAL */
    .nominal-box {
        background: #eaf4ee !important;
        border: 1.5px solid #0b6b3a;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
    }
    .nominal-box .angka {
        font-size: 18px;
        font-weight: 800;
        color: #0b6b3a;
        white-space: nowrap;
    }
    .nominal-box .terbilang {
        font-size: 11px;
        color: #14231b;
        font-style: italic;
        text-align: right;
    }

    /* DOA & CATATAN */
    .doa {
        background: #fbf8ef !important;
        border-left: 3.5px solid #d4a72c;
        padding: 10px 14px;
        font-size: 11px;
        color: #3d3522;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    /* FOOTER TANDA TANGAN */
    .bawah {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-top: 10px;
    }
    .rekening {
        font-size: 10px;
        color: #42524a;
        line-height: 1.55;
    }
    .ttd {
        text-align: center;
        width: 230px;
        font-size: 11px;
    }
    .ttd .jabatan { font-weight: 700; margin-top: 2px; }
    .ttd .ruang { height: 56px; }
    .ttd .nama { font-weight: 800; text-decoration: underline; }

    @media print {
        body { background: #fff; padding: 0; }
        .no-print { display: none !important; }
        .lembar { border: 1.5px solid #0b6b3a; max-width: none; }
    }
</style>
</head>
<body>
@php
    if (!function_exists('terbilangRupiah')) {
        function terbilangRupiah($angka) {
            $angka = abs((int) $angka);
            $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
            if ($angka < 12) return ' ' . $baca[$angka];
            if ($angka < 20) return terbilangRupiah($angka - 10) . ' Belas';
            if ($angka < 100) return terbilangRupiah(intdiv($angka, 10)) . ' Puluh' . terbilangRupiah($angka % 10);
            if ($angka < 200) return ' Seratus' . terbilangRupiah($angka - 100);
            if ($angka < 1000) return terbilangRupiah(intdiv($angka, 100)) . ' Ratus' . terbilangRupiah($angka % 100);
            if ($angka < 2000) return ' Seribu' . terbilangRupiah($angka - 1000);
            if ($angka < 1000000) return terbilangRupiah(intdiv($angka, 1000)) . ' Ribu' . terbilangRupiah($angka % 1000);
            if ($angka < 1000000000) return terbilangRupiah(intdiv($angka, 1000000)) . ' Juta' . terbilangRupiah($angka % 1000000);
            if ($angka < 1000000000000) return terbilangRupiah(intdiv($angka, 1000000000)) . ' Miliar' . terbilangRupiah($angka % 1000000000);
            return '';
        }
    }
    $terbilang = $donation->amount > 0 ? trim(terbilangRupiah($donation->amount)) . ' Rupiah' : 'Nol Rupiah';
@endphp

    <div class="toolbar no-print">
        <button class="btn btn-hijau" onclick="jalankanCetak()">Simpan PDF / Cetak Bukti</button>
        <button class="btn btn-abu" onclick="window.close()">Tutup</button>
    </div>

    <div class="lembar">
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

        <!-- JUDUL & STATUS -->
        <div class="header-bukti">
            <div>
                <h3>Tanda Bukti Penerimaan Donasi (ZIS)</h3>
                <div class="kode">No. Transaksi: <strong>{{ $donation->donation_code }}</strong></div>
            </div>
            <div class="stempel {{ $donation->status }}">
                {{ $donation->status_label }}
            </div>
        </div>

        <!-- TABEL IDENTITAS & RINCIAN DONASI -->
        <table class="detail">
            <tr>
                <td class="label">Tanggal &amp; Waktu Donasi</td>
                <td>{{ $donation->created_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Nama Lengkap Donatur</td>
                <td><strong>{{ $donation->donor_name }}</strong></td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>{{ $donation->address ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">No. WhatsApp / Telepon</td>
                <td>{{ $donation->whatsapp }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Donasi</td>
                <td><strong>{{ $donation->donation_types ?: '-' }}</strong></td>
            </tr>
            <tr>
                <td class="label">Program Penyaluran</td>
                <td>{{ $donation->program?->title ?? $donation->program_name ?? '-' }}</td>
            </tr>
            @if($donation->status === 'verified' && $donation->verified_at)
            <tr>
                <td class="label">Waktu Verifikasi</td>
                <td>{{ $donation->verified_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB {{ $donation->verifier ? 'oleh ' . $donation->verifier->name : '' }}</td>
            </tr>
            @endif
            @if($donation->status === 'rejected' && $donation->rejection_note)
            <tr>
                <td class="label">Keterangan Penolakan</td>
                <td style="color:#b42318">{{ $donation->rejection_note }}</td>
            </tr>
            @endif
        </table>

        <!-- KOTAK NOMINAL -->
        <div class="nominal-box">
            <div>
                <div style="font-size:10px;font-weight:700;color:#42524a;text-transform:uppercase">Jumlah Nominal Donasi</div>
                <div class="angka">Rp {{ number_format($donation->amount, 0, ',', '.') }}</div>
            </div>
            <div class="terbilang">
                Terbilang:<br>
                <strong>"{{ $terbilang }}"</strong>
            </div>
        </div>

        <!-- DOA PENERIMAAN ZIS -->
        <div class="doa">
            <em>"Ajarakallahu fiima a'thaita wa baraka fiima abqaita wa ja'alahu laka thahuran."</em><br>
            Semoga Allah SWT memberikan pahala atas apa yang telah ditunaikan, memberkahi harta yang masih tersisa, serta menjadikannya pembersih jiwa dan harta bagi Bapak/Ibu/Saudara <strong>{{ $donation->donor_name }}</strong>.
        </div>

        <!-- FOOTER REKENING & TANDA TANGAN -->
        <div class="bawah">
            <div class="rekening">
                <strong>Rekening Resmi NU Care-LAZISNU Magetan:</strong><br>
                &bull; BRI: 0049-01-016226-53-3 a.n. LAZISNU MAGETAN<br>
                &bull; BSI: 7776 5556 51 a.n. LAZISNU MAGETAN<br>
                <span style="font-size:9px;color:#6c7b73">Dokumen ini dicetak secara sah melalui sistem administrasi LAZISNU PCNU Magetan.</span>
            </div>
            <div class="ttd">
                <div>Magetan, {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</div>
                <div class="jabatan">Pengurus Cabang LAZISNU Magetan</div>
                <div class="ruang"></div>
                <div class="nama">Hanif Nur Azis</div>
                <div>Ketua PC LAZISNU Magetan</div>
            </div>
        </div>
    </div>

    <script>
        function jalankanCetak() {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const tgl = `${pad(now.getDate())}-${pad(now.getMonth() + 1)}-${now.getFullYear()}_${pad(now.getHours())}-${pad(now.getMinutes())}`;
            document.title = 'Bukti-Donasi-{{ $donation->donation_code }}-' + tgl;
            window.print();
        }

        window.addEventListener('load', function () {
            setTimeout(jalankanCetak, 350);
        });
    </script>
</body>
</html>