# Audit Aset

## Status akhir Phase 8 (2026-12-09)

Inventaris aktif berisi **enam WebP** pada tabel berikut. Developer mengonfirmasi 15 kombinasi halaman/viewport Step 8.7 lulus tanpa gambar rusak; itu pengujian fungsi, bukan verifikasi hak penggunaan. Tiga PNG dalam `references/` hanya referensi lokal, bukan aset halaman. Audit awal di bawah dipertahankan sebagai riwayat sebelum WebP tersedia.

## Pembaruan Phase 8, Steps 8.2–8.3 (2026-12-09)

Developer menyediakan enam WebP di `theme/fresh-consultant/assets/images/` untuk demonstrasi technical test. Pada Step 10.3 developer menyatakan aset diperoleh melalui Google dan dianggap memiliki penggunaan terbuka. URL sumber asli, pemilik hak, nama lisensi spesifik, dan izin redistribusi **belum terdokumentasi**; pencarian Google sendiri bukan bukti lisensi. Nama file aktual berbeda dari nama deskriptif instruksi, sehingga tidak diganti atau diubah. Aplikasi ini bukan website resmi atau layanan production. Emblem footer dipakai dalam konteks demonstrasi dan tidak membuktikan sertifikasi, keanggotaan, atau afiliasi resmi.

| Berkas di `assets/images/` | Fungsi pada theme | Status |
| --- | --- | --- |
| `Modern Construction Team at Work.webp` | Foto hero katalog dengan overlay gelap | Dipakai jika tersedia; gradient fallback |
| `Construction Team Reviewing Tablet.webp` | Ilustrasi umum saat training tidak memiliki featured image, pada kartu, related card, dan detail | Dipakai jika tersedia; placeholder CSS/teks fallback. Bukan dokumentasi training itu |
| `Industrial Worker Using Tablet.webp` | Ilustrasi dekoratif panel pengajuan | Dipakai jika tersedia; fallback teks. Bukan dokumentasi perusahaan |
| `fresh-consultant-logo-white.webp` | Logo header/footer; filter CSS membuatnya gelap pada header terang | Dipakai bila tersedia dan tidak ada custom logo WordPress pada header; nama situs sebagai fallback |
| `ISO 9001_2015 Globe Emblem.webp` | Elemen contoh footer referensi | Dipakai dengan penanda afiliasi belum diverifikasi; **bukan bukti sertifikasi** |
| `Crisp ALPK3 Indonesia Gear Logo.webp` | Elemen contoh footer referensi | Dipakai dengan penanda afiliasi belum diverifikasi; **bukan bukti keanggotaan** |

Nama, alamat, telepon, dan email footer yang terbaca dari screenshot adalah **konten contoh** dalam bentuk teks tanpa tautan komunikasi aktif; kebenarannya sebagai identitas/kontak resmi belum diverifikasi. Developer mengonfirmasi seluruh data kontak dan record pendaftaran pada screenshot dokumentasi sebagai data dummy. Tidak ada URL media sosial, logo ISO 45001, font eksternal, atau aset lain yang ditambahkan.

## Riwayat audit awal Phase 1

Pada 2026-12-08 (Asia/Makassar), tiga gambar yang tersedia dibuka dan diperiksa visual. Inventaris workspace rekursif belum menemukan aset implementasi terpisah. Referensi lokal tidak boleh dipublikasikan tanpa izin.

| Path aktual | Ukuran byte | Isi visual |
| --- | ---: | --- |
| `references/Design1.1.png` | 5.783.414 | Katalog desktop: foto hero/header, filter, dua grid 12 kartu dengan pagination independen, footer bersama |
| `references/Design1.2.png` | 2.267.772 | Detail desktop: foto pekerja, banner sertifikat, strip metadata, navigasi section, kurikulum/daftar, quick form, jadwal, related card |
| `references/Design1.3.png` | 1.015.045 | Pengajuan desktop: panel pekerja/dekorasi biru, form tahap pertama, indikator tiga tahap, header/footer bersama |

AGENTS.md dan dokumen perencanaan kemudian memakai nama PNG yang benar; file referensi tidak diganti nama. Screenshot adalah referensi visual, bukan aset logo/foto/ikon mandiri atau pengganti implementasi HTML/CSS. Pada 2026-12-08 developer mengonfirmasi belum ada aset tambahan; enam WebP baru disediakan kemudian pada Phase 8.

### Aset/spesifikasi yang belum ada pada audit awal

