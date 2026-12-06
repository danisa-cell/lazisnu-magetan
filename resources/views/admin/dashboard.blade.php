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
    --hijau:#007a3d;--hijau2:#006331;--tua:#00462a;--muda:#e8f5ee;--kuning:#ffc107;--hitam:#0f1713;
    --garis:#dde8e1;--garis2:#c6d7cd;--teks2:#4b5f55;
    --sw:224px;
    --bayang:0 3px 6px rgba(0,0,0,.10),0 10px 22px rgba(0,0,0,.14);
    --radius:14px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{font-size:13px;-webkit-text-size-adjust:100%;scroll-behavior:smooth}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:linear-gradient(180deg,#dde7e1 0%,#e7efe9 100%) fixed;min-height:100vh;color:#0a110d;line-height:1.55;font-weight:600;letter-spacing:.005em;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;text-rendering:optimizeLegibility}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.arab{font-family:'Amiri',serif}
.pola{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='.16'%3E%3Cpath d='M12 12h24v24H12z'/%3E%3Cpath d='M24 7l17 17-17 17L7 24z'/%3E%3C/g%3E%3C/svg%3E")}
:focus-visible{outline:3px solid rgba(255,193,7,.9);outline-offset:2px}

/* ===== SIDEBAR ===== */
.side{position:fixed;top:0;bottom:0;left:0;width:224px;background-color:var(--hitam);color:#fff;overflow-y:auto;padding:14px;z-index:30;transition:left .25s ease,box-shadow .25s ease;border-right:1px solid rgba(255,193,7,.25)}
.brand{display:flex;flex-direction:column;gap:8px;align-items:stretch;padding:10px;border:1px solid rgba(255,193,7,.35);border-radius:12px;margin-bottom:14px;text-align:center;background:rgba(255,255,255,.03)}
.logo{width:100%;height:auto;background:transparent;display:block;padding:4px 6px}
.logo img{width:100%;height:auto;display:block;object-fit:contain;filter:brightness(0) invert(1) drop-shadow(0 2px 6px rgba(0,0,0,.4))}
.brand strong{letter-spacing:.08em}
.brand small{display:block;color:var(--kuning)}

.grup{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.09);border-radius:12px;padding:6px;margin-bottom:12px}
.grup h6{font-size:.72rem;letter-spacing:.12em;color:var(--kuning);padding:6px 8px 8px;border-bottom:1px solid rgba(255,255,255,.12);margin-bottom:4px}
.grup a{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;color:#eef4f0;border-bottom:1px solid rgba(255,193,7,.22);font-weight:700;transition:background .15s,color .15s,padding .15s}
.grup a:last-child{border-bottom:1px solid rgba(255,193,7,.22)}
.grup a i{width:18px;text-align:center;color:var(--kuning);opacity:.85}
.grup a:hover{background:rgba(255,255,255,.09);color:#fff;padding-left:13px}
.grup a.aktif{background:var(--hijau);color:#fff;font-weight:700;box-shadow:inset 3px 0 0 var(--kuning)}
.grup a.aktif i{color:#fff;opacity:1}
.side{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.2) transparent}

/* ===== TOPBAR ===== */
.top{position:fixed;top:0;left:var(--sw);right:0;height:56px;background:linear-gradient(90deg,#181f1b 0%,#242e28 100%);color:#f3f7f4;border-bottom:3px solid var(--kuning);display:flex;align-items:center;gap:12px;padding:0 20px;box-shadow:0 6px 18px rgba(0,0,0,.28);z-index:20;transition:left .25s ease}
.top .judul{font-weight:800;font-size:1.15rem;color:#fff;line-height:1.2}
.top .tgl{color:#d0dbd4;font-size:.82rem;font-weight:600}
.kanan{margin-left:auto;display:flex;align-items:center;gap:10px}
.lonceng{position:relative;width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.10);border:1px solid rgba(255,193,7,.35);color:#ffc107;display:flex;align-items:center;justify-content:center;transition:background .15s}
.lonceng:hover{background:rgba(255,255,255,.18)}
.lonceng b{position:absolute;top:-6px;right:-6px;background:#c62828;color:#fff;border-radius:9px;font-size:.68rem;padding:0 6px;min-width:18px;text-align:center;border:2px solid #1d2621}
.user{display:flex;align-items:center;gap:8px;padding-left:12px;border-left:1px solid rgba(255,255,255,.16);font-weight:700;color:#fff}
.avatar{width:32px;height:32px;border-radius:50%;background:var(--hijau);color:#fff;display:flex;align-items:center;justify-content:center;border:2px solid var(--kuning)}
#toggle{display:inline-flex;padding:8px 12px;flex:none}
body.side-tutup{--sw:0px}
body.side-tutup .side{left:-240px}

/* ===== MAIN ===== */
.main{margin-left:var(--sw);padding:74px 18px 22px;max-width:1500px;transition:margin-left .25s ease}
.hero{position:relative;background-color:var(--tua);color:#fff;border-radius:16px;padding:20px 24px;margin-bottom:16px;box-shadow:var(--bayang);border-bottom:4px solid var(--kuning)}
.hero .arab{font-size:1.6rem;color:var(--kuning)}
.hero h1{font-size:1.5rem;line-height:1.3;font-weight:800}
.ayat{margin-top:10px;padding-top:10px;border-top:1px solid rgba(255,255,255,.2)}
.ayat .arab{color:#fff;font-size:1.3rem;direction:rtl;text-align:right}

.grid{display:grid;gap:16px;margin-bottom:16px}
.g4{grid-template-columns:repeat(4,1fr)}
.g2{grid-template-columns:repeat(2,1fr);align-items:start}
.g3{grid-template-columns:1.5fr 1fr 1fr;align-items:stretch}
.grid>*{min-width:0}

/* ===== CARD ===== */
.card{
    background:linear-gradient(160deg,#ffffff 0%,#f6faf7 72%,#e6efe9 100%);
    border:1.5px solid #b4c8bc;
    border-radius:var(--radius);
    box-shadow:0 10px 24px rgba(15,23,19,.14),0 3px 8px rgba(15,23,19,.08),inset 0 1px 0 rgba(255,255,255,.95);
    overflow:hidden;
    margin-bottom:16px;
    transition:transform .2s ease,box-shadow .2s ease;
}
.card:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(15,23,19,.20),0 4px 10px rgba(0,122,61,.12)}
.grid>.card{margin-bottom:0}
.card>h3{
    font-size:1.05rem;
    font-weight:800;
    padding:13px 16px;
    background:linear-gradient(90deg,#eaf3ed 0%,#ffffff 100%);
    border-bottom:2px solid var(--garis2);
    display:flex;
    gap:10px;
    align-items:center;
    color:#00331e;
}
.card>h3:before{content:"";width:10px;height:10px;background:var(--kuning);border:1px solid #9a7000;transform:rotate(45deg);flex:none}
.isi{padding:16px}

/* ===== STAT ===== */
.stat{
    padding:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    background:linear-gradient(145deg,#ffffff 0%,#f1f7f3 65%,#dfece4 100%);
    border:1.5px solid #adc2b6;
    border-bottom:5px solid var(--hijau);
}
.stat div{font-size:.88rem;font-weight:700;color:#33473c;min-width:0}
.stat b{display:block;font-size:1.7rem;font-weight:800;color:#0a110d;line-height:1.25;word-break:break-word}
.stat i{font-size:1.4rem;width:48px;height:48px;flex:none;border-radius:50% 50% 12px 12px;background:var(--muda);color:var(--hijau);border:1px solid rgba(0,122,61,.22);display:flex;align-items:center;justify-content:center}
.stat.k{border-bottom-color:var(--kuning)}
.stat.k i{background:#fff3c9;color:#9a7000;border-color:rgba(255,193,7,.45)}
.stat.h{background:linear-gradient(145deg,#070d0a 0%,#0f1f17 65%,#003b22 100%);color:#fff;border:1.5px solid rgba(255,193,7,.45);border-bottom:5px solid var(--kuning);box-shadow:0 12px 26px rgba(0,0,0,.34)}
.stat.h div{color:#b9c9bf}
.stat.h b{color:var(--kuning);font-size:1.3rem}
.stat.h i{background:rgba(255,193,7,.14);color:var(--kuning);border-color:rgba(255,193,7,.45)}

/* ===== TABEL ===== */
.tabel{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;border-collapse:collapse}
th{background:#09140f;color:var(--kuning);text-align:left;padding:12px 14px;font-size:.8rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;border-bottom:2px solid var(--kuning);white-space:nowrap}
td{padding:12px 14px;border-bottom:1px solid #d3dfd8;vertical-align:middle;font-variant-numeric:tabular-nums;font-weight:600;color:#0a110d}
tbody tr:nth-child(even) td,table>tr:nth-child(even) td{background:#f7fbf8}
tr:hover td{background:#eaf5ee!important}
.kosong{text-align:center;color:#75837b;padding:28px}

/* ===== FORM ===== */
label{display:block;font-weight:800;margin-bottom:5px;font-size:.9rem;color:#00331e}
input,select,textarea{width:100%;font:inherit;font-weight:600;padding:9px 12px;border:1.5px solid #b0c5b9;border-radius:9px;background:#fcfefd;margin-bottom:12px;color:var(--hitam);transition:border-color .15s,box-shadow .15s}
input::placeholder,textarea::placeholder{color:#6b7d73;font-weight:500}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--hijau);box-shadow:0 0 0 4px rgba(0,122,61,.15)}
textarea{resize:vertical}

/* ===== TOMBOL ===== */
.btn{display:inline-flex;gap:7px;align-items:center;justify-content:center;font:inherit;font-weight:800;border:0;border-radius:9px;padding:9px 16px;min-height:38px;cursor:pointer;background:var(--hijau);color:#fff;box-shadow:0 3px 8px rgba(0,122,61,.22);transition:transform .15s ease,background .15s ease,box-shadow .15s ease;text-align:center;line-height:1.2}
.btn:hover{background:var(--hijau2);transform:translateY(-1px);box-shadow:0 6px 14px rgba(0,122,61,.30)}
.btn:active{transform:translateY(0)}
.btn.k{background:var(--kuning);color:var(--hitam);box-shadow:0 3px 8px rgba(255,193,7,.28)}
.btn.k:hover{background:#eab000}
.btn.h{background:var(--hitam);color:#fff;box-shadow:0 3px 8px rgba(15,23,19,.24)}
.btn.h:hover{background:#1d2a23}
.btn.m{background:#b91c1c;color:#fff;box-shadow:0 3px 8px rgba(185,28,28,.25)}
.btn.m:hover{background:#991b1b}
form.satu{display:inline}

.pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:6px;font-size:.74rem;font-weight:800;letter-spacing:.03em;background:#007a3d;color:#fff;border:1px solid #005d2e;white-space:nowrap}
.pill.k{background:#d97706;color:#fff;border-color:#b45309}
.pill.m{background:#b91c1c;color:#fff;border-color:#991b1b}
.bar{height:7px;background:var(--muda);border-radius:6px;margin:6px 0;overflow:hidden;border:1px solid #cfe0d5}
.bar i{display:block;height:100%;background:linear-gradient(90deg,#0a9a50,var(--hijau));border-radius:6px}
.thumb{width:64px;height:48px;object-fit:cover;border-radius:7px;border:1px solid var(--garis2)}
details summary{cursor:pointer;color:var(--hijau);font-weight:700;margin:6px 0}
details form{margin-top:8px}

/* ===== ALERT ===== */
.alert{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:10px;margin-bottom:16px;background:#e6f6ec;border:1.5px solid #15803d;border-left:5px solid #15803d;color:#064e3b;font-weight:800;box-shadow:0 8px 20px rgba(15,23,19,.14);transition:opacity .35s ease,transform .35s ease}
.alert:before{content:"\f058";font-family:"Font Awesome 5 Free";font-weight:900;color:#15803d;font-size:1.1rem;flex:none}
.alert.m{background:#fef2f2;border-color:#b91c1c;border-left:5px solid #b91c1c;color:#7f1d1d}
.alert.m:before{content:"\f06a";color:#b91c1c}
.alert.sembunyi{opacity:0;transform:translateY(-6px)}

.hal{display:none}
.hal.aktif{display:block;animation:masuk .25s ease}
@keyframes masuk{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

/* ===== BERANDA ===== */
.grafik{display:flex;align-items:flex-end;gap:10px;height:200px;padding-top:6px;border-bottom:2px solid var(--garis2)}
.kolom{flex:1;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:4px;min-width:0}
.kolom small{font-size:.72rem;white-space:nowrap}
.batang{width:70%;max-width:40px;border-radius:7px 7px 0 0;background:linear-gradient(#0a9a50,var(--tua));box-shadow:0 4px 8px rgba(0,0,0,.18)}
.jam{background:var(--hitam);color:#fff;text-align:center;border-radius:12px;padding:10px;margin-bottom:12px;border-bottom:4px solid var(--kuning)}
.jam b{display:block;font-size:2rem;color:var(--kuning);font-variant-numeric:tabular-nums;line-height:1.2}
.kalhead{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;gap:6px}
.kalhead .btn{padding:2px 12px;min-height:30px}
.kal{display:grid;grid-template-columns:repeat(7,1fr);gap:3px;text-align:center}
.kal span{padding:4px 0;border-radius:6px;font-size:.85rem}
.kal .h{font-weight:800;color:var(--hijau)}
.kal .jumat{background:var(--muda)}
.kal .ini{background:var(--kuning);color:var(--hitam);font-weight:800}
.donat{width:140px;height:140px;border-radius:50%;margin:6px auto 16px;display:flex;align-items:center;justify-content:center}
.donat div{width:92px;height:92px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}
.donat b{font-size:1.4rem;line-height:1.2}
.legenda{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-top:1px solid var(--garis)}

/* ===== DATA DONATUR ===== */
.toolbar{display:flex;gap:10px;align-items:center;padding:14px 16px;background:#f3f8f5;border-bottom:1px solid var(--garis2)}
.toolbar .ig{flex:1;margin:0}
#cari{margin:0}
#tdonatur{min-width:640px}
#tdonatur td strong{color:var(--hitam)}
#tdonatur td a:not(.btn){color:#006331;font-weight:800;display:inline-flex;gap:5px;align-items:center}
#tdonatur td a:not(.btn):hover{text-decoration:underline}
#tdonatur td a:not(.btn):before{content:"\f232";font-family:"Font Awesome 5 Brands";font-weight:400;color:#25d366}
#tdonatur td .nom{display:inline-block;margin-top:2px;color:var(--tua);font-size:1.02rem}
#tdonatur th:nth-child(1){width:28%}#tdonatur th:nth-child(2){width:24%}#tdonatur th:nth-child(3){width:18%}#tdonatur th:last-child{width:30%}
#tdonatur th:last-child,#tdonatur td:last-child{text-align:left;white-space:nowrap}

/* ===== PENGATURAN ===== */
input[type=file]{padding:7px;background:#fff;cursor:pointer}
input[type=file]::file-selector-button{font:inherit;font-weight:700;border:0;border-radius:7px;padding:6px 12px;margin-right:10px;background:var(--hijau);color:#fff;cursor:pointer}
input[type=file]::file-selector-button:hover{background:var(--tua)}
.set-hero{display:flex;align-items:center;gap:16px}
.set-hero .ikon{width:56px;height:56px;border-radius:50% 50% 14px 14px;background:rgba(255,193,7,.16);border:1.5px solid rgba(255,193,7,.6);color:var(--kuning);display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex:none}
.set-hero p{color:#cfe3d8}
.g3e{grid-template-columns:repeat(3,1fr);align-items:stretch}
.drop{display:block;cursor:pointer;margin:0}
.pv{height:160px;border-radius:12px;border:2px dashed #9fbbab;background:
    linear-gradient(135deg,#f4faf6 25%,transparent 25%) -8px 0/16px 16px,
    linear-gradient(225deg,#f4faf6 25%,transparent 25%) -8px 0/16px 16px,
    linear-gradient(315deg,#f4faf6 25%,transparent 25%) 0 0/16px 16px,
    linear-gradient(45deg,#f4faf6 25%,#e9f2ec 25%) 0 0/16px 16px;
    display:flex;align-items:center;justify-content:center;overflow:hidden;transition:.2s}
.drop:hover .pv{border-color:var(--hijau);box-shadow:0 0 0 4px rgba(0,122,61,.12)}
.pv img{max-width:92%;max-height:92%;object-fit:contain;display:block}
.pv.cover img{max-width:100%;max-height:100%;width:100%;height:100%;object-fit:cover}
.pv [hidden]{display:none!important}
.pv .kosongpv{text-align:center;color:#6f877a}
.pv .kosongpv i{display:block;font-size:2rem;margin-bottom:4px;color:#9fbbab}
.pilih{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px;padding:10px 12px;border-radius:9px;background:var(--hitam);color:var(--kuning);font-weight:700;border-bottom:3px solid var(--kuning);transition:background .15s}
.drop:hover .pilih{background:var(--tua)}
.nama{display:block;margin-top:8px;color:#3f5a4b;text-align:center;word-break:break-all;font-weight:600}
.ig{position:relative;margin-bottom:12px}
.ig>i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--hijau);width:16px;text-align:center;pointer-events:none}
.ig input,.ig textarea{margin:0;padding-left:36px}
.ig.ta>i{top:17px;transform:none}
.bank{display:inline-block;padding:1px 9px;border-radius:6px;background:var(--hitam);color:var(--kuning);font-size:.72rem;letter-spacing:.06em;margin-left:6px;vertical-align:middle}
.savebar{position:sticky;bottom:12px;z-index:5;margin-top:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-radius:14px;background:linear-gradient(145deg,#070d0a 0%,#0f1f17 65%,#003b22 100%);color:#d3ddd7;border:1.5px solid rgba(255,193,7,.45);border-bottom:4px solid var(--kuning);box-shadow:0 12px 26px rgba(0,0,0,.34)}
.savebar .btn{padding:10px 20px}

/* ===== FAQ ===== */
.gfaq{grid-template-columns:1fr 1.7fr;align-items:start}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px}
.chip,.kchip{font:inherit;font-weight:700;padding:5px 13px;border-radius:20px;border:1px solid #b4c8bc;background:#fff;color:var(--tua);cursor:pointer;transition:.15s}
.chip:hover,.chip.aktif,.kchip:hover,.kchip.aktif{background:var(--hijau);border-color:var(--hijau);color:#fff}
.kchip{padding:4px 12px;font-size:.86rem}
.kchip.aktif{box-shadow:0 0 0 3px rgba(0,122,61,.18)}
.kat-pilih{margin:-2px 0 12px}
.faq-item{border:1.5px solid var(--garis2);border-left:4px solid var(--kuning);border-radius:12px;background:#fff;margin-bottom:10px;overflow:hidden;transition:.2s}
.faq-item:hover{box-shadow:0 6px 14px rgba(15,23,19,.12)}
.faq-item[open]{border-left-color:var(--hijau);box-shadow:0 8px 18px rgba(0,122,61,.15)}
.faq-item>summary{list-style:none;display:flex;align-items:center;gap:10px;padding:12px;margin:0;color:var(--hitam);font-weight:700;cursor:pointer}
.faq-item>summary::-webkit-details-marker{display:none}
.faq-item .no{width:28px;height:28px;border-radius:8px;background:var(--hitam);color:var(--kuning);display:flex;align-items:center;justify-content:center;font-size:.8rem;flex:none}
.faq-item .q{flex:1;min-width:0}
.faq-item>summary>i{color:var(--hijau);transition:transform .2s}
.faq-item[open]>summary>i{transform:rotate(180deg)}
.faq-item .jawab{padding:14px 16px 16px 52px;color:#33443b;border-top:1px dashed var(--garis2);background:linear-gradient(180deg,#fbfdfc,#f1f7f3)}
.faq-item .aksi{display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;margin-top:12px}
.faq-item .ubah{flex:1;min-width:220px}
.faq-item .ubah summary{display:inline-flex;gap:6px;align-items:center;padding:8px 13px;border-radius:8px;background:var(--hitam);color:var(--kuning);margin:0}
.faq-item .ubah form{margin-top:10px}
.faq-kosong{text-align:center;color:#75837b;padding:28px 10px}
.faq-kosong i{display:block;font-size:2.2rem;color:#9fbbab;margin-bottom:6px}

.aksi-d{display:inline-flex;gap:8px;align-items:center;justify-content:flex-start;flex-wrap:wrap}
.aksi-d .btn{padding:7px 12px;min-height:34px;font-size:.85rem}
.btn.wa{background:#128c4a}
.btn.wa:hover{background:#0b6e3a}
.sudah{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:8px;background:var(--muda);border:1px solid #9fcdb2;color:#005d2e;font-weight:800;font-size:.82rem;white-space:nowrap}
.sudah.tolak{background:#fef2f2;border-color:#e6a5a5;color:#991b1b}
small.alasan{display:block;margin-top:4px;color:#991b1b;font-weight:700;white-space:normal;max-width:240px}

/* ===== DIALOG KONFIRMASI ===== */
.dlg-back{position:fixed;inset:0;z-index:100;background:rgba(7,13,10,.62);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;padding:16px;animation:dlgFade .15s ease}
.dlg-back[hidden]{display:none}
.dlg{width:100%;max-width:440px;max-height:calc(100vh - 32px);overflow-y:auto;background:#fff;border-radius:16px;border-top:5px solid var(--hijau);box-shadow:0 24px 60px rgba(0,0,0,.4);padding:22px;text-align:center;animation:dlgNaik .2s ease}
.dlg.bahaya{border-top-color:#b91c1c}
.dlg-ikon{width:58px;height:58px;margin:0 auto 12px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;background:var(--muda);color:var(--hijau);border:2px solid #9fcdb2}
.dlg.bahaya .dlg-ikon{background:#fef2f2;color:#b91c1c;border-color:#e6a5a5}
.dlg h4{font-size:1.15rem;font-weight:800;color:#00331e;margin-bottom:6px}
.dlg p{color:#33473c;margin-bottom:12px}
.dlg-info{display:flex;justify-content:space-between;gap:12px;padding:10px 14px;margin-bottom:12px;border-radius:10px;background:#f3f8f5;border:1px solid var(--garis2);text-align:left}
.dlg-info small{display:block;color:var(--teks2);font-weight:700;font-size:.74rem;text-transform:uppercase;letter-spacing:.05em}
.dlg-info b{display:block;color:#0a110d}
.dlg textarea{margin-bottom:4px}
.dlg-hit{display:block;text-align:right;color:var(--teks2);font-size:.78rem;margin-bottom:10px}
.dlg-aksi{display:flex;gap:10px;justify-content:center;margin-top:6px}
.dlg-aksi .btn{min-width:120px}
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
    html{font-size:13px}
    .side{left:-240px;box-shadow:none}
    .side.buka,body.side-tutup .side.buka{left:0;box-shadow:0 0 0 100vmax rgba(0,0,0,.5)}
    body.side-tutup .side{left:-240px}
    .top{left:0;padding:0 12px;gap:8px}
    .main{margin-left:0;padding:74px 12px 20px}
    .g4{grid-template-columns:1fr 1fr;gap:10px}
    .stat{padding:12px;flex-direction:column-reverse;align-items:flex-start}
    .stat b{font-size:1.2rem}
    .stat.h b{font-size:1.05rem}
    .kanan{gap:6px}
    .kanan .teks{display:none}
    .kanan .btn{padding:8px 11px}
    .user{padding-left:8px}
    .hero{padding:16px}
    .hero h1{font-size:1.2rem}
    .hero .arab{font-size:1.35rem}
    .set-hero .ikon{width:46px;height:46px;font-size:1.2rem}
    .toolbar{padding:12px}
    .faq-item .jawab{padding:12px}

    /* tabel donatur menjadi kartu */
    #tdonatur{min-width:0}
    #tdonatur thead{display:none}
    #tdonatur,#tdonatur tbody{display:block}
    #tdonatur tbody tr{display:block;margin:12px;border:1.5px solid var(--garis2);border-left:5px solid var(--hijau);border-radius:12px;background:#fff;box-shadow:0 4px 10px rgba(15,23,19,.08);overflow:hidden}
    #tdonatur tbody tr:hover td{background:transparent!important}
    #tdonatur td{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;padding:10px 14px;border-bottom:1px dashed var(--garis2);background:transparent!important;text-align:right!important;white-space:normal!important}
    #tdonatur td:last-child{border-bottom:0;background:#f3f8f5!important}
    #tdonatur td:before{content:attr(data-label);font-weight:800;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;color:var(--teks2);text-align:left;flex:none;padding-top:2px}
    #tdonatur td.kosong{display:block;text-align:center!important}
    #tdonatur td.kosong:before{content:none}
}
@media(max-width:420px){
    .g4{grid-template-columns:1fr}
    .top .judul{font-size:1rem}
    .grafik{gap:5px}
    .kolom small{font-size:.62rem}
    .jam b{font-size:1.7rem}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
@media print{
    .dlg-back{display:none!important}
    .side,.top,.btn,.alert{display:none!important}
    .main{margin:0;padding:0;max-width:none}
    body{background:#fff}
    .card{box-shadow:none;break-inside:avoid}
}
</style>
</head>
<body>
@php
    $jenis = [
        'profil'    => ['Profil, Visi & Misi', 'fa-mosque', 'Judul (mis. Visi)', 'Keterangan singkat'],
        'struktur'  => ['Bagan Struktur', 'fa-sitemap', 'Judul Bagan (mis. Struktur 2026-2031)', 'Keterangan / periode'],
        'pengurus'  => ['Struktur Pengurus', 'fa-user-tie', 'Nama Pengurus', 'Jabatan'],
        'berita'    => ['Berita & Kegiatan', 'fa-newspaper', 'Judul Berita', 'Tanggal / Lokasi'],
        'galeri'    => ['Galeri Dokumentasi', 'fa-images', 'Judul Foto', 'Tanggal / Lokasi'],
        'testimoni' => ['Testimoni', 'fa-comment-dots', 'Nama', 'Asal / Peran'],
        'faq'       => ['FAQ', 'fa-question-circle', 'Pertanyaan', 'Kategori'],
    ];
    $siap = \Illuminate\Support\Facades\Schema::hasTable('contents') && \Illuminate\Support\Facades\Route::has('admin.contents.store');
    $contents = $siap ? \App\Models\Content::when(\Illuminate\Support\Facades\Schema::hasColumn('contents', 'sort_order'), fn ($q) => $q->orderBy('sort_order'))->latest()->get()->groupBy('type') : collect();
    $nama = auth()->user()->name ?? 'Admin';
@endphp

<aside class="side pola" id="side">
    <div class="brand">
        <div class="logo"><img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU"></div>
        <div><strong>LAZISNU</strong><small>PCNU Magetan</small></div>
    </div>
    <div class="grup">
        <h6>UTAMA</h6>
        <a href="#beranda"><i class="fas fa-home"></i>Beranda</a>
        <a href="#donatur"><i class="fas fa-hand-holding-heart"></i>Data Donatur</a>
        <a href="#program"><i class="fas fa-seedling"></i>Program Donasi</a>
        <a href="#laporan"><i class="fas fa-chart-pie"></i>Laporan</a>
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
        <form method="POST" action="{{ route('admin.logout') }}" class="satu">@csrf<button class="btn h"><i class="fas fa-sign-out-alt"></i><span class="teks">Logout</span></button></form>
        <div class="user"><div class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div><span>{{ $nama }}</span></div>
    </div>
</header>

<main class="main">
    @if(session('success'))<div class="alert" id="flashAlert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert m" id="flashAlert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    <section class="hal" id="beranda" data-judul="Beranda">
        <div class="hero pola">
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
            $warna = $semua > 0 ? "conic-gradient(#007a3d 0 {$pOk}%, #ffc107 {$pOk}% {$pAkhir}%, #b91c1c {$pAkhir}% 100%)" : '#e3ece6';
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
                <a href="#pengaturan" class="btn">Atur Rekening & QR</a>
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
                            @elseif($d->status === 'rejected')
                                <span class="sudah tolak"><i class="fas fa-times-circle"></i>Ditolak</span>
                            @else
                                <form method="POST" action="{{ route('admin.donations.verify', $d->id) }}" class="satu" data-konfirmasi="verif" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}">@csrf @method('PATCH')<button class="btn"><i class="fas fa-check"></i>Verifikasi</button></form>
                                @if(\Illuminate\Support\Facades\Route::has('admin.donations.reject'))
                                <form method="POST" action="{{ route('admin.donations.reject', $d->id) }}" class="satu" data-konfirmasi="tolak" data-nama="{{ $d->donor_name }}" data-nominal="Rp {{ number_format($d->amount, 0, ',', '.') }}">@csrf @method('PATCH')<input type="hidden" name="rejection_note" value=""><button class="btn m"><i class="fas fa-times"></i>Tolak</button></form>
                                @endif
                            @endif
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
                    <p style="margin:0 0 12px;color:#4b5f55">Jumlah terkumpul dihitung otomatis dari donasi yang sudah diverifikasi.</p>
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
        <div class="hero pola set-hero">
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
        <div class="grid g2">
            <div class="card"><h3>Tambah {{ $j[0] }}</h3><div class="isi">
                <form method="POST" action="{{ route('admin.contents.store') }}" enctype="multipart/form-data">@csrf
                    <input type="hidden" name="type" value="{{ $key }}">
                    <label>{{ $j[2] }}</label><input name="title" required>
                    <label>{{ $j[3] }}</label><input name="subtitle">
                    @if($key === 'pengurus')
                        <label>Urutan Jabatan</label><input type="number" name="sort_order" min="0" max="9999" value="0">
                        <p style="margin:-6px 0 12px;color:#4b5f55">Angka kecil tampil lebih dulu di website. Contoh: 1 = Ketua, 2 = Wakil Ketua, 3 = Sekretaris.</p>
                    @endif
                    @if($key === 'struktur')
                        <p style="margin:0 0 12px;color:#4b5f55">Gambar bagan yang paling baru diunggah akan tampil di bagian Struktur Organisasi pada beranda.</p>
                    @endif
                    <label>Isi / Deskripsi</label><textarea name="body" rows="4"></textarea>
                    <label>{{ $key === 'struktur' ? 'Gambar Bagan Struktur (maks. 4 MB)' : ($key === 'pengurus' ? 'Foto Pengurus (maks. 2 MB)' : 'Foto (maks. 2 MB)') }}</label><input type="file" name="image" accept="image/*">
                    <button class="btn">Simpan</button>
                </form>
            </div></div>
            <div class="card"><h3>Daftar {{ $j[0] }}</h3><div class="tabel"><table>
                <tr><th>Foto</th><th>Isi</th><th>Aksi</th></tr>
                @forelse($contents->get($key, collect()) as $c)
                    <tr>
                        <td>@if($c->image)<img class="thumb" src="{{ asset('storage/'.$c->image) }}" alt="">@else - @endif</td>
                        <td><strong>{{ $c->title }}</strong>@if($key === 'pengurus') <span class="pill">Urutan {{ (int) $c->sort_order }}</span>@endif<br><small>{{ $c->subtitle }}</small>
                            <details><summary>Ubah</summary>
                                <form method="POST" action="{{ route('admin.contents.update', $c->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                    <input type="hidden" name="type" value="{{ $key }}">
                                    <input name="title" value="{{ $c->title }}" required><input name="subtitle" value="{{ $c->subtitle }}">
                                    @if($key === 'pengurus')<input type="number" name="sort_order" min="0" max="9999" value="{{ (int) $c->sort_order }}" title="Urutan jabatan (1 tampil paling awal)" placeholder="Urutan jabatan">@endif
                                    <textarea name="body" rows="3">{{ $c->body }}</textarea><input type="file" name="image" accept="image/*">
                                    <button class="btn">Simpan</button>
                                </form>
                            </details>
                        </td>
                        <td><form method="POST" action="{{ route('admin.contents.destroy', $c->id) }}" class="satu" data-konfirmasi="hapus" data-pesan="Hapus data ini?">@csrf @method('DELETE')<button class="btn m">Hapus</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="kosong">Belum ada data.</td></tr>
                @endforelse
            </table></div></div>
        </div>
        @endif
    </section>
    @endforeach

    <section class="hal" id="pengaturan" data-judul="Pengaturan Lembaga">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">@csrf
            <div class="hero pola set-hero">
                <div class="ikon"><i class="fas fa-sliders-h"></i></div>
                <div>
                    <h1>Pengaturan Lembaga</h1>
                    <p>Atur gambar, rekening, dan kontak yang tampil di website publik NU Care - LAZISNU Magetan.</p>
                </div>
            </div>

            <div class="grid g3e">
                @foreach([
                    'hero_image' => ['Gambar Banner Hero', 'fa-image', 'Tampil di bagian atas beranda. Disarankan lanskap, maks. 2 MB.', 'cover'],
                    'logo_image' => ['Logo Lembaga', 'fa-mosque', 'Disarankan PNG transparan agar rapi di semua latar.', ''],
                    'qr_image'   => ['QR Code Donasi', 'fa-qrcode', 'Tampil di bagian rekening & form donasi. Gunakan gambar persegi.', ''],
                ] as $f => $m)
                    <div class="card">
                        <h3>{{ $m[0] }}</h3>
                        <div class="isi">
                            <label class="drop" for="in_{{ $f }}">
                                <div class="pv {{ $m[3] }}">
                                    <img id="pv_{{ $f }}" src="{{ $setting->$f ? asset('storage/'.$setting->$f) : '' }}" alt="{{ $m[0] }}" @if(!$setting->$f) hidden @endif>
                                    <div class="kosongpv" id="kp_{{ $f }}" @if($setting->$f) hidden @endif><i class="fas {{ $m[1] }}"></i>Belum ada gambar</div>
                                </div>
                                <span class="pilih"><i class="fas fa-cloud-upload-alt"></i>Pilih / Ganti Gambar</span>
                                <small class="nama" id="nm_{{ $f }}">{{ $m[2] }}</small>
                            </label>
                            <input id="in_{{ $f }}" type="file" name="{{ $f }}" accept="image/*" data-pv="{{ $f }}" hidden>
                        </div>
                    </div>
                @endforeach
            </div>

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
                <span><i class="fas fa-info-circle" style="color:var(--kuning)"></i> Perubahan langsung tampil di website publik setelah disimpan.</span>
                <button class="btn k" type="submit"><i class="fas fa-save"></i>Simpan Pengaturan</button>
            </div>
        </form>
    </section>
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
        tolak: { judul: 'Tolak donasi ini?', pesan: 'Donasi akan ditandai ditolak. Alasan penolakan akan tercatat.', tombol: 'Ya, Tolak', ikon: 'fa-times-circle', bahaya: true },
        hapus: { judul: 'Hapus data ini?', pesan: 'Data yang dihapus tidak bisa dikembalikan.', tombol: 'Ya, Hapus', ikon: 'fa-trash-alt', bahaya: true }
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