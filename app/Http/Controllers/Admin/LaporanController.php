<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use ZipArchive;

class LaporanController extends Controller
{
    private const JENIS = ['Zakat Mal', 'Infak', 'Sedekah', 'Koin NU'];

    public function index(Request $request)
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'status' => 'nullable|in:pending,verified,rejected',
        ]);

        $query = Donation::with('program')->latest();

        if ($request->filled('dari'))   $query->whereDate('created_at', '>=', $request->dari);
        if ($request->filled('sampai')) $query->whereDate('created_at', '<=', $request->sampai);
        if ($request->filled('status')) $query->where('status', $request->status);

        $donations = $query->get();

        $rekap = collect(self::JENIS)->map(function ($jenis) use ($donations) {
            $list = $donations->filter(fn ($d) => str_contains(mb_strtolower($d->donation_types ?? ''), mb_strtolower($jenis)));
            return [
                'jenis'         => $jenis,
                'jumlah'        => $list->count(),
                'terverifikasi' => $list->where('status', 'verified')->sum('amount'),
                'pending'       => $list->where('status', 'pending')->sum('amount'),
                'ditolak'       => $list->where('status', 'rejected')->count(),
            ];
        });

        $total = [
            'jumlah'        => $donations->count(),
            'terverifikasi' => $donations->where('status', 'verified')->sum('amount'),
            'pending'       => $donations->where('status', 'pending')->sum('amount'),
            'ditolak'       => $donations->where('status', 'rejected')->count(),
        ];

        return view('admin.laporan', compact('donations', 'rekap', 'total'));
    }

    public function exportPdf()
    {
        $donations  = Donation::with('program')->latest()->get();
        $logoBase64 = $this->getLogoBase64();

        return view('admin.laporan_pdf', compact('donations', 'logoBase64'));
    }

    public function exportExcel()
    {
        $donations = Donation::with('program')->latest()->get();
        $waktu     = now('Asia/Jakarta');
        $filename  = 'Laporan-Donasi-LAZISNU-Magetan-' . $waktu->format('d-m-Y_H-i') . '.xlsx';
        $tempFile  = $this->generateNativeXlsx($donations, $waktu);

        return response()
            ->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    public function cetakBukti(Donation $donation)
    {
        $donation->load(['program', 'verifier']);
        $logoBase64 = $this->getLogoBase64();

        return view('admin.laporan_bukti', compact('donation', 'logoBase64'));
    }

    private function getLogoPath(): ?string
    {
        $path = file_exists(public_path('images/logo1.png'))
            ? public_path('images/logo1.png')
            : public_path('images/logo.png');

        return file_exists($path) ? $path : null;
    }

    private function getLogoBase64(): ?string
    {
        $path = $this->getLogoPath();
        if (!$path) {
            return null;
        }

        $mime = function_exists('mime_content_type')
            ? (mime_content_type($path) ?: 'image/png')
            : 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    private function generateNativeXlsx($donations, $waktu): string
    {
        $esc = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $logoPath = $this->getLogoPath();
        $hasLogo  = $logoPath !== null;
        $logoExt  = $hasLogo ? strtolower(pathinfo($logoPath, PATHINFO_EXTENSION) ?: 'png') : 'png';
        if (!in_array($logoExt, ['png', 'jpg', 'jpeg'], true)) {
            $logoExt = 'png';
        }

        // Hitung ukuran proporsional logo (tinggi 70px, lebar maks 155px)
        $logoW = 140;
        $logoH = 70;
        if ($hasLogo && ($imgInfo = @getimagesize($logoPath))) {
            [$origW, $origH] = $imgInfo;
            if ($origW > 0 && $origH > 0) {
                $logoH = 70;
                $logoW = (int) round($logoH * ($origW / $origH));
                if ($logoW > 155) {
                    $logoW = 155;
                    $logoH = (int) round($logoW * ($origH / $origW));
                }
            }
        }
        $cx = $logoW * 9525;
        $cy = $logoH * 9525;
        // Pusatkan logo di area kolom A+B (~182px) dan baris 1-4 (~92px)
        $colOff = max(0, (int) round(((182 - $logoW) / 2) * 9525));
        $rowOff = max(0, (int) round(((92 - $logoH) / 2) * 9525));

        $inlineCell = fn (string $ref, int $style, string $val) =>
            '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t>' . $esc($val) . '</t></is></c>';
        $numCell = fn (string $ref, int $style, int|float $val) =>
            '<c r="' . $ref . '" s="' . $style . '"><v>' . $val . '</v></c>';
        $emptyRow = function (int $r, int $style, array $cols) {
            $cells = '';
            foreach ($cols as $c) {
                $cells .= '<c r="' . $c . $r . '" s="' . $style . '"/>';
            }
            return $cells;
        };

        $rowsXml = '';
        $merges  = [];

        // === KOP SURAT RESMI (Baris 1 - 4) ===
        $rowsXml .= '<row r="1" ht="22" customHeight="1">'
            . '<c r="A1" s="5"/><c r="B1" s="5"/>'
            . $inlineCell('C1', 1, 'PENGURUS CABANG NAHDLATUL ULAMA KABUPATEN MAGETAN')
            . $emptyRow(1, 1, ['D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';

        $rowsXml .= '<row r="2" ht="28" customHeight="1">'
            . '<c r="A2" s="5"/><c r="B2" s="5"/>'
            . $inlineCell('C2', 2, 'NU CARE - LAZISNU PCNU MAGETAN')
            . $emptyRow(2, 2, ['D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';

        $rowsXml .= '<row r="3" ht="20" customHeight="1">'
            . '<c r="A3" s="5"/><c r="B3" s="5"/>'
            . $inlineCell('C3', 3, 'Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama')
            . $emptyRow(3, 3, ['D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';

        $rowsXml .= '<row r="4" ht="22" customHeight="1">'
            . '<c r="A4" s="5"/><c r="B4" s="5"/>'
            . $inlineCell('C4', 4, 'Sekretariat: Jl. MT. Haryono No. 09, Kab. Magetan, Jawa Timur | Telp/WA: 0852-3605-0798 / +62 857-7835-3742 | IG: @lazisnu.pcnumagetan')
            . $emptyRow(4, 4, ['D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';

        $merges[] = 'A1:B4';
        $merges[] = 'C1:J1';
        $merges[] = 'C2:J2';
        $merges[] = 'C3:J3';
        $merges[] = 'C4:J4';

        // === SPASI & JUDUL DOKUMEN (Baris 5 - 8) ===
        $rowsXml .= '<row r="5" ht="14" customHeight="1"/>';

        $rowsXml .= '<row r="6" ht="24" customHeight="1">'
            . $inlineCell('A6', 6, 'LAPORAN REKAPITULASI & RINCIAN DATA DONASI')
            . $emptyRow(6, 6, ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';
        $merges[] = 'A6:J6';

        $rowsXml .= '<row r="7" ht="20" customHeight="1">'
            . $inlineCell('A7', 7, 'Dicetak pada: ' . $waktu->locale('id')->translatedFormat('l, d F Y • H:i') . ' WIB  |  Total Keseluruhan: ' . $donations->count() . ' Form Donasi')
            . $emptyRow(7, 7, ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'])
            . '</row>';
        $merges[] = 'A7:J7';

        $rowsXml .= '<row r="8" ht="14" customHeight="1"/>';

        // === RINGKASAN SALDO (Baris 9 - Tinggi lega 32) ===
        $totalForm    = $donations->count();
        $totalVerif   = 'Rp ' . number_format($donations->where('status', 'verified')->sum('amount'), 0, ',', '.');
        $totalPending = 'Rp ' . number_format($donations->where('status', 'pending')->sum('amount'), 0, ',', '.');
        $totalTolak   = $donations->where('status', 'rejected')->count();

        $rowsXml .= '<row r="9" ht="32" customHeight="1">'
            . $inlineCell('A9', 8, 'Total Form: ' . $totalForm . ' Form') . '<c r="B9" s="8"/>'
            . $inlineCell('C9', 9, 'Terverifikasi: ' . $totalVerif) . '<c r="D9" s="9"/><c r="E9" s="9"/>'
            . $inlineCell('F9', 10, 'Pending: ' . $totalPending) . '<c r="G9" s="10"/><c r="H9" s="10"/>'
            . $inlineCell('I9', 11, 'Ditolak: ' . $totalTolak . ' Form') . '<c r="J9" s="11"/>'
            . '</row>';

        $merges[] = 'A9:B9';
        $merges[] = 'C9:E9';
        $merges[] = 'F9:H9';
        $merges[] = 'I9:J9';

        $rowsXml .= '<row r="10" ht="16" customHeight="1"/>';

        // === HEADER TABEL (Baris 11 - Hijau tua pekat, tinggi 32) ===
        $rowsXml .= '<row r="11" ht="32" customHeight="1">'
            . $inlineCell('A11', 13, 'No')
            . $inlineCell('B11', 13, 'Tanggal')
            . $inlineCell('C11', 13, 'Kode Donasi')
            . $inlineCell('D11', 12, 'Nama Donatur')
            . $inlineCell('E11', 12, 'Alamat')
            . $inlineCell('F11', 13, 'No WhatsApp')
            . $inlineCell('G11', 12, 'Jenis Donasi')
            . $inlineCell('H11', 12, 'Program')
            . $inlineCell('I11', 14, 'Nominal (Rp)')
            . $inlineCell('J11', 13, 'Status')
            . '</row>';

        // === ISI DATA (Mulai Baris 12 - Tinggi dinamis agar tidak pernah mepet) ===
        $startDataRow = 12;
        $currentRow   = $startDataRow;

        if ($donations->isEmpty()) {
            $rowsXml .= '<row r="' . $currentRow . '" ht="30" customHeight="1">'
                . $inlineCell('A' . $currentRow, 16, 'Belum ada data donasi.')
                . $emptyRow($currentRow, 16, ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'])
                . '</row>';
            $merges[] = 'A' . $currentRow . ':J' . $currentRow;
            $currentRow++;
        } else {
            foreach ($donations as $i => $d) {
                $even = ($i % 2 === 1);
                $sTxt = $even ? 18 : 15;
                $sCtr = $even ? 19 : 16;
                $sCur = $even ? 20 : 17;

                $namaDonatur = $d->donor_name ?? '-';
                $alamat      = $d->address ?: '-';
                $jenisDonasi = $d->donation_types ?: '-';
                $programNama = $d->program?->title ?? $d->program_name ?? '-';

                // Estimasi baris terpanjang agar tinggi sel selalu punya ruang napas atas-bawah
                $estLines = max(
                    1,
                    (int) ceil(mb_strlen($namaDonatur) / 22),
                    (int) ceil(mb_strlen($alamat) / 22),
                    (int) ceil(mb_strlen($jenisDonasi) / 18),
                    (int) ceil(mb_strlen($programNama) / 30)
                );
                $rowHeight = 16 + ($estLines * 15); // 1 baris = 31pt, 2 baris = 46pt, dst.

                $rowsXml .= '<row r="' . $currentRow . '" ht="' . $rowHeight . '" customHeight="1">'
                    . $numCell('A' . $currentRow, $sCtr, $i + 1)
                    . $inlineCell('B' . $currentRow, $sCtr, $d->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-')
                    . $inlineCell('C' . $currentRow, $sCtr, $d->donation_code ?? '-')
                    . $inlineCell('D' . $currentRow, $sTxt, $namaDonatur)
                    . $inlineCell('E' . $currentRow, $sTxt, $alamat)
                    . $inlineCell('F' . $currentRow, $sCtr, $d->whatsapp ?? '-')
                    . $inlineCell('G' . $currentRow, $sTxt, $jenisDonasi)
                    . $inlineCell('H' . $currentRow, $sTxt, $programNama)
                    . $numCell('I' . $currentRow, $sCur, (int) $d->amount)
                    . $inlineCell('J' . $currentRow, $sCtr, $d->status_label)
                    . '</row>';
                $currentRow++;
            }
        }

        // === BARIS TOTAL (Tinggi 32 agar lega) ===
        $lastDataRow = max($startDataRow, $currentRow - 1);
        $totalRow    = $currentRow;
        $sumFormula  = $donations->isEmpty() ? '0' : 'SUM(I' . $startDataRow . ':I' . $lastDataRow . ')';

        $rowsXml .= '<row r="' . $totalRow . '" ht="32" customHeight="1">'
            . $inlineCell('A' . $totalRow, 21, 'TOTAL NOMINAL SEMUA DATA')
            . $emptyRow($totalRow, 21, ['B', 'C', 'D', 'E', 'F', 'G', 'H'])
            . '<c r="I' . $totalRow . '" s="22"><f>' . $sumFormula . '</f><v>' . (int) $donations->sum('amount') . '</v></c>'
            . '<c r="J' . $totalRow . '" s="23"/>'
            . '</row>';
        $merges[] = 'A' . $totalRow . ':H' . $totalRow;

        // === FOOTER REKENING & TANDA TANGAN ===
        $rFoot = $totalRow + 2;
        $rowsXml .= '<row r="' . ($totalRow + 1) . '" ht="16" customHeight="1"/>';

        $rowsXml .= '<row r="' . $rFoot . '" ht="20" customHeight="1">'
            . $inlineCell('A' . $rFoot, 24, 'Rekening Resmi Donasi ZIS:')
            . $inlineCell('H' . $rFoot, 25, 'Magetan, ' . $waktu->locale('id')->translatedFormat('d F Y'))
            . '</row>';
        $merges[] = 'A' . $rFoot . ':E' . $rFoot;
        $merges[] = 'H' . $rFoot . ':J' . $rFoot;

        $rFoot2 = $rFoot + 1;
        $rowsXml .= '<row r="' . $rFoot2 . '" ht="20" customHeight="1">'
            . $inlineCell('A' . $rFoot2, 24, '• BRI: 0049-01-016226-53-3 a.n. LAZISNU MAGETAN')
            . $inlineCell('H' . $rFoot2, 26, 'Pengurus Cabang LAZISNU Magetan')
            . '</row>';
        $merges[] = 'A' . $rFoot2 . ':E' . $rFoot2;
        $merges[] = 'H' . $rFoot2 . ':J' . $rFoot2;

        $rFoot3 = $rFoot + 2;
        $rowsXml .= '<row r="' . $rFoot3 . '" ht="20" customHeight="1">'
            . $inlineCell('A' . $rFoot3, 24, '• BSI: 7776 5556 51 a.n. LAZISNU MAGETAN')
            . '</row>';
        $merges[] = 'A' . $rFoot3 . ':E' . $rFoot3;

        $rowsXml .= '<row r="' . ($rFoot + 3) . '" ht="32" customHeight="1"/>';

        $rFoot4 = $rFoot + 4;
        $rowsXml .= '<row r="' . $rFoot4 . '" ht="20" customHeight="1">'
            . $inlineCell('H' . $rFoot4, 26, 'Hanif Nur Aziz')
            . '</row>';
        $merges[] = 'H' . $rFoot4 . ':J' . $rFoot4;

        $rFoot5 = $rFoot + 5;
        $rowsXml .= '<row r="' . $rFoot5 . '" ht="20" customHeight="1">'
            . $inlineCell('H' . $rFoot5, 25, 'Ketua PC LAZISNU Magetan')
            . '</row>';
        $merges[] = 'H' . $rFoot5 . ':J' . $rFoot5;

        // Gabung XML Merge Cells
        $mergeXml = '<mergeCells count="' . count($merges) . '">';
        foreach ($merges as $m) {
            $mergeXml .= '<mergeCell ref="' . $m . '"/>';
        }
        $mergeXml .= '</mergeCells>';

        // XML Worksheet (lebar kolom diperlega agar teks tidak berdesakan)
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetViews><sheetView showGridLines="1" workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="24"/>'
            . '<cols>'
            . '<col min="1" max="1" width="8" customWidth="1"/>'
            . '<col min="2" max="2" width="19" customWidth="1"/>'
            . '<col min="3" max="3" width="20" customWidth="1"/>'
            . '<col min="4" max="4" width="26" customWidth="1"/>'
            . '<col min="5" max="5" width="25" customWidth="1"/>'
            . '<col min="6" max="6" width="18" customWidth="1"/>'
            . '<col min="7" max="7" width="21" customWidth="1"/>'
            . '<col min="8" max="8" width="35" customWidth="1"/>'
            . '<col min="9" max="9" width="21" customWidth="1"/>'
            . '<col min="10" max="10" width="16" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . $mergeXml
            . '<pageMargins left="0.4" right="0.4" top="0.5" bottom="0.5" header="0.2" footer="0.2"/>'
            . '<pageSetup orientation="landscape" fitToWidth="1" fitToHeight="0"/>'
            . ($hasLogo ? '<drawing r:id="rId1"/>' : '')
            . '</worksheet>';

        // XML Styles (Hijau tua pekat #074726 + indentasi horizontal agar tidak mepet garis)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="&quot;Rp &quot;#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="@"/>'
            . '</numFmts>'
            . '<fonts count="10">'
            . '<font><sz val="10"/><color rgb="FF14231B"/><name val="Arial"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF14231B"/><name val="Arial"/></font>'
            . '<font><b/><sz val="16"/><color rgb="FF074726"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF8A6508"/><name val="Arial"/></font>'
            . '<font><sz val="9"/><color rgb="FF42524A"/><name val="Arial"/></font>'
            . '<font><b/><sz val="12"/><color rgb="FF05331B"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF074726"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFB42318"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF14231B"/><name val="Arial"/></font>'
            . '</fonts>'
            . '<fills count="8">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF074726"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE4F2EA"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFBF3DC"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFDECEA"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF3F7F5"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD9ECE1"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="6">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left/><right/><top/><bottom style="thick"><color rgb="FF074726"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF8FA197"/></left><right style="thin"><color rgb="FF8FA197"/></right><top style="thin"><color rgb="FF8FA197"/></top><bottom style="thin"><color rgb="FF8FA197"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF042916"/></left><right style="thin"><color rgb="FF042916"/></right><top style="thin"><color rgb="FF042916"/></top><bottom style="thin"><color rgb="FF042916"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFB0BDB6"/></left><right style="thin"><color rgb="FFB0BDB6"/></right><top style="thin"><color rgb="FFB0BDB6"/></top><bottom style="thin"><color rgb="FFB0BDB6"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFB0BDB6"/></left><right style="thin"><color rgb="FFB0BDB6"/></right><top style="medium"><color rgb="FF074726"/></top><bottom style="double"><color rgb="FF074726"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="27">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="9" fillId="6" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="7" fillId="5" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="2" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="2" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="8" fillId="2" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1" wrapText="1"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="9" fillId="0" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="6" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1" wrapText="1"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="6" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="9" fillId="6" borderId="4" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="7" borderId="5" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="164" fontId="6" fillId="7" borderId="5" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="7" borderId="5" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="9" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Default Extension="png" ContentType="image/png"/>'
            . '<Default Extension="jpg" ContentType="image/jpeg"/>'
            . '<Default Extension="jpeg" ContentType="image/jpeg"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . ($hasLogo ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '')
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Laporan Donasi" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $tempFile = tempnam(sys_get_temp_dir(), 'lzn_xlsx_');
        $zip      = new ZipArchive();
        $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        if ($hasLogo) {
            $sheetRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                . '</Relationships>';

            $drawingRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/image1.' . $logoExt . '"/>'
                . '</Relationships>';

            $drawingXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<xdr:oneCellAnchor>'
                . '<xdr:from><xdr:col>0</xdr:col><xdr:colOff>' . $colOff . '</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>' . $rowOff . '</xdr:rowOff></xdr:from>'
                . '<xdr:ext cx="' . $cx . '" cy="' . $cy . '"/>'
                . '<xdr:pic>'
                . '<xdr:nvPicPr><xdr:cNvPr id="2" name="Logo LAZISNU"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>'
                . '<xdr:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
                . '<xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>'
                . '</xdr:pic>'
                . '<xdr:clientData/>'
                . '</xdr:oneCellAnchor>'
                . '</xdr:wsDr>';

            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $sheetRelsXml);
            $zip->addFromString('xl/drawings/drawing1.xml', $drawingXml);
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $drawingRelsXml);
            $zip->addFile($logoPath, 'xl/media/image1.' . $logoExt);
        }

        $zip->close();

        return $tempFile;
    }
}