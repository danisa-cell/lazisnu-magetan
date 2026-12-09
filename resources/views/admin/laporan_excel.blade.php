<!DOCTYPE html>
<html lang="id" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11pt; }
    table { border-collapse: collapse; width: 100%; }
    th { background-color: #0b6b3a; color: #ffffff; font-weight: bold; border: 1px solid #000000; padding: 8px; text-align: left; }
    td { border: 1px solid #cccccc; padding: 6px 8px; vertical-align: middle; }
    .teks { mso-number-format: "\@"; }
    .angka { mso-number-format: "#,##0"; text-align: right; }
    .total td { background-color: #eaf4ee; font-weight: bold; border-top: 2px solid #0b6b3a; }
    .no-border td { border: none; }
</style>
</head>
<body>
    <table>
        <tr class="no-border">
            <td rowspan="4" style="width:85px; text-align:center; vertical-align:middle;">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" width="68" height="68" alt="Logo LAZISNU">
                @endif
            </td>
            <td colspan="9" style="font-size:10pt; font-weight:bold; color:#14231b;">
                PENGURUS CABANG NAHDLATUL ULAMA KABUPATEN MAGETAN
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="9" style="font-size:14pt; font-weight:bold; color:#0b6b3a;">
                NU CARE - LAZISNU PCNU MAGETAN
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="9" style="font-size:9.5pt; color:#42524a;">
                Sekretariat: Jl. MT. Haryono No. 09, Kab. Magetan, Jawa Timur | Telp/WA: 0852-3605-0798 / +62 857-7835-3742 | IG: @lazisnu.pcnumagetan
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="9" style="font-size:9.5pt; color:#555555; border-bottom: 2px solid #0b6b3a;">
                Laporan Semua Data Donasi &bull; Dicetak pada: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Data: {{ $donations->count() }} Form
            </td>
        </tr>
        <tr class="no-border"><td colspan="10">&nbsp;</td></tr>

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Donasi</th>
                <th>Nama Donatur</th>
                <th>Alamat</th>
                <th>No WhatsApp</th>
                <th>Jenis Donasi</th>
                <th>Program</th>
                <th>Nominal (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donations as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="teks">{{ $d->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td class="teks">{{ $d->donation_code }}</td>
                <td>{{ $d->donor_name }}</td>
                <td>{{ $d->address ?? '-' }}</td>
                <td class="teks">{{ $d->whatsapp }}</td>
                <td>{{ $d->donation_types ?: '-' }}</td>
                <td>{{ $d->program?->title ?? $d->program_name ?? '-' }}</td>
                <td class="angka">{{ $d->amount }}</td>
                <td>{{ $d->status_label }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="8" style="text-align:right;">TOTAL NOMINAL SEMUA DATA</td>
                <td class="angka">{{ $donations->sum('amount') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>