{{-- Halaman Pengaturan Lembaga. Dipanggil dari dashboard.blade.php: @include('admin.partials.pengaturan') --}}
@php
    $gambarSet = [
        'logo_image' => ['Logo Lembaga',       'fa-mosque', 'Disarankan PNG transparan agar rapi di semua latar. Maks. 2 MB.',                                     '',      2],
        'qr_image'   => ['QR Code Donasi',     'fa-qrcode', 'Tampil di bagian rekening & form donasi. Gunakan gambar persegi. Maks. 2 MB.',                        '',      2],
    ];
@endphp

<style>
.im-form{margin:0}
.im-pilih{cursor:pointer}
.im-aksi{display:flex;gap:8px;margin-top:10px}
.im-aksi .btn{flex:1}
.im-upload:disabled{opacity:.45;cursor:not-allowed;box-shadow:none}
.im-status{display:block;margin-top:6px;text-align:center;font-size:.78rem;font-weight:600;color:var(--teks2)}
.im-status.err{color:var(--merah)}
.im-status.ok{color:#0a5a30}
.im-hapus{margin:10px 0 0}
.im-hapus .btn{width:100%}
</style>

<section class="hal" id="pengaturan" data-judul="Pengaturan Lembaga">
    <div class="hero set-hero">
        <div class="ikon"><i class="fas fa-sliders-h"></i></div>
        <div>
            <h1>Pengaturan Lembaga</h1>
            <p>Atur gambar, rekening, dan kontak yang tampil di website publik NU Care - LAZISNU Magetan.</p>
        </div>
    </div>

    {{-- ===== GAMBAR: setiap kartu punya form sendiri, gambar baru dikirim hanya saat tombol Upload ditekan ===== --}}
    <div class="grid g2">
        @foreach($gambarSet as $f => $m)
            @php $ada = filled($setting->$f); $src = $ada ? asset('storage/' . $setting->$f) : ''; @endphp
            <div class="card">
                <h3>{{ $m[0] }}</h3>
                <div class="isi">
                    <form method="POST" action="{{ route('admin.settings.image.update', $f) }}" enctype="multipart/form-data" class="im-form" data-maks="{{ $m[4] }}">
                        @csrf
                        <div class="pv {{ $m[3] }}">
                            <img class="im-img" src="{{ $src }}" data-asli="{{ $src }}" alt="{{ $m[0] }}" @if(!$ada) hidden @endif>
                            <div class="kosongpv im-kosong" @if($ada) hidden @endif><i class="fas {{ $m[1] }}"></i>Belum ada gambar</div>
                        </div>

                        <input type="file" id="in_{{ $f }}" name="image" accept="image/png,image/jpeg,image/webp" hidden>
                        <label for="in_{{ $f }}" class="pilih im-pilih"><i class="fas fa-folder-open"></i><span class="im-teks">{{ $ada ? 'Ganti Gambar' : 'Pilih Gambar' }}</span></label>
                        <small class="nama im-nama" data-asli="{{ $m[2] }}">{{ $m[2] }}</small>

                        <div class="im-aksi">
                            <button type="submit" class="btn k im-upload" disabled><i class="fas fa-cloud-upload-alt"></i>Upload</button>
                            <button type="button" class="btn h im-batal" hidden>Batal</button>
                        </div>
                        <span class="im-status" hidden></span>
                    </form>

                    @if($ada)
                        <form method="POST" action="{{ route('admin.settings.image.destroy', $f) }}" class="im-hapus" data-konfirmasi="hapus" data-pesan="Hapus {{ $m[0] }} dari website? Gambar akan dihapus permanen.">
                            @csrf @method('DELETE')
                            <button class="btn m"><i class="fas fa-trash"></i>Hapus Gambar</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===== TEKS: rekening, kontak, kalkulator ===== --}}
    <form method="POST" action="{{ route('admin.settings.update') }}">@csrf
        <div class="grid g2">
            <div class="card">
                <h3>Rekening Donasi</h3>
                <div class="isi">
                    <label>Rekening <span class="bank">BRI</span></label>
                    <div class="ig"><i class="fas fa-university"></i><input name="bri_account" value="{{ $setting->bri_account }}" placeholder="Nomor rekening BRI" required></div>
                    <label>Rekening <span class="bank">BSI</span></label>
                    <div class="ig"><i class="fas fa-university"></i><input name="bsi_account" value="{{ $setting->bsi_account }}" placeholder="Nomor rekening BSI" required></div>
                </div>
            </div>
            <div class="card">
                <h3>Kontak & Sekretariat</h3>
                <div class="isi">
                    <label>CP Hanif</label>
                    <div class="ig"><i class="fab fa-whatsapp"></i><input name="cp_hanif" value="{{ $setting->cp_hanif }}" placeholder="08xx-xxxx-xxxx" required></div>
                    <label>CP Nur Kholis</label>
                    <div class="ig"><i class="fab fa-whatsapp"></i><input name="cp_kholis" value="{{ $setting->cp_kholis }}" placeholder="08xx-xxxx-xxxx" required></div>
                    <label>Alamat Sekretariat</label>
                    <div class="ig ta"><i class="fas fa-map-marker-alt"></i><textarea name="secretariat" rows="2">{{ $setting->secretariat ?? 'Jl. MT Haryono Permai IX, No. 09 Kab. Magetan, 63311, Jawa Timur' }}</textarea></div>
                </div>
            </div>
        </div>

        <div class="grid g2">
            <div class="card">
                <h3>Harga Emas &amp; Perak (Kalkulator Zakat)</h3>
                <div class="isi">
                    <label>Harga 1 gram emas (Rp)</label>
                    <div class="ig"><i class="fas fa-coins"></i><input type="number" name="gold_price" value="{{ $setting->gold_price }}" min="0" placeholder="Contoh: 1300000"></div>
                    <label>Harga 1 gram perak (Rp)</label>
                    <div class="ig"><i class="fas fa-coins"></i><input type="number" name="silver_price" value="{{ $setting->silver_price }}" min="0" placeholder="Contoh: 15000"></div>
                </div>
            </div>
            <div class="card">
                <h3>Nishab (Kalkulator Zakat)</h3>
                <div class="isi">
                    <label>Nishab emas (gram)</label>
                    <div class="ig"><i class="fas fa-balance-scale"></i><input type="number" name="nisab_gold_gram" value="{{ $setting->nisab_gold_gram ?? 85 }}" min="1"></div>
                    <label>Nishab perak (gram)</label>
                    <div class="ig"><i class="fas fa-balance-scale"></i><input type="number" name="nisab_silver_gram" value="{{ $setting->nisab_silver_gram ?? 595 }}" min="1"></div>
                </div>
            </div>
        </div>

        <div class="savebar">
            <span><i class="fas fa-info-circle" style="color:var(--emas)"></i> Tombol ini menyimpan rekening, kontak, dan kalkulator. Gambar diunggah lewat tombol Upload di kartu masing-masing.</span>
            <button class="btn" type="submit"><i class="fas fa-save"></i>Simpan Pengaturan</button>
        </div>
    </form>
