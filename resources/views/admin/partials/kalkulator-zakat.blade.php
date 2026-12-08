{{-- Kalkulator Zakat. Dipanggil dari front/home.blade.php: @include('front.partials.kalkulator-zakat')
     Memakai variabel milik beranda: $nisabEmas, $nisabPerak, $hargaEmas, $hargaPerak, $waAdmin, $pesanKonsultasi --}}
@php
    $pesanKonsultasiKz = $pesanKonsultasi ?? "Assalamu'alaikum Admin NU CARE - LAZISNU PCNU Magetan. Saya ingin berkonsultasi mengenai perhitungan zakat. Mohon bantuannya. Terima kasih.";
@endphp

<style>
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

/* Tab jenis zakat */
#kalkulator-zakat .kz-tabs{display:flex;gap:0;margin:0;padding:0 12px;overflow-x:auto;background:#fafcfb;border-bottom:1px solid #dde5df;scrollbar-width:none;-webkit-overflow-scrolling:touch}
#kalkulator-zakat .kz-tabs::-webkit-scrollbar{display:none}
#kalkulator-zakat .kz-tabs .kz-tab{flex:0 0 auto;position:relative;margin:0;padding:16px 16px 14px;border:0;border-bottom:3px solid transparent;border-radius:0;background:transparent;color:#5b6962;font-family:inherit;font-size:.9rem;font-weight:600;line-height:1.2;white-space:nowrap;cursor:pointer;transition:color .15s,border-color .15s}
#kalkulator-zakat .kz-tabs .kz-tab:hover{color:#00351f;background:transparent}
#kalkulator-zakat .kz-tabs .kz-tab.active{background:transparent;color:#00351f;font-weight:800;border-bottom-color:#007a3d}

/* Panel: form kiri, hasil kanan */
#kalkulator-zakat .kz-panel{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr)}
#kalkulator-zakat .kz-form{padding:32px 36px 36px}
#kalkulator-zakat .kz-judul{margin:0 0 6px;color:#0f1713;font-size:1.35rem;font-weight:800;line-height:1.3}
#kalkulator-zakat .kz-desc{margin:0 0 6px;color:#52605a;font-size:.95rem;line-height:1.7}
#kalkulator-zakat .kz-info{margin:0 0 26px;color:#007a3d;font-size:.88rem;font-weight:700;line-height:1.6}

#kalkulator-zakat .kz-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 20px}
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

/* Hasil */
#kalkulator-zakat .kz-result{display:flex;flex-direction:column;padding:32px 32px 36px;background:#f6f9f7;border-left:1px solid #dde5df}
#kalkulator-zakat .kz-r-label{display:block;margin:0 0 10px;color:#52605a;font-size:.82rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
#kalkulator-zakat .kz-amount{display:block;width:100%;height:auto;margin:0;padding:0;border:0;outline:0;box-shadow:none;background:transparent;color:#00351f;font-family:inherit;font-size:2.4rem;font-weight:800;line-height:1.15;word-break:break-word}
#kalkulator-zakat .kz-result.kz-text .kz-amount{font-size:1.1rem;font-weight:700;line-height:1.65}
#kalkulator-zakat .kz-status{display:block;margin-top:14px;padding-top:14px;border-top:1px solid #dde5df;color:#52605a;font-size:.9rem;line-height:1.65}
#kalkulator-zakat .kz-cta{display:block;width:100%;margin:auto 0 0;padding:14px 18px;border:0;border-radius:8px;background:#ffc107;color:#0f1713;font-family:inherit;font-size:.95rem;font-weight:800;text-align:center;cursor:pointer;transition:background .15s}
#kalkulator-zakat .kz-status+.kz-cta,#kalkulator-zakat .kz-amount+.kz-cta{margin-top:24px}
#kalkulator-zakat .kz-cta:hover{background:#f0b400}

/* Footer panel */
#kalkulator-zakat .kz-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px 20px;padding:16px 36px;border-top:1px solid #dde5df;background:#fafcfb;color:#52605a;font-size:.88rem}
#kalkulator-zakat .kz-foot a{color:#007a3d;font-weight:700;text-decoration:underline;text-underline-offset:3px}
#kalkulator-zakat .kz-foot a:hover{color:#00351f}

@media(max-width:991.98px){
    #kalkulator-zakat{padding:56px 0 60px!important}
    #kalkulator-zakat .kz-panel{grid-template-columns:1fr}
    #kalkulator-zakat .kz-result{border-left:0;border-top:1px solid #dde5df}
    #kalkulator-zakat .kz-form{padding:26px 24px 28px}
    #kalkulator-zakat .kz-result{padding:26px 24px 30px}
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
</style>

<section id="kalkulator-zakat">
    <div class="kz-wrap">
        <div class="kz-head">
            <h2 class="kz-title">Hitung Kewajiban Zakat Anda</h2>
            <p class="kz-lead">Pilih jenis zakat, isi data harta, lalu lihat estimasinya. Perhitungan mengikuti ketentuan nisab, haul, dan tarif yang berlaku.</p>
        </div>

        <div class="kz-shell">
            <div class="kz-tabs" id="zakat-menu" role="tablist">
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
                <a href="https://wa.me/{{ $waAdmin }}?text={{ rawurlencode($pesanKonsultasiKz) }}" target="_blank" rel="noopener"><i class="icofont-whatsapp"></i> Tanya tim amil via WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<script>
// Tab yang dipilih digeser ke tengah (berguna di layar HP)
document.querySelectorAll('#zakat-menu .kz-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
        if (tab.scrollIntoView) tab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
    });
});
</script>