# Fresh Consultant design system

## Status final Phase 8

**Phase 9 QA update:** The developer later confirmed fresh empty-catalog and plain-permalink behavior, dependency fallback/navigation, both form submission paths, and responsive regression at 1440px and 375px on the separate QA site. See `QA-REPORT.md` for environment and limits. The Phase 8 visual history below remains intact; Codex did not independently perform browser testing.

Developer mengonfirmasi Step 8.6 lulus 30/30 dan Step 8.7 lulus 27/27. Matriks responsif Step 8.7 mencakup katalog, detail, dan pengajuan pada 1440, 1024, 768, 393, serta 375 CSS px; seluruh 15 kombinasi lulus. Navigasi keyboard, fokus terlihat, menu mobile/Escape, reduced motion, zoom 200%, fungsi utama tanpa JavaScript, dan cross-browser smoke test juga dikonfirmasi lulus tanpa rincian nama/versi browser. Ini adalah hasil developer, bukan browser test independen Codex. Catatan pending di bawah merekam status pada saat masing-masing step dikerjakan.

Keputusan developer mempertahankan navbar putih pada seluruh halaman meskipun Design1.1 memakai tampilan header yang berbeda. Header sticky memakai ambang gerak 6px, `transform` 250ms, dan idle delay 300ms. Beranda dan Pelatihan memakai anchor lokal ketika pengunjung sudah berada di katalog; dari halaman lain tautan menuju root atau archive dengan anchor. State GET katalog untuk search, filter, sort, dan pagination tetap dikelola oleh form serta URL pagination, bukan oleh animasi navbar. Breakpoint utama: menu mobile pada 800px, panel detail/pengajuan bertumpuk pada 900px, field pengajuan satu kolom pada 600px, dan grid kartu katalog berkurang dari tiga ke dua lalu satu kolom pada 1000px/640px. Section/detail/feedback memakai offset scroll untuk header sticky dan Admin Bar.

Enam aset WebP lokal sudah dipakai sesuai `ASSET-AUDIT.md`; featured image WordPress tetap mendahului gambar training default. Metadata `training_certificate` tetap opsional sesudah koreksi manual developer; banner detail hanya muncul bila nilainya tersedia. Halaman pengajuan mempertahankan progres tiga tahap, validasi, old input, ringkasan teks aman, notifikasi yang dapat ditutup, fallback tanpa JavaScript, serta animasi sekitar 200ms yang dihentikan pada reduced motion. Hak redistribusi aset dan kesesuaian identitas/afiliasi pada konten contoh masih perlu dipastikan sebelum publikasi.

## Pembaruan Phase 8, Step 8.6

- Developer mengonfirmasi Step 8.5 lulus 27/27 checklist manual. Hasil ini berlaku untuk halaman detail sebelum perubahan Step 8.6.
- Panel pengajuan tetap dua kolom pada desktop dan bertumpuk pada tablet/mobile. Jarak atas, tinggi minimum panel promosi, posisi ilustrasi pekerja, jarak field/tombol, indikator tahap, ringkasan konfirmasi, serta offset notifikasi dari sticky header dirapikan. Detailnya tercatat pada bagian antarmuka training request di bawah.
- PHP dan JavaScript form tidak berubah. Pemeriksaan browser Step 8.6 yang sebelumnya menunggu developer kemudian dikonfirmasi lulus 30/30; pemeriksaan responsif dan aksesibilitas Step 8.7 lulus 27/27.

## Pembaruan Phase 8, Step 8.5

- Developer mengonfirmasi Step 8.4 lulus 26/26 checklist manual. Hasil ini mencakup perubahan katalog/navbar pada tahap sebelumnya, bukan pengujian browser Step 8.5.
- Hero detail memakai proporsi kolom teks/gambar yang lebih seimbang, judul dengan line-height lebih rapat, banner sertifikat yang tetap bersumber hanya dari metadata, serta crop gambar yang menyesuaikan layar kecil. Featured image tetap mendahului gambar default lokal.
- Section pelatihan dan target enrollment memakai `scroll-margin-top: 112px`, dengan offset lebih besar saat Admin Bar desktop/tablet tampil. Navigasi section tetap berupa anchor native yang dapat digulir horizontal; smooth scrolling dan reduced-motion mengikuti aturan bersama Step 8.4 tanpa listener baru.
- Overview dibatasi untuk panjang baris yang lebih nyaman. Jarak heading, konten, dan metadata dirapikan. Accordion tetap memakai `<details>/<summary>` native, dengan chevron CSS yang berubah arah saat terbuka dan tanpa transisi pada reduced motion. Tabel jadwal tetap menggulir di container berlabel, bukan pada halaman.
- Judul kanonis di form enrollment kini berupa teks read-only yang membungkus beberapa baris, tanpa `name` dan tanpa input yang dapat diedit. Hidden `training_id`, nama field POST, nonce, validasi, old input, feedback, serta perilaku dismiss tetap sama. Field masukan memakai kontras teks yang lebih kuat.
- Related trainings tetap memakai kartu dan grid katalog Step 8.4; query dan empty state tidak berubah. Developer kemudian mengonfirmasi Step 8.5 lulus 27/27 pemeriksaan manual.

