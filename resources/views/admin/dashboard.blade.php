<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Super Admin - LAZISNU Magetan</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" media="print" onload="this.media='all'">
<noscript>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</noscript>
<style>
:root{
    --hijau:#0b6b3a;--hijau2:#095a31;--tua:#0a2f22;--tua2:#0f4a35;--muda:#eaf4ee;
    --emas:#d4a72c;--emas2:#bf9421;--kuning:#d4a72c;--hitam:#0b1a13;
    --bg:#f4f6f5;--garis:#e4e9e6;--garis2:#d3dbd7;
    --teks:#14231b;--teks2:#5c6b63;--teks3:#8a978f;
    --merah:#b42318;
    --sw:248px;
    --bayang:0 1px 2px rgba(16,24,20,.05),0 4px 14px rgba(16,24,20,.05);
    --bayang2:0 2px 4px rgba(16,24,20,.06),0 12px 28px rgba(16,24,20,.09);
    --radius:12px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{font-size:14px;-webkit-text-size-adjust:100%;scroll-behavior:smooth}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--bg);min-height:100vh;color:var(--teks);line-height:1.55;font-weight:500;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;text-rendering:optimizeLegibility}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.arab{font-family:'Amiri',serif}
.pola{background-image:none}
:focus-visible{outline:2px solid var(--hijau);outline-offset:2px}

