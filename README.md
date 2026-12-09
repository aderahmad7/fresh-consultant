# Fresh Consultant

Fresh Consultant adalah proyek technical test Fullstack Website Developer untuk PT Arena Wisata Mandiri. Aplikasi ini memakai custom WordPress Classic Theme dan companion plugin **Fresh Training Core** untuk katalog pelatihan, pendaftaran pada pelatihan yang tersedia (*enrollment*), dan pengajuan kebutuhan pelatihan baru (*training request*). Ini bukan situs resmi perusahaan atau layanan produksi.

## Pratinjau aplikasi

Klik thumbnail untuk membuka gambar berukuran penuh. Seluruh gambar di bawah merupakan screenshot implementasi, bukan desain referensi. Ada 27 screenshot di `docs/screenshots/`: enam pratinjau di README dan 21 gambar panduan di `docs/USER-GUIDE.md`; gambar pratinjau pengajuan juga dipakai ulang dalam panduan. Developer mengonfirmasi data kontak dan pendaftaran yang tampak pada screenshot sebagai data dummy untuk demonstrasi technical test.

| Halaman | Desktop | Mobile |
| --- | --- | --- |
| Katalog | <a href="docs/screenshots/preview/01-catalog-desktop.webp"><img src="docs/screenshots/preview/01-catalog-desktop.webp" width="280" alt="Katalog desktop dengan hero, filter, dan kartu pelatihan"></a> | <a href="docs/screenshots/preview/04-catalog-mobile.webp"><img src="docs/screenshots/preview/04-catalog-mobile.webp" width="130" alt="Katalog pada layar mobile dengan kartu tersusun vertikal"></a> |
| Detail pelatihan | <a href="docs/screenshots/preview/02-training-detail-desktop.webp"><img src="docs/screenshots/preview/02-training-detail-desktop.webp" width="280" alt="Detail pelatihan desktop dengan informasi dan formulir pendaftaran"></a> | <a href="docs/screenshots/preview/05-training-detail-mobile.webp"><img src="docs/screenshots/preview/05-training-detail-mobile.webp" width="130" alt="Detail pelatihan pada layar mobile"></a> |
| Pengajuan pelatihan | <a href="docs/screenshots/preview/03-training-request-desktop.webp"><img src="docs/screenshots/preview/03-training-request-desktop.webp" width="280" alt="Form pengajuan pelatihan tiga tahap pada desktop"></a> | <a href="docs/screenshots/preview/06-training-request-mobile.webp"><img src="docs/screenshots/preview/06-training-request-mobile.webp" width="130" alt="Form pengajuan pelatihan pada layar mobile"></a> |

## Fitur

- **Pengunjung:** katalog dengan pencarian, kombinasi filter, sorting, pagination terpisah per status sertifikasi, detail dinamis, accordion kurikulum, pelatihan terkait, formulir enrollment, pengajuan pelatihan tiga tahap, validasi dan notifikasi hasil, serta tampilan responsif.
- **Administrator:** CRUD pelatihan, empat taxonomy, native Meta Box untuk delapan field, featured image, daftar pendaftaran privat dengan detail baca saja, dan importer 26 data demo. Tanggal, jadwal, dan tepat satu status sertifikasi diperiksa melalui jalur WordPress yang ditangani.
- **Keamanan dan keandalan:** validasi server, sanitasi input, contextual escaping, nonce, pemeriksaan capability, penyimpanan pendaftaran privat, safe redirect, perlindungan pengiriman ganda berbasis token, serta fallback saat companion plugin tidak aktif. Cakupan dan batasnya dijelaskan dalam [laporan QA](docs/QA-REPORT.md).

## Teknologi dan arsitektur

**Runtime:** WordPress, PHP, MySQL/MariaDB melalui WordPress API, HTML5, native CSS (Grid/Flexbox), dan vanilla JavaScript. **Alat pengembangan:** LocalWP, Git, dan GitHub; reviewer dapat memakai instalasi WordPress lokal lain. Node.js tidak diperlukan untuk menjalankan aplikasi.