## Pembaruan Phase 8, Step 8.4

- Sesuai keputusan developer, seluruh halaman kini memakai navbar putih dengan logo biru (filter CSS pada logo WebP putih bila tidak ada custom logo WordPress), teks gelap, dan penanda menu aktif biru. Ini sengaja berbeda dari navbar transparan Design1.1. Header katalog kembali berada dalam alur layout biasa; foto hero dan overlay gelap tetap dipakai.
- Header memakai `position: sticky`; `main.js` menambah class state untuk menggeser header ke atas saat scroll turun yang berarti (ambang 6px), menampilkannya segera saat scroll naik atau setelah idle 300ms. CSS memakai `transform` 250ms `ease`, tanpa mengubah tinggi layout. Menu mobile terbuka, fokus keyboard, dan interaksi pointer pada menu mempertahankan header terlihat. Tanpa JavaScript, header tetap tampak. Motion CSS dinonaktifkan pada preferensi reduced motion.
- Pada archive training, Beranda menuju `#catalog-top` dan Pelatihan menuju `#daftar-pelatihan` tanpa reload. Dari halaman lain, Beranda tetap menuju root URL yang melakukan redirect ke archive, dan Pelatihan menuju permalink archive dengan fragment. Penyesuaian berlaku pada menu WordPress primary yang memiliki tujuan Beranda/Pelatihan serta fallback menu. Item Pelatihan menjadi aktif pada archive; Beranda tidak ikut aktif. Native anchor tetap berfungsi tanpa JavaScript; smooth scroll CSS hanya aktif bila reduced motion tidak diminta.
- Target `#daftar-pelatihan` berada di awal discovery, sebelum search/filter dan kedua section. `scroll-margin-top` menyediakan ruang untuk sticky header. Search, filter, sort, reset, query, dan independent pagination tidak berubah. Hero sedikit dipendekkan setelah header tidak lagi overlay; jarak discovery/section dan proporsi gambar kartu disesuaikan terbatas.
- Developer melaporkan Step 8.2–8.3 lulus 25/25 dan Step 8.4 lulus 26/26 pemeriksaan manual. Hasil Step 8.4 mencakup menu WordPress, sticky header, dan navigasi katalog yang diuji developer.

## Pembaruan visual Phase 8, Steps 8.2–8.3

- Root URL memakai `front-page.php` untuk redirect sementara (`302`) ke permalink archive `training` ketika CPT tersedia. Archive `/pelatihan/` tetap menjadi katalog utama dan satu-satunya template/query katalog. Jika plugin/CPT tidak tersedia atau halaman sedang preview, theme menampilkan fallback sederhana tanpa redirect.
- Pada Step 8.2–8.3, header katalog sempat memakai margin negatif untuk menumpang pada hero. Pendekatan tersebut diganti oleh keputusan navbar putih Step 8.4. Custom logo WordPress kini diprioritaskan pada semua halaman; fallback WebP putih diberi filter CSS agar tampak biru pada header terang. Teks nama situs digunakan jika berkas logo tidak ada.
- Hero katalog memakai foto lokal dengan overlay gelap; gradient lama tetap menjadi fallback. Featured image WordPress tetap mendahului foto default umum pada kartu/detail. Panel pengajuan memakai ilustrasi lokal transparan, dengan teks fallback jika berkas tidak ada.
- Footer menampilkan komposisi identitas dan logo contoh dari referensi, disertai keterangan bahwa informasi dan afiliasi belum diverifikasi. Nomor dan email contoh adalah teks biasa, bukan tautan komunikasi aktif. Sumber dan hak penggunaan enam aset belum dikonfirmasi; lihat `ASSET-AUDIT.md`.
- Nilai crop, kontras, tinggi panel, dan proporsi merupakan estimasi dari referensi desktop. Developer kemudian mengonfirmasi pemeriksaan responsif Step 8.7 lulus; Codex tidak menguji browser secara independen.

