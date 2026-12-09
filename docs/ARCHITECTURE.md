# Arsitektur

**Status terbaru (Phase 10 Step 10.4):** Developer mengonfirmasi QA Phase 9 sebanyak 134/134 butir checklist kumulatif yang tumpang tindih serta fresh installation final melalui penyalinan folder dengan fungsi website dan kedua form berjalan normal. Developer kemudian menguji pemasangan ulang melalui ZIP pada environment final yang sama. README, User Guide, 27 screenshot, dan dua ZIP instalasi tersedia; rekonsiliasi master acceptance tetap 37 lulus dan 19 pending. Kendala template request sebelum theme aktif diselesaikan melalui aktivasi theme dan koreksi panduan, tanpa perubahan source. Clone final berada pada HEAD `7a72018` saat diperiksa, tetapi hash berkas yang terpasang saat uji belum dibuktikan; submission belum dikonfirmasi. Lihat `QA-REPORT.md`. Riwayat fase di bawah tetap dibaca sesuai kondisi saat keputusan dibuat.

## Keputusan perencanaan yang dikonfirmasi

Developer menyetujui Classic Theme dan companion plugin; CPT `training` dan `fc_registration`; empat taxonomy training; tepat satu status sertifikasi per training; Meta Box native dengan textarea sederhana; format metadata di bawah; query helper pada plugin; independent pagination; maksimal tiga related training sekategori; serta penyimpanan pendaftaran privat. Setelah Step 5.7, developer membedakan enrollment training yang sudah ada dari request training baru berjudul bebas tanpa `training_id`. Kedua alur diimplementasikan pada Phase 7.

Plugin berada di `plugin/fresh-training-core` dengan file utama `fresh-training-core.php`. Developer memakai LocalWP serta mengatur WordPress Page berslug `registration` dan item menu primary. Alur utama diprioritaskan sebelum edge case; hindari overengineering.

Implementasi awal memakai logo teks, placeholder netral, SVG inline, dekorasi CSS, dan system fonts. Pada Phase 8 enam WebP lokal dari developer diintegrasikan untuk mockup technical test. Menurut developer aset diperoleh melalui Google dan dianggap terbuka, tetapi URL sumber serta lisensi/hak redistribusi spesifik belum terdokumentasi; lihat `ASSET-AUDIT.md`. Identitas/kontak dan emblem ditampilkan sebagai materi demonstrasi, bukan bukti sertifikasi atau afiliasi resmi.

## Sistem dan teknologi

WordPress Core menyediakan CMS, autentikasi, API database, dan Admin UI. Classic Theme merender template PHP, HTML5 semantik, CSS native dengan Grid/Flexbox, dan Vanilla JavaScript. Companion plugin mengelola content type, metadata, query, validasi, serta submission. Data tersimpan pada tabel WordPress di MySQL/MariaDB. LocalWP di Windows menjalankan situs lokal; Git/GitHub dikelola developer.

```mermaid
flowchart LR
    Pengunjung[Browser pengunjung] --> Theme[Classic Theme: template, CSS, JS]
    Theme --> Plugin[Companion plugin: query dan form]
    Admin[Administrator berwenang] --> WP[WordPress Admin dan Core API]
    Plugin --> WP
    WP --> DB[(MySQL/MariaDB: posts, postmeta, terms)]
```

## Pembagian tanggung jawab teknis

| Theme | Companion plugin |
| --- | --- |
| Header/footer, template archive/detail/Page, komponen kartu, layout, CSS responsif, UI accordion/tahap, pesan aksesibel | Registrasi CPT/taxonomy, Meta Box native/save callback, schema field, query helper, pengelolaan pendaftaran di Admin, handler Admin Post, validasi dan penyimpanan server |

Developer bertanggung jawab atas foundation theme, plugin/backend/keamanan/integrasi/pengujian, serta implementasi awal header/navbar dan kartu. Curriculum accordion semula direncanakan sebagai tanggung jawab developer, tetapi implementasi native `<details>` pada Phase 5 dikerjakan Codex dalam template detail; lihat `AI-USAGE.md` Entry 15. AI juga membantu frontend yang ditugaskan, perencanaan, dokumentasi, dan review menurut AGENTS.md. Implementasi fase baru memerlukan instruksi tersendiri.

## Model data

### Konten WordPress

