# Architecture

Status: Phase 7 sistem pendaftaran dan Phase 8 penyempurnaan visual telah diimplementasikan. Developer mengonfirmasi 200/200 butir checklist Phase 7 dan 155/155 butir kumulatif Phase 8, masing-masing termasuk pemeriksaan berulang; angka tersebut bukan jumlah kasus uji unik atau bukti keamanan produksi secara menyeluruh. Phase 8 belum di-commit; milestone commit terbaru yang dikonfirmasi adalah `a4eba94`. Phase 9–10 dan acceptance criteria yang belum tercakup tetap pending.

## Confirmed planning decisions

The developer approved the Classic Theme and companion plugin, CPTs `training` and `fc_registration`, all four training taxonomies, exactly one certification status per training, native meta boxes with simple textareas, the metadata formats below, plugin-owned query helpers, independent pagination, up to three related trainings by category, and private registration storage. After Step 5.7, the developer clarified two distinct flows: enrollment for an existing training and a free-text training request without `training_id`. Keduanya telah diimplementasikan pada Phase 7; batasan keamanan dan QA lanjutan dijelaskan di bawah.

The companion plugin directory is `plugin/fresh-training-core` and its main file is `fresh-training-core.php`. The developer uses LocalWP and has configured the WordPress Page with slug `registration` and the primary navigation item. Prioritize core user flows before edge cases and additional features; avoid overengineering.

Implementasi awal memakai logo teks, placeholder netral, ikon inline SVG, gradient/dekorasi CSS, dan system fonts. Phase 8 kemudian mengintegrasikan enam WebP lokal yang diberikan developer untuk mockup. Hak redistribusi dan kebenaran identitas/afiliasi yang tergambar belum dikonfirmasi; lihat `ASSET-AUDIT.md`. Jangan menafsirkan logo contoh footer sebagai klaim sertifikasi yang terverifikasi.

## System and technology

WordPress Core provides CMS, authentication, database APIs, and admin UI. A custom Classic Theme renders PHP templates, semantic HTML5, native CSS (Grid/Flexbox), and Vanilla JavaScript. A custom companion plugin owns content types, metadata, queries, validation, and submission handling. Storage uses WordPress tables in MySQL/MariaDB. LocalWP on Windows runs the local site; Git/GitHub manage the source repository under developer control.

```mermaid
flowchart LR
    Visitor[Visitor browser] --> Theme[Classic Theme: templates, CSS, JS]
    Theme --> Plugin[Companion plugin: queries and form handling]
    Admin[Authorized administrator] --> WP[WordPress Admin and Core APIs]
    Plugin --> WP
    WP --> DB[(MySQL / MariaDB: posts, postmeta, terms)]
```

## Responsibilities

| Theme | Companion plugin |
| --- | --- |
| Header/footer, archive/detail/page templates, card partials, layout, responsive CSS, accordion and step UI, accessible messages | CPT/taxonomy registration, native meta boxes/save callbacks, field schemas, query helpers, admin registration management, Admin Post handlers, server validation and persistence |

Developer owns theme foundation, plugin/backend/security/integration/testing, plus header/navbar, training card, and curriculum accordion. AI supports scoped frontend work, planning, documentation, and review per AGENTS.md. Future implementation requires its own phase instruction.

## Data model

### WordPress content

| Entity | Storage and behavior |
| --- | --- |
| training | Public CPT for administrator-published training; title = training name, content = overview, featured image = training photo; published items only on public queries. A request never creates or publishes this CPT automatically. |
| fc_registration | CPT nonpublik yang sudah aktif untuk enrollment dan training request; UI Admin dibatasi dengan capability `manage_options`, tanpa archive/single/search/REST publik; record disimpan dengan status `private` dan judul internal generik tanpa data kontak |
| training_category | Training category taxonomy |
| training_method | Delivery mode taxonomy, e.g. online/offline |
| training_certification | Certification classification; certified/non-certified terms, exactly one per training |
| training_location | Location taxonomy |

Reviewed taxonomies use simple native term management; category may be hierarchical, remaining taxonomies flat. Registration access is administrator-only using mapped capabilities; implementation must verify listing, editing, deletion, and metadata access, not merely hide the menu.

### Training post meta

