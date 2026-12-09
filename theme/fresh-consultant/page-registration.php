<?php

/**
 * Template Name: Training Request
 *
 * Registration interface preview. Processing is implemented in a later phase.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

get_header();
?>

<main class="registration-page" id="main-content">
    <div class="fc-container">
        <?php while (have_posts()) : the_post(); ?>
            <article class="registration-page__shell">
                <div class="registration-page__intro">
                    <div class="registration-page__intro-copy">
                        <h1>Pengajuan Pelatihan</h1>
                        <p>Sampaikan kebutuhan pelatihan Anda melalui formulir ini setelah layanan pengajuan online tersedia.</p>
                    </div>
                    <div class="registration-page__decoration" aria-hidden="true"></div>
                    <p class="registration-page__visual-note">Ilustrasi pelatihan belum tersedia.</p>
                </div>

                <div class="registration-page__content">
                    <h2>Ajukan kebutuhan pelatihan Anda</h2>
                    <p class="registration-page__preview-note" id="registration-preview-note">Pratinjau tampilan formulir. Semua kolom dan tombol belum aktif; data tidak dapat dikirim.</p>

                    <ol class="registration-page__steps" aria-label="Tahapan pengajuan">
                        <li class="registration-page__step is-current" aria-current="step">
                            <span class="registration-page__step-bar" aria-hidden="true"></span>
                            <span class="registration-page__step-label">1. Kebutuhan Pelatihan</span>
                        </li>
                        <li class="registration-page__step">
                            <span class="registration-page__step-bar" aria-hidden="true"></span>
                            <span class="registration-page__step-label">2. Informasi Kontak</span>
                        </li>
                        <li class="registration-page__step">
                            <span class="registration-page__step-bar" aria-hidden="true"></span>
                            <span class="registration-page__step-label">3. Konfirmasi</span>
                        </li>
                    </ol>

                    <p class="registration-page__step-summary">Langkah 1 dari 3 <span>Kebutuhan Pelatihan</span></p>

                    <form class="registration-page__form" method="post" aria-describedby="registration-preview-note">
                        <fieldset class="registration-page__panel" disabled>
                            <legend>Informasi Pelatihan</legend>
                            <div class="registration-page__field-grid">
                                <div class="registration-page__field">
                                    <label for="registration-training-title">Judul Pelatihan <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input
                                        id="registration-training-title"
                                        name="training_title"
                                        type="text"
                                        placeholder="Masukkan judul pelatihan"
                                        autocomplete="off"
                                        required>
                                </div>
                                <div class="registration-page__field">
                                    <label for="registration-participant-count">Jumlah Peserta <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input id="registration-participant-count" name="participant_count" type="number" min="1" step="1" placeholder="Contoh: 10 peserta" inputmode="numeric" required>
                                </div>
                                <div class="registration-page__field registration-page__field--wide">
                                    <label for="registration-company-name">Nama Perusahaan <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input id="registration-company-name" name="company_name" type="text" placeholder="Masukkan nama perusahaan" autocomplete="organization" required>
                                </div>
                            </div>
                            <div class="registration-page__actions registration-page__actions--end">
                                <button class="fc-button" type="button">Selanjutnya <span aria-hidden="true">→</span></button>
                            </div>
                        </fieldset>

                        <fieldset class="registration-page__panel" disabled hidden>
                            <legend>Informasi Kontak</legend>
                            <div class="registration-page__field-grid">
                                <div class="registration-page__field">
                                    <label for="registration-contact-name">Nama Lengkap <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input id="registration-contact-name" name="contact_name" type="text" autocomplete="name" required>
                                </div>
                                <div class="registration-page__field">
                                    <label for="registration-contact-email">Email <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input id="registration-contact-email" name="contact_email" type="email" autocomplete="email" required>
                                </div>
                                <div class="registration-page__field">
                                    <label for="registration-contact-phone">No. HP <span class="registration-page__required" aria-hidden="true">*</span></label>
                                    <input id="registration-contact-phone" name="contact_phone" type="tel" autocomplete="tel" required>
                                </div>
                                <div class="registration-page__field registration-page__field--wide">
                                    <label for="registration-message">Pesan <span class="registration-page__optional">(opsional)</span></label>
                                    <textarea id="registration-message" name="message" rows="4"></textarea>
                                </div>
                            </div>
                            <div class="registration-page__actions">
                                <button class="fc-button fc-button--outline" type="button">Sebelumnya</button>
                                <button class="fc-button" type="button">Selanjutnya</button>
                            </div>
                        </fieldset>

                        <fieldset class="registration-page__panel" disabled hidden>
                            <legend>Konfirmasi Pengajuan</legend>
                            <p>Ringkasan data akan ditampilkan di sini setelah alur pengajuan diaktifkan. Periksa informasi sebelum mengirim.</p>
                            <dl class="registration-page__confirmation">
                                <div>
                                    <dt>Pelatihan</dt>
                                    <dd>Belum diisi</dd>
                                </div>
                                <div>
                                    <dt>Jumlah peserta</dt>
                                    <dd>Belum diisi</dd>
                                </div>
                                <div>
                                    <dt>Perusahaan</dt>
                                    <dd>Belum diisi</dd>
                                </div>
                                <div>
                                    <dt>Kontak</dt>
                                    <dd>Belum diisi</dd>
                                </div>
                            </dl>
                            <div class="registration-page__actions">
                                <button class="fc-button fc-button--outline" type="button">Sebelumnya</button>
                                <button class="fc-button" type="button">Kirim Pengajuan</button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
