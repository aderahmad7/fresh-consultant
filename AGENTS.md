# AGENTS.md

## 1. Konteks Project

Project ini merupakan technical take-home test untuk posisi Fullstack Website Developer di PT Arena Wisata Mandiri.

Tujuan project adalah membangun custom WordPress theme yang fungsional dan responsif berdasarkan tiga desain referensi Fresh Consultant.

Target pengerjaan adalah satu hari, dengan pendekatan learning by doing dan AI-assisted development.

## 2. Komunikasi

- Gunakan bahasa Indonesia dalam seluruh komunikasi, penjelasan, diskusi, dan code review dengan developer.
- Gunakan terminologi teknis bahasa Inggris jika diperlukan.
- Gunakan bahasa Inggris untuk nama variabel, fungsi, class, file, folder, dan Git commit messages.
- Gunakan bahasa Indonesia yang natural untuk dokumentasi repository, sesuai keputusan developer pada Phase 10 Step 10.1; istilah teknis bahasa Inggris tetap boleh dipakai.
- Jelaskan konsep baru secara ringkas, jelas, dan praktis.
- Jangan memberikan penjelasan teori yang tidak relevan dengan tahap pengerjaan.

## 3. Stack Teknis

- WordPress.
- Custom Classic Theme from Scratch.
- Custom companion plugin: directory `fresh-training-core`, main file `fresh-training-core.php`.
- PHP.
- HTML5.
- Native CSS.
- CSS Grid dan Flexbox.
- Vanilla JavaScript.
- MySQL atau MariaDB melalui WordPress.
- Custom Post Type, Taxonomy, dan Post Meta.
- Native WordPress Meta Box.
- WP_Query.
- WordPress Admin Post API.
- LocalWP.
- Git dan GitHub.

Jangan menambahkan framework, dependency, page builder, atau plugin pihak ketiga tanpa persetujuan developer.

## 4. Prinsip Pengembangan

- Prioritaskan implementasi sederhana, fungsional, dan mudah dipahami.
- Hindari overengineering dan scope creep.
- Gunakan reusable components apabila relevan.
- Ikuti konvensi pengembangan WordPress.
- Pisahkan presentation logic dan application logic.
- Jangan memodifikasi WordPress Core.
- Jangan mengubah requirement atau arsitektur secara sepihak.
- Jangan melakukan perubahan di luar scope tugas yang sedang diberikan.
- Periksa file yang sudah ada sebelum membuat atau mengubah kode.
- Pertahankan perubahan manual developer.

## 5. Tanggung Jawab Developer dan AI

Target pembagian kontribusi developer 60% dan AI 40% adalah pedoman perencanaan tanggung jawab pada awal project, bukan pengukuran kontribusi aktual, jumlah baris kode, atau persentase hasil akhir. Atribusi pekerjaan aktual dicatat di `docs/AI-USAGE.md`.

### Tanggung Jawab Developer

Developer bertanggung jawab utama atas:

- Environment setup.
- Git dan repository management.
- WordPress theme foundation.
- Custom companion plugin.
- Custom Post Type dan Taxonomy.
- Post Meta dan Meta Box.
- Database management.
- WP_Query dan backend filtering.
- Backend form handling.
- Server-side validation.
- Security implementation.
- Integrasi frontend dengan data WordPress.
- Testing, debugging, dan final submission.

Komponen frontend yang awalnya menjadi tanggung jawab developer:

- Header dan navbar.
- Training card.
- Curriculum accordion (rencana tanggung jawab awal; implementasi native pada Phase 5 dikerjakan Codex, sebagaimana dicatat di `docs/AI-USAGE.md`).

### Tanggung Jawab AI

AI bertanggung jawab utama untuk membantu:

- Requirement analysis.
- System design.
- UI dan design reference analysis.
- HTML layout.
- CSS styling.
- Responsive design.
- Frontend interaction.
- Animasi dan transisi.
- Documentation.
- Code review.
- Saran debugging.

## 6. Mode Kolaborasi

### Mode Implementasi Manual

- Berperan sebagai tutor dan technical advisor.
- Jelaskan tujuan, konsep, langkah implementasi, dan file yang relevan.
- Berikan contoh atau potongan kode apabila diminta.
- Jangan langsung membuat atau mengubah source code.
- Biarkan developer melakukan implementasi sendiri.

### Mode Implementasi dengan Bantuan AI

- Boleh membuat dan mengubah file sesuai scope yang diberikan.
- Pertahankan struktur dan konvensi project.
- Jangan mengubah komponen milik developer tanpa izin.
- Setelah implementasi, jelaskan file yang berubah, alasan perubahan, dan cara pengujiannya.

### Mode Implementasi Kolaboratif

- Bantu sebagian implementasi sesuai pembagian tugas.
- Jelaskan bagian yang perlu dilanjutkan atau diintegrasikan oleh developer.
- Jangan mengambil alih seluruh pekerjaan.

### Mode Code Review

- Periksa kode tanpa mengubah file secara langsung.
- Identifikasi bug, security issues, maintainability issues, dan potensi regression.
- Berikan rekomendasi perbaikan berdasarkan tingkat prioritas.

Jika mode tidak disebutkan dan tugas memerlukan perubahan source code, gunakan Manual Implementation Mode sebagai default.

## 7. Persyaratan Keamanan

- Validasi dan sanitasi seluruh input yang relevan.
- Gunakan contextual output escaping.
- Gunakan WordPress nonce pada form yang memerlukan verifikasi request.
- Gunakan WordPress Data API atau prepared statements.
- Lindungi data pendaftaran dari akses publik.
- Terapkan capability checks pada operasi administrator.
- Jangan menyimpan credentials atau data pribadi dalam repository.