Classic Theme menangani presentasi. Fresh Training Core menangani CPT `training` dan `fc_registration`, taxonomy, metadata, query helper, validasi, importer, serta penyimpanan pendaftaran. WordPress Core menangani routing, akun, konten, dan database API. Lihat [arsitektur lengkap](docs/ARCHITECTURE.md).

## Prasyarat

Sediakan instalasi WordPress lokal yang berfungsi, PHP dan MySQL/MariaDB yang didukung instalasi tersebut, serta akses Administrator. WordPress Core dan database tidak disertakan dalam repository.

**Environment QA yang dilaporkan developer:** LocalWP, WordPress 7.2, PHP 8.2.29, theme Fresh Consultant 1.0.0, plugin Fresh Training Core 1.0.0, dan permalink `/%postname%/`. Versi/engine database QA tidak dicatat. Metadata paket menyatakan `Requires at least: 6.7` dan `Requires PHP: 8.2`; pengujian kompatibilitas independen pada seluruh versi di rentang itu belum dilakukan.

## Instalasi

1. Clone repository:

   ```text
   git clone https://github.com/aderahmad7/fresh-consultant.git
   ```

2. Buat instalasi WordPress lokal melalui LocalWP atau lingkungan lain. Siapkan URL situs dan akses Administrator. Tidak perlu directory junction, WP-CLI, atau domain LocalWP developer.
3. Pilih **satu** metode untuk setiap komponen: upload ZIP dari [folder paket instalasi](packages/) (direkomendasikan) **atau** salin folder source secara manual. Kedua ZIP berasal dari source yang juga tersedia di repository; jangan memasang komponen yang sama melalui kedua metode.

### Fresh Training Core — plugin

**Opsi A: upload ZIP (direkomendasikan).**

1. Unduh atau gunakan [fresh-training-core.zip](packages/fresh-training-core.zip).
2. Buka **Plugins → Add Plugin → Upload Plugin**.
3. Pilih `fresh-training-core.zip`, klik **Install Now**, lalu setelah instalasi berhasil klik **Activate Plugin**.
4. Buka **Plugins → Installed Plugins** dan pastikan **Fresh Training Core** aktif. Pesan “Plugin installed successfully” saja belum menunjukkan plugin aktif.

**Opsi B: salin folder manual.**

1. Salin folder `plugin/fresh-training-core/` ke `wp-content/plugins/fresh-training-core/` milik instalasi WordPress.
2. Buka **Plugins → Installed Plugins**, aktifkan **Fresh Training Core**, lalu pastikan statusnya aktif.

### Fresh Consultant — theme

**Opsi A: upload ZIP (direkomendasikan).**

1. Unduh atau gunakan [fresh-consultant.zip](packages/fresh-consultant.zip).
2. Buka **Appearance → Themes → Add Theme → Upload Theme**.
3. Pilih `fresh-consultant.zip`, klik **Install Now**, lalu setelah instalasi berhasil klik **Activate**.
4. Kembali ke **Appearance → Themes** dan pastikan **Fresh Consultant** berstatus **Active**. Pesan “Theme installed successfully” saja belum menunjukkan theme aktif.

**Opsi B: salin folder manual.**

1. Salin folder `theme/fresh-consultant/` ke `wp-content/themes/fresh-consultant/` milik instalasi WordPress.
2. Buka **Appearance → Themes**, aktifkan **Fresh Consultant**, lalu pastikan statusnya **Active**.

### Verifikasi dan konfigurasi

