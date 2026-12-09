<?php

/**
 * Template Name: Training Request
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

$request_page = get_queried_object();
$request_available = function_exists('fc_registration_take_flash')
    && function_exists('fc_handle_training_request')
    && $request_page instanceof WP_Post
    && $request_page->post_type === 'page'
    && $request_page->post_status === 'publish'
    && $request_page->post_password === ''
    && !is_preview();

$request_feedback = null;

if ($request_available) {
    // Halaman aktif memuat nonce dan dapat menampilkan input sebelumnya.
    nocache_headers();
    $request_feedback = fc_registration_take_flash('training_request');
}

$request_old = $request_feedback['old'] ?? [];
$request_submission_token = !empty($request_old['fc_submission_token']) ? $request_old['fc_submission_token'] : wp_generate_uuid4();
$worker_image = '/assets/images/Industrial Worker Using Tablet.webp';
$has_worker_image = is_file(get_theme_file_path($worker_image));

get_header();
?>

<main class="registration-page" id="main-content">
    <div class="fc-container">
        <?php while (have_posts()) : the_post(); ?>
            <article class="registration-page__shell">
                <div class="registration-page__intro">
                    <div class="registration-page__intro-copy">
                        <h1>Pengajuan Pelatihan</h1>
                        <p>Sampaikan kebutuhan pelatihan Anda melalui formulir berikut.</p>
                    </div>
                    <div class="registration-page__decoration" aria-hidden="true"></div>
                    <?php if ($has_worker_image) : ?>
                        <img class="registration-page__worker" src="<?php echo esc_url(get_theme_file_uri($worker_image)); ?>" width="1110" height="1417" alt="" loading="eager" fetchpriority="high" decoding="async">
                    <?php else : ?>
                        <p class="registration-page__visual-note">Ilustrasi pelatihan belum tersedia.</p>
                    <?php endif; ?>
                </div>

                <div class="registration-page__content">
                    <h2>Ajukan kebutuhan pelatihan Anda</h2>

                    <?php if (!$request_available) : ?>
                        <p class="registration-page__unavailable">Pengajuan pelatihan online belum tersedia. Silakan coba lagi nanti.</p>
                    <?php else : ?>
                        <?php if ($request_feedback) : ?>
                            <?php $is_success = ($request_feedback['status'] ?? '') === 'success'; ?>
                            <div class="registration-page__feedback <?php echo $is_success ? 'is-success' : 'is-error'; ?>" role="<?php echo $is_success ? 'status' : 'alert'; ?>" data-registration-notice>
                                <div class="registration-page__feedback-content">
                                    <p><?php echo esc_html($request_feedback['message'] ?? ''); ?></p>
                                    <?php if (!$is_success && !empty($request_feedback['errors'])) : ?>
                                        <ul>
                                            <?php foreach ($request_feedback['errors'] as $error) : ?>
                                                <li><?php echo esc_html($error); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="registration-page__dismiss" aria-label="Tutup notifikasi" data-registration-dismiss hidden>&times;</button>
                            </div>
                        <?php endif; ?>

                        <ol class="registration-page__steps" aria-label="Tahapan pengajuan" data-registration-steps hidden>
                            <li class="registration-page__step is-current" aria-current="step"><span class="registration-page__step-bar" aria-hidden="true"></span><span class="registration-page__step-label">1. Kebutuhan Pelatihan</span></li>
                            <li class="registration-page__step"><span class="registration-page__step-bar" aria-hidden="true"></span><span class="registration-page__step-label">2. Informasi Kontak</span></li>
                            <li class="registration-page__step"><span class="registration-page__step-bar" aria-hidden="true"></span><span class="registration-page__step-label">3. Konfirmasi</span></li>
                        </ol>
                        <p class="registration-page__step-summary" aria-live="polite" data-registration-step-summary hidden>Langkah 1 dari 3 <span>Kebutuhan Pelatihan</span></p>

                        <form id="registration-form" class="registration-page__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-registration-form data-registration-submit-once>
                            <input type="hidden" name="action" value="fc_submit_training_request">
                            <input type="hidden" name="fc_submission_token" value="<?php echo esc_attr($request_submission_token); ?>">
                            <?php wp_nonce_field('fc_submit_training_request', '_fc_nonce', false); ?>

                            <fieldset class="registration-page__panel" data-registration-panel>
                                <legend>Informasi Pelatihan</legend>
                                <div class="registration-page__field-grid">
                                    <div class="registration-page__field">
                                        <label for="registration-training-title">Judul Pelatihan <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-training-title" name="training_title" type="text" maxlength="200" value="<?php echo esc_attr($request_old['training_title'] ?? ''); ?>" placeholder="Masukkan judul pelatihan" autocomplete="off" required>
                                    </div>
                                    <div class="registration-page__field">
                                        <label for="registration-participant-count">Jumlah Peserta <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-participant-count" name="participant_count" type="number" min="1" max="10000" step="1" value="<?php echo esc_attr($request_old['participant_count'] ?? ''); ?>" placeholder="Contoh: 10 peserta" inputmode="numeric" required>
                                    </div>
                                    <div class="registration-page__field registration-page__field--wide">
                                        <label for="registration-company-name">Nama Perusahaan <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-company-name" name="company_name" type="text" maxlength="200" value="<?php echo esc_attr($request_old['company_name'] ?? ''); ?>" placeholder="Masukkan nama perusahaan" autocomplete="organization" required>
                                    </div>
                                </div>
                                <div class="registration-page__actions registration-page__actions--end" data-registration-actions hidden>
                                    <button class="fc-button" type="button" data-registration-next>Selanjutnya <span aria-hidden="true">→</span></button>
                                </div>
                            </fieldset>

                            <fieldset class="registration-page__panel" data-registration-panel>
                                <legend>Informasi Kontak</legend>
                                <div class="registration-page__field-grid">
                                    <div class="registration-page__field">
                                        <label for="registration-contact-name">Nama Lengkap <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-contact-name" name="contact_name" type="text" maxlength="200" value="<?php echo esc_attr($request_old['contact_name'] ?? ''); ?>" autocomplete="name" required>
                                    </div>
                                    <div class="registration-page__field">
                                        <label for="registration-contact-email">Email <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-contact-email" name="contact_email" type="email" maxlength="254" value="<?php echo esc_attr($request_old['contact_email'] ?? ''); ?>" autocomplete="email" required>
                                    </div>
                                    <div class="registration-page__field">
                                        <label for="registration-contact-phone">No. HP <span class="registration-page__required" aria-hidden="true">*</span></label>
                                        <input id="registration-contact-phone" name="contact_phone" type="tel" maxlength="40" value="<?php echo esc_attr($request_old['contact_phone'] ?? ''); ?>" autocomplete="tel" required>
                                    </div>
                                    <div class="registration-page__field registration-page__field--wide">
                                        <label for="registration-message">Pesan <span class="registration-page__optional">(opsional)</span></label>
                                        <textarea id="registration-message" name="message" rows="4" maxlength="2000"><?php echo esc_textarea($request_old['message'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="registration-page__actions">
                                    <button class="fc-button fc-button--outline" type="button" data-registration-back hidden>Sebelumnya</button>
                                    <button class="fc-button" type="button" data-registration-next hidden>Selanjutnya</button>
                                    <button class="fc-button" type="submit" data-registration-fallback-submit>Kirim Pengajuan</button>
                                </div>
                            </fieldset>

                            <fieldset class="registration-page__panel" data-registration-panel hidden>
                                <legend>Konfirmasi Pengajuan</legend>
                                <p>Periksa kembali informasi berikut sebelum mengirim pengajuan.</p>
                                <dl class="registration-page__confirmation">
                                    <div><dt>Pelatihan</dt><dd data-registration-summary="training_title"></dd></div>
                                    <div><dt>Jumlah peserta</dt><dd data-registration-summary="participant_count"></dd></div>
                                    <div><dt>Perusahaan</dt><dd data-registration-summary="company_name"></dd></div>
                                    <div><dt>Nama kontak</dt><dd data-registration-summary="contact_name"></dd></div>
                                    <div><dt>Email</dt><dd data-registration-summary="contact_email"></dd></div>
                                    <div><dt>No. HP</dt><dd data-registration-summary="contact_phone"></dd></div>
                                    <div><dt>Pesan</dt><dd data-registration-summary="message"></dd></div>
                                </dl>
                                <div class="registration-page__actions">
                                    <button class="fc-button fc-button--outline" type="button" data-registration-back>Sebelumnya</button>
                                    <button class="fc-button" type="submit">Kirim Pengajuan</button>
                                </div>
                            </fieldset>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