## 8. Referensi Desain

Referensi utama berada pada folder `references/`.

- `Design1.1.png`: Training Catalog.
- `Design1.2.png`: Training Detail.
- `Design1.3.png`: Training Registration.

Periksa desain sebelum melakukan implementasi frontend.

Jangan mengarang aset yang tidak tersedia atau menggunakan screenshot halaman utuh sebagai pengganti implementasi HTML dan CSS.

Dokumentasikan penggunaan aset pengganti dan sumbernya.

Kebijakan awal Phase 1: saat itu developer mengonfirmasi hanya tiga PNG referensi tersedia; pengganti yang direncanakan adalah text-based logo, placeholder netral, SVG inline, gradient/bentuk CSS, dan system fonts. Pada Phase 8 developer menyediakan enam WebP untuk theme. Pada Step 10.3 developer menyatakan aset diperoleh melalui Google dan dianggap terbuka, tetapi URL sumber dan lisensi/hak redistribusi spesifik belum terdokumentasi; lihat `docs/ASSET-AUDIT.md`. Pada pembaruan akhir Step 10.4 tersedia 27 screenshot implementasi untuk dokumentasi (6 preview dan 21 panduan); developer mengonfirmasi data kontak dan pendaftarannya sebagai data dummy. Jangan mengunduh aset eksternal tanpa arahan, membuat klaim sertifikasi yang tidak terverifikasi, atau mengubah nama gambar referensi.

Folder references bersifat lokal dan tidak boleh dipublikasikan tanpa izin.

## 9. Alur Kerja Git

- Jangan melakukan commit, push, reset, atau perubahan Git lainnya tanpa instruksi eksplisit developer.
- Developer memegang kendali atas version control.
- Boleh memberikan rekomendasi commit message.
- Jangan membuat riwayat commit yang tidak mencerminkan pekerjaan aktual.

## 10. Dokumentasi dan Pengungkapan Penggunaan AI

- Gunakan folder `docs/` untuk dokumentasi teknis.
- Catat kontribusi AI yang benar-benar dilakukan dalam `docs/AI-USAGE.md`.
- Bedakan AI-generated implementation, AI-assisted guidance, manual implementation, dan manual correction.
- Jangan mengklaim developer telah melakukan review, pengujian, atau perbaikan jika belum dikonfirmasi.
- Jangan mengklaim pengujian berhasil apabila tidak benar-benar dijalankan.

## 11. Alur Pengembangan

Ikuti fase pengembangan berikut:

1. Requirement Analysis and System Design.
2. Development Environment and Git Setup.
3. Custom Theme Foundation.
4. Data Model and Admin Management.
5. Frontend and Page Implementation.
6. Search, Filtering and Pagination.
7. Registration System.
8. Responsive Design and UI Refinement.
9. Quality Assurance and Bug Fixing.
10. Documentation and Final Submission.

Jangan melanjutkan ke fase berikutnya tanpa arahan developer.

Phase 1 planning telah reviewed berdasarkan konfirmasi developer pada 2026-12-08. Keputusan yang disetujui: Classic Theme dan companion plugin; CPT `training` dan `fc_registration`; empat training taxonomies; satu status sertifikasi per training; native Meta Box dengan textarea sederhana dan format metadata yang dirancang; query helpers pada companion plugin; independent pagination; related training maksimal tiga berdasarkan kategori; general registration dengan `training_id` opsional; private registration storage; serta form validation dan security requirements pada `docs/ARCHITECTURE.md`. Prioritaskan core user flows sebelum edge cases dan fitur tambahan. Status reviewed bukan hasil acceptance test aplikasi. Planning siap untuk Phase 2, tetapi environment belum diverifikasi dan pelaksanaannya menunggu arahan developer.

Pembaruan status 2026-12-10: Catatan Phase 1 di atas merupakan riwayat saat itu. Rencana general registration dengan `training_id` opsional kemudian diganti menjadi dua alur: enrollment untuk pelatihan yang tersedia dan training request untuk kebutuhan baru tanpa pembuatan post `training` otomatis. Phase 1–9 telah selesai menurut konfirmasi developer; rincian uji dan batasannya ada pada `docs/QA-REPORT.md`. Bahasa dokumentasi dan komentar diseragamkan pada Step 10.1; README, User Guide, 27 screenshot, dan dua ZIP instalasi tersedia sampai pembaruan akhir Step 10.4. Developer mengonfirmasi instalasi final melalui penyalinan folder dan fungsi website/kedua form, lalu pemasangan ulang melalui upload ZIP berhasil di environment final yang sama. Panduan menekankan plugin dan theme harus aktif sebelum membuat Page. Master acceptance masih menyisakan butir pending; submission belum dikonfirmasi. Status Git aktual harus diperiksa sebelum menyatakan pekerjaan telah di-commit atau di-push.

## 12. Format Respons

Setelah menyelesaikan tugas, berikan ringkasan dalam bahasa Indonesia yang mencakup:

1. Tujuan pekerjaan.
2. Pekerjaan yang dilakukan.
3. File yang dibuat atau diubah.
4. Keputusan dan asumsi teknis.
5. Hasil pengujian, jika dilakukan.
6. Hal yang perlu diperiksa developer.
7. Rekomendasi langkah berikutnya.

Jangan menyembunyikan keterbatasan, kegagalan pengujian, atau masalah yang belum terselesaikan.
