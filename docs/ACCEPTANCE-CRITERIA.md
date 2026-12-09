# Acceptance Criteria

Rencana awal direview pada 2026-12-08 (Asia/Makassar). Developer kemudian mengonfirmasi Phase 9 pada instalasi QA terpisah: 134/134 butir checklist kumulatif Steps 9.2, BUG-001, 9.3, 9.5, dan 9.6, dengan pemeriksaan yang tumpang tindih; ini bukan 134 kasus uji unik atau kelulusan seluruh master acceptance criteria. Butir gabungan di bawah tetap pending bila sebagian cakupannya belum dibuktikan. Codex tidak menjalankan browser/database testing secara independen. Lihat `QA-REPORT.md` untuk environment, batas bukti, dan pekerjaan Phase 10. Tidak ada klaim kepatuhan WCAG penuh atau keamanan produksi menyeluruh.

## Beranda dan penyempurnaan Phase 8

- [x] Root URL mengarah sementara ke training archive saat CPT tersedia, sehingga post bawaan “Hello world” tidak menjadi beranda utama. (Developer mengonfirmasi Steps 8.2–8.3 lulus 25/25.)
- [x] Fallback beranda ketika CPT/archive tidak tersedia telah diuji pada instalasi QA baru dan saat plugin nonaktif. (Developer, Steps 9.1 dan 9.5.)
- [x] Navbar putih dan anchor Beranda/Pelatihan bekerja bersama sticky auto-hide, menu mobile/Escape, fokus keyboard, reduced motion, dan fallback tanpa JavaScript pada skenario Phase 8 yang diuji. (Developer mengonfirmasi Steps 8.4 dan 8.7; tidak menyatakan seluruh kombinasi browser/assistive technology.)
- [x] Katalog, detail, dan pengajuan dapat dipakai pada 1440, 1024, 768, 393, dan 375 CSS px tanpa overflow horizontal, clipping, overlap, atau gambar rusak yang ditemukan. (Developer mengonfirmasi 15/15 kombinasi Step 8.7.)
- [ ] Hak redistribusi enam WebP, identitas/kontak contoh, serta afiliasi pada logo footer telah diverifikasi sebelum publikasi. (Belum ada bukti hak atau verifikasi tersebut.)

## Installation

- [x] On a fresh LocalWP QA site, install/activate the companion plugin and theme without PHP fatal errors. (Developer, Step 9.1; exact environment in `QA-REPORT.md`.)
- [ ] Follow README steps to configure permalinks and registration page; archive, single, and registration URLs load successfully.
- [x] Deactivate the plugin: theme avoids fatal errors and explains the missing dependency to the administrator. (Developer, Steps 9.1 and 9.5.)

## Training catalog

- [x] With at least 13 published records per certification status, each section shows 12 on page 1 and remaining records on page 2; drafts/private items do not appear. (Developer, Steps 9.2–9.3; 13/13 demo distribution.)
- [x] Each card shows the correct title, photo/fallback, method, category, location, and date and opens its matching detail page. (Developer, Steps 9.2–9.3.)
- [x] Search using a known training title returns matching content; an unmatched query shows an explicit empty state. (Developer, Steps 9.2–9.3.)
- [x] Test category, method, certification, and location separately, then together: every displayed result satisfies all selected criteria and its section status. (Developer-reported Step 6.6 checks 1–5.)
- [ ] Selecting certified status does not leak records into the non-certified section; reset restores both sections.
- [ ] Each sorting option produces its documented order, including ties and records without dates.
- [x] Changing one section page leaves the other page unchanged and preserves search/filter/sort selections; changing criteria resets both page counters. (Developer-reported Steps 6.4 and 6.6 checks 10–11.)
- [ ] Zero, negative, nonnumeric, and out-of-range page values produce controlled results without warnings or broken links. (Invalid query and out-of-range tests passed; each listed variant was not separately confirmed in Phase 9.)
- [x] Reset clears criteria/page counters; with no published training, both sections show a useful empty state. (Developer, Steps 9.1–9.2 and earlier Phase 6 checks.)

## Training detail

- [ ] Edit a published training in admin: title, overview, photo, certificate, dates, terms, curriculum, requirements, facilities, methods, and schedule update in the correct places.
- [ ] Anchor links reach their matching headings; absent optional sections do not leave dead anchors.
- [ ] Curriculum opens/closes using pointer and keyboard; expanded state is exposed to assistive technology.
- [x] Schedule columns remain date/venue/city and match saved rows; malformed admin input produces an actionable validation message. (Developer, Steps 9.3 and 9.5.)
- [x] CTA utama menuju form enrollment di sidebar; submission memvalidasi ID training terbit dan menyimpan judul kanonis dari server dengan `registration_type=enrollment`. (Dikonfirmasi developer pada Step 7.6 dan 7.8.)
- [ ] Related section shows at most three published category matches, excludes the current training, and handles no matches without broken cards.

## Enrollment and training request

