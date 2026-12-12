{{-- Bilah melayang untuk admin yang sedang melihat web publik. Pengunjung biasa tidak melihatnya. --}}
@php
    // Bilah hanya tampil jika admin masuk ke web publik lewat tombol "Lihat Website" di dashboard.
    if (request()->query('dari') === 'admin' && auth()->check()) {
        session(['dari_admin' => true]);
    }
@endphp
@if(auth()->check() && session('dari_admin'))
    @php
        $namaRuteDashboard = collect(['admin.dashboard', 'superadmin.dashboard', 'super-admin.dashboard', 'admin.index', 'dashboard'])
            ->first(fn ($n) => \Illuminate\Support\Facades\Route::has($n));
        $urlDashboard = $namaRuteDashboard ? route($namaRuteDashboard) : url('/admin');
        $urlKeluar = \Illuminate\Support\Facades\Route::has('admin.logout')
            ? route('admin.logout')
            : (\Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout'));
    @endphp

    <style>
        #bsa-bar{position:fixed;left:14px;bottom:calc(14px + env(safe-area-inset-bottom,0px));z-index:1000;display:flex;align-items:center;gap:8px;padding:8px;border-radius:40px;background:rgba(0,35,21,.94);border:2px solid #ffc107;box-shadow:0 10px 28px rgba(0,0,0,.4);backdrop-filter:blur(6px)}
        #bsa-bar form{margin:0}
        #bsa-bar a,#bsa-bar button{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:30px;font-weight:800;font-size:.82rem;line-height:1.2;text-decoration:none;cursor:pointer;transition:.2s;font-family:inherit}
        #bsa-bar .bsa-kembali{background:#ffc107;color:#0f1713;border:2px solid #ffc107}
        #bsa-bar .bsa-kembali:hover{background:#ffd54a;color:#0f1713;text-decoration:none;transform:translateY(-2px)}
        #bsa-bar .bsa-keluar{background:transparent;color:#fff;border:2px solid rgba(255,255,255,.45)}
        #bsa-bar .bsa-keluar:hover{background:#dc2626;border-color:#dc2626}

        .bsa-back{position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;padding:18px;background:rgba(2,6,4,.65);backdrop-filter:blur(3px)}
        .bsa-back[hidden]{display:none}
        .bsa-dlg{width:100%;max-width:400px;padding:26px 24px 22px;border-radius:18px;border-top:6px solid #ffc107;background:#fff;color:#1f2937;text-align:center;box-shadow:0 30px 70px rgba(0,0,0,.45);font-family:inherit}
        .bsa-ikon{display:flex;align-items:center;justify-content:center;width:54px;height:54px;margin:0 auto 12px;border-radius:50%;background:#fff6d6;border:2px solid #ffc107;color:#6b4c00;font-size:1.7rem;font-weight:800}
        .bsa-dlg h4{margin:0 0 6px;color:#00351f;font-size:1.2rem;font-weight:800}
        .bsa-dlg p{margin:0 0 20px;color:#4b5563;font-size:.92rem;line-height:1.6}
        .bsa-aksi{display:flex;gap:10px}
        .bsa-aksi button{flex:1;padding:12px 14px;border-radius:10px;font-weight:800;font-size:.92rem;cursor:pointer;font-family:inherit;transition:.2s}
        #bsa-batal{border:2px solid #c9d6cf;background:#fff;color:#1f2937}
        #bsa-batal:hover{border-color:#007a3d;color:#007a3d}
        #bsa-ya{border:2px solid #dc2626;background:#dc2626;color:#fff}
        #bsa-ya:hover{background:#b91c1c;border-color:#b91c1c}
        #bsa-ya:disabled{opacity:.7;cursor:wait}

        @media(max-width:575px){
            #bsa-bar{left:8px;right:8px;justify-content:space-between}
            #bsa-bar .bsa-kembali{flex:1;justify-content:center;font-size:.78rem;padding:9px 10px}
        }
    </style>

    <div id="bsa-bar" role="region" aria-label="Menu Super Admin">
        <a href="{{ $urlDashboard }}" class="bsa-kembali">&larr; Kembali ke Halaman Super Admin</a>
        <form method="POST" action="{{ $urlKeluar }}" id="bsa-form-logout">
            @csrf
            <button type="submit" class="bsa-keluar">Logout</button>
        </form>
    </div>

    <div class="bsa-back" id="bsa-dlg" hidden>
        <div class="bsa-dlg" role="alertdialog" aria-modal="true" aria-labelledby="bsa-judul" aria-describedby="bsa-isi">
            <div class="bsa-ikon">!</div>
            <h4 id="bsa-judul">Keluar dari akun?</h4>
            <p id="bsa-isi">Anda akan keluar dari sesi Super Admin. Yakin ingin logout?</p>
            <div class="bsa-aksi">
                <button type="button" id="bsa-batal">Batal</button>
                <button type="button" id="bsa-ya">Ya, Logout</button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var form = document.getElementById('bsa-form-logout');
        var dlg = document.getElementById('bsa-dlg');
        var ya = document.getElementById('bsa-ya');
        var batal = document.getElementById('bsa-batal');
        if (!form || !dlg) return;
        var fokus = null;

        function tutup() {
            dlg.hidden = true;
            if (fokus && fokus.focus) { try { fokus.focus(); } catch (e) {} }
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            fokus = document.activeElement;
            dlg.hidden = false;
            batal.focus();
        });

        batal.addEventListener('click', tutup);
        ya.addEventListener('click', function () {
            ya.disabled = true;
            ya.textContent = 'Memproses...';
            form.submit();
        });
        dlg.addEventListener('mousedown', function (e) { if (e.target === dlg) tutup(); });

        document.addEventListener('keydown', function (e) {
            if (dlg.hidden) return;
            if (e.key === 'Escape') { e.preventDefault(); tutup(); return; }
            if (e.key === 'Tab') {
                if (e.shiftKey && document.activeElement === batal) { e.preventDefault(); ya.focus(); }
                else if (!e.shiftKey && document.activeElement === ya) { e.preventDefault(); batal.focus(); }
            }
        });

        // Bila pengguna menekan tombol Back di browser, kembalikan tombol ke keadaan awal
        window.addEventListener('pageshow', function () {
            ya.disabled = false;
            ya.textContent = 'Ya, Logout';
            dlg.hidden = true;
        });
    })();
    </script>
@endif