# Fresh Consultant design system

Status: Komponen katalog dan kedua form Phase 7 telah aktif serta diuji developer sampai Step 7.8. Token visual masih merupakan estimasi dari tiga referensi PNG lokal, bukan spesifikasi brand. Hasil browser berasal dari developer; Codex tidak menjalankan browser testing secara independen.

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
- The shared header uses a white surface, pale lower border, text or WordPress custom logo on the left, and the `primary` WordPress menu on the right. Its `1200px` maximum width and side gutters align with the footer. These dimensions and colors approximate the references. The catalog hero uses a dark gradient below the shared white header.
- At `800px` and below, JavaScript adds an enhancement class and a button reveals the menu. Without JavaScript, links remain visible. The button updates its accessible name and `aria-expanded`; Escape closes the menu and returns focus. The menu returns to its desktop state on viewport change. Reduced-motion preference disables the link color transition.
- The header references show a search icon and a blue contact action, but no verified destination or search interaction is available. They are deferred. The fallback menu shows Home, the training archive when its URL exists, and “Ajukan Pelatihan” when the published, publicly viewable, unprotected Page with slug `registration` is available. The developer configured the corresponding item in the assigned primary menu through WordPress Admin.
- A flex body keeps the shared footer at the viewport bottom on short pages. Only a direct, classless `main` (the current fallback `index.php`) receives centered width and padding; future classed full-width catalog layouts remain free to define their own width.
- Focus outlines are visible for keyboard navigation. Button transitions are disabled under `prefers-reduced-motion: reduce`.

The base styles are limited to box sizing, body margin and flex layout, responsive media bounds, and inherited form fonts. They do not restyle Gutenberg block classes or the WordPress Admin Bar. Footer and 404 rules remain in place. Future components should prefer these tokens without adding broad selectors that affect editor output.

## Catalog components (Steps 5.4 and 6.5)

- The training archive uses a full-width navy gradient hero with a blue heading rule. This substitutes for the unavailable source photograph in Design1.1; it is a locally authored CSS treatment, not a reproduced image.
- The discovery area mirrors the reference's wide search field and five compact controls. The active GET form searches by `q` and combines category, method, certification, and location term-slug filters with one allowlisted sort choice. Selected controls retain validated state after submission; active selects use a blue-tinted treatment. A visible reset link returns to the archive URL without catalog parameters. Taxonomy choices come from registered WordPress terms; missing or failed term lookups leave the generic option available.
- Two catalog sections use separate white and pale-blue surfaces and a card grid with three columns above `1000px`, two through tablet widths, and one at `640px` or below. These breakpoints are inferred because no mobile reference was supplied.
- `.training-card` is a reusable horizontal card with a `4:5` image area, method pill over the image, certification classification badge, dynamic title/category/location/date, and a detail link. Its image fallback is local CSS. The card stylesheet is loaded for both the archive and training singles so related cards can reuse it.
- Each section shows up to 12 published trainings per page and has its own pagination control. The interface includes previous/next links, a bounded five-number window, a current-page indication, visible-result information, and 44px minimum link targets that wrap on narrow screens. Pagination preserves filters and the other section's page. Filter submission resets both page counters to 1.
- Page-1 empty results show a relevant no-results or conflicting-certification message. An out-of-range page has a first-page recovery link that preserves active criteria; its summary avoids claiming an unreliable total. Focus outlines cover active controls, reset, pagination, and recovery links. Detail links use WordPress permalinks and open the single training template. The catalog hero also links to the published training-request Page when available.

The developer reported Step 6.5 frontend checks passed 21/21 after manually correcting the out-of-range summary, and Step 6.6 functional/integration checks passed 26/26. The checks included no-JavaScript interaction and no observed header/footer/mobile-navigation regression. Fresh empty-database and plain-permalink behavior still need Phase 9 testing; no independent Codex browser test is claimed.

## Training detail components (Step 5.5)

