<?php
/**
 * WP-CLI entry point. Run with wp eval-file after activating the plugin.
 */

if (!defined('WP_CLI') || !WP_CLI) {
    return;
}

if (!function_exists('fc_import_demo_trainings')) {
    WP_CLI::error('Activate the Fresh Training Core plugin before importing demo data.');
}

$result = fc_import_demo_trainings();
WP_CLI::log(sprintf(
    'Demo import: created=%d, skipped=%d, failed=%d',
    $result['created'],
    $result['skipped'],
    $result['failed']
));
foreach ($result['errors'] as $message) {
    WP_CLI::warning($message);
}
if ($result['failed'] > 0) {
    WP_CLI::halt(1);
}