- [x] Form training request menampilkan tiga tahap dan progress yang tepat; tombol Kembali/Selanjutnya mempertahankan input, dan validasi memfokuskan field pertama yang tidak valid. (Dikonfirmasi developer pada Step 7.7 setelah koreksi fokus manual.)
- [x] Tahap konfirmasi menampilkan nilai input sebagai teks secara aman dan memungkinkan pengguna kembali mengedit sebelum mengirim. (Dikonfirmasi developer pada Step 7.7–7.8.)
- [ ] Training request rejects missing title/company/contact fields and a missing, zero, negative, decimal, or nonnumeric participant count; enrollment does not require participant count.
- [ ] Quick form enforces the six required fields visible in the detail reference, including message.
- [x] Training request tersimpan dengan `registration_type=training_request`, judul bebas yang disanitasi, dan tanpa `training_id`; enrollment tersimpan dengan `registration_type=enrollment`, ID training terbit yang valid, serta judul dari server. (Dikonfirmasi developer pada Step 7.2–7.4 dan 7.8.)
- [ ] Invalid email, malformed phone, over-limit text, and unpublished/nonexistent training IDs are rejected server-side with no registration saved.
- [x] Bypassing/disabling JavaScript does not bypass server validation; the all-fields fallback can submit valid data. (Developer, Steps 7.8 and 9.5.)
- [x] Validation errors retain safe entered values and show actionable messages without placing PII in URLs. (Developer, Steps 7.7–7.8 and 9.5–9.6.)
- [ ] Valid guest and logged-in submissions each create the expected private record with all intended metadata, correct semantic type, and server-controlled quick/full origin if retained.
- [ ] The published `registration` Page is reachable from the catalog CTA and configured primary menu; its template never depends on a `training_id` query parameter. Missing or non-public Page states produce no broken fallback links.
- [ ] Success appears only after successful persistence; simulated storage failure displays an error and leaves no incomplete record.
- [x] Refresh after success does not resubmit the POST; repeated-click protection is checked without claiming full duplicate prevention. (Developer additionally tested same-token sequential replay and concurrent submissions for both forms in Step 9.5; no database uniqueness constraint.)

## Admin management

- [ ] Administrator can create, read, update, and delete training and taxonomy terms using native WordPress Admin.
- [x] Meta boxes save valid data; reject invalid dates/end-before-start and malformed schedule rows; preserve unrelated metadata. (Developer, Steps 9.3 and 9.5.)
- [x] Certification classification follows the reviewed single-status policy; missing/conflicting status is prevented or explicitly reported. (Developer, Step 9.5 on tested REST/non-REST WordPress paths; not a database constraint.)
- [ ] Administrator can inspect and delete private registration records; unauthorized roles cannot list, read, edit, or delete them through direct URLs. (Administrator read and Editor denial were tested in Step 9.6; the full combined role/action matrix was not reported.)
- [ ] Administrator can review training requests and manually create a training when approved; submitting a request never creates or publishes a `training` post automatically. (No automatic creation was confirmed in Step 9.6; manual approval workflow was not tested as one combined criterion.)

## Responsive design

- [x] At 375, 768, and 1440 CSS-pixel widths, all three pages have readable content and no document-level horizontal overflow; schedule scrolling, if used, stays inside its wrapper. (Developer mengonfirmasi matriks Step 8.7, termasuk viewport tersebut, tanpa clipping/overlap; tabel jadwal memiliki wrapper scroll pada source. Tidak ada klaim uji seluruh perangkat.)
- [x] Desktop catalog uses three card columns; narrow screens reduce columns and keep controls usable. (Developer, Steps 8.7 and 9.6 at the tested viewport widths.)
- [x] Detail columns and registration panel stack without obscuring forms, headings, or CTAs. (Developer mengonfirmasi Step 8.7 tanpa clipping/overlap pada viewport yang diuji.)
- [ ] Mobile navigation, anchors, accordion, and form steps work with keyboard and touch; focus remains visible and controls have accessible names. (Keyboard/fokus/menu mobile dikonfirmasi, tetapi cakupan touch dan seluruh nama aksesibel belum dirinci sebagai satu butir gabungan.)
- [ ] Compare desktop pages to all three references for layout, hierarchy, color, spacing, and image proportions; document asset-related deviations.
- [x] Added motion respects reduced-motion preference; validation and success/error status are perceivable without color alone. (Developer mengonfirmasi reduced motion Step 8.7 dan feedback/validasi form pada Phase 7–8; teks dan role status/error tersedia pada source.)

## Security

- [ ] Missing/invalid submission and meta-box nonces cause rejection without writes; unauthorized admin operations fail capability checks.
- [ ] HTML/script payloads in public fields, metadata, and search values never execute in public or admin output.
- [ ] Crafted query/sort parameters cannot change allowed query behavior or expose drafts/private records. (Invalid inputs and draft/private exclusion passed; exhaustive crafted-query security testing was not reported.)
- [ ] Guest requests to registration singles, archives, search, feeds, REST routes, and sitemaps expose no registration/contact data. (Public URL, search, sitemap, and REST smoke checks passed Step 9.6; feeds and every route were not explicitly reported.)
- [ ] Personal data and internal errors are absent from redirect URLs, public messages, tracked files, and application debug output.

## Repository and documentation

- [ ] README documents exact tested environment, installation, plugin/theme activation, page setup, demo data, known limitations, and AI usage.
- [x] AI-USAGE.md records actual assistance and confirmed manual corrections/tests, with unfinished work still marked pending. (Entries through Phase 9 Step 9.7; final disclosure review remains Phase 10.)
- [ ] Repository contains no WordPress Core/runtime, credentials, real registration data, or unapproved reference screenshots.
- [ ] Replacement asset sources/licenses and visual deviations are recorded in ASSET-AUDIT.md before distribution.
- [ ] Developer manages authentic Git history and GitHub submission; no AI commit/push occurs without explicit instruction.
