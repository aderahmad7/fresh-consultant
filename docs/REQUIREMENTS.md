# Kebutuhan Project

**Status terbaru (Phase 10 Step 10.4):** Developer mengonfirmasi fresh installation final melalui penyalinan folder serta website dan kedua form berjalan normal; kemudian pemasangan ulang theme/plugin lewat upload ZIP berhasil pada environment final yang sudah ada. Kendala template request karena theme belum aktif diselesaikan developer tanpa perubahan source. QA Phase 9 sebelumnya mencatat 134/134 butir checklist kumulatif yang tumpang tindih, bukan 134 kasus unik; master acceptance tetap 37 lulus dan 19 pending. README, User Guide, 27 screenshot, dan dua ZIP instalasi tersedia. Clone final berada pada HEAD `7a72018` saat pemeriksaan, tetapi hash berkas yang terpasang saat uji, pengujian ulang panduan dari commit dokumentasi final, dan submission belum dikonfirmasi. Lihat `QA-REPORT.md` untuk batas bukti. Kebutuhan fungsional di bawah tidak berubah.

## Gambaran project

Membangun custom WordPress Classic Theme Fresh Consultant yang fungsional dan responsif beserta companion plugin untuk technical test posisi Fullstack Website Developer PT Arena Wisata Mandiri. Target pribadi pengerjaan satu hari dengan pendekatan learning by doing dan penggunaan AI yang diungkapkan.

## Sumber kebutuhan

- **Perusahaan, menurut laporan developer:** Theme WordPress fungsional dan responsif berdasarkan desain; waktu maksimal tiga hari dengan estimasi 4–6 jam; submission GitHub dengan riwayat kerja; README instalasi dan disclosure AI termasuk koreksi manual. Animasi, transisi, validasi form, dan notifikasi menjadi nilai tambah.
- **Scope developer:** Fitur, arsitektur, model data, dan batas kolaborasi di dokumen ini adalah komitmen project, bukan requirement perusahaan yang diverifikasi independen.
- **Observasi visual:** Tiga PNG lokal yang diperiksa langsung menggambarkan desktop, bukan perilaku interaktif atau layout mobile.
- **Keputusan yang direview:** Arsitektur, model/format metadata, query helpers, pagination, related training, pendaftaran, validasi, keamanan, serta kebijakan aset sementara disetujui sesuai `ARCHITECTURE.md`. Kalimat rencana menunjukkan asal keputusan; setup/konten yang masih terbuka dicatat terpisah.

## Kebutuhan fungsional dan interpretasi visual

| Area | Terlihat pada desain | Perilaku yang diminta developer |
| --- | --- | --- |
| Layout bersama | Logo, navigasi, ikon search, CTA kontak; footer navy dengan alamat, kontak, badge, ikon sosial | Header/footer reusable dan navigasi responsif |
| Katalog | Hero foto gelap, search, filter kategori/metode/sertifikasi/lokasi dan sort, section sertifikasi putih dan nonsertifikasi biru muda, kartu tiga kolom, pagination terpisah | Kartu dinamis, search dan filter gabungan, sort, maksimal 12 kartu per section per halaman, pagination independen, empty state dan reset |
| Detail | Hero judul/foto, banner sertifikat, CTA, strip tanggal/metode/lokasi, enam tautan section, konten dan quick form, kurikulum berkelompok, daftar, jadwal, tiga related card | Konten dinamis; CTA hero menuju form enrollment satu tahap pada sidebar training yang sedang dibuka; accordion aksesibel; rekomendasi terkait |
| Pengajuan pelatihan | Panel dua kolom dengan gambar pekerja, progress tiga tahap; hanya tahap pertama terlihat: judul, jumlah peserta, nama perusahaan | Pengajuan baru tiga tahap dengan judul bebas tanpa training ID; input dipertahankan antar tahap; validasi frontend/server; penyimpanan privat; notifikasi sukses/error |

Quick form pada desain menandai nama, perusahaan, email, telepon, judul training, dan pesan sebagai wajib. Tahap pertama request hanya menandai perusahaan; aturan wajib lain ada di `ARCHITECTURE.md`. Layout tahap kedua dan ketiga merupakan rancangan berdasarkan kebutuhan, bukan desain referensi yang tersedia.

Setelah Step 5.7, developer menyetujui pemisahan alur: enrollment untuk post `training` terbit yang sudah ada, dan Page `registration` untuk pengajuan training baru. Request mewajibkan jumlah peserta dan perusahaan. Keduanya aktif dan tersimpan sebagai `fc_registration` privat dengan `registration_type` yang ditentukan server. Administrator meninjau request dan boleh membuat training secara manual jika disetujui; pengajuan tidak membuat/menerbitkan training otomatis. Ini interpretasi scope project yang disetujui developer, bukan requirement perusahaan yang diverifikasi sendiri.

Form request memakai progressive enhancement: tahap kebutuhan, kontak, konfirmasi dengan ringkasan teks aman; tanpa JavaScript semua input dan submit tetap tersedia. Animasi ringan menghormati `prefers-reduced-motion`. Kedua form memiliki feedback sukses/error yang dapat ditutup tanpa menghapus input. Validasi server, nonce, POST, penyimpanan privat, dan Post/Redirect/Get sudah ada; batasannya dijelaskan dalam `ARCHITECTURE.md`.

## Kebutuhan nonfungsional

