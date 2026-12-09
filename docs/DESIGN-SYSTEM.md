# Design System Fresh Consultant

## Status visual dan pengujian

Developer mengonfirmasi Step 8.6 lulus 30/30 dan Step 8.7 lulus 27/27. Matriks responsif mencakup katalog, detail, dan pengajuan pada 1440, 1024, 768, 393, dan 375 CSS px: 15/15 kombinasi lulus. Navigasi keyboard, fokus terlihat, menu mobile/Escape, reduced motion, zoom 200%, fungsi utama tanpa JavaScript, dan cross-browser smoke test juga dilaporkan lulus; nama/versi browser tidak diberikan. Ini hasil developer, bukan browser test Codex. Phase 9 kemudian mengonfirmasi katalog kosong, plain permalink, fallback/dependency menu, kedua alur form, serta regresi 1440px/375px pada QA terpisah; lihat `QA-REPORT.md`.

Developer memilih navbar putih konsisten pada semua halaman walau Design1.1 berbeda. Header sticky memakai ambang 6px, transisi `transform` 250ms, dan idle delay 300ms. Beranda/Pelatihan memakai anchor lokal di katalog; dari halaman lain menuju root/archive dengan anchor. State GET search/filter/sort/pagination tetap dikelola form dan helper URL, bukan animasi navbar. Breakpoint: menu mobile 800px, detail/request bertumpuk 900px, field request satu kolom 600px, grid kartu tiga→dua→satu pada 1000px/640px. Section/detail/feedback memakai offset scroll untuk header sticky dan Admin Bar.

Enam WebP lokal digunakan sesuai `ASSET-AUDIT.md`; featured image WordPress didahulukan dari gambar default. `training_certificate` tetap opsional setelah koreksi manual developer dan banner detail hanya muncul bila ada nilainya. Request mempertahankan tiga tahap, validasi, old input, ringkasan teks aman, notifikasi dismissible, fallback tanpa JavaScript, dan animasi sekitar 200ms yang dimatikan pada reduced motion. Hak redistribusi aset serta identitas/afiliasi konten contoh masih perlu dibuktikan.

## Riwayat penyempurnaan Phase 8

### Step 8.6 — halaman pengajuan

Developer sudah mengonfirmasi Step 8.5 27/27 sebelum perubahan ini. Panel dua kolom desktop bertumpuk pada tablet/mobile. Codex merapikan jarak atas, tinggi minimum panel promosi, ilustrasi, field/tombol, indikator tahap, ringkasan, dan offset notifikasi. PHP/JavaScript form tidak berubah. Developer kemudian mengonfirmasi Step 8.6 30/30 dan Step 8.7 27/27.

### Step 8.5 — halaman detail

Developer telah mengonfirmasi Step 8.4 26/26 sebelumnya. Hero detail menyeimbangkan kolom, merapatkan line-height judul, mempertahankan banner dari metadata, dan menyesuaikan crop gambar kecil. Featured image tetap diprioritaskan. Target section/enrollment memakai `scroll-margin-top: 112px` dan offset lebih besar untuk Admin Bar; navigasi anchor dapat digulir horizontal. Smooth scroll dan reduced motion mengikuti aturan bersama tanpa listener baru.

Panjang baris overview, jarak heading/konten/metadata, accordion native `<details>/<summary>` dengan chevron CSS, serta tabel jadwal dalam wrapper berlabel dirapikan. Judul kanonis pada form enrollment menjadi teks read-only multiline tanpa atribut `name`; hidden `training_id`, nama POST, nonce, validasi, old input, feedback, dan dismiss tetap. Related training tetap memakai kartu/grid katalog tanpa perubahan query/empty state. Developer kemudian mengonfirmasi Step 8.5 27/27.

### Step 8.4 — katalog dan navbar

Navbar putih memakai logo yang tampak biru melalui filter CSS pada WebP putih bila tidak ada custom logo WordPress, teks gelap, dan item aktif biru. Ini keputusan developer yang berbeda dari navbar transparan Design1.1. Header kembali ke alur biasa di atas foto hero gelap. `main.js` menambah class untuk menggeser sticky header saat scroll turun bermakna, menampilkan saat naik/idle, serta menjaga header terlihat ketika menu terbuka, fokus, atau pointer berinteraksi. Tanpa JavaScript header tetap terlihat; reduced motion meniadakan transisi.