| Key | Reviewed representation |
| --- | --- |
| training_start_date / training_end_date | ISO YYYY-MM-DD dates; validate calendar dates and end >= start when both supplied |
| training_certificate | Plain-text certificate/banner description; does not determine catalog classification |
| training_curriculum | Textarea: group headings separated by blank lines, first line heading and remaining lines module entries; document parsing format in admin help |
| training_requirements / training_facilities / training_learning_methods | Plain-text textarea, one item per non-empty line |
| training_schedules | Textarea, one row per line: date label \| venue \| city; require three cells; no embedded pipe in a cell |

Use simple native meta boxes, not repeater interfaces. Schedule date labels may contain a readable date range; top-level ISO dates remain the source for sorting. Taxonomy location is the filter value; schedule city is descriptive. This avoids a separate session model at the cost of duplicated display data. Empty optional sections should be omitted with their anchor links.

### Metadata pendaftaran yang diimplementasikan

| Key | Meaning and validation |
| --- | --- |
| registration_type | Server-controlled semantic value: `enrollment` or `training_request`; validate independently from form origin |
| training_id | Required for enrollment and validated against an existing published training; absent for training requests; never trust a hidden field |
| training_title | Required; derive canonical title server-side for enrollment; sanitized free text for training requests; snapshot for admin history |
| participant_count | Wajib berupa bilangan bulat positif untuk training request; tidak digunakan pada form enrollment |
| company_name | Required in both forms |
| contact_name / contact_email / contact_phone | Required; valid email; phone kept as text with reasonable permitted characters and digit count |
| message | Required in enrollment per screenshot; optional in training requests |

Reviewed limits: names/company/title 200 characters, email 254, phone 40 with 7–15 digits, message 2,000; participant count 1–10,000. Store only relevant fields. No public participant list or registration detail endpoint.

`registration_source` (`quick`/`full`) pernah dibahas sebagai metadata asal form yang terpisah dari tipe semantik, tetapi tidak disimpan oleh implementasi saat ini; skema aktif menggunakan `registration_type`.

`fc_validate_registration()` menetapkan tipe dari handler server, melakukan sanitasi dan validasi setiap field, memeriksa `training_id` enrollment terhadap pelatihan terbit yang tidak berpassword, lalu mengambil judul kanonis dari database. Training request memakai judul bebas yang disanitasi, tanpa `training_id`, dan mewajibkan `participant_count` 1–10000. Field yang tidak relevan dengan tipe pendaftaran tidak diteruskan ke penyimpanan.

## User flows and catalog queries

- Root URL memakai `front-page.php`: bila CPT `training` dan URL archive tersedia, pengunjung diarahkan sementara (302) ke katalog. Preview atau kondisi tanpa archive memakai fallback theme sehingga post bawaan “Hello world” tidak menjadi beranda utama. `front-page.php` tidak menggandakan query katalog.
- Header putih bersama memakai menu WordPress atau fallback. Di katalog, Beranda menuju `#catalog-top` dan Pelatihan menuju `#daftar-pelatihan`; dari halaman lain tautan memakai root/archive dengan anchor yang sesuai. Anchor hanya mengubah posisi halaman; parameter GET search/filter/sort dan counter pagination tetap dikelola oleh form/query helper. `main.js` menyembunyikan header sticky ketika scroll turun melewati ambang 6px, lalu menampilkannya saat scroll naik atau idle 300ms; CSS `transform` berlangsung 250ms. Menu mobile, keyboard focus, Admin Bar, reduced motion, dan fallback tanpa JavaScript tetap didukung.
- Catalog -> apply GET search/filter/sort -> open a card -> detail -> anchor to the sidebar enrollment form for that published training.
- Catalog or primary navigation -> published WordPress Page with slug `registration` -> free-text training request -> contact details -> confirmation -> submit -> result notification. The Page has no `training_id` dependency.
- Admin -> create terms and training -> enter metadata/photo -> publish -> inspect public output; separately review private requests and enrollments. Admin may manually create a training after approving a request; no automatic creation or publication occurs.
- The implemented plugin helpers validate catalog state and build query arguments; the theme runs one `WP_Query` per certification section, with 12 published trainings per page. Search, taxonomy filters, and sorting share a validated state. The two page counters remain independent. The technical contract is below.

### Implemented catalog query contract (Phase 6)

