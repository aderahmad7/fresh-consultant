# Kriteria Penerimaan

Rencana awal direview pada 2026-12-08 (Asia/Makassar). Rekonsiliasi Step 10.3 menghasilkan **37 lulus dan 19 pending dari 56 kriteria** (sebelumnya 27 lulus dan 29 pending). Developer mengonfirmasi 134/134 butir checklist kumulatif Phase 9 pada QA terpisah; pemeriksaannya tumpang tindih, bukan 134 kasus unik atau kelulusan seluruh kriteria master ini. Butir gabungan tetap pending bila sebagian belum terbukti. Codex tidak menguji browser/database secara independen. Lihat `QA-REPORT.md` untuk environment dan batas bukti. Tidak ada klaim kepatuhan WCAG penuh atau keamanan produksi menyeluruh.

## Beranda dan penyempurnaan Phase 8

- [x] Root URL sementara menuju archive training saat CPT tersedia sehingga post bawaan “Hello world” tidak menjadi beranda. (Developer, Steps 8.2–8.3 25/25.)
- [x] Fallback beranda saat CPT/archive tidak tersedia diuji pada QA baru dan plugin nonaktif. (Developer, Steps 9.1 dan 9.5.)
- [x] Navbar putih dan anchor Beranda/Pelatihan bekerja dengan sticky auto-hide, menu mobile/Escape, fokus keyboard, reduced motion, dan fallback tanpa JavaScript pada skenario yang diuji. (Developer, Steps 8.4 dan 8.7; bukan seluruh kombinasi browser/assistive technology.)
- [x] Katalog, detail, dan pengajuan dapat dipakai pada 1440, 1024, 768, 393, dan 375 CSS px tanpa overflow, clipping, overlap, atau gambar rusak yang ditemukan. (Developer, 15/15 kombinasi Step 8.7.)
- [ ] Hak redistribusi enam WebP, identitas/kontak contoh, serta afiliasi logo footer diverifikasi sebelum publikasi. (Bukti spesifik belum tersedia.)

## Instalasi

- [x] Pada situs LocalWP QA baru, plugin dan theme dapat dipasang/diaktifkan tanpa PHP fatal error. (Developer, Step 9.1; environment pada `QA-REPORT.md`.)
- [ ] Mengikuti README dari commit final untuk permalink dan Page registration; URL archive, detail, dan pengajuan berfungsi. (Developer mengonfirmasi fresh installation Step 10.4 serta fungsi website dan kedua form. Template request sempat tidak tersedia sebelum theme diaktifkan; panduan lalu dikoreksi. Prosedur terkini dari commit dokumentasi final belum diuji ulang dan hash commit yang diuji belum dipastikan.)
- [x] Saat plugin dinonaktifkan, theme tidak fatal dan menjelaskan dependency kepada administrator. (Developer, Steps 9.1 dan 9.5.)

## Katalog pelatihan

- [x] Dengan minimal 13 post terbit per status sertifikasi, setiap section menampilkan 12 pada halaman pertama dan sisanya pada halaman kedua; draft/private tidak tampil. (Developer, Steps 9.2–9.3, distribusi demo 13/13.)
- [x] Setiap kartu menampilkan judul, foto/fallback, metode, kategori, lokasi, tanggal yang sesuai dan membuka detail yang cocok. (Developer, Steps 9.2–9.3.)
- [x] Pencarian judul yang diketahui menghasilkan kecocokan dan query tanpa hasil menampilkan empty state. (Developer, Steps 9.2–9.3.)
- [x] Filter kategori, metode, sertifikasi, dan lokasi diuji sendiri-sendiri lalu bersama; hasil memenuhi seluruh pilihan dan status section. (Developer, Step 6.6 butir 1–5.)
- [x] Filter sertifikasi tidak membocorkan record ke section sebaliknya; reset memulihkan kedua section. (Developer, Step 6.6 filter individual/gabungan dan reset; klasifikasi section diverifikasi kembali pada QA Phase 9.)
- [x] Setiap pilihan sort menghasilkan urutan yang didokumentasikan, termasuk tie dan post tanpa tanggal. (Developer, Steps 6.3 dan 6.6; implementasi tie-breaker dan tanggal kosong direview pada Entry 21 `AI-USAGE.md`.)
- [x] Perubahan halaman satu section tidak mengubah section lain dan tetap mempertahankan search/filter/sort; perubahan kriteria mereset kedua counter. (Developer, Steps 6.4 dan 6.6 butir 10–11.)
- [x] Nilai halaman nol, negatif, bukan angka, dan di luar rentang ditangani tanpa warning atau tautan rusak. (Developer, Step 9.3 sebagaimana dikonfirmasi pada review final; Phase 6 juga menguji input invalid dan out-of-range.)
- [x] Reset menghapus kriteria/counter; saat tidak ada training terbit, kedua section memberi empty state yang berguna. (Developer, Steps 9.1–9.2 dan Phase 6.)