1. Sebelum membuat Page, verifikasi **Fresh Training Core aktif** di **Plugins → Installed Plugins** dan **Fresh Consultant Active** di **Appearance → Themes**. Plugin menyediakan data pelatihan, logika aplikasi, validasi, dan penyimpanan pendaftaran. Theme menyediakan antarmuka dan template halaman, termasuk **Training Request**. Jika theme belum aktif, template itu tidak tersedia meski plugin sudah aktif.
2. Di **Settings → Permalinks**, pilih **Post name** dan simpan. Ini mengaktifkan URL ramah untuk arsip dan detail pelatihan.
3. Di **Pages → Add New**, buat Page berjudul **Pengajuan Pelatihan**, slug `registration`, pilih template **Training Request**, lalu **Publish**. Judul Page bisa disesuaikan, tetapi slug `registration` digunakan oleh integrasi saat ini.
4. Navigasi utama memiliki fallback **Beranda**, **Pelatihan** jika arsip CPT tersedia, dan **Ajukan Pelatihan** jika Page `registration` terbit. Untuk menu sendiri, gunakan **Appearance → Menus** dan lokasi **Primary Navigation**. Lokasi **Footer Navigation** juga tersedia.
5. Opsional: buka **Tools → Fresh Consultant Demo Data**, lalu klik **Import Demo Data**. Dataset dummy berisi 26 pelatihan (13 Sertifikasi, 13 Nonsertifikasi). Pada database kosong, hasil yang diharapkan adalah **26 dibuat, 0 dilewati, 0 gagal**; impor ulang berurutan terhadap record lengkap adalah **0 dibuat, 26 dilewati, 0 gagal**. Hasil nyata bergantung pada kondisi database. Importer melewati record demo lengkap yang sudah ada dan tidak menimpa perubahan manual. Lihat [panduan data demo](demo-data/README.md).
6. Buka URL utama situs Anda. Bila CPT `training` aktif, beranda mengarahkan pengunjung ke arsip katalog. Klik kartu untuk detail; halaman pengajuan tersedia melalui menu **Ajukan Pelatihan** atau path `/registration/` pada permalink Post name.

## Mulai menggunakan

Di katalog, cari judul/konten, pilih filter dan urutan, lalu pindah halaman pada bagian Sertifikasi atau Nonsertifikasi secara terpisah. Dari kartu, buka detail untuk membaca kurikulum, jadwal, dan informasi lain. Gunakan form pada detail untuk mengikuti pelatihan yang sudah ada; gunakan **Ajukan Pelatihan** untuk menyampaikan kebutuhan baru. Pengajuan tidak otomatis membuat post pelatihan. Administrator mengelola pelatihan lewat **Pelatihan** dan membaca record privat lewat **Pendaftaran**. Langkah dan gambar tersedia pada [Panduan Pengguna](docs/USER-GUIDE.md).

## Struktur repository

```text
fresh-consultant/
├── theme/fresh-consultant/          # Classic Theme, template, CSS, JavaScript, aset
├── plugin/fresh-training-core/      # CPT, taxonomy, metadata, form, importer
├── packages/                        # ZIP instalasi theme dan plugin dari source di atas
├── demo-data/                       # Panduan dan wrapper WP-CLI opsional
├── docs/                            # Dokumentasi, QA, screenshot
│   └── screenshots/
│       ├── preview/
│       └── guide/
└── README.md
```

Folder `references/` berisi referensi desain lokal; tidak diperlukan untuk instalasi dan tidak boleh dipublikasikan tanpa izin.

## Pengujian dan QA

