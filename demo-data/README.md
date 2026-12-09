# Data demo pelatihan

Dataset kanonis dan layanan import bersama berada di dalam `plugin/fresh-training-core/`. Folder ini menyediakan jalur WP-CLI dan jalur dataset kompatibilitas; tidak ada salinan kedua record atau logika import.

Dataset berisi **26 pelatihan fiktif berbahasa Indonesia**: 13 `sertifikasi` dan 13 `nonsertifikasi`. Dengan 12 item per halaman, masing-masing section dapat menampilkan 12 item di halaman pertama dan satu item di halaman kedua secara independen. Pelatihan manual yang sudah ada dapat menambah jumlah tersebut. Identifier `fc-demo-training-01` sampai `24` tetap; `25` dan `26` ditambahkan belakangan. Metode memakai label `Online`, `Tatap Muka (Offline)`, dan `Hybrid`. Kategori/lokasi adalah term contoh untuk filter, bukan klasifikasi resmi perusahaan. Tanggal, venue, deskripsi sertifikat, dan pelatihan adalah **data dummy**, bukan jadwal atau klaim sertifikasi resmi. Dataset tidak menyertakan gambar atau aset eksternal.

**Hasil QA Phase 9 yang dilaporkan developer:** Pada WordPress 7.2 / PHP 8.2.29 dengan Fresh Training Core 1.0.0, fresh import sesudah BUG-001 menghasilkan 26 created, 0 skipped, 0 failed; import ulang berurutan 0 created, 26 skipped, 0 failed. Pemulihan satu record kemudian menghasilkan 1 created, 25 skipped, 0 failed. Import ditolak saat named lock dipegang koneksi lain dan kembali berfungsi setelah lock dilepas. Ini bukan uji dua import penuh yang berjalan concurrent. Fresh import 26 record dari versi final setelah commit masih perlu diuji. Lihat `docs/QA-REPORT.md`.

## Import melalui WordPress Admin (disarankan untuk reviewer)

1. Pasang dan aktifkan **Fresh Training Core**, lalu aktifkan theme pada instalasi WordPress biasa. LocalWP dan WP-CLI tidak wajib.
2. Masuk sebagai administrator dengan capability `manage_options`.
3. Buka **Tools → Fresh Consultant Demo Data**.
4. Tinjau jumlah data dan keterangan dummy, lalu klik **Import Demo Data** satu kali.
5. Baca ringkasan `created`, `skipped`, dan `failed` pada halaman yang sama. Periksa daftar pelatihan dan katalog. Jalankan ulang import untuk memastikan record lengkap dilewati.

Import hanya berjalan melalui aksi POST eksplisit dengan nonce dan capability check. Metode HTTP lain mendapat status 405 setelah pemeriksaan capability. Import tidak berjalan otomatis saat plugin aktif; tidak ada endpoint publik atau fitur hapus massal.

## Import melalui WP-CLI (opsional bagi developer)

Dari root WordPress, dengan plugin aktif:

```sh
wp core is-installed
wp plugin is-active fresh-training-core
wp eval-file "<absolute repository path>/demo-data/seed.php"
```

Jika shell berada di luar root WordPress, tambahkan `--path="<WordPress root>"` ke perintah `wp`. Gunakan path sebenarnya pada komputer Anda. Wrapper memakai layanan plugin yang sama dengan tombol Admin. Codex tidak menjalankan perintah ini.

## Idempotency dan pemulihan

Layanan memvalidasi seluruh 26 record serta memastikan CPT dan taxonomy terdaftar sebelum menulis. Term yang belum ada dibuat berdasarkan slug; tiap pelatihan baru dimasukkan sebagai draft, diberi `_fc_demo_id`, term serta metadata, lalu diterbitkan dan ditandai `_fc_demo_complete`. Slug metode adalah `online`, `offline`, dan `hybrid`. Term yang sudah ada dipakai kembali berdasarkan slug tanpa mengubah label; developer dapat menyesuaikan label Offline di dashboard. Identifier lengkap dilewati, termasuk post di Trash, tanpa dipulihkan atau ditimpa. Pelatihan manual tanpa identifier demo tidak disentuh.

`training_certificate` adalah metadata opsional dan boleh berisi string kosong pada dataset kanonis. Nilai kosong field ini lolos validasi dataset dan tidak membuat baris postmeta. Pengelompokan sertifikasi ditentukan oleh taxonomy `training_certification`, terpisah dari teks sertifikat. BUG-001 terjadi karena jalur validasi/tulis sebelumnya memperlakukan field opsional kosong sebagai kegagalan; pemeriksaan metadata wajib lain tetap berlaku.

Importer memakai named lock MySQL/MariaDB `GET_LOCK()` untuk database dan prefix tabel WordPress saat ini. Akuisisi bersifat atomik. Hanya koneksi pemilik yang melepaskan lock melalui `RELEASE_LOCK()`; server melepasnya otomatis ketika koneksi tertutup. Import lain saat lock dipakai melaporkan error tanpa menulis. Jika koneksi terputus lalu WordPress tersambung kembali di tengah proses, lock dapat terlepas; importer memeriksa ownership sebelum tiap record dan berhenti bila kehilangan lock. Putus koneksi di tengah satu record masih dapat meninggalkan draft parsial, sehingga periksa error sebelum retry. Tidak ada option lock persisten yang perlu dihapus manual.

Identifier yang belum lengkap dilaporkan gagal dan tidak ditimpa otomatis. Periksa ID post pada pesan error. Jika record memang boleh dibuang, hapus draft tersebut secara permanen, termasuk dari Trash, melalui Admin; lalu ulangi import. Kegagalan sebelum identifier tersimpan dapat meninggalkan draft tanpa penanda; periksa ID yang dilaporkan sebelum menghapus. Import gagal tidak sepenuhnya transaksional: record/term yang sudah dibuat tetap ada dan akan dilewati atau digunakan kembali saat retry.

Format jadwal: `Tanggal | Venue | Lokasi`, satu baris per jadwal. Label tanggal cocok dengan metadata ISO awal/akhir, termasuk rentang lintas bulan; lokasi cocok dengan term taxonomy. Grup kurikulum dipisahkan baris kosong, sedangkan field multiline lain memakai satu item per baris. Featured image sengaja dibiarkan kosong.
