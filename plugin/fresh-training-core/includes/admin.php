<?php

/**
 * Training administration and business rules.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_validate_training_certification($prepared_post, $request)
{
    // Determine the current post.
    $post_id = isset($prepared_post->ID)
        ? (int) $prepared_post->ID
        : 0;

    // Determine the intended post status.
    $status = $prepared_post->post_status
        ?? ($post_id ? get_post_status($post_id) : 'draft');

    // Get submitted certification terms.
    if ($request->has_param('training_certification')) {

        $term_ids = $request->get_param(
            'training_certification'
        );
    } elseif ($post_id) {

        $term_ids = wp_get_object_terms(
            $post_id,
            'training_certification',
            ['fields' => 'ids']
        );

        if (is_wp_error($term_ids)) {
            return $term_ids;
        }
    } else {
        $term_ids = [];
    }

    $term_ids = array_unique(
        array_map('absint', (array) $term_ids)
    );

    // Prevent multiple certification statuses.
    if (count($term_ids) > 1) {
        return new WP_Error(
            'fc_multiple_certifications',
            'Pilih hanya satu status sertifikasi.',
            ['status' => 400]
        );
    }

    // Require certification before publication.
    if (
        in_array($status, ['publish', 'future'], true) &&
        count($term_ids) !== 1
    ) {
        return new WP_Error(
            'fc_certification_required',
            'Status sertifikasi wajib dipilih.',
            ['status' => 400]
        );
    }

    // Validate allowed certification terms.
    foreach ($term_ids as $term_id) {

        $term = get_term(
            $term_id,
            'training_certification'
        );

        if (
            !$term ||
            is_wp_error($term) ||
            !in_array(
                $term->slug,
                ['sertifikasi', 'nonsertifikasi'],
                true
            )
        ) {
            return new WP_Error(
                'fc_invalid_certification',
                'Status sertifikasi tidak valid.',
                ['status' => 400]
            );
        }
    }

    return $prepared_post;
}

add_filter(
    'rest_pre_insert_training',
    'fc_validate_training_certification',
    10,
    2
);
