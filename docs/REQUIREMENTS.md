# Requirements

Status update (Phase 9 Step 9.7): The developer confirmed fresh-installation QA and 134/134 cumulative Phase 9 checklist items with overlap, after Phase 7 and Phase 8 testing. This is neither 134 unique cases nor completion of every master acceptance criterion. Phase 9 changes remain uncommitted; Phase 10 documentation and submission remain pending. See `QA-REPORT.md` for the tested environment and limits. The functional requirements below are unchanged.

## Project overview

Build a functional, responsive Fresh Consultant WordPress Classic Theme and companion plugin for the PT Arena Wisata Mandiri Fullstack Website Developer take-home test. The personal target is one day, using learning by doing and disclosed AI assistance.

## Requirement sources

- **Company (reported by developer):** functional and responsive WordPress theme based on supplied designs; maximum three days; estimated effort 4–6 hours; GitHub submission with visible work history; README installation instructions and AI disclosure, including manual corrections. Animation, transitions, form validation, and notifications are additional evaluation value.
- **Developer scope:** all functional features below, architecture, data model, and collaboration boundaries. These are project commitments, not independently verified company requirements.
- **Visual observations:** three local PNG screenshots, inspected directly. They establish desktop appearance, not interactive behavior or mobile layouts.
- **Reviewed decisions:** architecture, data model, metadata formats, query helpers, pagination, related training, registration, validation, security, and temporary asset policy are approved per ARCHITECTURE.md. Proposal wording records their planning origin; outstanding setup/content choices remain separate.

## Functional requirements and visual interpretation

| Area | Observed in design | Developer-required behavior |
| --- | --- | --- |
| Shared layout | Logo, navigation, search icon, contact CTA; navy footer with address, contact, badges, social icons | Reusable header/footer and responsive navigation |
| Catalog | Dark photo hero; search; category, method, certification, location and sorting controls; white certified section and pale-blue non-certified section; three-column cards and separate pagination | Dynamic cards; search and combined filters; sorting; maximum 12 cards per section per page; independent pagination; empty state and reset |
| Detail | Title/photo hero, certificate banner and registration CTA; date/method/location strip; six section links; content beside quick form; grouped curriculum, lists, schedule table, three related cards | Dynamic training content; hero CTA anchors to the single-step participant enrollment form for the current training; accessible accordion; related recommendations |
| Training request | Two-column panel with worker image; three-part progress indicator; only step 1 visible: training title, participant count, company name | Independent three-step training request with a free-text title and no training ID; preserve inputs between steps; frontend and server validation; private persistence; success/error notifications |

Quick form visually marks name, company, email, phone, training title, and message as required. Step 1 visibly marks company only; other required rules are reviewed in ARCHITECTURE.md. Step 2 and step 3 layouts are proposed, not supplied designs.

The developer approved this business-process interpretation after Step 5.7: enrollment applies to an existing published `training`, while the `registration` Page accepts a new training request. The request requires participant count and company name. Kedua alur sekarang aktif dan disimpan sebagai record nonpublik `fc_registration` dengan `registration_type` yang ditentukan server. Administrator dapat meninjau pengajuan dan membuat post `training` secara manual bila disetujui; pengajuan tidak pernah membuat atau mempublikasikan post training secara otomatis. Ini adalah scope project yang disetujui developer, bukan requirement perusahaan yang diverifikasi secara independen.

Form pengajuan memakai progressive enhancement: tahap kebutuhan, kontak, dan konfirmasi dengan ringkasan teks yang aman; seluruh input dan submit tetap tersedia tanpa JavaScript. Perpindahan tahap menggunakan animasi ringan yang menghormati `prefers-reduced-motion`. Kedua form menampilkan feedback sukses/error yang dapat ditutup tanpa menghapus input. Validasi server, nonce, POST, penyimpanan privat, dan Post/Redirect/Get sudah diimplementasikan; batasannya dicatat dalam ARCHITECTURE.md.

## Non-functional requirements

- Simple native WordPress implementation; presentation in theme, application logic in plugin; no Core edits.
- PHP, semantic HTML5, native CSS/Grid/Flexbox, Vanilla JavaScript; no additional framework, dependency, page builder, or third-party plugin without approval.
- Responsive layout, keyboard access, visible focus, explicit labels, meaningful image alternatives, accessible error/status messages, and reduced-motion support for added animation.
- Sanitized/validated inputs, contextual escaping, nonce verification, capability checks, and private registration records across public access paths.
- Optimize production image sizes; do not ship full-page screenshots as UI. No performance score is promised before measurement.
- Dokumentasi akhir repository menggunakan bahasa Indonesia yang natural dengan istilah teknis bahasa Inggris bila perlu; penyeragaman komentar source code dan seluruh dokumentasi dijadwalkan pada Phase 10. Nama variabel, fungsi, class, dan file tetap berbahasa Inggris; komunikasi developer dan teks pengunjung berbahasa Indonesia.