Di archive, Beranda ke `#catalog-top` dan Pelatihan ke `#daftar-pelatihan` tanpa reload. Dari halaman lain tautan memakai root/archive dengan fragment. Ini berlaku pada menu WordPress yang cocok dan fallback. Pelatihan menjadi item aktif di archive, Beranda tidak. Anchor native tetap berfungsi tanpa JavaScript. Target discovery `#daftar-pelatihan` diberi scroll margin; search/filter/sort/reset/query/pagination tidak berubah. Hero sedikit dipendekkan dan jarak section/proporsi gambar kartu disesuaikan. Developer melaporkan Steps 8.2–8.3 25/25 dan Step 8.4 26/26 lulus.

### Steps 8.2–8.3 — beranda dan aset

`front-page.php` melakukan redirect sementara 302 ke archive `training` ketika CPT/URL tersedia; `/pelatihan/` tetap satu-satunya katalog/query. Preview atau ketiadaan plugin/CPT memakai fallback tanpa redirect. Header katalog sempat memakai margin negatif overlay hero, kemudian diganti navbar putih pada Step 8.4. Custom logo WordPress selalu didahulukan; WebP putih difilter agar biru pada header terang, lalu teks nama situs bila berkas hilang.

Hero memakai foto lokal dengan gradient fallback. Kartu/detail memakai featured image lalu foto default umum, kemudian placeholder. Panel request memakai ilustrasi lokal transparan dengan fallback teks. Footer memakai identitas dan logo contoh referensi dengan penanda informasi/afiliasi belum diverifikasi; nomor/email contoh adalah teks biasa tanpa tautan komunikasi aktif. Crop, kontras, tinggi panel, dan proporsi merupakan estimasi desktop. Developer kemudian menguji responsivitas Step 8.7; Codex tidak menguji browser sendiri.

## Observasi referensi dan pilihan desain

| Pola | Observasi tiga referensi desktop | Pilihan implementasi |
| --- | --- | --- |
| Warna | Latar putih/biru sangat muda, aksi biru, footer/panel request navy, teks charcoal, border abu muda | Token `--fc-color-*`; nilai hex merupakan estimasi |
| Tipografi | Judul halaman besar/tebal, heading section lebih kecil/tebal, isi normal, keterangan lebih redup | System font dan class opt-in `.fc-title`, `.fc-section-title`, `.fc-lead` |
| Lebar | Konten desktop lebar di tengah dengan margin samping | Container maksimum 1200px, gutter desktop 24px dan mobile 20px; estimasi |
| Spacing | Jarak antarseksi luas, isi kartu/form lebih rapat | Token 4–64px; estimasi |
| Bentuk | Tombol/input pill, kartu dan gambar membulat | Token radius pill/kecil/kartu |
| Border/shadow | Border kontrol tipis pucat, bayangan kartu lembut | Token border dan shadow |

Katalog memakai hero foto gelap, kontrol pencarian/filter, lalu grid putih pada section putih/biru pucat. Detail memakai hero dua kolom, strip metadata, navigasi section, konten dengan form samping, serta panel ringan. Request memakai panel visual navy/biru berdampingan dengan form putih bertahap dan indikator hijau. Header/footer navy bersama; hanya desain desktop tersedia, sehingga tablet/mobile disimpulkan dari struktur.

## Token dan penggunaannya

| Token | Nilai | Fungsi |
| --- | --- | --- |
| `--fc-color-navy` | `#03112d` | Footer/panel gelap |
| `--fc-color-ink` | `#17213a` | Heading |
| `--fc-color-text` | `#333d50` | Isi |
| `--fc-color-muted` | `#667287` | Keterangan |
| `--fc-color-blue` / `--fc-color-blue-hover` | `#2155a8` / `#174486` | Aksi utama/hover |
| `--fc-color-blue-soft` / `--fc-color-subtle` | `#e8eef8` / `#f6f8fc` | Section/panel berwarna lembut |
| `--fc-color-border` | `#dce2eb` | Border kontrol |
| `--fc-container-width` | `1200px` | Lebar konten maksimum |
| `--fc-gutter` | `24px`, lalu `20px` pada 600px | Jarak samping |
| `--fc-space-1` sampai `--fc-space-16` | 4, 8, 12, 16, 24, 32, 48, 64px | Jarak berulang |
| `--fc-radius-sm` / `--fc-radius-card` / `--fc-radius-pill` | 10px / 20px / 999px | Panel/kartu/kontrol pill |