| Item | Bukti dan dampak |
| --- | --- |
| Logo Fresh Consultant biru/putih | Hanya terlihat dalam screenshot; file logo reusable berizin belum ada |
| Foto hero katalog | Sepasang pekerja terlihat di Design1.1; foto sumber belum ada |
| Foto detail/kartu | Pekerja konstruksi terlihat di Design1.2/kartu; sumber belum ada |
| Cutout pekerja pengajuan | Terlihat di Design1.3; sumber transparan belum ada |
| Badge ALPK3/ISO | Footer memuat ALPK3 Indonesia, ISO 9001:2015 dan ISO 45001:2018; file serta izin belum ada |
| Ikon/dekorasi | Search, chevron, kalender, lokasi, kontak/sosial, dan lengkungan terlihat; sumber belum ada |
| Font dan token desain | Spesifikasi tipografi/lisensi font tidak diberikan; keluarga font persis tidak dapat dipastikan visual |
| Layout mobile/tablet dan tahap 2–3 | Tidak ada file referensi tambahan |
| Copy/data training dan URL tujuan | Screenshot berisi contoh; dataset terstruktur dan tujuan sosial/navigasi terkonfirmasi belum diberikan saat itu |

### Strategi pengganti pada rencana awal

1. Kebijakan awal yang disetujui: logo teks, placeholder netral, ikon antarmuka SVG inline, gradient/dekorasi CSS, dan system fonts. Ini usulan pengganti saat itu, bukan inventaris aset akhir.
2. Jangan mencari atau mengunduh aset eksternal pada tahap awal. Visual utama boleh diganti ketika UI refinement jika waktu dan izin jelas. Jangan membuat logo atau klaim sertifikasi tak terverifikasi; taxonomy sertifikasi tidak membuktikan akreditasi atau mengizinkan badge.
3. Jangan crop/mengemas ulang logo atau foto screenshot untuk distribusi tanpa izin; jangan memakai screenshot utuh sebagai halaman.
4. Catat setiap pengganti beserta sumber URL/file, penulis, lisensi dan kewajiban atribusi, tanggal unduh, modifikasi, serta tujuan. Lisensi tidak diketahui tetap unresolved.
5. Saat gambar final ditambahkan, gunakan turunan responsif dan alt text yang bermakna. Pisahkan referensi lokal dari aset distribusi.

## Register provenance dan lisensi saat ini

| Aset | Sumber | Lisensi/izin | Pemakaian |
| --- | --- | --- | --- |
| Tiga PNG referensi | Folder lokal dari developer; pencipta/sumber asli belum diberikan | Izin publikasi belum diberikan; analisis lokal saja | Pemeriksaan visual |
| `Modern Construction Team at Work.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik dan hak redistribusi belum terdokumentasi | Hero katalog; gradient fallback |
| `Construction Team Reviewing Tablet.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik dan hak redistribusi belum terdokumentasi | Gambar default kartu/related/detail; placeholder fallback |
| `Industrial Worker Using Tablet.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik dan hak redistribusi belum terdokumentasi | Panel pengajuan; teks fallback |
| `fresh-consultant-logo-white.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik, hak redistribusi, dan identitas brand belum terdokumentasi | Header/footer; custom logo diprioritaskan di header; teks fallback |
| `ISO 9001_2015 Globe Emblem.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik, hak redistribusi, dan afiliasi belum terdokumentasi | Emblem demonstrasi footer; bukan bukti sertifikasi |
| `Crisp ALPK3 Indonesia Gear Logo.webp` | Developer; menurut developer diperoleh melalui Google, URL asli belum dicatat | Lisensi spesifik, hak redistribusi, dan afiliasi belum terdokumentasi | Emblem demonstrasi footer; bukan bukti keanggotaan |
| Placeholder, SVG inline, gradient, bentuk CSS | Implementasi lokal theme | Tanpa paket ikon/gambar eksternal | Fallback/antarmuka |
| System fonts | Font sistem/browser | Tidak mengunduh font eksternal | Tipografi |

Tidak ada aset tambahan yang diunduh pada Step 8.8 atau Step 10.3. Sebelum distribusi publik, developer perlu memastikan URL sumber dan izin redistribusi tiap WebP serta kebenaran klaim identitas, sertifikasi, atau afiliasi bila aplikasi kelak dipakai di luar demonstrasi. Konfirmasi data dummy tidak menyelesaikan verifikasi hak aset. Uji visual/fungsi Phase 8 juga tidak menyelesaikan verifikasi tersebut.