## Scope and priorities

| Priority | Features |
| --- | --- |
| P0: foundation and core flows | Installation, training CRUD/data model, catalog/detail/registration templates, dynamic content, private submissions, server validation/security, responsive layout, installation and AI disclosure documentation |
| P1: required completion | Combined search/filter/sort, independent pagination, reset/empty states, curriculum interaction, related items, three-step UX, frontend validation and notifications |
| P2: polish | Subtle animation/transitions, closer visual refinement using available authorized assets |

Priorities sequence work; they do not remove developer-required features. All P0/P1 items remain in scope unless the developer changes scope.

Out of scope: payment, accounts/member portal, LMS/course delivery, automated certificates, email/CRM integration, file uploads, custom database tables, advanced booking/capacity management, production hosting, and full implementation of About/Articles/Activities pages. Navigation destinations for those pages require review; do not invent working pages.

## Assumptions, constraints, and open decisions

1. Actual references are Design1.1.png, Design1.2.png, Design1.3.png; keep these filenames unchanged. References remain local and must not be published without permission.
2. Pada audit awal hanya tersedia tiga PNG referensi. Developer kemudian menyediakan enam WebP lokal dan mengizinkan integrasinya untuk mockup Phase 8; asal serta hak redistribusinya belum dikonfirmasi. Featured image WordPress tetap diprioritaskan daripada gambar default training. Placeholder, ikon inline SVG, gradient/dekorasi CSS, dan system fonts tetap digunakan sebagai fallback. Jangan mengunduh aset eksternal atau menganggap logo contoh footer sebagai bukti sertifikasi/afiliasi. Referensi mobile dan spesifikasi tipografi persis tetap tidak tersedia.
3. Reviewed taxonomy classification: exactly one certification status per training, using certified/non-certified terms. Certificate display text is separate metadata. Review vocabulary before data entry.
4. Implemented sorting: newest publication by default, title A–Z, and start date ascending with missing dates last. Include past courses by default because screenshots contain sample dates; no automatic expiry requirement is supplied.
5. Reviewed filters apply to both sections with AND between taxonomies; certification may leave the opposite section empty. A search/filter/sort change resets both page counters. Pagination changes only its own counter and preserves the other state.
6. Reviewed related items: up to three published trainings sharing a category, excluding the current item; no unrelated fallback unless approved.
7. Step navigation retains values within the current page. Reload/browser-close recovery is not required; avoid persistent browser storage of contact data.
8. Time budget is tight for the requested scope. Use simple native meta boxes and focused manual acceptance tests; do not silently drop features.
9. The developer configured LocalWP, the WordPress Page with slug `registration` and title “Pengajuan Pelatihan”, and the primary navigation item. Field rules, metadata formats, taxonomy policy, and temporary asset choices remain the reviewed scope; future functionality still requires implementation and testing.

## Keputusan desain dan pekerjaan tersisa setelah Phase 8

**Later status update:** Developer QA in Phase 9 covered the fresh installation, demo import including BUG-001, data management, scoped hardening, and final integration. The historical Phase 8 plan below is retained as the plan at that time; its Phase 9 work list is superseded by the actual results and remaining limits in `QA-REPORT.md`. Phase 10 still requires final installation/submission documentation, asset-provenance decisions, and developer-controlled Git work.

- **Keputusan Phase 8:** Beranda memakai redirect sementara ke training archive dengan fallback aman; post bawaan “Hello world” tidak menjadi tampilan utama. Developer memilih navbar putih konsisten pada seluruh halaman, meskipun referensi katalog menunjukkan variasi lain. Beranda dan Pelatihan menggunakan anchor katalog; auto-hide sticky header, aset lokal, perapian detail, dan UI pengajuan tidak mengubah alur bisnis. `training_certificate` tetap metadata opsional setelah koreksi manual developer dengan panduan ChatGPT; taxonomy klasifikasi dan banner kondisional tetap ada. Developer mengonfirmasi responsivitas katalog/detail/pengajuan pada 1440, 1024, 768, 393, dan 375 CSS px. Detail pengujian ada pada `AI-USAGE.md`.
- **Phase 9:** QA fungsional dan keamanan yang lebih luas, regresi dan bug fixing: instalasi WordPress baru, pemasangan theme/plugin dari repository, demo importer pada database baru termasuk impor berurutan/bersamaan, aktivasi/deaktivasi plugin, database katalog kosong, kompatibilitas permalink, request editor yang dimanipulasi, validasi sertifikasi di luar REST API, edge case data, serta guest nonce, spam, replay, duplikasi submission, dan cache. Hak redistribusi aset harus diselesaikan sebelum publikasi.
- **Phase 10:** Dokumentasi instalasi berdasarkan environment yang benar-benar diuji, review akhir AI disclosure, dan submission di bawah kendali developer.