/* ===== SIDEBAR ===== */
.side{position:fixed;top:0;bottom:0;left:0;width:var(--sw);background:var(--tua);color:#fff;overflow-y:auto;padding:18px 14px 24px;z-index:30;transition:left .25s ease,box-shadow .25s ease;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.18) transparent}
.brand{display:flex;flex-direction:column;gap:10px;align-items:center;padding:6px 8px 18px;margin-bottom:14px;text-align:center;border-bottom:1px solid rgba(255,255,255,.10)}
.logo{width:100%;max-width:150px}
.logo img{width:100%;height:auto;display:block;object-fit:contain;filter:brightness(0) invert(1)}
.brand strong{display:block;letter-spacing:.14em;font-size:.95rem;font-weight:800}
.brand small{display:block;color:var(--emas);font-weight:600;letter-spacing:.04em;margin-top:2px}

.grup{margin-bottom:18px}
.grup h6{font-size:.68rem;letter-spacing:.14em;color:rgba(255,255,255,.45);font-weight:700;padding:0 12px 8px}
.grup a{position:relative;display:flex;align-items:center;gap:12px;padding:9px 12px;border-radius:8px;color:rgba(255,255,255,.78);font-weight:600;margin-bottom:2px;transition:background .15s,color .15s}
.grup a i{width:18px;text-align:center;color:rgba(255,255,255,.5);font-size:.95rem;transition:color .15s}
.grup a:hover{background:rgba(255,255,255,.07);color:#fff}
.grup a:hover i{color:var(--emas)}
.grup a.aktif{background:rgba(255,255,255,.11);color:#fff;font-weight:700}
.grup a.aktif:before{content:"";position:absolute;left:-14px;top:8px;bottom:8px;width:4px;border-radius:0 4px 4px 0;background:var(--emas)}
.grup a.aktif i{color:var(--emas)}

/* ===== TOPBAR ===== */
.top{position:fixed;top:0;left:var(--sw);right:0;height:64px;background:rgba(255,255,255,.92);backdrop-filter:saturate(1.4) blur(10px);color:var(--teks);border-bottom:1px solid var(--garis);display:flex;align-items:center;gap:14px;padding:0 24px;z-index:20;transition:left .25s ease}
.top .judul{font-weight:800;font-size:1.1rem;color:var(--teks);line-height:1.25;letter-spacing:-.01em}
.top .tgl{color:var(--teks2);font-size:.78rem;font-weight:500}
.kanan{margin-left:auto;display:flex;align-items:center;gap:10px}
.lonceng{position:relative;width:38px;height:38px;border-radius:10px;background:#fff;border:1px solid var(--garis2);color:var(--teks2);display:flex;align-items:center;justify-content:center;transition:background .15s,color .15s}
.lonceng:hover{background:var(--muda);color:var(--hijau)}
.lonceng b{position:absolute;top:-6px;right:-6px;background:var(--merah);color:#fff;border-radius:9px;font-size:.66rem;padding:0 5px;min-width:18px;text-align:center;border:2px solid #fff;line-height:1.35}
.user{display:flex;align-items:center;gap:10px;padding-left:14px;margin-left:4px;border-left:1px solid var(--garis);font-weight:700;color:var(--teks)}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--tua);color:var(--emas);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem}
#toggle{display:inline-flex;padding:8px 12px;flex:none}
body.side-tutup{--sw:0px}
body.side-tutup .side{left:-270px}

/* ===== MAIN ===== */
.main{margin-left:var(--sw);padding:88px 26px 32px;max-width:1560px;transition:margin-left .25s ease}
.hero{position:relative;background:linear-gradient(135deg,var(--tua) 0%,var(--tua2) 100%);color:#fff;border-radius:14px;padding:24px 28px;margin-bottom:20px;box-shadow:var(--bayang)}
.hero:after{content:"";position:absolute;right:0;top:0;bottom:0;width:38%;border-radius:0 14px 14px 0;background:radial-gradient(circle at 80% 20%,rgba(212,167,44,.18),transparent 60%);pointer-events:none}
.hero>*{position:relative;z-index:1}
.hero .arab{font-size:1.45rem;color:var(--emas)}
.hero h1{font-size:1.45rem;line-height:1.3;font-weight:800;letter-spacing:-.01em;margin-top:2px}
.hero p,.hero>div:not(.arab):not(.ayat){color:rgba(255,255,255,.78)}
.ayat{margin-top:14px;padding-top:12px;border-top:1px solid rgba(255,255,255,.14)}
.ayat .arab{color:#fff;font-size:1.2rem;direction:rtl;text-align:right}
.ayat small{color:rgba(255,255,255,.6)}

.grid{display:grid;gap:18px;margin-bottom:18px}
.g4{grid-template-columns:repeat(4,1fr)}
.g2{grid-template-columns:repeat(2,1fr);align-items:start}
.g3{grid-template-columns:1.5fr 1fr 1fr;align-items:stretch}
.grid>*{min-width:0}

/* ===== CARD ===== */
.card{background:#fff;border:1px solid var(--garis);border-radius:var(--radius);box-shadow:var(--bayang);overflow:hidden;margin-bottom:18px}
.grid>.card{margin-bottom:0}
.card>h3{font-size:.98rem;font-weight:700;padding:15px 20px;background:#fff;border-bottom:1px solid var(--garis);display:flex;gap:10px;align-items:center;color:var(--teks);letter-spacing:-.005em}
.card>h3:before{content:"";width:4px;height:16px;border-radius:2px;background:var(--emas);flex:none}
.isi{padding:20px}

/* ===== STAT ===== */
.stat{padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px;transition:box-shadow .2s,transform .2s}
.stat:hover{box-shadow:var(--bayang2);transform:translateY(-1px)}
.stat div{font-size:.8rem;font-weight:600;color:var(--teks2);min-width:0}
.stat b{display:block;font-size:1.65rem;font-weight:800;color:var(--teks);line-height:1.25;word-break:break-word;letter-spacing:-.02em;margin-top:2px}
.stat i{font-size:1.15rem;width:44px;height:44px;flex:none;border-radius:11px;background:var(--muda);color:var(--hijau);display:flex;align-items:center;justify-content:center}
.stat.k i{background:#fbf3dc;color:#9a7410}
.stat.h{background:linear-gradient(135deg,var(--tua) 0%,var(--tua2) 100%);border-color:transparent;color:#fff}
.stat.h div{color:rgba(255,255,255,.7)}
.stat.h b{color:#fff;font-size:1.3rem}
.stat.h i{background:rgba(212,167,44,.18);color:var(--emas)}

/* ===== TABEL ===== */
.tabel{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;border-collapse:collapse}
th{background:#f7f9f8;color:var(--teks2);text-align:left;padding:11px 16px;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;border-bottom:1px solid var(--garis);white-space:nowrap}
td{padding:14px 16px;border-bottom:1px solid #edf0ee;vertical-align:middle;font-variant-numeric:tabular-nums;font-weight:500;color:var(--teks)}
tr:last-child>td{border-bottom:0}
tr:hover>td{background:#fafcfb}
.kosong{text-align:center;color:var(--teks3);padding:32px}

/* ===== FORM ===== */
label{display:block;font-weight:600;margin-bottom:6px;font-size:.84rem;color:var(--teks)}
input,select,textarea{width:100%;font:inherit;font-weight:500;padding:10px 13px;border:1px solid var(--garis2);border-radius:9px;background:#fff;margin-bottom:14px;color:var(--teks);transition:border-color .15s,box-shadow .15s}
input::placeholder,textarea::placeholder{color:var(--teks3);font-weight:400}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--hijau);box-shadow:0 0 0 3px rgba(11,107,58,.12)}
textarea{resize:vertical}

/* ===== TOMBOL ===== */
.btn{display:inline-flex;gap:7px;align-items:center;justify-content:center;font:inherit;font-weight:600;font-size:.86rem;border:1px solid transparent;border-radius:9px;padding:9px 16px;min-height:38px;cursor:pointer;background:var(--hijau);color:#fff;transition:background .15s,box-shadow .15s,transform .15s;text-align:center;line-height:1.2}
.btn:hover{background:var(--hijau2);box-shadow:0 4px 12px rgba(11,107,58,.22)}
.btn:active{transform:translateY(1px)}
.btn.k{background:var(--emas);color:#1c1503}
.btn.k:hover{background:var(--emas2);box-shadow:0 4px 12px rgba(212,167,44,.3)}
.btn.h{background:#fff;color:var(--teks);border-color:var(--garis2)}
.btn.h:hover{background:#f3f6f4;box-shadow:none}
.btn.m{background:#fff;color:var(--merah);border-color:#efc4bf}
.btn.m:hover{background:var(--merah);color:#fff;border-color:var(--merah);box-shadow:0 4px 12px rgba(180,35,24,.22)}
form.satu{display:inline}

.pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;background:#e3f3ea;color:#0a5a30;border:1px solid #bfe0cd;white-space:nowrap}
.pill.k{background:#fbf3dc;color:#8a6508;border-color:#ecd99a}
.pill.m{background:#fdecea;color:#a1241a;border-color:#f3c6c1}
.bar{height:6px;background:#e7eeea;border-radius:6px;margin:8px 0 6px;overflow:hidden}
.bar i{display:block;height:100%;background:var(--hijau);border-radius:6px}
.thumb{width:64px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--garis)}
details summary{cursor:pointer;color:var(--hijau);font-weight:600;margin:8px 0 4px}
details form{margin-top:10px}

/* ===== ALERT ===== */
.alert{display:flex;align-items:center;gap:10px;padding:13px 18px;border-radius:10px;margin-bottom:18px;background:#ecf8f1;border:1px solid #b7e0c7;border-left:4px solid #1b8a4f;color:#0b4a2a;font-weight:600;box-shadow:var(--bayang);transition:opacity .35s ease,transform .35s ease}
.alert:before{content:"\f058";font-family:"Font Awesome 5 Free";font-weight:900;color:#1b8a4f;font-size:1.05rem;flex:none}
.alert.m{background:#fdf0ee;border-color:#f1c2bc;border-left:4px solid var(--merah);color:#7a1a12}
.alert.m:before{content:"\f06a";color:var(--merah)}
.alert.sembunyi{opacity:0;transform:translateY(-6px)}

.hal{display:none}
.hal.aktif{display:block;animation:masuk .25s ease}
@keyframes masuk{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

/* ===== BERANDA ===== */
.grafik{display:flex;align-items:flex-end;gap:12px;height:200px;padding-top:6px;border-bottom:1px solid var(--garis2)}
.kolom{flex:1;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:4px;min-width:0}
.kolom small{font-size:.7rem;white-space:nowrap;color:var(--teks2)}
.batang{width:62%;max-width:38px;border-radius:6px 6px 0 0;background:linear-gradient(180deg,#1b8a4f,var(--tua2))}
.jam{background:var(--tua);color:#fff;text-align:center;border-radius:12px;padding:12px;margin-bottom:14px}
.jam b{display:block;font-size:1.9rem;color:#fff;font-variant-numeric:tabular-nums;line-height:1.2;letter-spacing:.02em}
.jam small{color:var(--emas);font-weight:700;letter-spacing:.1em}
.kalhead{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:6px}
.kalhead .btn{padding:2px 12px;min-height:30px}
.kal{display:grid;grid-template-columns:repeat(7,1fr);gap:3px;text-align:center}
.kal span{padding:5px 0;border-radius:7px;font-size:.82rem}
.kal .h{font-weight:700;color:var(--teks3);font-size:.72rem;background:none;border:0;min-height:0}
.kal .jumat{background:var(--muda);color:var(--hijau);font-weight:700}
.kal .ini{background:var(--tua);color:#fff;font-weight:800}
.donat{width:140px;height:140px;border-radius:50%;margin:6px auto 18px;display:flex;align-items:center;justify-content:center}
.donat div{width:98px;height:98px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}
.donat b{font-size:1.4rem;line-height:1.2}
.donat small{color:var(--teks2)}
.legenda{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-top:1px solid var(--garis)}

/* ===== DATA DONATUR ===== */
.toolbar{display:flex;gap:10px;align-items:center;padding:14px 20px;background:#fafcfb;border-bottom:1px solid var(--garis)}
.toolbar .ig{flex:1;margin:0}
#cari{margin:0}
#tdonatur{min-width:640px}
#tdonatur td strong{color:var(--teks);font-weight:700}
#tdonatur td a:not(.btn){color:var(--hijau);font-weight:600;display:inline-flex;gap:5px;align-items:center;font-size:.86rem}
#tdonatur td a:not(.btn):hover{text-decoration:underline}
#tdonatur td a:not(.btn):before{content:"\f232";font-family:"Font Awesome 5 Brands";font-weight:400;color:#25d366}
#tdonatur td .nom{display:inline-block;margin-top:2px;color:var(--tua);font-size:1rem}
#tdonatur th:nth-child(1){width:28%}#tdonatur th:nth-child(2){width:24%}#tdonatur th:nth-child(3){width:18%}#tdonatur th:last-child{width:30%}
#tdonatur th:last-child,#tdonatur td:last-child{text-align:left;white-space:nowrap}

/* ===== PENGATURAN ===== */
input[type=file]{padding:7px;background:#fff;cursor:pointer}
input[type=file]::file-selector-button{font:inherit;font-weight:600;border:0;border-radius:7px;padding:6px 12px;margin-right:10px;background:var(--tua);color:#fff;cursor:pointer}
input[type=file]::file-selector-button:hover{background:var(--hijau)}
.set-hero{display:flex;align-items:center;gap:16px}
.set-hero .ikon{width:52px;height:52px;border-radius:12px;background:rgba(212,167,44,.16);border:1px solid rgba(212,167,44,.45);color:var(--emas);display:flex;align-items:center;justify-content:center;font-size:1.35rem;flex:none}
.set-hero p{color:rgba(255,255,255,.78)}
.g3e{grid-template-columns:repeat(3,1fr);align-items:stretch}
.drop{display:block;cursor:pointer;margin:0}
.pv{height:160px;border-radius:12px;border:1.5px dashed #b6c6bc;background:#f6f9f7;display:flex;align-items:center;justify-content:center;overflow:hidden;transition:.2s}
.drop:hover .pv{border-color:var(--hijau);background:#f0f7f3}
.pv img{max-width:92%;max-height:92%;object-fit:contain;display:block}
.pv.cover img{max-width:100%;max-height:100%;width:100%;height:100%;object-fit:cover}
.pv [hidden]{display:none!important}
.pv .kosongpv{text-align:center;color:var(--teks3)}
.pv .kosongpv i{display:block;font-size:1.8rem;margin-bottom:6px;color:#b6c6bc}
.pilih{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px;padding:10px 12px;border-radius:9px;background:var(--tua);color:#fff;font-weight:600;transition:background .15s}
.pilih i{color:var(--emas)}
.drop:hover .pilih{background:var(--hijau)}
.nama{display:block;margin-top:8px;color:var(--teks2);text-align:center;word-break:break-all;font-weight:500;font-size:.8rem}
.ig{position:relative;margin-bottom:14px}
.ig>i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--teks3);width:16px;text-align:center;pointer-events:none}
.ig input,.ig textarea{margin:0;padding-left:38px}
.ig.ta>i{top:18px;transform:none}
.bank{display:inline-block;padding:1px 9px;border-radius:6px;background:var(--tua);color:var(--emas);font-size:.7rem;letter-spacing:.08em;margin-left:6px;vertical-align:middle;font-weight:700}
.savebar{position:sticky;bottom:14px;z-index:5;margin-top:18px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-radius:12px;background:#fff;color:var(--teks2);border:1px solid var(--garis2);box-shadow:var(--bayang2)}
.savebar .btn{padding:10px 20px}
.petunjuk{margin:-4px 0 14px;padding:11px 14px;border-radius:9px;background:#fbf6e6;border:1px solid #efe0ac;color:#6b5409;font-size:.84rem;line-height:1.6}

/* ===== FAQ ===== */
.gfaq{grid-template-columns:1fr 1.7fr;align-items:start}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}
.chip,.kchip{font:inherit;font-weight:600;font-size:.82rem;padding:5px 13px;border-radius:999px;border:1px solid var(--garis2);background:#fff;color:var(--teks2);cursor:pointer;transition:.15s}
.chip:hover,.kchip:hover{border-color:var(--hijau);color:var(--hijau)}
.chip.aktif,.kchip.aktif{background:var(--tua);border-color:var(--tua);color:#fff}
.kchip{padding:4px 12px}
.kat-pilih{margin:-4px 0 14px}
.faq-item{border:1px solid var(--garis);border-radius:11px;background:#fff;margin-bottom:10px;overflow:hidden;transition:.2s}
.faq-item:hover{border-color:var(--garis2);box-shadow:var(--bayang)}
.faq-item[open]{border-color:#b9d6c5;box-shadow:var(--bayang)}
.faq-item>summary{list-style:none;display:flex;align-items:center;gap:12px;padding:13px 14px;margin:0;color:var(--teks);font-weight:600;cursor:pointer}
.faq-item>summary::-webkit-details-marker{display:none}
.faq-item .no{width:28px;height:28px;border-radius:8px;background:var(--muda);color:var(--hijau);display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex:none}
.faq-item .q{flex:1;min-width:0}
.faq-item>summary>i{color:var(--teks3);transition:transform .2s}
.faq-item[open]>summary>i{transform:rotate(180deg)}
.faq-item .jawab{padding:14px 18px 18px 54px;color:var(--teks2);border-top:1px solid var(--garis);background:#fafcfb}
.faq-item .aksi{display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;margin-top:14px}
.faq-item .ubah{flex:1;min-width:220px}
.faq-item .ubah summary{display:inline-flex;gap:6px;align-items:center;padding:8px 13px;border-radius:8px;background:#fff;border:1px solid var(--garis2);color:var(--teks);margin:0;font-weight:600}
.faq-item .ubah form{margin-top:12px}
.faq-kosong{text-align:center;color:var(--teks3);padding:32px 10px}
.faq-kosong i{display:block;font-size:2rem;color:#b6c6bc;margin-bottom:8px}

.aksi-d{display:inline-flex;gap:8px;align-items:center;justify-content:flex-start;flex-wrap:wrap}
.aksi-d .btn{padding:7px 12px;min-height:34px;font-size:.82rem}
.btn.wa{background:#fff;color:#0f7a43;border-color:#b9dfc9}
.btn.wa:hover{background:#0f7a43;color:#fff;border-color:#0f7a43}
.sudah{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:8px;background:var(--muda);border:1px solid #bfe0cd;color:#0a5a30;font-weight:700;font-size:.8rem;white-space:nowrap}
.sudah.tolak{background:#fdecea;border-color:#f3c6c1;color:#a1241a}
small.alasan{display:block;margin-top:5px;color:#a1241a;font-weight:600;white-space:normal;max-width:240px}

/* ===== DIALOG KONFIRMASI ===== */
.dlg-back{position:fixed;inset:0;z-index:100;background:rgba(10,24,17,.55);backdrop-filter:blur(3px);display:flex;align-items:center;justify-content:center;padding:16px;animation:dlgFade .15s ease}
.dlg-back[hidden]{display:none}
.dlg{width:100%;max-width:430px;max-height:calc(100vh - 32px);overflow-y:auto;background:#fff;border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.3);padding:26px;text-align:center;animation:dlgNaik .2s ease}
.dlg-ikon{width:56px;height:56px;margin:0 auto 14px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;background:var(--muda);color:var(--hijau)}
.dlg.bahaya .dlg-ikon{background:#fdecea;color:var(--merah)}
.dlg h4{font-size:1.1rem;font-weight:800;color:var(--teks);margin-bottom:6px}
.dlg p{color:var(--teks2);margin-bottom:14px}
.dlg-info{display:flex;justify-content:space-between;gap:12px;padding:12px 14px;margin-bottom:14px;border-radius:10px;background:#f6f9f7;border:1px solid var(--garis);text-align:left}
.dlg-info small{display:block;color:var(--teks2);font-weight:600;font-size:.7rem;text-transform:uppercase;letter-spacing:.06em}
.dlg-info b{display:block;color:var(--teks)}
.dlg textarea{margin-bottom:4px}
.dlg-hit{display:block;text-align:right;color:var(--teks2);font-size:.76rem;margin-bottom:10px}
.dlg-aksi{display:flex;gap:10px;justify-content:center;margin-top:8px}
.dlg-aksi .btn{min-width:120px}
.dlg-aksi .btn.m{background:var(--merah);color:#fff;border-color:var(--merah)}
@keyframes dlgFade{from{opacity:0}to{opacity:1}}
@keyframes dlgNaik{from{opacity:0;transform:translateY(10px) scale(.97)}to{opacity:1;transform:none}}
@media(max-width:420px){.dlg-aksi{flex-direction:column-reverse}.dlg-aksi .btn{width:100%}}

/* ===== RESPONSIF ===== */
@media(max-width:1200px){.g3{grid-template-columns:1fr 1fr}.g3>.card:first-child{grid-column:1/-1}}
@media(max-width:1000px){
    .g4{grid-template-columns:repeat(2,1fr)}
    .g2,.g3,.gfaq{grid-template-columns:1fr}
    .g3e{grid-template-columns:1fr}
    .g3>.card:first-child{grid-column:auto}
    .top .tgl,.user span{display:none}
    .savebar{flex-direction:column;align-items:stretch;text-align:center}
}
@media(max-width:760px){
    .side{left:-270px;box-shadow:none}
    .side.buka,body.side-tutup .side.buka{left:0;box-shadow:0 0 0 100vmax rgba(10,24,17,.5)}
    body.side-tutup .side{left:-270px}
    .top{left:0;padding:0 14px;gap:8px}
    .main{margin-left:0;padding:82px 14px 24px}
    .g4{grid-template-columns:1fr 1fr;gap:12px}
    .stat{padding:14px;flex-direction:column-reverse;align-items:flex-start}
    .stat b{font-size:1.2rem}
    .stat.h b{font-size:1.05rem}
    .kanan{gap:6px}
    .kanan .teks{display:none}
    .kanan .btn{padding:8px 11px}
    .user{padding-left:8px}
    .hero{padding:18px}
    .hero h1{font-size:1.2rem}
    .set-hero .ikon{width:44px;height:44px;font-size:1.15rem}
    .toolbar{padding:12px}
    .faq-item .jawab{padding:14px}

    /* tabel donatur menjadi kartu */
    #tdonatur{min-width:0}
    #tdonatur thead{display:none}
    #tdonatur,#tdonatur tbody{display:block}
    #tdonatur tbody tr{display:block;margin:12px;border:1px solid var(--garis);border-left:4px solid var(--hijau);border-radius:12px;background:#fff;box-shadow:var(--bayang);overflow:hidden}
    #tdonatur tbody tr:hover td{background:transparent}
    #tdonatur td{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;padding:11px 14px;border-bottom:1px dashed var(--garis);background:transparent;text-align:right!important;white-space:normal!important}
    #tdonatur td:last-child{border-bottom:0;background:#f6f9f7}
    #tdonatur td:before{content:attr(data-label);font-weight:700;font-size:.7rem;letter-spacing:.06em;text-transform:uppercase;color:var(--teks2);text-align:left;flex:none;padding-top:2px}
    #tdonatur td.kosong{display:block;text-align:center!important}
    #tdonatur td.kosong:before{content:none}
}
@media(max-width:420px){
    .g4{grid-template-columns:1fr}
    .top .judul{font-size:1rem}
    .grafik{gap:5px}
    .kolom small{font-size:.6rem}
    .jam b{font-size:1.6rem}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
@media print{
    .dlg-back{display:none!important}
    .side,.top,.btn,.alert{display:none!important}
    .main{margin:0;padding:0;max-width:none}
    body{background:#fff}
    .card{box-shadow:none;break-inside:avoid}
}

/* ===== SIDEBAR BERKOTAK + BANNER BERPOLA (sengaja paling bawah) ===== */
:root{--pola-admin:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80'%3E%3Cg fill='none' stroke='%23d4a72c' stroke-opacity='.18'%3E%3Cpath d='M20 20h40v40H20z'/%3E%3Cpath d='M40 12l28 28-28 28-28-28z'/%3E%3C/g%3E%3C/svg%3E")}

/* Sidebar */
.side{background:#07160e var(--pola-admin)!important;padding:16px 14px 24px!important}
.brand{border:1px solid rgba(212,167,44,.5)!important;border-radius:14px!important;background:rgba(0,0,0,.38)!important;padding:18px 10px 16px!important;margin-bottom:14px!important}
.brand strong{color:#fff!important}
.brand small{color:#d4a72c!important;font-weight:700!important}

.grup{border:1px solid rgba(255,255,255,.12)!important;border-radius:14px!important;background:rgba(0,0,0,.36)!important;padding:12px 10px 8px!important;margin-bottom:14px!important}
.grup h6{color:#d4a72c!important;font-weight:800!important;letter-spacing:.12em!important;padding:0 8px 9px!important;margin-bottom:8px!important;border-bottom:1px solid rgba(212,167,44,.3)!important}
.grup a{color:#fff!important;font-weight:700!important;border-radius:9px!important;padding:10px 12px!important}
.grup a i{color:#d4a72c!important}
.grup a:hover{background:rgba(255,255,255,.09)!important}
.grup a.aktif{background:#0b7a3e!important;color:#fff!important}
.grup a.aktif:before{left:0!important;top:0!important;bottom:0!important;width:4px!important;border-radius:9px 0 0 9px!important;background:#d4a72c!important}
.grup a.aktif i{color:#fff!important}

/* Banner "Assalamu'alaikum" */
.hero{overflow:hidden!important;background:linear-gradient(135deg,#0c4429 0%,#0f5233 100%)!important;border-radius:20px!important;border-bottom:6px solid #f2b705!important;padding:24px 28px 22px!important}
.hero:before{content:""!important;position:absolute!important;inset:0!important;background:var(--pola-admin)!important;pointer-events:none!important;z-index:0!important}
.hero:after{display:none!important}
.hero>*{position:relative;z-index:1}
.hero .arab{color:#f2b705!important}
.hero h1{color:#fff!important}
.ayat{border-top:1px solid rgba(255,255,255,.25)!important}

/* ===== AKSI DONATUR: satu baris sejajar, tombol ringkas (hanya layar lebar) ===== */
@media(min-width:761px){
    #tdonatur{min-width:860px}
    #tdonatur th:nth-child(1){width:20%}
    #tdonatur th:nth-child(2){width:18%}
    #tdonatur th:nth-child(3){width:14%}
    #tdonatur th:last-child{width:48%}
    #tdonatur td:last-child{white-space:nowrap}
    #tdonatur .aksi-d{display:inline-flex;flex-wrap:nowrap;align-items:center;gap:6px;white-space:nowrap}
    #tdonatur .aksi-d form.satu{display:inline-flex;margin:0}
    #tdonatur .aksi-d .btn{padding:5px 10px;min-height:30px;font-size:.76rem;gap:5px;border-radius:8px;white-space:nowrap;flex:none}
    #tdonatur .aksi-d .btn i{font-size:.74rem}
    #tdonatur .aksi-d .sudah{padding:4px 9px;font-size:.74rem;flex:none}
    #tdonatur .aksi-d form[data-konfirmasi="hapus"] .btn{padding:5px 9px;min-width:30px}
}
</style>
</head>
<body>
@php
    // Menu 'testimoni' dihapus: bagian Testimoni di beranda publik sekarang diambil dari FAQ
    $jenis = [
        'profil'    => ['Profil, Visi & Misi', 'fa-mosque', 'Judul (mis. Visi atau Misi)', 'Keterangan singkat'],
        'struktur'  => ['Bagan Struktur', 'fa-sitemap', 'Judul Bagan (mis. Struktur 2026-2031)', 'Keterangan / periode'],
        'pengurus'  => ['Struktur Pengurus', 'fa-user-tie', 'Nama Pengurus', 'Jabatan'],
        'berita'    => ['Berita & Kegiatan', 'fa-newspaper', 'Judul Berita', 'Tanggal / Lokasi'],
        'galeri'    => ['Galeri Dokumentasi', 'fa-images', 'Judul Foto', 'Tanggal / Lokasi'],
        'faq'       => ['FAQ', 'fa-question-circle', 'Pertanyaan', 'Kategori'],
    ];
    $siap = \Illuminate\Support\Facades\Schema::hasTable('contents') && \Illuminate\Support\Facades\Route::has('admin.contents.store');
    $contents = $siap ? \App\Models\Content::when(\Illuminate\Support\Facades\Schema::hasColumn('contents', 'sort_order'), fn ($q) => $q->orderBy('sort_order'))->latest()->get()->groupBy('type') : collect();
    $nama = auth()->user()->name ?? 'Admin';
@endphp

<aside class="side" id="side">
    <div class="brand">
        <div class="logo"><img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU"></div>
        <div><strong>LAZISNU</strong><small>PCNU Magetan</small></div>
    </div>
    <div class="grup">
        <h6>UTAMA</h6>
        <a href="#beranda"><i class="fas fa-home"></i>Beranda</a>
        <a href="#donatur"><i class="fas fa-hand-holding-heart"></i>Data Donatur</a>
        <a href="#program"><i class="fas fa-seedling"></i>Program Donasi</a>
        <a href="{{ route('admin.laporan') }}"><i class="fas fa-chart-pie"></i>Laporan</a>
        <a href="#hero"><i class="fas fa-images"></i>Banner Hero</a>
    </div>
    <div class="grup">
        <h6>COMPANY PROFILE</h6>
        @foreach($jenis as $key => $j)
            <a href="#{{ $key }}"><i class="fas {{ $j[1] }}"></i>{{ $j[0] }}</a>
        @endforeach
    </div>
    <div class="grup">
        <h6>SISTEM</h6>
        <a href="#pengaturan"><i class="fas fa-cog"></i>Pengaturan</a>
    </div>
</aside>

<header class="top">
    <button class="btn h" id="toggle" type="button" aria-label="Buka / tutup menu" title="Buka / tutup menu"><i class="fas fa-bars"></i></button>
    <div><div class="judul" id="judul">Beranda</div><div class="tgl" id="tanggal"></div></div>
    <div class="kanan">
        <a href="#donatur" class="lonceng" title="Menunggu verifikasi"><i class="fas fa-bell"></i>@if($stats['pending_count'] > 0)<b>{{ $stats['pending_count'] }}</b>@endif</a>
        <a href="{{ route('home') }}" target="_blank" class="btn k"><i class="fas fa-globe"></i><span class="teks">Lihat Website</span></a>
        <form method="POST" action="{{ route('admin.logout') }}" class="satu" data-konfirmasi="logout">@csrf<button type="submit" class="btn h"><i class="fas fa-sign-out-alt"></i><span class="teks">Logout</span></button></form>
        <div class="user"><div class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div><span>{{ $nama }}</span></div>
    </div>
</header>

<main class="main">
    @if(session('success'))<div class="alert" id="flashAlert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert m" id="flashAlert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    <section class="hal" id="beranda" data-judul="Beranda">
        <div class="hero">
            <div class="arab">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            <h1>Assalamu'alaikum, {{ $nama }}</h1>
            <div>Selamat berkhidmat mengelola amanah umat di NU Care - LAZISNU Kabupaten Magetan.</div>
            <div class="ayat">
                <div class="arab">خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا</div>
                <small>QS. At-Taubah: 103, tentang zakat yang membersihkan dan menyucikan.</small>
            </div>
        </div>
        <div class="grid g4">
            <div class="card stat"><div>Total Program<b>{{ $stats['total_programs'] }}</b></div><i class="fas fa-seedling"></i></div>
            <div class="card stat k"><div>Form Masuk<b>{{ $stats['total_donations'] }}</b></div><i class="fas fa-envelope"></i></div>
            <div class="card stat k"><div>Menunggu Verifikasi<b>{{ $stats['pending_count'] }}</b></div><i class="fas fa-hourglass-half"></i></div>
            <div class="card stat h"><div>Donasi Terverifikasi<b>Rp {{ number_format($stats['verified_amount'], 0, ',', '.') }}</b></div><i class="fas fa-wallet"></i></div>
        </div>
        @php
            $bulanan = collect(range(5, 0))->map(function ($i) use ($donations) {
                $b = now('Asia/Jakarta')->startOfMonth()->subMonths($i);
                $total = $donations->filter(fn ($d) => $d->status === 'verified' && $d->created_at && $d->created_at->copy()->timezone('Asia/Jakarta')->format('Y-m') === $b->format('Y-m'))->sum('amount');
                return ['label' => $b->locale('id')->translatedFormat('M y'), 'total' => $total];
            });
            $puncak = max(1, $bulanan->max('total'));
            $semua = $stats['total_donations'];
            $ok = $donations->where('status', 'verified')->count();
            $nTolak = $donations->where('status', 'rejected')->count();
            $pOk = $semua > 0 ? round($ok / $semua * 100, 2) : 0;
            $pPend = $semua > 0 ? round($stats['pending_count'] / $semua * 100, 2) : 0;
            $pAkhir = $pOk + $pPend;
            $warna = $semua > 0 ? "conic-gradient(#0b6b3a 0 {$pOk}%, #d4a72c {$pOk}% {$pAkhir}%, #b42318 {$pAkhir}% 100%)" : '#e3ece6';
        @endphp
        <div class="grid g3">
            <div class="card"><h3>Grafik Donasi Terverifikasi (6 Bulan)</h3><div class="isi">
                <div class="grafik">
                    @foreach($bulanan as $b)
                        <div class="kolom" title="Rp {{ number_format($b['total'], 0, ',', '.') }}">
                            <small>{{ $b['total'] > 0 ? number_format($b['total'] / 1000, 0, ',', '.').' rb' : '0' }}</small>
                            <div class="batang" style="height: {{ max(2, round($b['total'] / $puncak * 150)) }}px"></div>
                            <small><b>{{ $b['label'] }}</b></small>
                        </div>
                    @endforeach
                </div>
            </div></div>
            <div class="card"><h3>Status Formulir</h3><div class="isi">
                <div class="donat" style="background: {{ $warna }}"><div><b>{{ $semua }}</b><small>formulir</small></div></div>
                <div class="legenda"><span class="pill">Terverifikasi</span><b>{{ $ok }}</b></div>
                <div class="legenda"><span class="pill k">Pending</span><b>{{ $stats['pending_count'] }}</b></div>
                <div class="legenda"><span class="pill m">Ditolak</span><b>{{ $nTolak }}</b></div>
            </div></div>
            <div class="card"><h3>Waktu & Kalender</h3><div class="isi">
                <div class="jam"><b id="jam">--:--:--</b><small>WIB</small></div>
                <div class="kalhead"><button type="button" class="btn h" id="mundur">&lsaquo;</button><strong id="bulan"></strong><button type="button" class="btn h" id="maju">&rsaquo;</button></div>
                <div class="kal" id="kalender"></div>
            </div></div>
        </div>
        <div class="grid g2">
            <div class="card"><h3>Donatur Terbaru</h3><div class="tabel"><table>
                <tr><th>Nama</th><th>Nominal</th><th>Status</th></tr>
                @forelse($donations->take(5) as $d)
                    <tr><td>{{ $d->donor_name }}</td><td>Rp {{ number_format($d->amount, 0, ',', '.') }}</td><td><span class="pill {{ $d->status === 'verified' ? '' : ($d->status === 'rejected' ? 'm' : 'k') }}">{{ $d->status === 'verified' ? 'Terverifikasi' : ($d->status === 'rejected' ? 'Ditolak' : 'Pending') }}</span></td></tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada donatur masuk.</td></tr>
                @endforelse
            </table></div></div>
            <div class="card"><h3>Aksi Cepat</h3><div class="isi grid g2" style="margin:0">
                <a href="#program" class="btn">Tambah Program</a>
                <a href="#berita" class="btn k">Tulis Berita</a>
                <a href="#galeri" class="btn h">Unggah Foto</a>
                <a href="#pengaturan" class="btn h">Atur Rekening & QR</a>
            </div></div>
        </div>
    </section>

    <section class="hal" id="donatur" data-judul="Data Donatur">
        <div class="card"><h3>Formulir Calon Donatur</h3>
            <div class="toolbar"><div class="ig"><i class="fas fa-search"></i><input type="search" id="cari" placeholder="Cari nama, nomor WA, atau jenis donasi..."></div></div>
            <div class="tabel"><table id="tdonatur">
                <thead><tr><th>Donatur</th><th>Jenis & Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($donations as $d)
                    @php $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $d->whatsapp)); @endphp
                    <tr>
                        <td data-label="Donatur"><span><strong>{{ $d->donor_name }}</strong><br><a href="https://wa.me/{{ $wa }}" target="_blank">{{ $d->whatsapp }}</a></span></td>
                        <td data-label="Jenis & Nominal"><span>{{ $d->donation_types }}<br><strong class="nom">Rp {{ number_format($d->amount, 0, ',', '.') }}</strong></span></td>
                        <td data-label="Status"><span><span class="pill {{ $d->status === 'verified' ? '' : ($d->status === 'rejected' ? 'm' : 'k') }}">{{ $d->status === 'verified' ? 'Terverifikasi' : ($d->status === 'rejected' ? 'Ditolak' : 'Pending') }}</span>@if($d->status === 'rejected' && $d->rejection_note)<small class="alasan">Alasan: {{ $d->rejection_note }}</small>@endif</span></td>
                        <td data-label="Aksi"><span class="aksi-d"><a href="https://wa.me/{{ $wa }}" target="_blank" class="btn wa"><i class="fab fa-whatsapp"></i>Hubungi</a>
                            @if($d->status === 'verified')
                                <span class="sudah"><i class="fas fa-check-circle"></i>Selesai</span>
                                <form method="POST" action="{{ route('admin.donations.unverify', $d->id) }}" class="satu" data-konfirmasi="batal" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}" data-pesan="Verifikasi dibatalkan dan status kembali ke Pending. Nominal ini keluar dari angka Terkumpul program.">@csrf @method('PATCH')<button class="btn h"><i class="fas fa-undo"></i>Batal Verifikasi</button></form>
                            @elseif($d->status === 'rejected')
                                <span class="sudah tolak"><i class="fas fa-times-circle"></i>Ditolak</span>
                                <form method="POST" action="{{ route('admin.donations.unverify', $d->id) }}" class="satu" data-konfirmasi="batal" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}" data-pesan="Penolakan dibatalkan dan status kembali ke Pending, sehingga bisa diverifikasi lagi.">@csrf @method('PATCH')<button class="btn h"><i class="fas fa-undo"></i>Buka Lagi</button></form>
                            @else
                                <form method="POST" action="{{ route('admin.donations.verify', $d->id) }}" class="satu" data-konfirmasi="verif" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}">@csrf @method('PATCH')<button class="btn"><i class="fas fa-check"></i>Verifikasi</button></form>
                                @if(\Illuminate\Support\Facades\Route::has('admin.donations.reject'))
                                <form method="POST" action="{{ route('admin.donations.reject', $d->id) }}" class="satu" data-konfirmasi="tolak" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}">@csrf @method('PATCH')<input type="hidden" name="rejection_note" value=""><button class="btn m"><i class="fas fa-times"></i>Tolak</button></form>
                                @endif
                            @endif
                            <form method="POST" action="{{ route('admin.donations.destroy', $d->id) }}" class="satu" data-konfirmasi="hapus" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}" data-pesan="{{ $d->status === 'verified' ? 'Donasi ini sudah terverifikasi. Menghapusnya akan mengurangi angka Terkumpul program dan tidak bisa dikembalikan.' : 'Data donasi ini akan dihapus permanen dan tidak bisa dikembalikan.' }}">@csrf @method('DELETE')<button class="btn m" title="Hapus data"><i class="fas fa-trash"></i></button></form>
                        </span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Belum ada formulir donatur masuk.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </section>

    <section class="hal" id="program" data-judul="Program Donasi">
        <div class="grid g2">
            <div class="card"><h3>Tambah Program</h3><div class="isi">
                <form method="POST" action="{{ route('admin.programs.store') }}" enctype="multipart/form-data">@csrf
                    <label>Pilar Program</label>
                    <select name="pilar_code" required>
                        <option value="kemanusiaan">NU Peduli Kemanusiaan</option><option value="cerdas">NU Cerdas</option><option value="sehat">NU Sehat</option><option value="berdaya">NU Berdaya</option><option value="hijau">NU Hijau / Pangan</option>
                    </select>
                    <label>Judul Program</label><input name="title" required>
                    <label>Indikator Manfaat</label><input name="indicator" required>
                    <label>Deskripsi</label><textarea name="description" rows="3" required></textarea>
                    <label>Target (Rp)</label><input type="number" name="target_amount" value="50000000" required>
                    <p style="margin:-6px 0 14px;color:var(--teks2);font-size:.84rem">Jumlah terkumpul dihitung otomatis dari donasi yang sudah diverifikasi.</p>
                    <label>Gambar</label><input type="file" name="image" accept="image/*">
                    <button class="btn">Simpan Program</button>
                </form>
            </div></div>
            <div class="card"><h3>Daftar Program Aktif</h3><div class="tabel"><table>
                <tr><th>Gambar</th><th>Program</th><th>Aksi</th></tr>
                @forelse($programs as $p)
                    @php $persen = $p->target_amount > 0 ? min(100, round($p->collected_amount / $p->target_amount * 100)) : 0; @endphp
                    <tr>
                        <td>@if($p->image)<img class="thumb" src="{{ asset('storage/'.$p->image) }}" alt="">@else - @endif</td>
                        <td><strong>{{ $p->title }}</strong><div class="bar"><i style="width:{{ $persen }}%"></i></div><small>Rp {{ number_format($p->collected_amount, 0, ',', '.') }} ({{ $persen }}%)</small>
                            @if(\Illuminate\Support\Facades\Route::has('admin.programs.update'))
                            <details><summary>Ubah</summary>
                                <form method="POST" action="{{ route('admin.programs.update', $p->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                    <input name="title" value="{{ $p->title }}" required><input name="indicator" value="{{ $p->indicator }}" required>
                                    <input type="number" name="target_amount" value="{{ (int) $p->target_amount }}" required>
                                    <input type="file" name="image" accept="image/*"><button class="btn">Simpan</button>
                                </form>
                            </details>
                            @endif
                        </td>
                        <td><form method="POST" action="{{ route('admin.programs.destroy', $p->id) }}" class="satu" data-konfirmasi="hapus" data-pesan="Hapus program ini?">@csrf @method('DELETE')<button class="btn m">Hapus</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada program.</td></tr>
                @endforelse
            </table></div></div>
        </div>
    </section>

    <section class="hal" id="laporan" data-judul="Laporan Donasi">
        <div class="card"><h3>Rekap per Jenis Donasi</h3><div class="tabel"><table>
            <tr><th>Jenis</th><th>Jumlah Form</th><th>Terverifikasi</th><th>Pending</th><th>Ditolak</th></tr>
            @forelse($donations->groupBy('donation_types') as $tipe => $list)
                <tr><td>{{ $tipe }}</td><td>{{ $list->count() }}</td><td>Rp {{ number_format($list->where('status', 'verified')->sum('amount'), 0, ',', '.') }}</td><td>Rp {{ number_format($list->where('status', 'pending')->sum('amount'), 0, ',', '.') }}</td><td>{{ $list->where('status', 'rejected')->count() }} form</td></tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada data untuk dilaporkan.</td></tr>
            @endforelse
        </table></div><div class="isi"><button class="btn k" type="button" onclick="window.print()"><i class="fas fa-print"></i>Cetak Laporan</button></div></div>
    </section>

    @foreach($jenis as $key => $j)
    <section class="hal" id="{{ $key }}" data-judul="{{ $j[0] }}">
        @if(!$siap)
            <div class="alert m">Menu ini belum aktif. Salin file Model, Controller, dan migration, tambahkan route, lalu jalankan <b>php artisan migrate</b>.</div>
        @elseif($key === 'faq')
        @php
            $faqs = $contents->get('faq', collect());
            $kats = $faqs->pluck('subtitle')->filter()->unique()->values();
            $katSaran = collect(['Zakat', 'Infak & Sedekah', 'Wakaf', 'Donasi', 'Umum'])->merge($kats)->unique()->values();
        @endphp
        <div class="hero set-hero">
            <div class="ikon"><i class="fas fa-question-circle"></i></div>
            <div>
                <h1>Pertanyaan Umum (FAQ)</h1>
                <p>Kelola pertanyaan & jawaban yang tampil di website publik. Saat ini ada {{ $faqs->count() }} pertanyaan.</p>
            </div>
        </div>

        {{-- Pertanyaan yang dikirim pengunjung dari website, dijawab di sini --}}
        @include('admin.faq-masuk')

        <div class="grid gfaq">
            <div class="card"><h3>Tambah Pertanyaan</h3><div class="isi">
                <form method="POST" action="{{ route('admin.contents.store') }}">@csrf
                    <input type="hidden" name="type" value="faq">
                    <label>Pertanyaan</label>
                    <div class="ig"><i class="fas fa-question"></i><input name="title" placeholder="Contoh: Apa itu zakat fitrah?" required></div>
                    <label>Kategori</label>
                    <div class="ig"><i class="fas fa-tag"></i><input name="subtitle" placeholder="Pilih di bawah atau ketik kategori baru"></div>
                    <div class="chips kat-pilih">
                        @foreach($katSaran as $k)<button type="button" class="kchip" data-isi="{{ $k }}">{{ $k }}</button>@endforeach
                    </div>
                    <label>Jawaban</label>
                    <textarea name="body" rows="6" placeholder="Tulis jawaban yang jelas dan singkat..." required></textarea>
                    <button class="btn"><i class="fas fa-plus-circle"></i>Simpan FAQ</button>
                </form>
            </div></div>

            <div class="card"><h3>Daftar FAQ ({{ $faqs->count() }})</h3><div class="isi">
                <div class="ig"><i class="fas fa-search"></i><input type="search" id="cariFaq" placeholder="Cari pertanyaan atau jawaban..."></div>
                @if($kats->count())
                    <div class="chips">
                        <button type="button" class="chip aktif" data-kat="">Semua</button>
                        @foreach($kats as $k)<button type="button" class="chip" data-kat="{{ $k }}">{{ $k }}</button>@endforeach
                    </div>
                @endif
                <div id="listFaq">
                    @forelse($faqs as $c)
                        <details class="faq-item" data-kat="{{ $c->subtitle }}">
                            <summary>
                                <span class="no">{{ $loop->iteration }}</span>
                                <span class="q">{{ $c->title }}</span>
                                @if($c->subtitle)<span class="pill">{{ $c->subtitle }}</span>@endif
                                <i class="fas fa-chevron-down"></i>
                            </summary>
                            <div class="jawab">
                                {!! nl2br(e($c->body)) !!}
                                <div class="aksi">
                                    <details class="ubah"><summary><i class="fas fa-edit"></i>Ubah</summary>
                                        <form method="POST" action="{{ route('admin.contents.update', $c->id) }}">@csrf @method('PUT')
                                            <input type="hidden" name="type" value="faq">
                                            <input name="title" value="{{ $c->title }}" required>
                                            <div class="ig"><i class="fas fa-tag"></i><input name="subtitle" value="{{ $c->subtitle }}" placeholder="Kategori"></div>
                                            <div class="chips kat-pilih">
                                                @foreach($katSaran as $k)<button type="button" class="kchip {{ $c->subtitle === $k ? 'aktif' : '' }}" data-isi="{{ $k }}">{{ $k }}</button>@endforeach
                                            </div>
                                            <textarea name="body" rows="4" required>{{ $c->body }}</textarea>
                                            <button class="btn"><i class="fas fa-save"></i>Simpan</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('admin.contents.destroy', $c->id) }}" class="satu" data-konfirmasi="hapus" data-pesan="Hapus FAQ ini?">@csrf @method('DELETE')<button class="btn m"><i class="fas fa-trash"></i>Hapus</button></form>
                                </div>
                            </div>
                        </details>
                    @empty
                        <div class="faq-kosong"><i class="fas fa-comments"></i>Belum ada FAQ.<br>Tambahkan pertanyaan pertama lewat form di sebelah.</div>
                    @endforelse
                </div>
                <div class="faq-kosong" id="faqKosong" hidden><i class="fas fa-search"></i>Tidak ada FAQ yang cocok.</div>
            </div></div>
        </div>
        @else
        @php $adaFoto = $key !== 'profil'; @endphp
        <div class="grid g2">
            <div class="card"><h3>Tambah {{ $j[0] }}</h3><div class="isi">
                <form method="POST" action="{{ route('admin.contents.store') }}" @if($adaFoto) enctype="multipart/form-data" @endif>@csrf
                    <input type="hidden" name="type" value="{{ $key }}">
                    @if($key === 'profil')
                        <div class="petunjuk">
                            <b>Cara mengisi:</b> buat satu data berjudul <b>Visi</b> dan satu data berjudul <b>Misi</b>.
                            Untuk Misi, tulis <b>satu poin per baris</b> di kolom Isi. Tampil otomatis di bagian Visi &amp; Misi website publik.
                        </div>
                    @endif
                    <label>{{ $j[2] }}</label><input name="title" required>
                    <label>{{ $j[3] }}</label><input name="subtitle">
                    @if($key === 'pengurus')
                        <label>Urutan Jabatan</label><input type="number" name="sort_order" min="0" max="9999" value="0">
                        <p style="margin:-6px 0 14px;color:var(--teks2);font-size:.84rem">Angka kecil tampil lebih dulu di website. Contoh: 1 = Ketua, 2 = Wakil Ketua, 3 = Sekretaris.</p>
                    @endif
                    @if($key === 'struktur')
                        <p style="margin:0 0 14px;color:var(--teks2);font-size:.84rem">Gambar bagan yang paling baru diunggah akan tampil di bagian Struktur Organisasi pada beranda.</p>
                    @endif
                    <label>Isi / Deskripsi</label><textarea name="body" rows="{{ $key === 'profil' ? 7 : 4 }}" @if($key === 'profil') required placeholder="Visi: tulis satu kalimat. Misi: satu poin per baris." @endif></textarea>
                    @if($adaFoto)
                        <label>{{ $key === 'struktur' ? 'Gambar Bagan Struktur (maks. 4 MB)' : ($key === 'pengurus' ? 'Foto Pengurus (maks. 2 MB)' : 'Foto (maks. 2 MB)') }}</label><input type="file" name="image" accept="image/*">
                    @endif
                    <button class="btn">Simpan</button>
                </form>
            </div></div>
            <div class="card"><h3>Daftar {{ $j[0] }}</h3><div class="tabel"><table>
                <tr>@if($adaFoto)<th>Foto</th>@endif<th>Isi</th><th>Aksi</th></tr>
                @forelse($contents->get($key, collect()) as $c)
                    <tr>
                        @if($adaFoto)<td>@if($c->image)<img class="thumb" src="{{ asset('storage/'.$c->image) }}" alt="">@else - @endif</td>@endif
                        <td><strong>{{ $c->title }}</strong>@if($key === 'pengurus') <span class="pill">Urutan {{ (int) $c->sort_order }}</span>@endif<br><small>{{ $c->subtitle }}</small>
                            @if($key === 'profil' && $c->body)<div style="margin-top:6px;color:var(--teks2);font-size:.85rem;white-space:pre-line">{{ \Illuminate\Support\Str::limit($c->body, 160) }}</div>@endif
                            <details><summary>Ubah</summary>
                                <form method="POST" action="{{ route('admin.contents.update', $c->id) }}" @if($adaFoto) enctype="multipart/form-data" @endif>@csrf @method('PUT')
                                    <input type="hidden" name="type" value="{{ $key }}">
                                    <input name="title" value="{{ $c->title }}" required><input name="subtitle" value="{{ $c->subtitle }}">
                                    @if($key === 'pengurus')<input type="number" name="sort_order" min="0" max="9999" value="{{ (int) $c->sort_order }}" title="Urutan jabatan (1 tampil paling awal)" placeholder="Urutan jabatan">@endif
                                    <textarea name="body" rows="{{ $key === 'profil' ? 6 : 3 }}" @if($key === 'profil') required @endif>{{ $c->body }}</textarea>
                                    @if($adaFoto)<input type="file" name="image" accept="image/*">@endif
                                    <button class="btn">Simpan</button>
                                </form>
                            </details>
                        </td>
                        <td><form method="POST" action="{{ route('admin.contents.destroy', $c->id) }}" class="satu" data-konfirmasi="hapus" data-pesan="Hapus data ini?">@csrf @method('DELETE')<button class="btn m">Hapus</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $adaFoto ? 3 : 2 }}" class="kosong">Belum ada data.</td></tr>
                @endforelse
            </table></div></div>
        </div>
        @endif
    </section>
    @endforeach

    <section class="hal" id="hero" data-judul="Banner Hero">
        @include('admin.partials.hero-slides')
    </section>

    @include('admin.partials.pengaturan')
</main>

<div class="dlg-back" id="dlg" hidden>
    <div class="dlg" id="dlgKotak" role="dialog" aria-modal="true" aria-labelledby="dlgJudul" aria-describedby="dlgPesan">
        <div class="dlg-ikon" id="dlgIkon"><i class="fas fa-question"></i></div>
        <h4 id="dlgJudul"></h4>
        <p id="dlgPesan"></p>
        <div class="dlg-info" id="dlgInfo" hidden>
            <div><small>Donatur</small><b id="dlgNama"></b></div>
            <div><small>Nominal</small><b id="dlgNominal"></b></div>
        </div>
        <div id="dlgAlasanWrap" hidden>
            <label for="dlgAlasan" style="text-align:left">Alasan penolakan (boleh dikosongkan)</label>
            <textarea id="dlgAlasan" rows="3" maxlength="255" placeholder="Contoh: bukti transfer tidak sesuai"></textarea>
            <span class="dlg-hit" id="dlgHit">0/255</span>
        </div>
        <div class="dlg-aksi">
            <button type="button" class="btn h" id="dlgBatal">Batal</button>
            <button type="button" class="btn" id="dlgOk">Ya</button>
        </div>
    </div>
</div>

<script>
const halaman = [...document.querySelectorAll('.hal')];
function buka() {
    let id = location.hash.slice(1);
    if (!id) { try { id = sessionStorage.getItem('hal') || ''; } catch (e) {} }
    const aktif = halaman.find(h => h.id === id) || halaman[0];
    halaman.forEach(h => h.classList.toggle('aktif', h === aktif));
    document.querySelectorAll('.grup a').forEach(a => a.classList.toggle('aktif', a.hash === '#' + aktif.id));
    document.getElementById('judul').textContent = aktif.dataset.judul;
    document.getElementById('side').classList.remove('buka');
    try { sessionStorage.setItem('hal', aktif.id); } catch (e) {}
    window.scrollTo(0, 0);
    setTimeout(() => window.scrollTo(0, 0), 0);
}
window.addEventListener('hashchange', buka);
buka();
try { if (localStorage.getItem('sideTutup') === '1') document.body.classList.add('side-tutup'); } catch (e) {}
document.getElementById('toggle').onclick = () => {
    if (window.innerWidth <= 760) { document.getElementById('side').classList.toggle('buka'); return; }
    const t = document.body.classList.toggle('side-tutup');
    try { localStorage.setItem('sideTutup', t ? '1' : '0'); } catch (e) {}
};
document.getElementById('cari').oninput = e => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('#tdonatur tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
};
const kini = new Date(), opsi = { day: 'numeric', month: 'long', year: 'numeric' };
document.getElementById('tanggal').textContent =
    kini.toLocaleDateString('id-ID', { weekday: 'long', ...opsi }) + ' • ' +
    new Intl.DateTimeFormat('id-ID-u-ca-islamic-umalqura', opsi).format(kini);

const wib = () => new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
function detak() {
    document.getElementById('jam').textContent = [wib().getHours(), wib().getMinutes(), wib().getSeconds()].map(n => String(n).padStart(2, '0')).join(':');
}
detak();
setInterval(detak, 1000);

let lihat = new Date(wib().getFullYear(), wib().getMonth(), 1);
function kalender() {
    const y = lihat.getFullYear(), m = lihat.getMonth(), kinian = wib();
    document.getElementById('bulan').textContent = lihat.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    let html = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].map(h => '<span class="h">' + h + '</span>').join('');
    html += '<span></span>'.repeat(new Date(y, m, 1).getDay());
    for (let t = 1; t <= new Date(y, m + 1, 0).getDate(); t++) {
        const ini = t === kinian.getDate() && m === kinian.getMonth() && y === kinian.getFullYear();
        const jumat = new Date(y, m, t).getDay() === 5;
        html += '<span class="' + (ini ? 'ini' : jumat ? 'jumat' : '') + '">' + t + '</span>';
    }
    document.getElementById('kalender').innerHTML = html;
}
kalender();
document.getElementById('mundur').onclick = () => { lihat.setMonth(lihat.getMonth() - 1); kalender(); };
document.getElementById('maju').onclick = () => { lihat.setMonth(lihat.getMonth() + 1); kalender(); };
document.querySelectorAll('input[type=file][data-pv]').forEach(inp => inp.addEventListener('change', () => {
    const f = inp.files[0]; if (!f) return;
    const id = inp.dataset.pv, img = document.getElementById('pv_' + id), kosong = document.getElementById('kp_' + id);
    img.src = URL.createObjectURL(f); img.hidden = false; if (kosong) kosong.hidden = true;
    document.getElementById('nm_' + id).textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
}));
(function () {
    const q = document.getElementById('cariFaq'); if (!q) return;
    let kat = '';
    const items = () => [...document.querySelectorAll('#listFaq .faq-item')];
    function saring() {
        const t = q.value.toLowerCase(); let n = 0;
        items().forEach(el => {
            const ok = el.textContent.toLowerCase().includes(t) && (!kat || el.dataset.kat === kat);
            el.style.display = ok ? '' : 'none'; if (ok) n++;
        });
        document.getElementById('faqKosong').hidden = n > 0 || !items().length;
    }
    q.addEventListener('input', saring);
    document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
        document.querySelectorAll('.chip').forEach(x => x.classList.remove('aktif'));
        c.classList.add('aktif'); kat = c.dataset.kat; saring();
    }));
})();
document.addEventListener('click', e => {
    const b = e.target.closest('.kchip'); if (!b) return;
    const inp = b.closest('form').querySelector('input[name=subtitle]');
    inp.value = b.classList.contains('aktif') ? '' : b.dataset.isi;
    inp.dispatchEvent(new Event('input', { bubbles: true }));
});
document.addEventListener('input', e => {
    if (e.target.name !== 'subtitle') return;
    const v = e.target.value.trim().toLowerCase();
    e.target.closest('form').querySelectorAll('.kchip').forEach(c => c.classList.toggle('aktif', c.dataset.isi.toLowerCase() === v));
});

(function () {
    const $ = id => document.getElementById(id);
    const back = $('dlg'), kotak = $('dlgKotak'), ok = $('dlgOk'), batal = $('dlgBatal'), alasan = $('dlgAlasan');
    let form = null, balik = null;
    const MODE = {
        verif: { judul: 'Verifikasi donasi ini?', pesan: 'Donasi akan ditandai terverifikasi dan nominalnya masuk ke angka Terkumpul program.', tombol: 'Ya, Verifikasi', ikon: 'fa-check-circle', bahaya: false },
        batal: { judul: 'Batalkan status ini?', pesan: 'Status donasi akan dikembalikan ke Pending.', tombol: 'Ya, Batalkan', ikon: 'fa-undo', bahaya: false },
        tolak: { judul: 'Tolak donasi ini?', pesan: 'Donasi akan ditandai ditolak. Alasan penolakan akan tercatat.', tombol: 'Ya, Tolak', ikon: 'fa-times-circle', bahaya: true },
        hapus: { judul: 'Hapus data ini?', pesan: 'Data yang dihapus tidak bisa dikembalikan.', tombol: 'Ya, Hapus', ikon: 'fa-trash-alt', bahaya: true },
        logout: { judul: 'Keluar dari akun?', pesan: 'Anda akan keluar dari sesi Super Admin. Yakin ingin logout?', tombol: 'Ya, Logout', ikon: 'fa-sign-out-alt', bahaya: true }
    };
    function buka(f) {
        const m = MODE[f.dataset.konfirmasi]; if (!m) return false;
        form = f; balik = document.activeElement;
        kotak.classList.toggle('bahaya', m.bahaya);
        ok.className = 'btn' + (m.bahaya ? ' m' : '');
        ok.disabled = false; ok.textContent = m.tombol;
        $('dlgIkon').innerHTML = '<i class="fas ' + m.ikon + '"></i>';
        $('dlgJudul').textContent = m.judul;
        $('dlgPesan').textContent = f.dataset.pesan || m.pesan;
        const adaInfo = !!f.dataset.nama;
        $('dlgInfo').hidden = !adaInfo;
        if (adaInfo) { $('dlgNama').textContent = f.dataset.nama; $('dlgNominal').textContent = f.dataset.nominal || '-'; }
        const tolak = f.dataset.konfirmasi === 'tolak';
        $('dlgAlasanWrap').hidden = !tolak;
        alasan.value = ''; $('dlgHit').textContent = '0/255';
        back.hidden = false;
        (tolak ? alasan : ok).focus();
        return true;
    }
    function tutup() {
        back.hidden = true; form = null;
        if (balik && document.contains(balik)) balik.focus();
    }
    document.addEventListener('submit', e => {
        const f = e.target.closest('form[data-konfirmasi]');
        if (!f) return;
        e.preventDefault();
        buka(f);
    });
    ok.addEventListener('click', () => {
        if (!form) return;
        const f = form;
        if (f.dataset.konfirmasi === 'tolak') {
            const n = f.querySelector('input[name=rejection_note]');
            if (n) n.value = alasan.value.trim();
        }
        ok.disabled = true; ok.textContent = 'Memproses...';
        f.submit();
    });
    batal.addEventListener('click', tutup);
    back.addEventListener('mousedown', e => { if (e.target === back) tutup(); });
    alasan.addEventListener('input', () => { $('dlgHit').textContent = alasan.value.length + '/255'; });
    document.addEventListener('keydown', e => {
        if (back.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); tutup(); return; }
        if (e.key === 'Tab') {
            const fx = [...kotak.querySelectorAll('textarea,button')].filter(x => !x.disabled && x.offsetParent !== null);
            if (!fx.length) return;
            const a = fx[0], z = fx[fx.length - 1];
            if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); }
            else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); }
        }
    });
    // Bila pengguna menekan tombol Back di browser, pastikan popup tertutup dan tombol aktif lagi
    window.addEventListener('pageshow', () => { back.hidden = true; ok.disabled = false; });
})();

const flashAlert = document.getElementById('flashAlert');
if (flashAlert) {
    setTimeout(() => {
        flashAlert.classList.add('sembunyi');
        setTimeout(() => flashAlert.remove(), 350);
    }, 3500);
}
</script>
</body>
</html>