| Function | Responsibility |
| --- | --- |
| `fc_get_catalog_state(array $input): array` | Sanitize search text, validate existing taxonomy-term slugs, allowlist sorting, and normalize both positive page numbers |
| `fc_get_catalog_query_args(array $state, string $section): array` | Build published-training query arguments for `sertifikasi` or `nonsertifikasi`, 12 posts per page, combined AND filters, certification conflict handling, and selected sort |
| `fc_catalog_start_date_orderby(string $orderby, WP_Query $query): string` | Apply start-date ordering only to marked training queries; missing/empty dates sort last and IDs break ties descending |
| `fc_get_catalog_page_url(array $state, string $section, int $page): string` | Build a section page URL while retaining validated search, filters, sorting, and the other section's page |

Supported GET keys are `q`, `category`, `method`, `certification`, `location`, `sort`, `certified_page`, and `noncertified_page`. Taxonomy values are term slugs. Sort values are `newest` (publication date descending, then ID descending), `title_asc` (title ascending, then ID descending), and `start_date_asc` (nonempty `training_start_date` ascending, missing/empty dates last, then ID descending). Only the `sertifikasi` and `nonsertifikasi` sections are queried. A conflicting certification filter yields no results in the opposite section.

The GET form submits to the dynamic training archive URL without old page counters, so changed criteria restart both sections at page 1. A plain-permalink action retains the `post_type=training` routing parameter through a hidden field. The reset link uses the archive URL without catalog parameters. Pagination links use the plugin URL helper and preserve the other section's page. The theme presents visible counts, result ranges when posts are shown, and a bounded page-number window. For an out-of-range page, it does not infer an empty dataset or claim an unreliable total; a first-page recovery link preserves current criteria and the other page counter. A genuine page-1 empty result receives a no-results or certification-conflict message. Developer testing confirmed normal catalog flows; fresh empty-database and plain-permalink checks remain Phase 9 work.

## Form submission flow

```mermaid
flowchart TD
    A[Quick form or full form steps] --> B[POST to WordPress admin-post.php]
    B --> C[Plugin handler: logged-in and guest actions]
    C --> D[Verify nonce, source and field schema]
    D --> E{Valid input?}
    E -->|No| F[Show safe field errors and retain entered values]
    E -->|Yes| G[Insert private registration and metadata]
    G --> H{Saved successfully?}
    H -->|No| F
    H -->|Yes| I[Safe redirect to success notification]
```

Form enrollment aktif berada pada sidebar `single-training.php`; `training_id` dikirim sebagai hidden field dan diverifikasi ulang oleh server. Form training request aktif pada Page `registration`: tahap 1 judul bebas/jumlah peserta/perusahaan, tahap 2 kontak/pesan, dan tahap 3 ringkasan dengan `textContent`. JavaScript mengelola validasi per tahap, fokus, progress, dan transisi singkat. Tanpa JavaScript, seluruh input tahap 1–2 dan tombol kirim tetap tersedia. Kedua form memakai satu POST ke `admin-post.php`; tidak ada data pribadi pada URL atau browser storage.

`registration-handler.php` mendaftarkan aksi `admin_post_*` dan `admin_post_nopriv_*` untuk `fc_submit_enrollment` serta `fc_submit_training_request`. Handler menolak selain POST (405), memverifikasi `action` dan nonce sesuai form, menentukan tujuan redirect dari pelatihan atau Page yang valid, lalu memanggil `fc_create_registration()`. Service tersebut menyimpan CPT `fc_registration` berstatus `private` lewat WordPress API, dengan metadata hasil validasi saja. Jika penulisan metadata gagal, service mencoba menghapus record yang belum lengkap; ini compensating cleanup, bukan transaksi database atomik.

Hasil sukses atau error disimpan sebagai flash transient berumur lima menit, diakses melalui cookie token acak `HttpOnly` dan `SameSite=Lax`, lalu diambil dan dihapus oleh template sebelum output HTML. Flash mencakup status, pesan, daftar error, serta input lama yang disanitasi saat validasi gagal. Redirect aman memakai status 303 (Post/Redirect/Get) dan anchor form; `fc_feedback` pada URL sendiri tidak menentukan sukses. Kedua form memiliki notifikasi yang dapat ditutup dengan JavaScript tanpa mengubah input. Jika penyimpanan flash gagal, handler menampilkan hasil secara langsung tanpa meminta pengiriman ulang ketika data telah tersimpan.

