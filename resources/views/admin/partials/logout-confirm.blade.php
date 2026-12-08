{{-- Konfirmasi logout (Ya / Batal). Otomatis menangkap semua tombol/tautan logout di halaman. --}}
<script>
(function () {
    if (window.__konfirmasiLogout) return;
    window.__konfirmasiLogout = true;

    var css = '' +
    '.kl-overlay{position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;padding:18px;background:rgba(2,6,4,.65);backdrop-filter:blur(3px);animation:klMasuk .18s ease}' +
    '.kl-box{width:100%;max-width:400px;padding:26px 24px 22px;border-radius:18px;border-top:6px solid #ffc107;background:#fff;color:#1f2937;text-align:center;box-shadow:0 30px 70px rgba(0,0,0,.45);font-family:inherit}' +
    '.kl-ikon{display:flex;align-items:center;justify-content:center;width:54px;height:54px;margin:0 auto 12px;border-radius:50%;background:#fff6d6;border:2px solid #ffc107;color:#6b4c00;font-size:1.7rem;font-weight:800}' +
    '.kl-box h3{margin:0 0 6px;color:#00351f;font-size:1.2rem;font-weight:800}' +
    '.kl-box p{margin:0 0 20px;color:#4b5563;font-size:.92rem;line-height:1.6}' +
    '.kl-aksi{display:flex;gap:10px}' +
    '.kl-aksi button{flex:1;padding:12px 14px;border-radius:10px;font-weight:800;font-size:.92rem;cursor:pointer;font-family:inherit;transition:.2s}' +
    '.kl-batal{border:2px solid #c9d6cf;background:#fff;color:#1f2937}' +
    '.kl-batal:hover{border-color:#007a3d;color:#007a3d}' +
    '.kl-ya{border:2px solid #dc2626;background:#dc2626;color:#fff}' +
    '.kl-ya:hover{background:#b91c1c;border-color:#b91c1c}' +
    '.kl-aksi button:focus-visible{outline:3px solid rgba(0,122,61,.4);outline-offset:2px}' +
    '@keyframes klMasuk{from{opacity:0}to{opacity:1}}';
    var st = document.createElement('style');
    st.textContent = css;
    document.head.appendChild(st);

    var lolos = false;      // true = klik sudah dikonfirmasi, biarkan lewat
    var overlay = null;
    var fokusAwal = null;

    function tutup() {
        if (overlay) { overlay.remove(); overlay = null; }
        document.removeEventListener('keydown', tombolKeyboard, true);
        if (fokusAwal && fokusAwal.focus) { try { fokusAwal.focus(); } catch (e) {} }
    }

    function tombolKeyboard(e) {
        if (!overlay) return;
        if (e.key === 'Escape') { e.preventDefault(); tutup(); return; }
        if (e.key === 'Tab') {
            var btn = overlay.querySelectorAll('button');
            var awal = btn[0], akhir = btn[btn.length - 1];
            if (e.shiftKey && document.activeElement === awal) { e.preventDefault(); akhir.focus(); }
            else if (!e.shiftKey && document.activeElement === akhir) { e.preventDefault(); awal.focus(); }
        }
    }

    function tampilkan(lanjut) {
        tutup();
        fokusAwal = document.activeElement;
        overlay = document.createElement('div');
        overlay.className = 'kl-overlay';
        overlay.innerHTML =
            '<div class="kl-box" role="alertdialog" aria-modal="true" aria-labelledby="kl-judul" aria-describedby="kl-isi">' +
                '<div class="kl-ikon">!</div>' +
                '<h3 id="kl-judul">Keluar dari akun?</h3>' +
                '<p id="kl-isi">Anda akan keluar dari sesi Super Admin. Yakin ingin logout?</p>' +
                '<div class="kl-aksi">' +
                    '<button type="button" class="kl-batal">Batal</button>' +
                    '<button type="button" class="kl-ya">Ya, Logout</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(overlay);

        overlay.addEventListener('click', function (e) { if (e.target === overlay) tutup(); });
        overlay.querySelector('.kl-batal').addEventListener('click', tutup);
        overlay.querySelector('.kl-ya').addEventListener('click', function () {
            fokusAwal = null;
            tutup();
            lanjut();
        });
        document.addEventListener('keydown', tombolKeyboard, true);
        overlay.querySelector('.kl-batal').focus();
    }

    // Apakah elemen ini tombol/tautan logout?
    function cariLogout(el) {
        if (!el || !el.closest) return null;
        var c = el.closest('a,button,input[type=submit],[data-logout]');
        if (!c || c.closest('.kl-overlay')) return null;
        if (c.hasAttribute('data-logout')) return c;

        var href = (c.getAttribute('href') || '').split('#')[0].split('?')[0];
        if (/\/logout\/?$/i.test(href)) return c;

        var f = c.form || c.closest('form');
        if (f) {
            var act = (f.getAttribute('action') || '').split('?')[0];
            if (/\/logout\/?$/i.test(act)) return c;
        }

        var teks = (c.textContent || c.value || '').replace(/[^\p{L}\s]/gu, '').replace(/\s+/g, ' ').trim();
        if (teks.length <= 20 && /^(log\s?out|logout|keluar|sign\s?out)(\s(akun|sistem|admin))?$/i.test(teks)) return c;
        return null;
    }

    document.addEventListener('click', function (e) {
        if (lolos) return;
        var c = cariLogout(e.target);
        if (!c) return;
        e.preventDefault();
        e.stopPropagation();
        tampilkan(function () {
            lolos = true;
            try { c.click(); } finally { lolos = false; }
        });
    }, true);

    // Cadangan: form logout yang dikirim lewat cara lain
    document.addEventListener('submit', function (e) {
        if (lolos) return;
        var f = e.target;
        var act = ((f.getAttribute && f.getAttribute('action')) || '').split('?')[0];
        if (!/\/logout\/?$/i.test(act)) return;
        e.preventDefault();
        e.stopPropagation();
        tampilkan(function () { f.submit(); });
    }, true);
})();
</script>