- The single training hero follows Design1.2's wide text column and rounded media column. The existing featured image is used when present; otherwise a local blue-gray CSS placeholder is shown. A certificate banner appears only from `training_certificate`, without adding a certification claim.
- A light fact strip displays available dates and taxonomy labels. A horizontal section navigation links only to sections that have content. Native anchor jumps and `<details>/<summary>` curriculum groups work without JavaScript; no animated scrolling is required.
- Area konten menempatkan artikel dan form enrollment aktif dalam dua kolom di desktop, lalu satu kolom pada `900px`. Tabel jadwal dapat digulir dalam region berlabel pada layar sempit. Related trainings memakai komponen kartu yang sama.
- CTA hero menuju form enrollment di sidebar. Form satu tahap ini mengirim POST dengan nonce, menampilkan judul pelatihan kanonis secara read-only, serta feedback sukses/error. Notifikasi dapat ditutup dengan tombol yang memiliki label aksesibel dan fokus terlihat.
- No source detail photograph or certification mark was supplied. The layout, typography, and spacing values are estimates from a desktop screenshot; the developer has reviewed desktop, tablet, and mobile rendering after the Step 5.8 correction.

## Antarmuka training request (aktif pada Phase 7)

- Design1.3 shows only step one: a navy/blue visual panel on the left and a white form panel on the right, a three-part progress bar with the first part green, the training title and participant count side by side, a full-width company field, and a blue Next button aligned right. No breadcrumb or later-step screens are visible.
- The page uses `page-registration.php` as a selectable WordPress Page template. The Page slug remains `registration`, which also activates WordPress's slug template fallback. Its visitor-facing purpose is a training request with a free-text title, independent of a training ID, fixed page ID, or domain. Catalog and fallback navigation link to its published permalink when available.
- A CSS gradient and decorative rings replace the unavailable worker image; the panel explicitly notes the missing illustration. This is an authored CSS placeholder, not an image asset or a claim about the company.
- Indikator tiga tahap memperlihatkan status aktif, selesai, dan belum aktif serta memperbarui `aria-current="step"`. Tahap kebutuhan dan kontak divalidasi sebelum maju; tombol Kembali mempertahankan input. Tahap konfirmasi menampilkan nilai aktual dengan `textContent`, sehingga markup input tidak dirender sebagai HTML. Fokus berpindah ke tahap aktif, termasuk setelah validasi gagal atau notifikasi ditutup. Koreksi fokus dismiss yang terakhir diterapkan manual oleh developer setelah static review ChatGPT.
- Animasi masuk memakai fade dan pergeseran horizontal sekitar 10px selama 200ms, dengan arah yang mengikuti maju/kembali. Transisi progress halus; `prefers-reduced-motion: reduce` menonaktifkan animasi. Tanpa JavaScript, seluruh field kebutuhan/kontak dan tombol kirim tetap terlihat serta memakai validasi native browser.
- Feedback sukses/error memiliki warna, teks, dan role yang sesuai. Tombol tutup hanya muncul dengan JavaScript dan tidak mereset input atau mengirim request. Input lama dari flash ditampilkan kembali setelah error, sedangkan hasil sukses memulai form kosong pada tahap pertama.
- The panel stacks at `900px`; form fields become one column at `600px`. These breakpoints were inferred because only a desktop registration reference was supplied, then manually checked by the developer at 1440px, 768px, and 375px or 393px after Step 5.8. Error, focus, select, textarea, and checkbox styles are prepared for later activation without introducing global selectors.

Hasil 19/19 pada Step 5.8 menguji preview saat itu; kedua form telah diaktifkan sesudahnya. Developer mengonfirmasi Step 7.6 enrollment 26/26, Step 7.7 request 40/40 setelah koreksi fokus manual, dan Step 7.8 pengujian fungsional/keamanan 30/30. Pengujian ini tidak menghilangkan kebutuhan penyempurnaan responsif dan visual Phase 8 atau QA lebih luas pada Phase 9.

## Assets and limits

The three reference screenshots are local visual references only and are not page assets. No official logo, photo, certification mark, icon package, or licensed font was supplied. The existing footer uses a text logo and a locally authored inline SVG; image areas use neutral placeholders until approved assets exist. Do not reproduce unverified contact details, certification claims, or screenshot crops. Exact spacing, colors, and font metrics remain estimates; Phase 8 can refine visual consistency and asset use.