## Detail pelatihan

- [ ] Mengedit training terbit di Admin memperbarui judul, overview, foto, sertifikat, tanggal, term, kurikulum, persyaratan, fasilitas, metode, dan jadwal pada tempatnya. (Tidak semua variasi dilaporkan sebagai satu butir.)
- [x] Anchor mencapai heading yang sesuai; section opsional yang tidak ada tidak meninggalkan anchor mati. (Developer, Step 9.3 pada review final; rendering link kondisional juga diperiksa dari source.)
- [ ] Kurikulum dapat dibuka/tutup dengan pointer dan keyboard serta state expanded terbaca assistive technology.
- [x] Kolom jadwal tetap tanggal/tempat/lokasi sesuai baris tersimpan; input Admin malformed menampilkan validasi yang dapat ditindaklanjuti. (Developer, Steps 9.3 dan 9.5.)
- [x] CTA utama menuju sidebar enrollment; submission memvalidasi ID training terbit dan menyimpan judul kanonis server dengan `registration_type=enrollment`. (Developer, Steps 7.6 dan 7.8.)
- [x] Related section maksimal tiga post terbit sekategori, mengecualikan post saat ini, dan menangani ketiadaan hasil tanpa kartu rusak. (Source `single-training.php` membatasi tiga post terbit dengan kategori yang sama dan mengecualikan ID saat ini; developer menguji related/empty state pada QA katalog dan detail.)

## Enrollment dan training request

- [x] Form request menampilkan tiga tahap/progress; Kembali/Selanjutnya mempertahankan input dan validasi memfokuskan field invalid pertama. (Developer, Step 7.7 setelah koreksi fokus.)
- [x] Konfirmasi menampilkan input sebagai teks aman dan memungkinkan kembali mengedit. (Developer, Steps 7.7–7.8.)
- [x] Request menolak judul/perusahaan/kontak kosong dan jumlah peserta kosong, nol, negatif, desimal, atau bukan angka; enrollment tidak mewajibkan jumlah peserta. (Validasi server di `registration-validation.php` direview; developer menguji validasi kedua jenis form pada Phase 7 dan regresi Phase 9.)
- [x] Quick form menegakkan enam field wajib yang terlihat pada referensi detail, termasuk pesan. (Field wajib pada `single-training.php` dan validasi server direview; developer menguji enrollment pada Steps 7.6–7.8.)
- [x] Request tersimpan sebagai `registration_type=training_request` dengan judul bebas disanitasi tanpa `training_id`; enrollment tersimpan dengan tipe, ID training terbit, dan judul dari server. (Developer, Steps 7.2–7.4 dan 7.8.)
- [ ] Email invalid, telepon malformed, teks melebihi batas, serta ID training tidak ada/tidak terbit ditolak server tanpa menyimpan pendaftaran. (Butir gabungan belum seluruhnya dikonfirmasi.)
- [x] Menonaktifkan JavaScript tidak melewati validasi server; fallback semua field dapat mengirim data valid. (Developer, Steps 7.8 dan 9.5.)
- [x] Error validasi mempertahankan input aman, memberi pesan yang dapat ditindaklanjuti, dan tidak membawa data pribadi pada URL. (Developer, Steps 7.7–7.8 dan 9.5–9.6.)
- [ ] Submission valid oleh guest dan pengguna login masing-masing membuat record privat dengan semua metadata, tipe semantik, dan asal quick/full yang dikendalikan server bila dipakai.
- [ ] Page `registration` terbit dapat dicapai dari CTA katalog/menu primary, tidak bergantung pada `training_id`; Page hilang/tidak publik tidak meninggalkan tautan fallback rusak. (Sebagian jalur diuji, belum seluruh butir gabungan.)
- [ ] Sukses hanya setelah penyimpanan berhasil; kegagalan storage tersimulasi menampilkan error tanpa record parsial.
- [x] Refresh setelah sukses tidak mengulang POST; pengaman klik berulang diperiksa tanpa klaim pencegahan duplikasi penuh. (Developer juga menguji replay berurutan dan concurrent dengan token sama untuk dua form pada Step 9.5; tidak ada constraint unik database.)

