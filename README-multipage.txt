SIUPK — Versi Multi-Page (dibuat otomatis)

File penting:
- login_multipage.html  -> halaman login (redirect ke dashboard_separated.html)
- dashboard_separated.html -> halaman Dashboard (tetap memakai nama file asli)
- profil.html
- pengaturan-personalisasi.html
- pengaturan-coa.html
- pengaturan-ttd-pelaporan.html
- pengaturan-ttd-spk.html
- pengaturan-ttd-individu.html
- pengaturan-invoice.html
- basis-data.html
- registrasi-kelompok.html
- data-kelompok.html
- registrasi-penduduk.html
- data-penduduk.html
- reg-kelompok.html
- reg-individu.html
- tahapan-kelompok.html
- tahapan-individu.html
- reg-simpanan.html
- data-simpanan.html
- jurnal-umum.html
- angsuran-kelompok.html
- angsuran-individu.html
- e-budgeting.html
- tutup-buku.html
- laporan.html

Catatan:
- Sidebar sekarang memakai <a href="..."> ke setiap halaman, bukan lagi showContent().
- Tampilan, isi section, CSS (style.css), dan interaksi (script.js) tetap sama.
- Chart/komponen yang tidak ada di halaman tertentu akan otomatis diabaikan oleh script.js.
- Jika Anda memerlukan nama file lain (mis. dashboard.html), cukup ganti tautan di login_multipage.html dan di sidebar setiap halaman.

Cara pakai:
1) Salin SEMUA file .html hasil ini + style.css + script.js ke folder yang sama.
2) Buka login_multipage.html atau langsung buka dashboard_separated.html di browser.
3) Navigasi lewat sidebar; setiap menu membuka halaman sendiri.
