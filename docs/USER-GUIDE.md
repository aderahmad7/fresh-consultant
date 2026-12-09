# Panduan Pengguna Fresh Consultant

Panduan ini ditujukan kepada reviewer setelah menyiapkan WordPress. Untuk pemasangan dari repository, ikuti [README](../README.md). Semua data pelatihan hasil importer bersifat **dummy**, bukan jadwal atau sertifikasi resmi. URL situs mengikuti instalasi masing-masing.

## A. Setup awal

1. Salin folder theme dan plugin sesuai [instruksi instalasi](../README.md#instalasi-manual), lalu aktifkan **Fresh Training Core** di **Plugins → Installed Plugins** dan **Fresh Consultant** di **Appearance → Themes**. Aktifkan plugin agar CPT, data, dan formulir tersedia.

   <img src="screenshots/guide/08-plugin-activation.webp" width="720" alt="Daftar plugin WordPress dengan Fresh Training Core aktif">

   *Gambar 08 — plugin Fresh Training Core aktif di Admin.*

   <img src="screenshots/guide/07-theme-activation.webp" width="720" alt="Halaman Themes WordPress dengan Fresh Consultant sebagai theme aktif">

   *Gambar 07 — theme Fresh Consultant aktif.*

2. Di **Settings → Permalinks**, pilih **Post name**, lalu simpan. Bila URL detail masih 404, simpan ulang permalink setelah plugin aktif.
3. Di **Pages → Add New**, buat Page **Pengajuan Pelatihan** dengan slug `registration` dan template **Training Request**. Terbitkan Page. Slug diperlukan oleh integrasi pengajuan saat ini.

   <img src="screenshots/guide/09-registration-page-setup.webp" width="720" alt="Pengaturan Page Pengajuan Pelatihan dengan status Published, slug registration, dan template Training Request">

   *Gambar 09 — periksa slug, template, dan status Page pada panel pengaturan.*
4. Menu fallback menampilkan Beranda, Pelatihan saat arsip tersedia, dan Ajukan Pelatihan saat Page `registration` terbit. Untuk menu kustom, gunakan **Appearance → Menus** dan lokasi **Primary Navigation**.
5. Opsional: buka **Tools → Fresh Consultant Demo Data** lalu pilih **Import Demo Data**. Dataset berisi 26 data contoh: 13 Sertifikasi dan 13 Nonsertifikasi. Pada database kosong hasil yang diharapkan 26 dibuat, 0 dilewati, 0 gagal. Periksa ringkasan di halaman Admin; bila ada gagal, baca pesan rinci dan [panduan pemulihan](../demo-data/README.md). Import ulang terhadap seluruh record lengkap akan melewatinya.

   <img src="screenshots/guide/10-demo-importer.webp" width="720" alt="Halaman Tools Fresh Consultant Demo Data dengan tombol import">

   *Gambar 10 — halaman importer sebelum import, dengan tombol Import Demo Data. Ringkasan hasil muncul setelah proses dijalankan dan tidak terlihat pada gambar ini.*

## B. Panduan pengunjung

### Katalog dan detail

1. Buka beranda situs; saat plugin aktif, beranda mengarah ke katalog pelatihan. Gunakan kotak pencarian untuk judul/konten, gabungkan empat filter **kategori, metode, sertifikasi, dan lokasi** sesuai pilihan yang tersedia, lalu ubah urutan. Tombol reset mengembalikan kriteria awal. Bila tidak ada hasil, ubah atau bersihkan filter.

   <img src="screenshots/guide/13-catalog-filter.webp" width="720" alt="Katalog dengan kontrol pencarian, filter, dan urutan">

   *Gambar 13 — pencarian dan filter katalog.*

2. Bagian **Sertifikasi** dan **Nonsertifikasi** memiliki pagination masing-masing. Pindah halaman pada satu bagian tanpa menganggap nomor halaman bagian lain ikut berubah.
3. Buka kartu pelatihan untuk detail. Baca ringkasan, metadata, kurikulum yang dapat dibuka/tutup, persyaratan, fasilitas, metode pembelajaran, jadwal, serta pelatihan terkait. Informasi yang tidak diisi administrator dapat tidak tampil.

### Enrollment pada pelatihan tersedia

Pada halaman detail, gunakan formulir di sidebar untuk **mendaftar mengikuti pelatihan tersebut**. Periksa judul pelatihan, isi nama, perusahaan, email, nomor telepon, dan data lain yang diminta form; kirim setelah valid. Form memeriksa input di browser dan server. Pesan sukses/error tampil setelah pengiriman; bila validasi gagal, perbaiki field yang ditandai dan kirim ulang.

<img src="screenshots/guide/14-enrollment-form.webp" width="720" alt="Formulir enrollment pada sidebar detail pelatihan">

*Gambar 14 — formulir enrollment pada detail pelatihan.*

<img src="screenshots/guide/15-enrollment-success.webp" width="720" alt="Notifikasi berhasil setelah enrollment">

*Gambar 15 — contoh notifikasi setelah pengiriman enrollment berhasil.*

### Pengajuan kebutuhan pelatihan baru

Gunakan menu **Ajukan Pelatihan** untuk menyampaikan kebutuhan baru kepada administrator. Ini terpisah dari enrollment; **pengajuan tidak otomatis membuat atau mempublikasikan post training**.

1. **Kebutuhan Pelatihan:** isi judul pelatihan, jumlah peserta, dan nama perusahaan.

   <img src="screenshots/preview/03-training-request-desktop.webp" width="720" alt="Tahap pertama pengajuan dengan field judul pelatihan, jumlah peserta, dan nama perusahaan">

   *Gambar 03 — tahap Kebutuhan Pelatihan pada desktop.*

2. **Informasi Kontak:** isi nama penanggung jawab, email, nomor telepon, dan pesan jika diperlukan. Gunakan tombol kembali bila perlu memperbaiki tahap sebelumnya.
3. **Konfirmasi:** periksa ringkasan, lalu kirim. Jika JavaScript tidak tersedia, form tetap menyediakan alur pengiriman dasar; validasi server tetap berlaku.

<img src="screenshots/guide/16-training-request-step-2.webp" width="720" alt="Tahap dua formulir pengajuan berisi informasi kontak">

*Gambar 16 — tahap Informasi Kontak.*

<img src="screenshots/guide/17-training-request-step-3.webp" width="720" alt="Tahap tiga formulir pengajuan dengan ringkasan konfirmasi">

*Gambar 17 — tahap Konfirmasi sebelum pengiriman.*

<img src="screenshots/guide/18-training-request-success.webp" width="720" alt="Notifikasi sukses setelah pengajuan pelatihan">

*Gambar 18 — contoh notifikasi pengajuan berhasil.* Jika muncul pesan error, baca penjelasannya, koreksi input, lalu coba lagi; jangan berulang kali mengirim form saat proses masih berlangsung.

## C. Panduan administrator

### Mengelola pelatihan

1. Buka **Pelatihan** untuk daftar record. Gunakan **Add New** untuk membuat pelatihan; isi judul, konten, dan excerpt.

   <img src="screenshots/guide/11-training-management.webp" width="720" alt="Daftar pelatihan pada WordPress Admin">

   *Gambar 11 — daftar pengelolaan pelatihan.*

2. Pada editor, pilih term **Kategori**, **Metode**, **Lokasi**, dan tepat **satu** term **Sertifikasi**: `sertifikasi` atau `nonsertifikasi`. Term dapat dikelola melalui submenu taxonomy Pelatihan. Sertifikasi adalah klasifikasi taxonomy; field **Informasi Sertifikat** hanya teks opsional, bukan penentu klasifikasi. Quick Edit tidak menyediakan pengubahan sertifikasi.
3. Isi Meta Box **Informasi Pelatihan** dan, bila tersedia, tetapkan featured image. Tanpa gambar, theme menampilkan fallback. Periksa tanggal dan jadwal sebelum menekan **Publish**.

   <img src="screenshots/guide/12-training-editor.webp" width="720" alt="Editor pelatihan dengan taxonomy dan Meta Box Informasi Pelatihan">

   *Gambar 12 — editor pelatihan dengan pilihan taxonomy serta Meta Box Informasi Pelatihan.*

4. Untuk perubahan, buka record, ubah isinya, lalu **Update**. Gunakan **Trash**, **Restore**, atau **Delete Permanently** melalui aksi WordPress Admin bila memang diperlukan. Penghapusan permanen tidak dapat dibatalkan dari Trash.

### Format metadata

| Field | Format dan contoh |
| --- | --- |
| Tanggal Mulai / Tanggal Selesai | `YYYY-MM-DD`; contoh `2027-03-10` hingga `2027-03-12`. Tanggal harus valid dan selesai tidak mendahului mulai. |
| Informasi Sertifikat | Teks opsional; boleh kosong. Tidak mengganti taxonomy Sertifikasi. |
| Kurikulum | Satu baris pertama sebagai judul kelompok, baris berikutnya item. Pisahkan kelompok dengan **satu baris kosong**. Contoh di bawah. |
| Persyaratan, Fasilitas, Metode Pembelajaran | Satu item per baris. |
| Jadwal Pelatihan | Satu jadwal per baris, tepat tiga kolom tidak kosong: Tanggal \| Tempat \| Lokasi. Contoh di bawah. |

Contoh kurikulum:

```text
Dasar dan konteks
Pengenalan keselamatan kerja
Identifikasi risiko

Penerapan
Studi kasus
Latihan dan evaluasi
```

Contoh jadwal yang sejalan dengan tanggal dan lokasi pelatihan:

```text
10–12 Maret 2027 | Ruang Pelatihan A | Jakarta
```

Format jadwal diperiksa berdasarkan jumlah kolom dan isi nonkosong. Admin perlu memastikan sendiri kesesuaian semantik tanggal/lokasi jadwal dengan field dan taxonomy. Input tanggal atau jadwal invalid mempertahankan nilai tersimpan sebelumnya dan menampilkan pesan Admin; baca pesan setelah menyimpan.

### Membaca pendaftaran

Buka menu **Pendaftaran** untuk melihat record **Enrollment** dan **Pengajuan Pelatihan** yang tersimpan privat. Akses dibatasi kepada pengguna dengan capability administratif. Record hanya untuk dibaca; tidak ada pembuatan atau pengeditan isi melalui UI ini. Buka **Detail Pendaftaran** untuk melihat data, kemudian kembali ke daftar. Aksi Trash, Restore, dan hapus permanen tersedia sesuai kontrol WordPress Admin; gunakan dengan hati-hati karena record dapat berisi data pribadi.

<img src="screenshots/guide/19-registration-management.webp" width="720" alt="Daftar pendaftaran privat di WordPress Admin">

*Gambar 19 — daftar record pendaftaran.*

<img src="screenshots/guide/20-registration-detail.webp" width="720" alt="Detail pendaftaran privat yang ditampilkan baca saja">

*Gambar 20 — detail record baca saja dengan data dummy yang dikonfirmasi developer untuk demonstrasi technical test.*

## D. Troubleshooting

| Gejala | Pemeriksaan awal |
| --- | --- |
| Fitur pelatihan/form hilang | Pastikan **Fresh Training Core** aktif di Plugins. Theme tetap memberi fallback saat plugin tidak aktif. |
| Katalog kosong | Periksa apakah ada post `training` berstatus Published; import data dummy bila diperlukan. Bersihkan search/filter aktif. |
| Halaman Ajukan Pelatihan tidak ada | Pastikan Page slug `registration` sudah Published, template **Training Request** dipilih, dan plugin aktif. Menu fallback hanya menampilkan link bila Page tersedia. |
| Detail/arsip menghasilkan 404 | Simpan ulang **Settings → Permalinks → Post name** setelah plugin aktif; periksa status post. |
| Import menambah 0 data, 26 dilewati | Record demo sudah lengkap dan importer memakai create-or-skip. Perubahan manual tidak ditimpa. |
| Import ditolak karena lock | Tunggu proses import lain selesai lalu coba lagi. Jika tetap terkunci, lihat [pemulihan importer](../demo-data/README.md); jangan hapus database sebagai langkah awal. |
| Metadata tidak tersimpan | Periksa format tanggal kalender, urutan tanggal, dan tiga kolom jadwal; lihat pesan Admin. Nilai lama dipertahankan saat input invalid. |

Jika masalah tetap muncul, catat pesan dan langkah reproduksi untuk developer. Jangan memasukkan data pribadi atau kredensial ke issue publik.
