# Acceptance Criteria

Rencana awal direview pada 2026-12-08 (Asia/Makassar). Pengujian developer sampai Phase 8 mendukung butir yang ditandai lulus di bawah; butir gabungan yang belum diuji seluruhnya tetap pending. Developer melaporkan 200/200 butir checklist Phase 7 dan 155/155 butir kumulatif Phase 8, masing-masing dengan pengulangan; angka itu bukan kasus uji unik atau kelulusan seluruh master acceptance criteria. Matriks 15 kombinasi halaman/viewport merupakan rincian Step 8.7 dan tidak dijumlah ulang. Codex tidak menjalankan browser/database testing secara independen. Tidak ada klaim kepatuhan WCAG penuh, keamanan produksi menyeluruh, atau pengujian instalasi baru.

## Beranda dan penyempurnaan Phase 8

- [x] Root URL mengarah sementara ke training archive saat CPT tersedia, sehingga post bawaan “Hello world” tidak menjadi beranda utama. (Developer mengonfirmasi Steps 8.2–8.3 lulus 25/25.)
- [ ] Fallback beranda ketika CPT/archive tidak tersedia telah diuji pada instalasi baru atau saat plugin nonaktif. (`front-page.php` menyediakan fallback pada source; skenario instalasi/aktivasi masih Phase 9.)
- [x] Navbar putih dan anchor Beranda/Pelatihan bekerja bersama sticky auto-hide, menu mobile/Escape, fokus keyboard, reduced motion, dan fallback tanpa JavaScript pada skenario Phase 8 yang diuji. (Developer mengonfirmasi Steps 8.4 dan 8.7; tidak menyatakan seluruh kombinasi browser/assistive technology.)
- [x] Katalog, detail, dan pengajuan dapat dipakai pada 1440, 1024, 768, 393, dan 375 CSS px tanpa overflow horizontal, clipping, overlap, atau gambar rusak yang ditemukan. (Developer mengonfirmasi 15/15 kombinasi Step 8.7.)
- [ ] Hak redistribusi enam WebP, identitas/kontak contoh, serta afiliasi pada logo footer telah diverifikasi sebelum publikasi. (Belum ada bukti hak atau verifikasi tersebut.)

## Installation

- [ ] On a documented fresh LocalWP site, install/activate the companion plugin and theme without PHP fatal errors.
- [ ] Follow README steps to configure permalinks and registration page; archive, single, and registration URLs load successfully.
- [ ] Deactivate the plugin: theme avoids fatal errors and explains the missing dependency to the administrator.

## Training catalog

- [ ] With at least 13 published records per certification status, each section shows exactly 12 on page 1 and remaining records on page 2; drafts/private items never appear.
- [ ] Each card shows the correct title, photo/fallback, method, category, location, and date and opens its matching detail page.
- [ ] Search using a known training title returns matching content; an unmatched query shows an explicit empty state.
- [x] Test category, method, certification, and location separately, then together: every displayed result satisfies all selected criteria and its section status. (Developer-reported Step 6.6 checks 1–5.)
- [ ] Selecting certified status does not leak records into the non-certified section; reset restores both sections.
- [ ] Each sorting option produces its documented order, including ties and records without dates.
- [x] Changing one section page leaves the other page unchanged and preserves search/filter/sort selections; changing criteria resets both page counters. (Developer-reported Steps 6.4 and 6.6 checks 10–11.)
- [ ] Zero, negative, nonnumeric, and out-of-range page values produce controlled results without warnings or broken links.
- [ ] Reset clears criteria/page counters; with no published training, both sections show a useful empty state.

## Training detail

- [ ] Edit a published training in admin: title, overview, photo, certificate, dates, terms, curriculum, requirements, facilities, methods, and schedule update in the correct places.
- [ ] Anchor links reach their matching headings; absent optional sections do not leave dead anchors.
- [ ] Curriculum opens/closes using pointer and keyboard; expanded state is exposed to assistive technology.
- [ ] Schedule columns remain date/venue/city and match saved rows; malformed admin input produces an actionable validation message.
- [x] CTA utama menuju form enrollment di sidebar; submission memvalidasi ID training terbit dan menyimpan judul kanonis dari server dengan `registration_type=enrollment`. (Dikonfirmasi developer pada Step 7.6 dan 7.8.)
- [ ] Related section shows at most three published category matches, excludes the current training, and handles no matches without broken cards.

## Enrollment and training request

