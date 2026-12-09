# Asset Audit

## Status akhir Phase 8 (2026-12-09)

Inventaris aktif terdiri dari **enam berkas WebP** pada tabel berikut. Developer mengonfirmasi seluruh 15 kombinasi halaman/viewport pada Step 8.7 lulus tanpa gambar rusak; ini pengujian developer, bukan verifikasi hak penggunaan. Tiga PNG pada `references/` tetap hanya referensi lokal dan bukan aset halaman. Tabel audit awal di bawah merupakan riwayat saat keenam WebP belum tersedia, bukan inventaris implementasi saat ini.

## Pembaruan Phase 8, Steps 8.2–8.3 (2026-12-09)

Developer menambahkan enam berkas WebP ke `theme/fresh-consultant/assets/images/` dan mengizinkan integrasinya untuk mockup technical test. Nama berkas aktual berbeda dari nama deskriptif pada instruksi Step 8.2–8.3; berkas tidak diganti nama atau diubah. Sumber asli, pemilik hak, dan lisensi redistribusi **belum dikonfirmasi**. Izin developer untuk memakai berkas dalam pengerjaan ini tidak membuktikan hak publikasi atau hubungan perusahaan dengan lembaga pada logo. Konfirmasi hak penggunaan diperlukan sebelum publikasi/submission.

| Berkas aktual di `assets/images/` | Fungsi pada theme | Status |
| --- | --- | --- |
| `Modern Construction Team at Work.webp` | Foto hero katalog dengan overlay gelap | Aktif jika berkas tersedia; gradient menjadi fallback |
| `Construction Team Reviewing Tablet.webp` | Ilustrasi umum saat training tidak memiliki featured image yang dapat dirender, pada kartu, related card, dan hero detail | Aktif jika berkas tersedia; placeholder CSS/teks menjadi fallback. Bukan dokumentasi training tertentu |
| `Industrial Worker Using Tablet.webp` | Ilustrasi dekoratif panel pengajuan | Aktif jika berkas tersedia; teks placeholder menjadi fallback. Bukan dokumentasi perusahaan |
| `fresh-consultant-logo-white.webp` | Logo header/footer; pada header terang diberi filter CSS agar terlihat gelap | Aktif jika berkas tersedia dan tidak ada custom logo WordPress pada header; teks nama situs menjadi fallback |
| `ISO 9001_2015 Globe Emblem.webp` | Elemen contoh dari footer desain referensi | Aktif jika berkas tersedia, disertai keterangan bahwa afiliasi belum diverifikasi; **bukan bukti sertifikasi** |
| `Crisp ALPK3 Indonesia Gear Logo.webp` | Elemen contoh dari footer desain referensi | Aktif jika berkas tersedia, disertai keterangan bahwa afiliasi belum diverifikasi; **bukan bukti keanggotaan** |

Footer memakai nama, alamat, telepon, dan email yang terbaca pada screenshot sebagai **konten contoh**, ditampilkan sebagai teks tanpa tautan komunikasi aktif. Kebenaran informasi tersebut belum diverifikasi. Tidak ada URL media sosial, logo ISO 45001, font eksternal, atau aset lain yang ditambahkan. Bagian di bawah ini merekam audit awal Phase 1 dan tetap dipertahankan sebagai riwayat, bukan inventaris terkini.

Audit date: 2026-12-08 (Asia/Makassar). All three available images were opened and inspected visually. A recursive workspace inventory found no standalone implementation assets. References are local-only and must not be published without permission.

## Available inventory

| Actual path | Bytes | Visual contents and intended reference |
| --- | ---: | --- |
| references/Design1.1.png | 5,783,414 | Desktop catalog: overlaid photo hero/header, filters, two 12-card grids with independent pagination, shared footer |
| references/Design1.2.png | 2,267,772 | Desktop detail: worker photo, certificate banner, metadata strip, section navigation, grouped curriculum/lists, quick form, schedule and related cards |
| references/Design1.3.png | 1,015,045 | Desktop registration: worker/blue decorative panel, first form step, three-part progress indicator, shared header/footer |