Status: Komponen katalog, detail, dan kedua form telah aktif; penyempurnaan visual Phase 8 selesai dan diuji developer sampai Step 8.7. Token visual masih merupakan estimasi dari tiga referensi PNG lokal, bukan spesifikasi brand. Hasil browser berasal dari developer; Codex tidak menjalankan browser testing secara independen.

## Visual observations

| Pattern | Observed in references | Implementation choice |
| --- | --- | --- |
| Color | White and very pale blue surfaces, saturated blue actions, dark navy footer and registration panel, charcoal text, light gray borders | Central `--fc-color-*` tokens; exact hex values are estimates |
| Type | Large bold page titles, smaller bold section headings, regular body copy, muted supporting copy | System font stack and opt-in `.fc-title`, `.fc-section-title`, `.fc-lead` |
| Width | Wide centered desktop content with generous side margins | `1200px` maximum container, `24px` desktop and `20px` mobile gutters; estimated |
| Spacing | Broad vertical separation between sections; tighter spacing inside cards/forms | A small 4–64px spacing token set; estimated |
| Shape | Pill buttons and inputs; softly rounded cards and image corners | Pill, small, and card radius tokens |
| Edges | Thin pale borders on controls; soft card shadows | Border and shadow tokens |

The catalog has a dark photographic hero, then search/filter controls and white card grids on white and pale-blue sections. The detail page uses a two-column hero, metadata strip, section navigation, content plus a side form, and pale content panels. The registration page uses a navy/blue visual panel beside a white multi-step form, with green progress indication. All three share the header and navy footer. Only desktop references are supplied; tablet and mobile layouts are inferred from the content structure.

## Tokens and use

| Token | Chosen value | Intended use |
| --- | --- | --- |
| `--fc-color-navy` | `#03112d` | Dark panel/footer family |
| `--fc-color-ink` | `#17213a` | Headings |
| `--fc-color-text` | `#333d50` | Body copy |
| `--fc-color-muted` | `#667287` | Supporting copy |
| `--fc-color-blue` / `--fc-color-blue-hover` | `#2155a8` / `#174486` | Primary action and hover |
| `--fc-color-blue-soft` / `--fc-color-subtle` | `#e8eef8` / `#f6f8fc` | Tinted sections and panels |
| `--fc-color-border` | `#dce2eb` | Control borders |
| `--fc-container-width` | `1200px` | Shared maximum content width |
| `--fc-gutter` | `24px`, then `20px` at `600px` | Side spacing |
| `--fc-space-1` to `--fc-space-16` | `4`, `8`, `12`, `16`, `24`, `32`, `48`, `64px` | Repeated spacing values |
| `--fc-radius-sm`, `--fc-radius-card`, `--fc-radius-pill` | `10px`, `20px`, `999px` | Panels, cards, pill controls |

`--fc-font-body` uses local system fonts. No font file or exact original family was supplied. Body text starts at `16px` with `1.6` line height. Opt-in page titles scale from `2rem` to `3rem`; section titles from `1.5rem` to `2.25rem`. Existing header/footer and 404 typography remain scoped to their components.

## Components and layout

- `.fc-container` centers page content. The existing `.site-main` page template uses the same width and vertical padding.
- `.fc-button` is the primary pill action; `.fc-button--outline` is its neutral variant. Templates apply these classes explicitly.
- `.fc-field-label`, `.fc-field`, and `.fc-field-error` form an opt-in field pattern. Validation messages must still be rendered by the relevant form implementation.
- `.fc-title`, `.fc-section-title`, and `.fc-lead` are opt-in text roles. The existing `page.php` heading receives a narrowly scoped rule.
- The shared footer keeps its existing grid breakpoints at `900px` and `600px`. The design foundation changes its gutter at `600px`; component-specific layouts can use these breakpoints when implemented.
- The shared header uses a white surface, pale lower border, text, supplied logo, or WordPress custom logo on the left, and the `primary` WordPress menu on the right. Its `1200px` maximum width and side gutters align with the footer. The catalog photograph and dark overlay remain below the shared white header.
- At `800px` and below, JavaScript adds an enhancement class and a button reveals the menu. Without JavaScript, links remain visible. The button updates its accessible name and `aria-expanded`; Escape closes the menu and returns focus. The menu returns to its desktop state on viewport change. Reduced-motion preference disables the link color transition.
- The header references show a search icon and a blue contact action, but no verified destination or search interaction is available. They are deferred. The fallback menu shows Home, the training archive when its URL exists, and “Ajukan Pelatihan” when the published, publicly viewable, unprotected Page with slug `registration` is available. The developer configured the corresponding item in the assigned primary menu through WordPress Admin.
- A flex body keeps the shared footer at the viewport bottom on short pages. Only a direct, classless `main` (the current fallback `index.php`) receives centered width and padding; future classed full-width catalog layouts remain free to define their own width.
- Focus outlines are visible for keyboard navigation. Button transitions are disabled under `prefers-reduced-motion: reduce`.