- [x] Form training request menampilkan tiga tahap dan progress yang tepat; tombol Kembali/Selanjutnya mempertahankan input, dan validasi memfokuskan field pertama yang tidak valid. (Dikonfirmasi developer pada Step 7.7 setelah koreksi fokus manual.)
- [x] Tahap konfirmasi menampilkan nilai input sebagai teks secara aman dan memungkinkan pengguna kembali mengedit sebelum mengirim. (Dikonfirmasi developer pada Step 7.7–7.8.)
- [ ] Training request rejects missing title/company/contact fields and a missing, zero, negative, decimal, or nonnumeric participant count; enrollment does not require participant count.
- [ ] Quick form enforces the six required fields visible in the detail reference, including message.
- [x] Training request tersimpan dengan `registration_type=training_request`, judul bebas yang disanitasi, dan tanpa `training_id`; enrollment tersimpan dengan `registration_type=enrollment`, ID training terbit yang valid, serta judul dari server. (Dikonfirmasi developer pada Step 7.2–7.4 dan 7.8.)
- [ ] Invalid email, malformed phone, over-limit text, and unpublished/nonexistent training IDs are rejected server-side with no registration saved.
- [ ] Bypassing/disabling JavaScript does not bypass server validation; the all-fields fallback can submit valid data.
- [ ] Validation errors retain safe entered values and show actionable messages without placing PII in URLs.
- [ ] Valid guest and logged-in submissions each create the expected private record with all intended metadata, correct semantic type, and server-controlled quick/full origin if retained.
- [ ] The published `registration` Page is reachable from the catalog CTA and configured primary menu; its template never depends on a `training_id` query parameter. Missing or non-public Page states produce no broken fallback links.
- [ ] Success appears only after successful persistence; simulated storage failure displays an error and leaves no incomplete record.
- [ ] Refresh after success does not resubmit the POST; repeated-click protection is checked without claiming full duplicate prevention.

## Admin management

- [ ] Administrator can create, read, update, and delete training and taxonomy terms using native WordPress Admin.
- [ ] Meta boxes save valid data; reject invalid dates/end-before-start and malformed schedule rows; preserve unrelated metadata.
- [ ] Certification classification follows the reviewed single-status policy; missing/conflicting status is prevented or explicitly reported.
- [ ] Administrator can inspect and delete private registration records; unauthorized roles cannot list, read, edit, or delete them through direct URLs.
- [ ] Administrator can review training requests and manually create a training when approved; submitting a request never creates or publishes a `training` post automatically.

## Responsive design

- [x] At 375, 768, and 1440 CSS-pixel widths, all three pages have readable content and no document-level horizontal overflow; schedule scrolling, if used, stays inside its wrapper. (Developer mengonfirmasi matriks Step 8.7, termasuk viewport tersebut, tanpa clipping/overlap; tabel jadwal memiliki wrapper scroll pada source. Tidak ada klaim uji seluruh perangkat.)
- [ ] Desktop catalog uses three card columns; narrow screens reduce columns and keep controls usable.
- [x] Detail columns and registration panel stack without obscuring forms, headings, or CTAs. (Developer mengonfirmasi Step 8.7 tanpa clipping/overlap pada viewport yang diuji.)
- [ ] Mobile navigation, anchors, accordion, and form steps work with keyboard and touch; focus remains visible and controls have accessible names. (Keyboard/fokus/menu mobile dikonfirmasi, tetapi cakupan touch dan seluruh nama aksesibel belum dirinci sebagai satu butir gabungan.)
- [ ] Compare desktop pages to all three references for layout, hierarchy, color, spacing, and image proportions; document asset-related deviations.
- [x] Added motion respects reduced-motion preference; validation and success/error status are perceivable without color alone. (Developer mengonfirmasi reduced motion Step 8.7 dan feedback/validasi form pada Phase 7–8; teks dan role status/error tersedia pada source.)

## Security

- [ ] Missing/invalid submission and meta-box nonces cause rejection without writes; unauthorized admin operations fail capability checks.
- [ ] HTML/script payloads in public fields, metadata, and search values never execute in public or admin output.
- [ ] Crafted query/sort parameters cannot change allowed query behavior or expose drafts/private records.
- [ ] Guest requests to registration singles, archives, search, feeds, REST routes, and sitemaps expose no registration/contact data.
- [ ] Personal data and internal errors are absent from redirect URLs, public messages, tracked files, and application debug output.

## Repository and documentation

- [ ] README documents exact tested environment, installation, plugin/theme activation, page setup, demo data, known limitations, and AI usage.
- [x] AI-USAGE.md records actual assistance and confirmed manual corrections/tests, with unfinished work still marked pending. (Entry 24–28 dan batas pengujian Phase 9 diperiksa pada Step 8.8; final review Phase 10 masih diperlukan.)
- [ ] Repository contains no WordPress Core/runtime, credentials, real registration data, or unapproved reference screenshots.
- [ ] Replacement asset sources/licenses and visual deviations are recorded in ASSET-AUDIT.md before distribution.
- [ ] Developer manages authentic Git history and GitHub submission; no AI commit/push occurs without explicit instruction.