`--fc-font-body` menggunakan system font lokal; file font/keluarga asli tidak tersedia. Isi dimulai 16px dengan line-height 1.6. Judul halaman opt-in 2–3rem dan heading section 1.5–2.25rem. Tipografi header/footer/404 tetap terarah pada komponen masing-masing.

## Komponen dan layout bersama

- `.fc-container` memusatkan konten; `.site-main` pada Page memakai lebar/padding vertikal yang sama.
- `.fc-button` adalah aksi pill utama, `.fc-button--outline` variasi netral. Template memakainya secara eksplisit.
- `.fc-field-label`, `.fc-field`, `.fc-field-error` merupakan pola field opt-in; pesan validasi tetap perlu dirender implementasi form.
- `.fc-title`, `.fc-section-title`, `.fc-lead` adalah peran teks opt-in. Heading `page.php` mendapat aturan spesifik.
- Footer grid tetap memakai breakpoint 900/600px; gutter dasar berubah pada 600px. Header putih, border bawah pucat, logo/custom logo, dan menu `primary` memakai lebar maksimum 1200px dan gutter yang selaras.
- Pada ≤800px, JavaScript menambah class enhancement dan tombol membuka menu. Tanpa JavaScript tautan tetap terlihat. Tombol memperbarui accessible name dan `aria-expanded`; Escape menutup dan memulihkan fokus. Perubahan viewport mengembalikan kondisi desktop; reduced motion meniadakan transisi warna.
- Referensi header menampilkan ikon search dan CTA kontak biru, tetapi tujuan/aksi yang terverifikasi belum ada; ditunda. Fallback menu memuat Beranda, archive training bila tersedia, dan “Ajukan Pelatihan” bila Page `registration` terbit, publik, tanpa password. Developer mengatur item primary serupa melalui Admin.
- Flex body menahan footer di dasar viewport pada halaman pendek. Hanya `main` langsung tanpa class pada fallback `index.php` yang diberi lebar/padding terpusat; katalog full-width menentukan layout sendiri.
- Focus outline terlihat untuk keyboard; transisi tombol dimatikan pada `prefers-reduced-motion: reduce`. Reset dasar dibatasi box-sizing, margin/flex body, media responsif, dan font form turunan; tidak menata ulang class Gutenberg atau Admin Bar. Footer/404 tetap ada.

## Komponen katalog (Steps 5.4 dan 6.5)

- Foto hero lokal dengan overlay gelap dan garis heading biru memiliki gradient navy fallback; Step 8.4 mengurangi tingginya setelah header kembali ke alur biasa.
- Discovery memuat search lebar dan lima kontrol ringkas. Form GET aktif mencari dengan `q` dan menggabungkan slug term kategori, metode, sertifikasi, serta lokasi dengan sort allowlist. Nilai valid tetap terpilih setelah submit; select aktif berwarna biru muda. Reset menuju archive tanpa parameter. Pilihan term berasal dari WordPress; jika lookup gagal, opsi umum tetap ada.
- Dua section memakai latar putih/biru pucat dan grid tiga kolom di atas 1000px, dua kolom pada tablet, satu pada ≤640px. Breakpoint ini disimpulkan karena tidak ada referensi mobile.
- `.training-card` reusable memiliki area gambar 4:5, pill metode, badge klasifikasi, judul/kategori/lokasi/tanggal dinamis, dan tautan detail. CSS menjadi fallback gambar; stylesheet kartu dipakai archive dan detail terkait.
- Tiap section maksimal 12 training terbit per halaman dengan pagination sendiri: previous/next, jendela lima angka, penanda halaman aktif, ringkasan hasil, target minimal 44px yang membungkus pada layar sempit. State filter/halaman section lain bertahan; submit filter mereset dua counter.
- Empty state halaman pertama menjelaskan hasil kosong/konflik sertifikasi. Halaman di luar rentang memberi tautan ke halaman pertama dengan filter tetap tanpa mengklaim total yang tidak pasti. Kontrol memiliki focus outline. Hero juga menaut Page request terbit bila ada.
- Developer melaporkan Step 6.5 21/21 setelah koreksi manual ringkasan out-of-range dan Step 6.6 26/26 lulus, termasuk tanpa JavaScript dan tanpa regresi header/footer/mobile. Katalog kosong dan plain permalink kemudian diuji pada Phase 9; Codex tidak menguji browser.