## Pengelolaan Admin

- [ ] Administrator dapat membuat, membaca, memperbarui, dan menghapus training serta term taxonomy melalui Admin native. (CRUD training diuji; semua operasi term sebagai satu butir belum dirinci.)
- [x] Meta Box menyimpan data valid, menolak tanggal/rentang/jadwal invalid, dan mempertahankan metadata lain. (Developer, Steps 9.3 dan 9.5.)
- [x] Klasifikasi mengikuti satu status sertifikasi; status kosong/ganda dicegah atau dilaporkan. (Developer, Step 9.5 pada jalur WordPress REST/non-REST yang diuji; bukan constraint database.)
- [ ] Administrator dapat membaca/menghapus record pendaftaran privat; role tanpa izin tidak dapat list/read/edit/delete melalui URL langsung. (Akses baca Admin dan penolakan Editor diuji Step 9.6, tetapi matriks gabungan belum dilaporkan lengkap.)
- [ ] Administrator dapat mereview request dan membuat training manual setelah disetujui; request tidak membuat/menerbitkan training otomatis. (Tidak adanya otomatisasi diuji Step 9.6; workflow persetujuan manual belum diuji sebagai satu butir.)

## Desain responsif

- [x] Pada lebar 375, 768, dan 1440 CSS px, tiga halaman terbaca tanpa overflow horizontal tingkat dokumen; jadwal bergulir di wrapper. (Developer, matriks Step 8.7; bukan seluruh perangkat.)
- [x] Katalog desktop memakai tiga kolom dan layar sempit mengurangi kolom sambil menjaga kontrol dapat digunakan. (Developer, Steps 8.7 dan 9.6 pada viewport diuji.)
- [x] Kolom detail dan panel request bertumpuk tanpa menutup form, heading, atau CTA. (Developer, Step 8.7.)
- [ ] Navigasi mobile, anchor, accordion, dan tahap form bekerja dengan keyboard/touch; fokus terlihat dan kontrol memiliki nama aksesibel. (Keyboard/fokus/menu dikonfirmasi, touch dan seluruh nama aksesibel belum dirinci.)
- [x] Bandingkan desktop dengan tiga referensi untuk layout, hierarki, warna, spacing, dan proporsi gambar; catat deviasi aset. (Audit visual Step 8.1, refinement Steps 8.2–8.6, dan QA responsif Step 8.7 oleh developer; deviasi/provenance dicatat pada `DESIGN-SYSTEM.md` dan `ASSET-AUDIT.md`. Bukan verifikasi hak aset.)
- [x] Gerak tambahan menghormati reduced motion; status validasi/sukses/error dapat dipahami tanpa hanya warna. (Developer, Steps 7–8; teks dan role tersedia pada source.)

## Keamanan

