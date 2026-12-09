# Laporan QA Phase 9

**Status:** Hasil pengujian developer pada website LocalWP QA terpisah sampai Step 9.6, dilengkapi rekonsiliasi dokumentasi Step 10.3 dan laporan instalasi final Step 10.4. Codex meninjau source dan dokumentasi, tetapi tidak menjalankan pengujian WordPress, browser, importer, atau database secara independen untuk laporan ini. Riwayat Git sebelumnya mencakup commit Phase 9 `9ffcd8f` dan footer `b0a22e8`; HEAD saat pemeriksaan Step 10.4 adalah `7a72018` (`docs: finalize project documentation and AI disclosure`). Hash commit yang dipakai developer pada instalasi final belum dipastikan.

## Environment dan hasil pengujian

Developer melakukan clone repository dari GitHub, memasang dan mengaktifkan Fresh Consultant theme 1.0.0 serta Fresh Training Core plugin 1.0.0 pada WordPress 7.2 / PHP 8.2.29. Permalink memakai `/%postname%/`; Page `registration` dibuat dengan `page-registration.php`; tidak ada plugin tambahan. Fresh installation, katalog kosong, homepage fallback, navigasi, form, serta penonaktifan/pengaktifan kembali plugin diuji. Admin dependency notice diverifikasi pada Step 9.5. Ini environment QA yang diuji, bukan klaim kompatibilitas universal.

| Pekerjaan | Hasil yang dikonfirmasi developer | Cakupan |
| --- | ---: | --- |
| Step 9.2 — demo importer dan integritas data | 25/25 | Data baru, importer, katalog, dan alur terkait |
| Retesting BUG-001 | 12/12 | `training_certificate` opsional kosong pada fresh import |
| Step 9.3 — pengelolaan data dan edge case | 29/29 | CRUD, metadata opsional, tanggal, sertifikasi, jadwal, query invalid, hasil kosong, plain permalink, cleanup |
| Step 9.5 — retesting hardening | 39/39 | Sepuluh file runtime disalin dengan hash identik; sertifikasi, feedback validasi Admin, kedua form, replay/concurrency, dependency, regresi |
| Step 9.6 — integrasi dan regresi akhir | 29/29 | Lock contention/pemulihan importer, alur end-to-end, security smoke test, regresi responsif |

**Total: 134/134 butir checklist kumulatif**, termasuk pemeriksaan yang tumpang tindih, bukan 134 kasus uji unik. Step 9.4 adalah audit read-only Codex yang ditinjau bersama ChatGPT dan developer. Tidak ditemukan kebocoran publik atau akses tanpa izin yang terbukti dari source yang diaudit; ini bukan jaminan keamanan produksi.

Setelah BUG-001 diperbaiki, developer melaporkan fresh import **26 created, 0 skipped, 0 failed** dan import ulang berurutan **0 created, 26 skipped, 0 failed**. Dataset berisi 13 `sertifikasi` serta 13 `nonsertifikasi`. Pada Step 9.6, koneksi lain menahan named lock importer: import ditolak saat lock dipakai dan kembali berfungsi setelah dilepas. Pembuatan ulang satu record demo menghasilkan **1 created, 25 skipped, 0 failed** dengan distribusi 13/13 tetap. Uji lock tersebut bukan dua importer penuh yang membuat record secara bersamaan.

Step 9.6 juga mengonfirmasi homepage/katalog, search, combined filtering, sorting, independent pagination, detail dan CTA, enrollment, training request, feedback sukses, penyimpanan privat, metadata yang benar, serta tidak adanya pembuatan post `training` otomatis oleh request. Security smoke test mencakup penolakan GET ke endpoint submission dan POST tanpa nonce, tidak adanya endpoint REST publik pendaftaran, tidak tereksposnya pendaftaran melalui URL publik/search/sitemap, penolakan akses Editor, akses baca Administrator, serta URL submission tanpa data pribadi. Katalog, detail, dan pengajuan diperiksa ulang pada 1440px dan 375px tanpa regresi visual atau overflow horizontal yang dilaporkan. Pada skenario tersebut tidak ditemukan PHP warning, JavaScript error, atau database error.

Snapshot akhir database QA: **26 training terbit dan 0 record pendaftaran** setelah data uji dibersihkan. Database development tidak berubah akibat QA.

## Instalasi final Step 10.4

Developer melaporkan fresh installation pada website terpisah `fresh-consultant-final.local` dan mengonfirmasi fitur website serta kedua formulir berjalan normal tanpa gangguan. Saat instalasi, template **Training Request** tidak muncul ketika hanya plugin Fresh Training Core yang aktif; setelah developer mengaktifkan theme Fresh Consultant, pilihan template tersedia. Ini kendala konfigurasi/panduan instalasi, bukan bug source aplikasi. README dan User Guide kini meminta verifikasi plugin **Active** dan theme **Active** sebelum membuat Page serta menjelaskan asal template.

Developer menjelaskan bahwa fresh installation awal menggunakan penyalinan folder. Setelah itu developer menguji **pemasangan ulang** kedua komponen melalui upload ZIP di environment final yang sama. Screenshot 24 dan 27 menunjukkan “Theme installed successfully” dan “Plugin installed successfully” beserta tautan/tombol aktivasi; keduanya membuktikan pemasangan paket, bukan aktivasi, fungsi setelah upload, atau fresh database melalui ZIP. Clone repository final yang diperiksa read-only saat pembaruan ini berada pada HEAD `7a72018` dengan working tree bersih; hash ini belum membuktikan berkas yang terpasang pada waktu pengujian identik dengan commit tersebut. Kedua ZIP yang disediakan developer pada `packages/` cocok path dan hash SHA-256 dengan source di repository utama saat diperiksa.

