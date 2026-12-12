{{-- resources/views/admin/partials/profil-visi-misi.blade.php --}}
@php
    $profil = $contents->get('profil', collect());
    $pecah = fn ($teks) => collect(preg_split('/\r\n|\r|\n/', (string) $teks))->map(fn ($x) => trim($x))->filter()->values();
@endphp

<style>
#vm .vm-kepala{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between}
#vm .vm-kepala .btn{margin-left:auto}
#vm .vm-blok{padding:18px;border-top:1px solid var(--garis)}
#vm .vm-judul{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;padding-bottom:10px;border-bottom:3px solid var(--tua)}
#vm .vm-judul h3{margin:0;font-size:1rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--tua);overflow-wrap:anywhere}
#vm .vm-ket{margin:10px 0 0;font-size:.82rem;color:var(--teks2)}
#vm .vm-isi{margin-top:12px;line-height:1.7;overflow-wrap:anywhere}
#vm .vm-teks{white-space:pre-line}
#vm ol{margin:0;padding-left:20px}
#vm li{margin-bottom:6px}
#vm .vm-aksi{display:flex;gap:6px;margin-left:auto}
#vm .vm-aksi form{display:inline-flex;margin:0}
#vm .vm-kosong{padding:32px 18px;text-align:center;color:var(--teks3);border-top:1px solid var(--garis)}
</style>

<div class="card" id="vm">
    <div class="ph vm-kepala">
        <div><h2>{{ $j[0] }}</h2><p>Pratinjau isi yang tampil di website publik</p></div>
        <button type="button" class="btn k" data-modal="mdlProfilTambah"><i class="fas fa-plus"></i>Tambah Data</button>
    </div>

    @forelse($profil as $c)
        <section class="vm-blok">
            <div class="vm-judul">
                <h3>{{ $c->title }}</h3>
                <div class="vm-aksi">
                    <button type="button" class="btn h" data-modal="mdlProfilUbah{{ $c->id }}"><i class="fas fa-edit"></i>Ubah</button>
                    <form method="POST" action="{{ route('admin.contents.destroy', $c->id) }}" data-konfirmasi="hapus" data-pesan="Hapus data ini?">@csrf @method('DELETE')<button class="btn m"><i class="fas fa-trash"></i>Hapus</button></form>
                </div>
            </div>
            @if($c->subtitle)<p class="vm-ket">{{ $c->subtitle }}</p>@endif
            <div class="vm-isi">
                @if(!$c->body)
                    -
                @elseif(\Illuminate\Support\Str::contains(strtolower($c->title), 'misi'))
                    <ol>@foreach($pecah($c->body) as $poin)<li>{{ preg_replace('/^\s*(\d+[.)]|[-•*])\s*/u', '', $poin) }}</li>@endforeach</ol>
                @else
                    <div class="vm-teks">{{ $c->body }}</div>
                @endif
            </div>
        </section>
    @empty
        <div class="vm-kosong">Belum ada data. Klik <b>Tambah Data</b> untuk membuat yang pertama.</div>
    @endforelse
</div>

{{-- Modal: Tambah --}}
<div class="mdl-back" id="mdlProfilTambah" hidden>
    <div class="mdl" role="dialog" aria-modal="true" aria-labelledby="mdlProfilTambahJudul">
        <div class="mdl-head"><h4 id="mdlProfilTambahJudul"><i class="fas fa-mosque"></i>Tambah {{ $j[0] }}</h4><button type="button" class="mdl-x" data-tutup aria-label="Tutup">&times;</button></div>
        <form method="POST" action="{{ route('admin.contents.store') }}">@csrf
            <input type="hidden" name="type" value="profil">
            <div class="mdl-body">
                <div class="petunjuk" style="margin:0 0 14px">
                    <b>Cara mengisi:</b> buat satu data berjudul <b>Visi</b> dan satu data berjudul <b>Misi</b>.
                    Untuk Misi, tulis <b>satu poin per baris</b> di kolom Isi. Tampil otomatis di bagian Visi &amp; Misi website publik.
                </div>
                <div class="mdl-grid">
                    <div class="mdl-full"><label for="profilJudul">{{ $j[2] }}</label><input id="profilJudul" name="title" required></div>
                    <div class="mdl-full"><label for="profilKet">{{ $j[3] }}</label><input id="profilKet" name="subtitle"></div>
                    <div class="mdl-full" style="padding-bottom:12px"><label for="profilIsi">Isi / Deskripsi</label><textarea id="profilIsi" name="body" rows="7" required placeholder="Visi: tulis satu kalimat. Misi: satu poin per baris."></textarea></div>
                </div>
            </div>
            <div class="mdl-foot"><button type="button" class="btn h" data-tutup>Batal</button><button class="btn"><i class="fas fa-save"></i>Simpan</button></div>
        </form>
    </div>
</div>

{{-- Modal: Ubah (satu per data) --}}
@foreach($profil as $c)
<div class="mdl-back" id="mdlProfilUbah{{ $c->id }}" hidden>
    <div class="mdl" role="dialog" aria-modal="true" aria-labelledby="mdlProfilUbahJudul{{ $c->id }}">
        <div class="mdl-head"><h4 id="mdlProfilUbahJudul{{ $c->id }}"><i class="fas fa-edit"></i>Ubah Data</h4><button type="button" class="mdl-x" data-tutup aria-label="Tutup">&times;</button></div>
        <form method="POST" action="{{ route('admin.contents.update', $c->id) }}">@csrf @method('PUT')
            <input type="hidden" name="type" value="profil">
            <div class="mdl-body">
                <div class="mdl-grid">
                    <div class="mdl-full"><label for="profilJudul{{ $c->id }}">{{ $j[2] }}</label><input id="profilJudul{{ $c->id }}" name="title" value="{{ $c->title }}" required></div>
                    <div class="mdl-full"><label for="profilKet{{ $c->id }}">{{ $j[3] }}</label><input id="profilKet{{ $c->id }}" name="subtitle" value="{{ $c->subtitle }}"></div>
                    <div class="mdl-full" style="padding-bottom:12px"><label for="profilIsi{{ $c->id }}">Isi / Deskripsi</label><textarea id="profilIsi{{ $c->id }}" name="body" rows="7" required>{{ $c->body }}</textarea></div>
                </div>
            </div>
            <div class="mdl-foot"><button type="button" class="btn h" data-tutup>Batal</button><button class="btn"><i class="fas fa-save"></i>Simpan Perubahan</button></div>
        </form>
    </div>
</div>
@endforeach