| Entitas | Penyimpanan dan perilaku |
| --- | --- |
| `training` | CPT publik untuk training yang diterbitkan administrator. Judul = nama training; konten = overview; featured image = foto training. Hanya post terbit muncul pada query publik. Request tidak membuat/menerbitkan post ini secara otomatis. |
| `fc_registration` | CPT nonpublik untuk enrollment dan training request. Admin UI dibatasi capability `manage_options`; tidak ada archive/single/search/REST publik. Record berstatus `private` dengan judul internal generik tanpa kontak. |
| `training_category` | Taxonomy kategori training. |
| `training_method` | Taxonomy metode penyampaian, misalnya online/offline. |
| `training_certification` | Taxonomy klasifikasi sertifikasi; term sertifikasi/nonsertifikasi, tepat satu per training terbit pada jalur yang ditangani. |
| `training_location` | Taxonomy lokasi. |

Term dikelola melalui UI native; kategori dapat hierarkis dan taxonomy lain datar. Akses pendaftaran untuk administrator memakai mapped capabilities. Verifikasi harus mencakup daftar, edit, hapus, dan metadata, bukan hanya menyembunyikan menu.

### Post Meta pelatihan

| Key | Representasi yang direview |
| --- | --- |
| `training_start_date` / `training_end_date` | Tanggal ISO YYYY-MM-DD; validasi tanggal kalender dan selesai tidak mendahului mulai jika keduanya ada. |
| `training_certificate` | Deskripsi teks biasa untuk sertifikat/banner; tidak menentukan klasifikasi katalog dan boleh kosong. |
| `training_curriculum` | Textarea: grup dipisah baris kosong; baris pertama heading dan baris berikutnya modul. Format parsing perlu dijelaskan pada bantuan Admin. |
| `training_requirements` / `training_facilities` / `training_learning_methods` | Textarea teks biasa, satu item per baris nonkosong. |
| `training_schedules` | Textarea satu jadwal per baris: tanggal \| tempat \| lokasi; tepat tiga sel nonkosong, tanpa karakter pipe di dalam sel. |

Gunakan Meta Box native, bukan repeater. Label tanggal jadwal boleh berupa rentang yang mudah dibaca; tanggal ISO utama dipakai untuk sort. Taxonomy lokasi adalah nilai filter; lokasi pada jadwal adalah deskripsi. Ini menghindari model sesi terpisah tetapi menggandakan sebagian data tampilan. Section opsional yang kosong beserta anchor-nya tidak ditampilkan.

### Metadata pendaftaran yang diimplementasikan

| Key | Makna dan validasi |
| --- | --- |
| `registration_type` | Nilai semantik ditentukan server: `enrollment` atau `training_request`; tidak bergantung pada asal form. |
| `training_id` | Wajib untuk enrollment dan harus menunjuk training terbit yang ada; tidak disimpan untuk request; hidden field tidak dipercaya begitu saja. |
| `training_title` | Wajib; judul kanonis dari server untuk enrollment; teks bebas disanitasi untuk request; snapshot bagi riwayat Admin. |
| `participant_count` | Bilangan bulat positif untuk request; tidak dipakai pada enrollment. |
| `company_name` | Wajib pada kedua form. |
| `contact_name` / `contact_email` / `contact_phone` | Wajib; email valid; telepon disimpan sebagai teks dengan karakter dan jumlah digit yang dibatasi. |
| `message` | Wajib pada enrollment menurut desain; opsional pada request. |

Batas yang direview: nama/perusahaan/judul 200 karakter, email 254, telepon 40 karakter dengan 7–15 digit, pesan 2.000, dan peserta 1–10.000. Simpan hanya field relevan. Tidak ada daftar peserta atau endpoint detail pendaftaran publik.

`registration_source` (`quick`/`full`) pernah dibahas sebagai asal form terpisah dari tipe semantik, tetapi tidak disimpan dalam implementasi aktif; schema memakai `registration_type`. `fc_validate_registration()` menentukan tipe dari handler, melakukan sanitasi/validasi tiap field, memeriksa `training_id` enrollment terhadap training terbit tanpa password, dan mengambil judul kanonis dari database. Request memakai judul bebas yang disanitasi, tanpa `training_id`, dan mewajibkan `participant_count` 1–10000. Field yang tidak relevan tidak disimpan.

## Alur pengguna dan query katalog