AGENTS.md and planning documents now reference the actual PNG filenames. No files have been renamed. Screenshots provide visual references; they are not independently supplied logo/photo/icon assets and must not replace HTML/CSS implementation. The developer confirmed on 2026-12-08 that no additional assets are available.

## Missing standalone assets and specifications (riwayat audit awal)

| Item | Evidence / impact |
| --- | --- |
| Fresh Consultant logo in blue and white | Visible inside screenshots only; reusable authorized logo files absent |
| Catalog hero photo | Worker pair visible in Design1.1; original photo absent |
| Training detail/card photo | Construction worker pair visible in Design1.2 and catalog cards; original absent |
| Registration worker cutout | Visible inside Design1.3; transparent source absent |
| ALPK3 and ISO badges | Footer shows ALPK3 Indonesia, ISO 9001:2015 and ISO 45001:2018 marks; standalone files and usage rights absent |
| Icons and decorative curves | Search, chevrons, calendar, location, contact/social symbols and curves visible; source files absent |
| Font family/files and design tokens | No typography specification or font license supplied; exact family cannot be confirmed visually |
| Mobile/tablet layouts and steps 2–3 | No additional reference files found |
| Training copy/data and destination URLs | Screenshots contain sample text/dates; no structured dataset or confirmed social/navigation destinations supplied |

## Replacement strategy (riwayat rencana awal)

1. Approved initial policy: text-based logo, neutral image placeholders, dummy interface icons using inline SVG, CSS gradients and decorative shapes, and system fonts. These are planned substitutions, not implemented assets.
2. Do not search for or download external assets at this stage. Main visuals may be replaced during UI refinement if time permits and usage permission is clear. Do not create certification logos or unverified certification claims; certification classifications in the data model do not verify accreditation or authorize badges.
3. Do not crop/repackage screenshot logos or photos for distribution without permission. Do not use whole screenshots as page implementation.
4. Record every chosen replacement below, including exact source URL/file provenance, author, license and attribution obligations, download date, modifications, and destination path. Unknown licenses remain unresolved, not assumed reusable.
5. Use responsive derivatives and meaningful alt text when final images are added. Preserve local references separately from distributable assets.

## Provenance and license register (status saat ini)

| Asset | Source | License / permission | Implementation use |
| --- | --- | --- | --- |
| Three reference PNGs | Local developer-provided references folder; original creator/source not supplied | Publication permission not supplied; local analysis only | Visual inspection only |
| `Modern Construction Team at Work.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi belum dikonfirmasi | Hero katalog; gradient fallback |
| `Construction Team Reviewing Tablet.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi belum dikonfirmasi | Gambar default kartu, related card, dan detail saat featured image tidak tersedia; placeholder fallback |
| `Industrial Worker Using Tablet.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi belum dikonfirmasi | Ilustrasi panel pengajuan; teks fallback |
| `fresh-consultant-logo-white.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi dan identitas brand belum dikonfirmasi | Logo header/footer; custom logo WordPress diprioritaskan di header, teks fallback |
| `ISO 9001_2015 Globe Emblem.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi dan klaim afiliasi belum dikonfirmasi | Elemen contoh footer dengan keterangan belum diverifikasi; bukan bukti sertifikasi |
| `Crisp ALPK3 Indonesia Gear Logo.webp` | Berkas lokal yang diberikan developer; sumber asli tidak diketahui | Hak redistribusi dan klaim afiliasi belum dikonfirmasi | Elemen contoh footer dengan keterangan belum diverifikasi; bukan bukti keanggotaan |
| Placeholder, ikon inline SVG, gradient, bentuk dekoratif | Implementasi lokal di theme | Tidak memakai paket ikon atau gambar eksternal | Fallback dan elemen antarmuka |
| System fonts | Font yang tersedia pada sistem/browser | Tidak ada font eksternal yang diunduh | Tipografi theme |

Tidak ada aset tambahan yang diunduh pada Step 8.8. Sebelum publikasi/submission, developer perlu memastikan asal, izin redistribusi, serta kebenaran identitas, kontak, sertifikasi, dan afiliasi yang tampak sebagai konten contoh. Pemeriksaan visual dan fungsional Phase 8 tidak menyelesaikan verifikasi tersebut.