- Implementasi WordPress native yang sederhana; presentasi pada theme dan logika aplikasi pada plugin; tidak mengubah Core.
- PHP, HTML5 semantik, CSS native/Grid/Flexbox, Vanilla JavaScript; framework/dependency/page builder/plugin pihak ketiga memerlukan persetujuan.
- Responsif, navigasi keyboard, fokus terlihat, label eksplisit, alternatif gambar yang bermakna, pesan error/status aksesibel, dan dukungan reduced motion.
- Input disanitasi/divalidasi, output di-escape menurut konteks, request memakai nonce, operasi Admin memakai capability check, dan record pendaftaran tetap privat pada jalur akses publik.
- Optimalkan ukuran gambar produksi; jangan memakai screenshot satu halaman sebagai UI. Tidak ada janji skor performa sebelum diukur.
- Dokumentasi repository dan komentar penjelasan menggunakan bahasa Indonesia natural dengan istilah teknis Inggris bila tepat, sesuai keputusan developer Step 10.1. Identifier tetap berbahasa Inggris; komunikasi dan teks pengunjung berbahasa Indonesia.

## Scope dan prioritas

| Prioritas | Fitur |
| --- | --- |
| P0 — foundation dan alur utama | Instalasi, CRUD/model training, template katalog/detail/form, konten dinamis, submission privat, validasi/keamanan server, layout responsif, dokumentasi instalasi dan AI disclosure |
| P1 — kelengkapan fungsi | Search/filter/sort gabungan, pagination independen, reset/empty state, interaksi kurikulum, related items, UX tiga tahap, validasi dan notifikasi frontend |
| P2 — penyempurnaan | Animasi/transisi ringan dan kesesuaian visual dengan aset yang tersedia serta diizinkan |

Prioritas mengatur urutan, bukan menghapus fitur yang diminta. Di luar scope: pembayaran, akun/portal anggota, LMS, sertifikat otomatis, integrasi email/CRM, upload, tabel database khusus, booking/kapasitas lanjut, hosting produksi, serta implementasi penuh halaman About/Articles/Activities. Tujuan navigasi halaman tersebut perlu review; jangan membuat halaman kerja yang tidak diminta.

## Asumsi, batas, dan keputusan terbuka

1. Referensi aktual: Design1.1.png, Design1.2.png, Design1.3.png. Nama file tetap dan referensi lokal tidak dipublikasikan tanpa izin.
2. Audit awal hanya menemukan tiga PNG. Developer kemudian menyediakan enam WebP lokal untuk demonstrasi Phase 8; menurut developer diperoleh melalui Google dan dianggap terbuka, tetapi URL sumber/lisensi/hak redistribusi spesifik belum didokumentasikan. Featured image WordPress didahulukan sebelum gambar default. Placeholder, SVG inline, gradient CSS, dan system fonts adalah fallback. Jangan mengunduh aset eksternal atau menjadikan emblem footer bukti sertifikasi/afiliasi. Desain mobile dan spesifikasi tipografi persis tidak tersedia.
3. Satu training memiliki tepat satu term status sertifikasi; teks sertifikat adalah metadata terpisah. Periksa kosakata sebelum entri data.
4. Sort yang diterapkan: publikasi terbaru secara default, judul A–Z, tanggal mulai naik dengan tanggal kosong terakhir. Training lampau tetap termasuk karena contoh desain memuat tanggal lampau; tidak ada syarat kedaluwarsa otomatis.
5. Filter berlaku pada dua section dengan AND antar taxonomy. Filter sertifikasi dapat mengosongkan section lain. Perubahan kriteria mereset kedua counter; pagination hanya mengubah counter section sendiri sambil menjaga state lain.
6. Related training maksimal tiga post terbit yang berbagi kategori, tanpa post saat ini; tidak ada fallback ke kategori tak terkait tanpa persetujuan.
7. Nilai antar tahap bertahan selama halaman aktif. Pemulihan setelah reload/menutup browser tidak diwajibkan; hindari penyimpanan data kontak di browser storage.
8. Waktu ketat: gunakan Meta Box native sederhana dan pengujian manual terarah; jangan diam-diam menghilangkan fitur.
9. Developer mengatur LocalWP, Page `registration` berjudul “Pengajuan Pelatihan”, dan menu utama. Aturan field, format metadata, taxonomy, dan aset sementara mengikuti keputusan review.

## Riwayat keputusan Phase 8 dan kelanjutan

- **Keputusan visual:** Beranda redirect sementara ke archive training dengan fallback. Developer memilih navbar putih di semua halaman walau katalog referensi berbeda. Anchor katalog, auto-hide sticky header, aset lokal, perapian detail dan request tidak mengubah alur bisnis. `training_certificate` tetap opsional setelah koreksi manual developer dengan panduan ChatGPT; taxonomy klasifikasi dan banner kondisional dipertahankan. Developer mengonfirmasi responsivitas pada 1440, 1024, 768, 393, dan 375 CSS px.
- **Status saat akhir Phase 8:** QA instalasi baru, import, database kosong, permalink, pengujian keamanan, dan concurrency masih direncanakan untuk Phase 9. Hasil yang kemudian dikonfirmasi ada pada `QA-REPORT.md`; beberapa batas tetap terbuka.
- **Phase 10:** README dan User Guide kini menyediakan pilihan upload ZIP atau salin folder serta verifikasi aktivasi sebelum membuat Page. Bahasa/komentar diseragamkan, 27 screenshot tersedia, disclosure direview, dan master acceptance direkonsiliasi. URL/lisensi spesifik aset masih perlu bukti; pengujian ulang panduan dari commit dokumentasi final dan submission Git oleh developer masih pending.