- Root URL memakai `front-page.php`: ketika CPT dan archive training ada, redirect sementara 302 ke katalog. Preview/kondisi tanpa archive memakai fallback theme agar post bawaan “Hello world” tidak menjadi beranda. Tidak ada query katalog ganda.
- Header putih memakai menu WordPress atau fallback. Pada katalog, Beranda ke `#catalog-top` dan Pelatihan ke `#daftar-pelatihan`; dari halaman lain memakai root/archive dengan anchor. Anchor tidak mengubah state GET. `main.js` menyembunyikan header sticky setelah scroll turun lebih dari 6px dan menampilkannya saat scroll naik atau idle 300ms; transisi CSS 250ms. Menu mobile, fokus keyboard, Admin Bar, reduced motion, dan fallback tanpa JavaScript didukung.
- Katalog → search/filter/sort GET → kartu → detail → anchor form enrollment sidebar untuk training terbit itu.
- Katalog/menu primary → Page `registration` terbit → judul request bebas → kontak → konfirmasi → submit → notifikasi hasil. Tidak bergantung pada `training_id`.
- Admin → membuat term/training, mengisi metadata/foto, menerbitkan, melihat hasil publik; secara terpisah mereview request/enrollment privat. Training baru setelah request disetujui dibuat manual, bukan otomatis.
- Plugin memvalidasi state katalog dan menyusun query args; theme menjalankan satu `WP_Query` per section sertifikasi, masing-masing 12 post terbit per halaman. Search/filter/sort berbagi state yang divalidasi; counter halaman independen.

### Kontrak query katalog yang diterapkan pada Phase 6

| Fungsi | Tanggung jawab |
| --- | --- |
| `fc_get_catalog_state(array $input): array` | Sanitasi search, validasi slug term yang ada, allowlist sort, normalisasi kedua nomor halaman positif. |
| `fc_get_catalog_query_args(array $state, string $section): array` | Args query training terbit untuk `sertifikasi`/`nonsertifikasi`, 12 per halaman, filter AND, konflik sertifikasi, pilihan sort. |
| `fc_catalog_start_date_orderby(string $orderby, WP_Query $query): string` | Urutan tanggal mulai hanya untuk query training yang ditandai; tanggal kosong terakhir, ID turun sebagai tie-breaker. |
| `fc_get_catalog_page_url(array $state, string $section, int $page): string` | URL pagination section sambil menjaga search/filter/sort tervalidasi dan halaman section lain. |

GET keys: `q`, `category`, `method`, `certification`, `location`, `sort`, `certified_page`, `noncertified_page`. Nilai taxonomy berupa slug. Pilihan sort: `newest` (publikasi turun, ID turun), `title_asc` (judul naik, ID turun), `start_date_asc` (tanggal mulai nonkosong naik, tanggal kosong terakhir, ID turun). Hanya section `sertifikasi` dan `nonsertifikasi` di-query; filter status yang bertentangan mengosongkan section lain.

Form GET menuju URL archive dinamis tanpa counter lama sehingga perubahan kriteria mengembalikan kedua section ke halaman pertama. Plain permalink menyertakan `post_type=training` melalui hidden field. Reset menuju archive tanpa parameter katalog. URL pagination dari helper plugin menjaga halaman section lain. Theme menampilkan jumlah/rentang hasil bila ada dan jendela nomor halaman terbatas. Halaman di luar rentang tidak mengarang total nol; tautan pemulihan ke halaman pertama menjaga filter dan counter lain. Empty state halaman pertama memberi pesan tanpa hasil/konflik sertifikasi. Developer kemudian menguji katalog kosong dan plain permalink pada Phase 9.

## Alur submission form

```mermaid
flowchart TD
    A[Quick form atau tahap form lengkap] --> B[POST ke admin-post.php WordPress]
    B --> C[Handler plugin untuk pengguna login dan guest]
    C --> D[Verifikasi nonce, token, asal, dan schema field]
    D --> E{Input valid?}
    E -->|Tidak| F[Error aman dan input lama]
    E -->|Ya| G[Lock token, cari record lama atau simpan record privat dan metadata]
    G --> H{Berhasil disimpan?}
    H -->|Tidak| F
    H -->|Ya| I[Redirect aman ke notifikasi sukses]
```