Konfirmasi Step 10.4 tidak memuat hasil import, jumlah record, matriks pengujian, atau hasil keamanan baru. Karena panduan baru dikoreksi setelah temuan, prosedur lengkap menurut dokumentasi terkini belum diuji ulang dari commit dokumentasi final. Codex tidak menjalankan pengujian browser atau WordPress untuk Step 10.4.

## BUG-001 dan status F01–F09

Penyebab BUG-001: validator dataset demo semula menolak `training_certificate` kosong, padahal field itu opsional dan klasifikasi sertifikasi berasal dari taxonomy `training_certification`. Jalur tulis semula juga dapat menganggap hasil `false` untuk metadata kosong sebagai kegagalan. Codex mengizinkan nilai sertifikat kosong dan melewati penulisan metadata kosong; pemeriksaan metadata wajib lain serta penanda kelengkapan importer tetap berlaku. Developer mengonfirmasi hasil fresh import dan import ulang di atas.

| Temuan | Status berdasarkan bukti |
| --- | --- |
| F01 — perubahan BUG-001 belum di-commit saat audit | Retesting runtime lulus. Status saat audit tetap historis; source koreksi kemudian masuk commit developer `9ffcd8f`. |
| F02 — integritas sertifikasi di luar REST | Hook post/term WordPress ditambahkan. Draft tanpa klasifikasi serta jalur publish/taxonomy REST dan non-REST yang diuji lulus Step 9.5. Bukan constraint database atau klaim seluruh request manipulatif. |
| F03 — validasi jadwal | Tiap baris nonkosong berisi tiga kolom yang tidak kosong; input invalid mempertahankan nilai lama dan menampilkan feedback Admin. Diuji pada Step 9.5. |
| F04 — submission ganda | Token per pengiriman, penanda hash privat, named lock MySQL, pengaman submit frontend, retry, dan browser history. Replay berurutan dan submission concurrent dengan token sama untuk kedua form lulus Step 9.5; batasan di bawah tetap berlaku. |
| F05 — provenance aset | Developer menyatakan enam aset diperoleh melalui Google dan dianggap terbuka untuk demonstrasi, tetapi URL sumber/lisensi/hak redistribusi spesifik belum diberikan. Tetap terbuka sebelum distribusi publik. |
| F06 — dependency plugin | Admin notice bagi pengguna berwenang, status form unavailable, menu terkonfigurasi/fallback, dan penonaktifan/pengaktifan plugin lulus Step 9.5. |
| F07 — feedback tanggal | Tanggal kalender/rentang invalid mempertahankan nilai lama dan menampilkan feedback Admin; diuji pada Step 9.5. |
| F08 — lock importer dan concurrency | Lock contention serta pemulihan setelah release diuji pada Step 9.6. Dua full import concurrent dan reconnect saat lock aktif belum diuji. |
| F09 — kebersihan repository dan dokumentasi lama | Pada Step 10.1 `fa` masih untracked; audit Step 10.3 mengonfirmasi berkas tersebut sudah tidak ada. README, User Guide, dan 20 screenshot pada saat itu kemudian masuk commit developer `7a72018`. Pembaruan Step 10.4 menambah screenshot 21–27 serta dua ZIP yang masih untracked saat audit; review commit akhir tetap pekerjaan developer. |

## Batasan dan pekerjaan Phase 10

- Nonce WordPress untuk guest belum terikat individual ke setiap sesi; anti-spam dan rate limiting belum tersedia.
- Idempotency submission menggunakan token dan named lock database, bukan constraint unik database. Reconnect saat lock aktif belum diuji. Storage failure dan cleanup failure setelah perubahan ini belum diuji ulang secara menyeluruh.
- Lock contention importer diuji, tetapi dua full import concurrent belum diuji. Fresh import seluruh 26 record dari **versi final setelah commit** masih perlu diverifikasi.
- Manipulated Admin requests belum diuji secara menyeluruh. Integritas sertifikasi berlaku pada jalur WordPress yang ditangani, bukan penulisan langsung ke database.
- Produksi memerlukan HTTPS dan cache yang sesuai untuk respons nonce/form/flash. Tidak ada klaim kepatuhan WCAG penuh atau sertifikasi keamanan produksi.
- Developer mengonfirmasi data kontak dan pendaftaran pada screenshot sebagai data dummy untuk technical test. Kebenaran identitas/kontak/afiliasi resmi dan hak redistribusi enam WebP belum dibuktikan; menurut developer aset diperoleh melalui Google dan dianggap terbuka, tetapi URL/lisensi spesifik belum tersedia. Lihat `ASSET-AUDIT.md`.
- README, User Guide, dan 27 screenshot tersedia dan dipakai: 6 pratinjau aplikasi dan 21 gambar panduan. Screenshot 09 dan 12 sebelumnya diganti developer; gambar 21–27 menjelaskan aktivasi dan pemasangan ZIP. Audit dokumentasi Step 10.3 menemukan 37 kriteria master lulus dan 19 pending; bukti upload ZIP tidak menutup butir gabungan tambahan. Lihat `ACCEPTANCE-CRITERIA.md`. Panduan terkini belum diuji ulang dari commit dokumentasi final.
- Phase 10 masih memerlukan bukti provenance aset, verifikasi fresh import dan instalasi setelah commit final, serta Git/submission oleh developer. Pengujian keamanan yang belum tercakup pada kriteria gabungan tetap terbuka.