## Komponen detail pelatihan (Step 5.5)

Hero mengikuti Design1.2 dengan kolom teks/gambar membulat. Featured image dipakai bila ada, lalu gambar default lokal, lalu placeholder CSS. Banner sertifikat hanya dari `training_certificate`, bukan klaim tambahan. Strip fakta menampilkan tanggal/term yang tersedia; navigasi hanya menaut section berisi konten. Anchor dan grup kurikulum `<details>/<summary>` bekerja tanpa JavaScript; Step 8.5 menambah offset header dan chevron CSS.

Artikel dan form enrollment aktif menjadi dua kolom desktop, satu pada ≤900px. Jadwal bergulir dalam region berlabel. CTA hero menuju sidebar; form POST satu tahap dengan nonce, judul kanonis read-only multiline, feedback sukses/error dismissible dan fokus terlihat. Foto default adalah ilustrasi umum, bukan dokumentasi pelatihan terkait. Proporsi/spacing adalah estimasi desktop; developer mengonfirmasi Step 8.5 27/27.

## Antarmuka training request

Design1.3 hanya menampilkan tahap pertama: panel visual navy/biru di kiri, form putih di kanan, progress tiga bagian dengan bagian pertama hijau, judul/jumlah peserta berdampingan, perusahaan selebar panel, tombol Selanjutnya biru di kanan. Breadcrumb atau tahap lanjut tidak tampak pada referensi.

`page-registration.php` adalah template Page yang dapat dipilih. Slug `registration` juga memicu fallback template WordPress. Tujuan halaman adalah request judul bebas tanpa training ID, Page ID/domain tetap; CTA katalog dan menu fallback memakai permalink Page terbit bila ada. Panel promosi memakai ilustrasi lokal, gradient navy, dan lingkaran dekoratif; teks fallback muncul jika file hilang. Izin aset belum jelas.

Indikator tahap memperbarui `aria-current="step"`. Kebutuhan/kontak divalidasi sebelum maju, tombol Kembali mempertahankan input, konfirmasi memakai `textContent` agar markup input tidak dirender HTML. Fokus mengikuti tahap/validasi/notifikasi; koreksi fokus dismiss dibuat manual oleh developer setelah static review ChatGPT. Animasi masuk bergeser sekitar 10px selama 200ms sesuai arah, dengan reduced motion. Tanpa JavaScript semua field dan submit tampak dengan validasi native.

Feedback memakai teks, warna, dan role; tombol tutup hanya muncul saat JavaScript aktif dan tidak mengubah input. Flash error memulihkan nilai, sukses memulai form kosong. Panel bertumpuk ≤900px dan field satu kolom ≤600px; Step 8.6 merapikan jarak/navbar/ilustrasi/tombol, menjaga tinggi panel mengikuti konten. Label tahap aktif tetap bagi pembaca layar dan JS tetapi disembunyikan visual saat redundan. Ringkasan membungkus teks panjang/multiline; notifikasi punya scroll margin untuk header/Admin Bar. Nilai breakpoint dari estimasi referensi desktop.

Step 5.8 19/19 menguji preview saat itu; kedua form baru aktif pada Phase 7. Developer kemudian mengonfirmasi enrollment Step 7.6 26/26, request Step 7.7 40/40 setelah koreksi fokus, dan Step 7.8 30/30. Pada Phase 8 developer mengonfirmasi Steps 8.2–8.3 25/25, 8.4 26/26, 8.5 27/27, koreksi metadata sertifikat tambahan 8/8, 8.6 30/30, dan 8.7 27/27. Developer mengosongkan default `training_certificate` dataset serta membersihkan metadata sementara pada data demo dengan panduan ChatGPT; taxonomy/banner kondisional tetap, jumlah training terbit saat itu 27.

## Aset dan batas visual

Tiga PNG lokal hanya referensi, bukan aset halaman. Enam WebP yang diberikan developer diintegrasikan pada Steps 8.2–8.3, tetapi sumber dan hak redistribusi spesifik belum dikonfirmasi; lihat `ASSET-AUDIT.md`. Footer menandai informasi referensi sebagai belum terverifikasi. System font dan SVG/CSS lokal tetap digunakan. Spacing, warna, dan metrik font persis merupakan estimasi.