The base styles are limited to box sizing, body margin and flex layout, responsive media bounds, and inherited form fonts. They do not restyle Gutenberg block classes or the WordPress Admin Bar. Footer and 404 rules remain in place. Future components should prefer these tokens without adding broad selectors that affect editor output.

## Catalog components (Steps 5.4 and 6.5)

- The training archive uses the developer-supplied local photograph with a dark overlay and blue heading rule; the navy gradient remains its fallback. Step 8.4 reduced the hero height after returning the header to normal flow.
- The discovery area mirrors the reference's wide search field and five compact controls. The active GET form searches by `q` and combines category, method, certification, and location term-slug filters with one allowlisted sort choice. Selected controls retain validated state after submission; active selects use a blue-tinted treatment. A visible reset link returns to the archive URL without catalog parameters. Taxonomy choices come from registered WordPress terms; missing or failed term lookups leave the generic option available.
- Two catalog sections use separate white and pale-blue surfaces and a card grid with three columns above `1000px`, two through tablet widths, and one at `640px` or below. These breakpoints are inferred because no mobile reference was supplied.
- `.training-card` is a reusable horizontal card with a `4:5` image area, method pill over the image, certification classification badge, dynamic title/category/location/date, and a detail link. Its image fallback is local CSS. The card stylesheet is loaded for both the archive and training singles so related cards can reuse it.
- Each section shows up to 12 published trainings per page and has its own pagination control. The interface includes previous/next links, a bounded five-number window, a current-page indication, visible-result information, and 44px minimum link targets that wrap on narrow screens. Pagination preserves filters and the other section's page. Filter submission resets both page counters to 1.
- Page-1 empty results show a relevant no-results or conflicting-certification message. An out-of-range page has a first-page recovery link that preserves active criteria; its summary avoids claiming an unreliable total. Focus outlines cover active controls, reset, pagination, and recovery links. Detail links use WordPress permalinks and open the single training template. The catalog hero also links to the published training-request Page when available.

The developer reported Step 6.5 frontend checks passed 21/21 after manually correcting the out-of-range summary, and Step 6.6 functional/integration checks passed 26/26. The checks included no-JavaScript interaction and no observed header/footer/mobile-navigation regression. Fresh empty-catalog and plain-permalink behavior were later tested in Phase 9; no independent Codex browser test is claimed.

## Training detail components (Step 5.5)

- The single training hero follows Design1.2's text and rounded media columns. The existing featured image is used when present; otherwise the developer-supplied local default image appears, followed by a CSS placeholder if the file is absent. A certificate banner appears only from `training_certificate`, without adding a certification claim.
- A light fact strip displays available dates and taxonomy labels. A horizontal section navigation links only to sections that have content. Native anchor jumps and `<details>/<summary>` curriculum groups work without JavaScript; Step 8.5 adds sticky-header offsets and a CSS chevron.
- Area konten menempatkan artikel dan form enrollment aktif dalam dua kolom di desktop, lalu satu kolom pada `900px`. Tabel jadwal dapat digulir dalam region berlabel pada layar sempit. Related trainings memakai komponen kartu yang sama.
- CTA hero menuju form enrollment di sidebar. Form satu tahap ini mengirim POST dengan nonce, menampilkan judul pelatihan kanonis dalam blok teks read-only multiline, serta feedback sukses/error. Notifikasi dapat ditutup dengan tombol yang memiliki label aksesibel dan fokus terlihat.
- Foto default yang disediakan developer adalah ilustrasi umum, bukan dokumentasi pelatihan tersebut. Layout, tipografi, dan spacing tetap merupakan estimasi dari screenshot desktop; developer kemudian mengonfirmasi Step 8.5 lulus 27/27.

## Antarmuka training request (aktif pada Phase 7)

