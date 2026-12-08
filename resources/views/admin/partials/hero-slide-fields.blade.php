{{-- Kolom isian slide. Variabel: $slide (null = form tambah) --}}
@php
    $nilai = fn (string $k, $awal = '') => $slide ? ($slide->$k ?? $awal) : old($k, $awal);
    $linkPilihan = [
        '#kalkulator-zakat' => 'Kalkulator Zakat',
        '#form-donatur'     => 'Formulir Donasi',
        '#katalog-donasi'   => 'Program Donasi',
        '#program-khas'     => 'Layanan & Jemput Zakat',
        '#tentang-kami'     => 'Tentang Kami',
        '#faq-section'      => 'FAQ',
    ];
    $aktif = $slide ? $slide->is_active : old('is_active', true);
@endphp

<div class="hsa-grid">
    <div>
        <label>Tema slide</label>
        <select name="theme" required>
            @foreach(\App\Models\HeroSlide::THEMES as $k => $t)
                <option value="{{ $k }}" {{ $nilai('theme', 'zakat') === $k ? 'selected' : '' }}>{{ $t[0] }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Urutan tampil</label>
        <input type="number" name="sort_order" min="0" max="9999" value="{{ $nilai('sort_order', '') }}" placeholder="Kosong = paling akhir">
    </div>

    <div>
        <label>Label kecil di kartu</label>
        <input name="tag" maxlength="40" value="{{ $nilai('tag') }}" placeholder="Contoh: TUNAIKAN">
    </div>
    <div>
        <label>Judul kartu</label>
        <input name="title" maxlength="60" value="{{ $nilai('title') }}" placeholder="Contoh: Zakat Fitrah" required>
    </div>

    <div>
        <label>Judul besar, baris 1</label>
        <input name="headline_1" maxlength="60" value="{{ $nilai('headline_1') }}" placeholder="Contoh: Sucikan Harta," required>
    </div>
    <div>
        <label>Judul besar, baris 2 (berwarna emas)</label>
        <input name="headline_2" maxlength="60" value="{{ $nilai('headline_2') }}" placeholder="Contoh: Kuatkan Umat">
    </div>

    <div class="penuh">
        <label>Deskripsi singkat</label>
        <textarea name="description" rows="3" maxlength="400" required>{{ $nilai('description') }}</textarea>
    </div>

    <div class="penuh">
        <label>Label oranye di kartu (boleh kosong)</label>
        <input name="badge" maxlength="80" value="{{ $nilai('badge') }}" placeholder="Contoh: Beras **2,5 kg** per jiwa">
        <small class="hsa-bantu">Apit kata dengan ** untuk menebalkan, misalnya **2,5 kg**.</small>
    </div>

    <div class="penuh">
        <label>Ayat Arab (boleh kosong)</label>
        <textarea name="arabic" rows="2" maxlength="400" dir="rtl" class="arab" style="font-size:1.2rem">{{ $nilai('arabic') }}</textarea>
    </div>
    <div class="penuh">
        <label>Arti ayat</label>
        <textarea name="translation" rows="2" maxlength="400">{{ $nilai('translation') }}</textarea>
    </div>
    <div class="penuh">
        <label>Sumber ayat</label>
        <input name="source" maxlength="80" value="{{ $nilai('source') }}" placeholder="Contoh: QS. At-Taubah: 103">
    </div>

    <div>
        <label>Teks tombol utama</label>
        <input name="btn1_text" maxlength="30" value="{{ $nilai('btn1_text') }}" placeholder="Contoh: Tunaikan Zakat" required>
    </div>
    <div>
        <label>Teks tombol kedua (boleh kosong)</label>
        <input name="btn2_text" maxlength="30" value="{{ $nilai('btn2_text') }}" placeholder="Contoh: Hitung Zakat">
    </div>
    <div class="penuh">
        <label>Tombol kedua menuju</label>
        <select name="btn2_link">
            @foreach($linkPilihan as $v => $n)
                <option value="{{ $v }}" {{ $nilai('btn2_link', '#kalkulator-zakat') === $v ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
        </select>
    </div>

    <div class="penuh">
        <label>Chip layanan di bawah kartu (pisahkan dengan koma)</label>
        <input name="chips" maxlength="200" value="{{ $nilai('chips') }}" placeholder="Contoh: Koin NU, Jemput ZIS, Konsultasi Zakat">
    </div>

    <div class="penuh">
        <label>Gambar slide (JPG/PNG/WEBP, maks. 3 MB, rasio disarankan 7:5)</label>
        <input type="file" name="image" accept="image/png,image/jpeg,image/webp">
        @if($slide && $slide->image)
            <label class="hsa-cek"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar yang sekarang</label>
        @endif
    </div>

    <div class="penuh">
        <label class="hsa-cek"><input type="checkbox" name="is_active" value="1" {{ $aktif ? 'checked' : '' }}> Tampilkan slide ini di website</label>
    </div>
</div>