Enrollment aktif di sidebar `single-training.php`; `training_id` hidden diverifikasi ulang server. Request aktif pada Page `registration`: tahap 1 judul bebas/jumlah peserta/perusahaan, tahap 2 kontak/pesan, tahap 3 ringkasan dengan `textContent`. JavaScript mengelola validasi tiap tahap, fokus, progress, dan transisi. Tanpa JavaScript semua input dan submit tetap tersedia. Kedua form POST ke `admin-post.php` tanpa data pribadi pada URL atau browser storage.

`registration-handler.php` mendaftarkan aksi `admin_post_*` dan `admin_post_nopriv_*` untuk kedua tipe. Handler menolak selain POST (405), memverifikasi action, nonce, dan UUID token yang terpisah dari nonce. Token di-hash HMAC; named lock MySQL per token menserialkan pencarian record privat berhasil dan pembuatan baru. Hash disimpan sebagai `_fc_submission_token` privat; replay token sama mengembalikan record lama dan token baru berarti pengajuan baru. Token dipertahankan untuk retry setelah validasi/penyimpanan gagal; JavaScript menahan submit ganda setelah validasi dan memulihkan tombol setelah browser history. `fc_create_registration_once()` memanggil service jika record belum ada. Service menyimpan `fc_registration` privat dengan metadata tervalidasi melalui WordPress API. Jika metadata gagal ditulis, service mencoba menghapus record parsial; ini compensating cleanup, bukan transaksi atomik. Hash bertahan selama record ada dan hilang saat penghapusan permanen, tanpa token sementara terpisah.

Hasil sukses/error disimpan sebagai flash transient lima menit, dengan cookie token acak `HttpOnly` dan `SameSite=Lax`; template mengambil/menghapusnya sebelum output HTML. Flash berisi status, pesan, error, dan input lama tersanitasi. Redirect aman 303 (Post/Redirect/Get) menuju anchor form; parameter `fc_feedback` sendiri tidak menentukan sukses. Notifikasi dapat ditutup tanpa mengubah input. Jika flash gagal disimpan, handler menampilkan hasil langsung tanpa meminta submit ulang jika data sudah tersimpan.

`registration-admin.php` menyediakan kolom daftar dan metadata read-only bagi administrator, menghilangkan Quick/Bulk Edit, menolak update editor standar, dan menjaga tipe/status record pada operasi WordPress. Trash, Restore, dan hapus permanen tersedia. UI/hook ini bukan immutability database; request editor yang dimanipulasi masih perlu diuji.

## Struktur repository saat ini

```text
fresh-consultant/
  AGENTS.md
  .gitignore
  docs/                            # kebutuhan, arsitektur, acceptance, aset, desain, AI, QA
  demo-data/                       # jalur WP-CLI dan panduan
  packages/                        # ZIP theme dan plugin untuk instalasi
    fresh-consultant.zip
    fresh-training-core.zip
  references/                      # lokal, tidak untuk distribusi
  theme/fresh-consultant/
    style.css
    functions.php
    index.php
    front-page.php
    header.php
    footer.php
    page.php
    404.php
    archive-training.php
    single-training.php
    page-registration.php
    template-parts/training-card.php
    inc/theme-setup.php
    inc/enqueue.php
    assets/css/main.css
    assets/css/catalog.css
    assets/css/training-detail.css
    assets/css/registration.css
    assets/js/main.js
    assets/js/registration.js
    assets/images/              # enam WebP lokal; lihat ASSET-AUDIT.md
  plugin/fresh-training-core/
    fresh-training-core.php
    includes/post-types.php
    includes/taxonomies.php
    includes/meta-boxes.php
    includes/admin.php
    includes/demo-seeder.php
    includes/demo-admin.php
    includes/catalog-query.php
    includes/registration-post-type.php
    includes/registration-validation.php
    includes/registration-service.php
    includes/registration-handler.php
    includes/registration-admin.php
    demo-data/trainings.php
```

WordPress Page dan menu utama adalah konfigurasi database developer, bukan file repository. File utama plugin memuat modul katalog/pendaftaran. Demo data bukan pendaftaran publik. Enam WebP mencakup hero, gambar default training, ilustrasi request, logo putih, dan dua emblem demonstrasi footer. `front-page.php` adalah redirect/fallback, bukan landing page tambahan. Folder `packages/` berisi `fresh-consultant.zip` dan `fresh-training-core.zip` sebagai paket instalasi dari source di `theme/` dan `plugin/`; kedua komponen tetap harus diaktifkan setelah pemasangan. Seluruh 27 screenshot implementasi pada `docs/screenshots/` digunakan dalam README dan User Guide: 6 pratinjau dan 21 gambar panduan. Developer mengonfirmasi data kontak dan pendaftaran yang terlihat sebagai data dummy. Status Git aktual perlu diperiksa sebelum menyatakan berkas baru telah masuk commit.