</section>

<script>
(function () {
    document.querySelectorAll('.im-form').forEach(function (form) {
        var input  = form.querySelector('input[type=file]');
        var img    = form.querySelector('.im-img');
        var kosong = form.querySelector('.im-kosong');
        var nama   = form.querySelector('.im-nama');
        var upload = form.querySelector('.im-upload');
        var batal  = form.querySelector('.im-batal');
        var status = form.querySelector('.im-status');
        var maksMb = parseFloat(form.dataset.maks) || 2;
        var asli   = img.dataset.asli || '';
        var objUrl = null;

        function pesan(teks, jenis) {
            status.textContent = teks || '';
            status.className = 'im-status ' + (jenis || '');
            status.hidden = !teks;
        }

        function reset() {
            input.value = '';
            if (objUrl) { URL.revokeObjectURL(objUrl); objUrl = null; }
            if (asli) { img.src = asli; img.hidden = false; if (kosong) kosong.hidden = true; }
            else { img.removeAttribute('src'); img.hidden = true; if (kosong) kosong.hidden = false; }
            nama.textContent = nama.dataset.asli;
            upload.disabled = true;
            batal.hidden = true;
            pesan('');
        }

        input.addEventListener('change', function () {
            var f = input.files[0];
            if (!f) { reset(); return; }

            if (f.size > maksMb * 1024 * 1024) {
                input.value = '';
                upload.disabled = true;
                pesan('Ukuran file ' + (f.size / 1048576).toFixed(1) + ' MB, melebihi batas ' + maksMb + ' MB.', 'err');
                return;
            }
            if (objUrl) URL.revokeObjectURL(objUrl);
            objUrl = URL.createObjectURL(f);
            img.src = objUrl; img.hidden = false;
            if (kosong) kosong.hidden = true;
            nama.textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
            upload.disabled = false;
            batal.hidden = false;
            pesan('Pratinjau saja. Tekan Upload untuk menyimpan.', 'ok');
        });

        batal.addEventListener('click', reset);

        form.addEventListener('submit', function (e) {
            if (!input.files.length) { e.preventDefault(); return; }
            upload.disabled = true;
            upload.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Mengupload...';
        });
    });
})();
</script>