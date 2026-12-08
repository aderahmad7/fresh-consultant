<?php
/**
 * Fictional training records for local demonstration only.
 *
 * @return array<int, array<string, mixed>>
 */

$items = [
    ['Keselamatan Kerja di Ketinggian', 'k3-konstruksi', 'Tatap Muka (Offline)', 'Yogyakarta', 'sertifikasi'],
    ['Pengawasan K3 Proyek Konstruksi', 'k3-konstruksi', 'Online', 'Jakarta', 'sertifikasi'],
    ['Operator Perancah Dasar', 'k3-konstruksi', 'Tatap Muka (Offline)', 'Bandung', 'sertifikasi'],
    ['Manajemen Risiko K3 Industri', 'k3-industri', 'Hybrid', 'Surabaya', 'sertifikasi'],
    ['Petugas P3K di Tempat Kerja', 'k3-industri', 'Tatap Muka (Offline)', 'Yogyakarta', 'sertifikasi'],
    ['Keselamatan Pengoperasian Forklift', 'k3-industri', 'Tatap Muka (Offline)', 'Jakarta', 'sertifikasi'],
    ['Audit Internal Sistem K3', 'manajemen-k3', 'Online', 'Bandung', 'sertifikasi'],
    ['Investigasi Insiden Kerja', 'manajemen-k3', 'Hybrid', 'Surabaya', 'sertifikasi'],
    ['Pengendalian Bahaya Bahan Kimia', 'manajemen-k3', 'Tatap Muka (Offline)', 'Yogyakarta', 'sertifikasi'],
    ['Tanggap Darurat Kebakaran', 'tanggap-darurat', 'Tatap Muka (Offline)', 'Jakarta', 'sertifikasi'],
    ['Koordinasi Evakuasi Gedung', 'tanggap-darurat', 'Hybrid', 'Bandung', 'sertifikasi'],
    ['Penanganan Keadaan Darurat Industri', 'tanggap-darurat', 'Online', 'Surabaya', 'sertifikasi'],
    ['Pengenalan Keselamatan Kerja di Ketinggian', 'k3-konstruksi', 'Online', 'Yogyakarta', 'nonsertifikasi'],
    ['Praktik Inspeksi Perancah', 'k3-konstruksi', 'Tatap Muka (Offline)', 'Jakarta', 'nonsertifikasi'],
    ['Briefing Keselamatan Proyek', 'k3-konstruksi', 'Hybrid', 'Bandung', 'nonsertifikasi'],
    ['Dasar Identifikasi Bahaya Kerja', 'k3-industri', 'Online', 'Surabaya', 'nonsertifikasi'],
    ['Ergonomi untuk Tim Operasional', 'k3-industri', 'Hybrid', 'Yogyakarta', 'nonsertifikasi'],
    ['Penggunaan Alat Pelindung Diri', 'k3-industri', 'Tatap Muka (Offline)', 'Jakarta', 'nonsertifikasi'],
    ['Penyusunan Matriks Risiko', 'manajemen-k3', 'Online', 'Bandung', 'nonsertifikasi'],
    ['Pelaporan Insiden dan Hampir Celaka', 'manajemen-k3', 'Hybrid', 'Surabaya', 'nonsertifikasi'],
    ['Komunikasi Budaya Keselamatan', 'manajemen-k3', 'Tatap Muka (Offline)', 'Yogyakarta', 'nonsertifikasi'],
    ['Simulasi Evakuasi Kantor', 'tanggap-darurat', 'Tatap Muka (Offline)', 'Jakarta', 'nonsertifikasi'],
    ['Pengenalan Peralatan Pemadam Api', 'tanggap-darurat', 'Hybrid', 'Bandung', 'nonsertifikasi'],
    ['Penyusunan Rencana Tanggap Darurat', 'tanggap-darurat', 'Online', 'Surabaya', 'nonsertifikasi'],
    ['Koordinator Keselamatan Area Produksi', 'k3-industri', 'Tatap Muka (Offline)', 'Yogyakarta', 'sertifikasi'],
    ['Analisis Risiko Pekerjaan Lapangan', 'manajemen-k3', 'Online', 'Jakarta', 'nonsertifikasi'],
];

$categories = [
    'k3-konstruksi' => 'K3 Konstruksi',
    'k3-industri' => 'K3 Industri',
    'manajemen-k3' => 'Manajemen K3',
    'tanggap-darurat' => 'Tanggap Darurat',
];

$trainings = [];
foreach ($items as $index => [$topic, $category_slug, $method, $location, $certification]) {
    $start_date = (new DateTimeImmutable('2027-02-03'))->modify('+' . $index . ' days');
    $end_date = $start_date->modify('+1 day');
    $start = $start_date->format('Y-m-d');
    $end = $end_date->format('Y-m-d');
    $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $start_label = $start_date->format('j') . ' ' . $months[(int) $start_date->format('n')] . ' ' . $start_date->format('Y');
    $end_label = $end_date->format('j') . ' ' . $months[(int) $end_date->format('n')] . ' ' . $end_date->format('Y');
    $title = ($certification === 'sertifikasi' ? 'Program Sertifikasi: ' : 'Lokakarya: ') . $topic;
    $venue = $method === 'Online' ? 'Ruang kelas virtual' : 'Ruang pelatihan (detail menyusul)';
    $trainings[] = [
        'demo_id' => sprintf('fc-demo-training-%02d', $index + 1),
        'title' => $title,
        'content' => 'Program contoh ini membahas ' . strtolower($topic) . ' melalui penjelasan konsep, studi kasus, dan latihan terarah. Materi, tanggal, dan lokasi berikut hanya data demonstrasi; bukan jadwal atau informasi sertifikasi resmi.',
        'excerpt' => 'Pelatihan contoh tentang ' . strtolower($topic) . ' untuk pengujian katalog Fresh Consultant.',
        'terms' => [
            'training_category' => ['slug' => $category_slug, 'name' => $categories[$category_slug]],
            'training_method' => ['slug' => ['Online' => 'online', 'Tatap Muka (Offline)' => 'offline', 'Hybrid' => 'hybrid'][$method], 'name' => $method],
            'training_certification' => ['slug' => $certification, 'name' => $certification === 'sertifikasi' ? 'Sertifikasi' : 'Nonsertifikasi'],
            'training_location' => ['slug' => sanitize_title($location), 'name' => $location],
        ],
        'meta' => [
            'training_start_date' => $start,
            'training_end_date' => $end,
            'training_certificate' => $certification === 'sertifikasi' ? 'Status sertifikasi hanya untuk demonstrasi; jenis sertifikat belum diverifikasi.' : 'Tidak ada sertifikasi resmi yang diklaim.',
            'training_curriculum' => "Dasar dan konteks\nPengenalan " . strtolower($topic) . "\nIdentifikasi risiko\n\nPenerapan\nStudi kasus\nLatihan dan evaluasi",
            'training_requirements' => "Peserta memahami tugas kerja terkait\nMembawa perangkat catatan pribadi",
            'training_facilities' => "Materi digital contoh\nSesi diskusi",
            'training_learning_methods' => "Pemaparan materi\nStudi kasus\nDiskusi kelompok",
            'training_schedules' => $start_label . ' - ' . $end_label . ' | ' . $venue . ' | ' . $location,
        ],
    ];
}

return $trainings;