- Design1.3 shows only step one: a navy/blue visual panel on the left and a white form panel on the right, a three-part progress bar with the first part green, the training title and participant count side by side, a full-width company field, and a blue Next button aligned right. No breadcrumb or later-step screens are visible.
- The page uses `page-registration.php` as a selectable WordPress Page template. The Page slug remains `registration`, which also activates WordPress's slug template fallback. Its visitor-facing purpose is a training request with a free-text title, independent of a training ID, fixed page ID, or domain. Catalog and fallback navigation link to its published permalink when available.
- Panel promosi memakai ilustrasi pekerja WebP lokal yang diberikan developer; gradasi navy dan cincin dekoratif tetap menjadi latar. Jika berkas gambar tidak tersedia, teks fallback tampil. Sumber dan hak redistribusi aset masih perlu dikonfirmasi sebelum submission.
- Indikator tiga tahap memperlihatkan status aktif, selesai, dan belum aktif serta memperbarui `aria-current="step"`. Tahap kebutuhan dan kontak divalidasi sebelum maju; tombol Kembali mempertahankan input. Tahap konfirmasi menampilkan nilai aktual dengan `textContent`, sehingga markup input tidak dirender sebagai HTML. Fokus berpindah ke tahap aktif, termasuk setelah validasi gagal atau notifikasi ditutup. Koreksi fokus dismiss yang terakhir diterapkan manual oleh developer setelah static review ChatGPT.
- Animasi masuk memakai fade dan pergeseran horizontal sekitar 10px selama 200ms, dengan arah yang mengikuti maju/kembali. Transisi progress halus; `prefers-reduced-motion: reduce` menonaktifkan animasi. Tanpa JavaScript, seluruh field kebutuhan/kontak dan tombol kirim tetap terlihat serta memakai validasi native browser.
- Feedback sukses/error memiliki warna, teks, dan role yang sesuai. Tombol tutup hanya muncul dengan JavaScript dan tidak mereset input atau mengirim request. Input lama dari flash ditampilkan kembali setelah error, sedangkan hasil sukses memulai form kosong pada tahap pertama.
- Panel bertumpuk pada `900px` dan field menjadi satu kolom pada `600px`. Pada Step 8.6 jarak dari navbar, tinggi minimum panel promosi, ukuran ilustrasi, ruang antarfield, dan jarak tombol dirapikan tanpa tinggi tetap pada shell; tinggi panel mengikuti isi tahap yang aktif. Di layar sempit ilustrasi diperkecil agar form lebih cepat terjangkau. Label tahap aktif pada teks ringkasan tetap tersedia untuk pembaca layar dan JavaScript, tetapi disembunyikan secara visual karena label yang sama sudah ada pada indikator tahap. Ringkasan konfirmasi membungkus nilai panjang dan mempertahankan baris pesan multiline. Notifikasi memiliki `scroll-margin-top` untuk header sticky dan Admin Bar; fokus dan reduced-motion tetap berlaku. Breakpoint dan ukuran ini adalah estimasi dari referensi desktop, bukan hasil browser test Step 8.6.

Hasil 19/19 pada Step 5.8 menguji preview saat itu; kedua form telah diaktifkan sesudahnya. Developer mengonfirmasi Step 7.6 enrollment 26/26, Step 7.7 request 40/40 setelah koreksi fokus manual, dan Step 7.8 pengujian fungsional/keamanan 30/30. Pengujian ini tidak menghilangkan kebutuhan penyempurnaan responsif dan visual Phase 8 atau QA lebih luas pada Phase 9.

Developer mengonfirmasi Step 8.2–8.3 lulus 25/25, Step 8.4 lulus 26/26, dan Step 8.5 lulus 27/27. Developer juga mengosongkan nilai default `training_certificate` pada dataset demo dan membersihkan metadata sementara pada record demo yang sudah diimpor dengan panduan ChatGPT; delapan pemeriksaan tambahan lulus. Field metadata tetap opsional, taxonomy sertifikasi dan banner kondisional tetap ada, dan jumlah training terbit tetap 27. Setelah perubahan CSS Step 8.6, developer mengonfirmasi 30/30 pemeriksaan Step 8.6 dan 27/27 pemeriksaan Step 8.7 lulus.

## Assets and limits

The three reference screenshots are local visual references only and are not page assets. Six developer-supplied WebP files were integrated in Steps 8.2–8.3; their origin and redistribution rights remain unconfirmed as detailed in `ASSET-AUDIT.md`. The footer labels reference information as unverified. System fonts and local SVG/CSS treatments remain in use. Exact spacing, colors, and font metrics remain estimates.