`registration-admin.php` menyediakan kolom daftar dan detail metadata read-only bagi administrator, menghilangkan Quick Edit/Bulk Edit, menolak jalur update editor standar, serta menjaga tipe dan status record saat operasi WordPress berlangsung. Trash, Restore, dan hapus permanen tetap tersedia. Proteksi UI dan hook ini bukan immutability pada tingkat database; uji request editor yang dimanipulasi masih diperlukan.

## Current repository structure

```text
fresh-consultant/
  AGENTS.md
  .gitignore
  docs/                             # requirements, architecture, acceptance, assets, design, AI disclosure
  demo-data/                        # WP-CLI entry point and usage guide
  references/                       # local only, not distributable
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
    assets/images/               # enam WebP lokal; nama dan asal dicatat di ASSET-AUDIT.md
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

File dalam struktur ini tersedia pada workspace saat ini. WordPress Page dan menu utama merupakan konfigurasi database oleh developer, bukan file repository. Modul katalog dan seluruh modul pendaftaran di atas dimuat dari `fresh-training-core.php`. File demo-data hanya digunakan untuk import/review dan bukan data pendaftaran publik. Enam WebP mencakup hero katalog, gambar default training, ilustrasi pengajuan, logo putih, serta dua logo contoh footer; `front-page.php` merupakan redirect/fallback, bukan landing page kedua.

## Local development strategy

The developer created the LocalWP site and connected theme and plugin directories to WordPress using directory junctions. WordPress runtime stays outside the repository. Exclude runtime, database dumps, credentials, private submissions, and unapproved references from submission. Phase 10 still needs installation and configuration instructions in the final README, including activation, permalink refresh, Page/menu setup, and safe demo content.

## Security and trade-offs

- Validate and sanitize independently of browser checks; escape HTML, attributes and URLs in their output contexts. Use Core data APIs and check errors.
- Nonces verify requests, not authorization or spam prevention. Admin saves also require capability checks, autosave/revision guards, and valid post types.
- Do not expose registrations through REST, search, feeds, archives, sitemaps, or public query helpers; verify unauthorized access directly. Return no PII in URLs or logs; never store credentials/real applicant data in Git.
- Query parameters and sorting map to known options; never accept raw SQL/order expressions. Safe redirects use controlled local destinations.
- Theme should fail gracefully with a clear admin notice when companion plugin is inactive.
- Native textareas reduce development effort but require documented formatting. Two queries make independent pagination straightforward with some extra query cost. In-page state is simpler and avoids browser PII storage but does not survive reload. No custom tables or booking/session engine are needed for this scope.

### Batasan dan pengujian lanjutan

- Nonce WordPress untuk guest tidak terikat secara individual ke setiap sesi. Rate limiting dan anti-spam belum diimplementasikan. Idempotency atau perlindungan duplikasi dari pengiriman bersamaan juga belum tersedia.
- Penghapusan record setelah kegagalan metadata adalah compensating cleanup, bukan transaksi atomik. Kedaluwarsa transient tidak menjamin penghapusan fisik segera, dan konsumsi flash secara bersamaan belum diuji menyeluruh.
- Deployment produksi memerlukan HTTPS serta pengecualian cache untuk halaman/form dan respons yang menampilkan nonce atau flash. Tidak ada klaim kesiapan produksi sebelum konfigurasi tersebut diverifikasi.
- Detail Admin yang read-only bukan immutability database. Request update editor yang dimanipulasi secara langsung masih perlu pengujian keamanan tambahan.
- Phase 9 tetap mencakup instalasi WordPress baru, pemasangan theme/plugin dari repository, demo import pada database baru (berurutan dan bersamaan), aktivasi/deaktivasi plugin, kompatibilitas permalink, katalog dengan database kosong, edge case pengelolaan data Phase 4, validasi sertifikasi di luar REST API, dan QA keamanan pendaftaran yang lebih luas. Tinjau guest nonce, spam, replay, pengiriman duplikat, dan cache. Hak redistribusi aset harus dipastikan sebelum publikasi. Hasil uji Phase 7–8 tidak menggantikan pemeriksaan ini.