## Strategi development lokal

Developer membuat situs LocalWP dan menghubungkan direktori theme/plugin ke WordPress lewat directory junction. Runtime WordPress berada di luar repository. Jangan menyertakan runtime, dump database, credential, pendaftaran privat, atau referensi tanpa izin dalam submission. README kini menjelaskan aktivasi dan verifikasi kedua komponen sebelum Page, refresh permalink, menu, dan demo aman. Template Training Request berasal dari theme; instalasi dari commit dokumentasi final dengan mengikuti panduan yang baru dikoreksi belum diuji ulang.

## Keamanan dan trade-off

Pada Phase 9, `admin.php` mempertahankan validasi REST dan menambah pemeriksaan pasca-simpan, perubahan relasi, serta term untuk training terbit/terjadwal pada jalur WordPress yang ditangani. Draft boleh tanpa sertifikasi; klasifikasi terbit invalid dipulihkan ke satu term valid sebelumnya bila memungkinkan atau dikembalikan ke draft dengan feedback Admin. Ini bukan constraint database. `meta-boxes.php` memvalidasi setiap jadwal nonkosong sebagai tiga nilai nonkosong dan melaporkan tanggal kalender/rentang atau jadwal invalid tanpa menimpa nilai valid lama. `functions.php` memberi dependency notice Admin berwenang; `header.php` menyembunyikan tautan katalog yang pasti rusak saat CPT tidak ada. Importer tetap membuat draft, menetapkan term/metadata, lalu publish. BUG-001 mengizinkan `training_certificate` opsional kosong tanpa baris metadata; taxonomy tetap sumber klasifikasi. Jalur yang diuji tercatat di `QA-REPORT.md`.

- Validasi/sanitasi tetap dilakukan di server; HTML, atribut, dan URL di-escape menurut konteks. Gunakan Core data API dan tangani error.
- Nonce memverifikasi request, bukan otorisasi atau anti-spam. Penyimpanan Admin juga perlu capability check, guard autosave/revision, dan post type yang benar.
- Jangan membuka pendaftaran melalui REST, search, feed, archive, sitemap, atau helper publik; uji akses tanpa izin secara langsung. Jangan taruh PII pada URL/log atau data nyata/credential pada Git.
- Parameter query/sort dibatasi ke pilihan dikenal, bukan SQL/order mentah. Redirect memakai tujuan lokal yang dikendalikan.
- Theme harus memberi fallback dan Admin notice saat companion plugin nonaktif.
- Textarea native menghemat kompleksitas tetapi formatnya perlu didokumentasikan. Dua query memudahkan pagination independen dengan sedikit biaya query tambahan. State dalam halaman menghindari browser storage PII tetapi tidak bertahan setelah reload. Tidak diperlukan custom table atau booking/session engine.

### Batasan dan pengujian lanjutan

- Guest nonce belum terikat individual ke sesi; rate limiting/anti-spam tidak ada. Token dan named lock melindungi replay pada jalur diuji, tetapi bukan constraint unik database. Reconnect saat lock aktif dan storage/cleanup failure setelah perubahan belum diuji menyeluruh.
- Penghapusan record ketika metadata gagal adalah compensating cleanup, bukan transaksi atomik. Kedaluwarsa transient tidak menjamin penghapusan fisik segera; konsumsi flash concurrent belum diuji menyeluruh.
- Produksi memerlukan HTTPS dan pengecualian cache untuk halaman/form/respons nonce atau flash. Tidak ada klaim kesiapan produksi sebelum konfigurasi diverifikasi.
- Tampilan Admin read-only bukan immutability database; manipulated editor requests masih perlu pengujian lebih luas.
- QA Phase 9 developer mencakup instalasi baru, import/replay berurutan, lock contention/pemulihan, aktivasi/deaktivasi, permalink, katalog kosong, edge case, beberapa jalur sertifikasi non-REST, replay/concurrent token sama, dan security smoke test. Dua importer penuh concurrent, reconnect saat lock aktif, manipulated Admin requests secara menyeluruh, dan cache produksi belum diuji. Hak redistribusi aset perlu didokumentasikan sebelum publikasi.