- [ ] Nonce submission/Meta Box yang hilang/invalid ditolak tanpa write; operasi Admin tanpa izin gagal capability check. (Sebagian jalur diuji, tidak semua sebagai satu butir.)
- [ ] Payload HTML/script pada field publik, metadata, dan search tidak dieksekusi pada output publik/Admin.
- [x] Query/sort yang dimanipulasi tidak mengubah perilaku allowlist atau membuka draft/private. (Developer, Steps 6.1–6.6 untuk input invalid/array/HTML dan draft/private; allowlist direview pada `catalog-query.php`. Tidak mengklaim seluruh payload mungkin telah diuji.)
- [ ] Guest tidak dapat membaca data pendaftaran/kontak melalui single, archive, search, feed, REST, atau sitemap. (URL publik, search, sitemap, REST diuji Step 9.6; feed/semua jalur belum dikonfirmasi.)
- [ ] Data pribadi dan error internal tidak ada pada redirect URL, pesan publik, file tracked, atau debug output. (Sebagian jalur diuji; butir gabungan belum lengkap.)

## Repository dan dokumentasi

- [x] README menjelaskan environment teruji, instalasi, aktivasi, Page, demo, batasan, dan AI usage. (Konten `README.md` direview pada Step 10.3; pengujian instalasi dengan mengikuti README dari commit final tetap pending pada kriteria instalasi.)
- [x] AI-USAGE.md mencatat bantuan, koreksi, dan pengujian aktual sambil mempertahankan pending work. (Entry 1–37, termasuk instalasi final, pengemasan ZIP, dan batas buktinya.)
- [ ] Repository bebas dari WordPress Core/runtime, credential, data pendaftaran nyata, dan screenshot referensi tanpa izin.
- [ ] Sumber/lisensi aset pengganti dan deviasi visual dicatat pada ASSET-AUDIT.md sebelum distribusi.
- [ ] Developer mengelola riwayat Git dan submission autentik; AI tidak melakukan commit/push tanpa instruksi.

## Rekonsiliasi Step 10.3

Sepuluh butir yang ditutup: **13, 14, 16, 19, 23, 26, 27, 45, 49, dan 52**, dihitung dari urutan seluruh checkbox dalam dokumen ini. Bukti spesifik dicatat di samping masing-masing butir; angka checklist Phase 6–9 tidak dipakai sebagai bukti otomatis bagi butir gabungan. Konfirmasi developer tentang data screenshot dummy tidak membuktikan kriteria keamanan/repository yang lebih luas.

Sembilan belas butir tetap pending: **5** (hak redistribusi/afiliasi), **7** (instalasi dari README pada commit final), **18** (semua variasi pembaruan detail), **20** (keyboard dan pembaca layar pada accordion), **29** (semua variasi invalid input server), **32** (matriks guest/login beserta seluruh metadata), **33** (fallback Page yang hilang/tidak publik), **34** (simulasi storage failure), **36** (CRUD seluruh term), **39** (matriks akses privat lengkap), **40** (workflow persetujuan manual), **44** (touch/nama aksesibel seluruh kontrol), **47** (nonce dan capability pada seluruh jalur), **48** (payload HTML/script pada seluruh permukaan), **50** (feed dan seluruh jalur privat), **51** (seluruh URL/pesan/file/debug output), **54** (higiene repository final), **55** (lisensi/provenance spesifik), dan **56** (commit/submission developer). Bukti parsial tidak menutup butir gabungan. Kriteria final Git dan instalasi dari panduan terkini menunggu verifikasi developer; hak aset memerlukan bukti sumber/lisensi yang belum diberikan.

**Pembaruan Step 10.4:** Developer melakukan instalasi baru melalui penyalinan folder dan mengonfirmasi fungsi website serta kedua form. Pemasangan ulang theme/plugin lewat upload ZIP di environment final yang sama ditunjukkan berhasil oleh screenshot, tetapi pesan instalasi bukan bukti aktivasi atau fresh database lewat ZIP. Kriteria 7 tetap pending karena panduan diperbaiki setelah kendala aktivasi theme ditemukan dan prosedur terbaru dari commit dokumentasi final belum diuji ulang. Clone final berada pada HEAD `7a72018` saat diperiksa, tetapi hash berkas yang terpasang ketika uji belum dibuktikan. Jumlah master tetap **37 lulus / 19 pending**; kriteria Git/submission dan hak aset tidak berubah.