Developer melaporkan Phase 6 **94/94**, Phase 7 **200/200**, Phase 8 **155/155**, dan Phase 9 **134/134** butir checklist lulus. Angka tersebut kumulatif dan saling tumpang tindih, bukan jumlah kasus uji unik. Pengujian yang dilaporkan mencakup fresh installation pada QA terpisah, fungsi form/katalog/Admin, viewport responsif, security smoke test, dan regresi. Pada Step 10.4 developer juga mengonfirmasi instalasi baru di `fresh-consultant-final.local` serta fungsi website dan kedua form berjalan normal; template request baru tersedia setelah theme diaktifkan. Developer kemudian menguji pemasangan ulang kedua komponen melalui upload ZIP pada environment final yang sudah ada; screenshot menunjukkan instalasi berhasil, bukan aktivasi atau fresh database lewat ZIP. Hasil tersebut tidak berarti seluruh [acceptance criteria master](docs/ACCEPTANCE-CRITERIA.md) lulus. Rincian bukti dan batasnya ada di [Laporan QA](docs/QA-REPORT.md). Panduan ini belum diuji ulang sebagai prosedur lengkap dari commit dokumentasi final; hash commit yang dipakai dalam instalasi final belum dipastikan.

## Pengembangan dengan bantuan AI

Developer Ade Rahmad menangani environment dan Git, fondasi theme, model data awal, backend query dan sistem pendaftaran awal, integrasi WordPress, keputusan/koreksi manual, serta pengujian runtime. Implementasi manual yang mengikuti contoh ChatGPT dicatat sebagai **AI-assisted implementation**, bukan karya independen sepenuhnya. ChatGPT membantu pembelajaran, perencanaan, contoh implementasi, review, debugging, dan panduan uji. Codex mengerjakan implementasi frontend yang ditugaskan, importer demo, integrasi frontend, refinement responsif, sebagian hardening Phase 9, static review, dan dokumentasi.

Koreksi manual developer yang terdokumentasi mencakup pagination di luar rentang, fokus setelah menutup notifikasi, pengosongan metadata sertifikat opsional pada dataset, penyempurnaan footer, serta penggantian screenshot 09 dan 12 agar sesuai dengan panduan. Diff commit `b0a22e8` menunjukkan perubahan teks footer yang menghapus awalan “Contoh dari desain:” dari baris telepon/email; [audit aset](docs/ASSET-AUDIT.md) tetap menyatakan identitas dan kontak tersebut belum diverifikasi sebagai informasi resmi. Lihat [log penggunaan AI](docs/AI-USAGE.md) untuk atribusi per tahap.

## Batasan yang diketahui

Nonce guest belum terikat pada sesi individual; anti-spam dan rate limiting belum tersedia. Named lock database membantu mencegah duplikasi, tetapi reconnect dan kegagalan storage/cleanup tertentu belum diuji menyeluruh. Pengujian otorisasi Admin belum mencakup seluruh request manipulatif. Deploy produksi memerlukan HTTPS dan kebijakan cache yang sesuai. Menurut developer, enam aset WebP diperoleh melalui Google dan dianggap terbuka, tetapi URL sumber dan lisensi spesifik belum didokumentasikan; identitas/kontak/afiliasi contoh belum diverifikasi sebagai informasi resmi. Kompatibilitas lintas environment dan aksesibilitas menyeluruh juga belum dibuktikan. Lihat [QA](docs/QA-REPORT.md) dan [audit aset](docs/ASSET-AUDIT.md).

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| [Panduan Pengguna](docs/USER-GUIDE.md) | Setup, alur pengunjung/Admin, troubleshooting |
| [Requirements](docs/REQUIREMENTS.md) | Kebutuhan dan scope |
| [Architecture](docs/ARCHITECTURE.md) | Data model dan alur teknis |
| [Design System](docs/DESIGN-SYSTEM.md) | Token visual dan komponen |
| [Acceptance Criteria](docs/ACCEPTANCE-CRITERIA.md) | Kriteria master dan status |
| [QA Report](docs/QA-REPORT.md) | Hasil uji developer dan batas bukti |
| [AI Usage Log](docs/AI-USAGE.md) | Atribusi kontribusi |
| [Asset Audit](docs/ASSET-AUDIT.md) | Aset dan provenance yang belum terselesaikan |
| [Demo Data Guide](demo-data/README.md) | Import Dashboard/WP-CLI dan pemulihan |

## Developer

Ade Rahmad.
