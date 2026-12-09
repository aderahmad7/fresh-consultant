# Demo training data

The canonical dataset and shared import service ship inside `plugin/fresh-training-core/`. This directory provides a WP-CLI entry point and a compatibility dataset entry point; neither contains a second copy of the records or import logic.

The dataset has 26 fictional Indonesian training records: 13 `sertifikasi` and 13 `nonsertifikasi`. With a 12-item page size, each certification section can show 12 items on page 1 and one on page 2 independently. Existing manually created training may add to those totals. Records `fc-demo-training-01` through `24` retain their original identifiers; `25` and `26` are new. Training methods use the reference-facing labels `Online`, `Tatap Muka (Offline)`, and `Hybrid`. Categories and locations are sample filter terms, not official company classifications. Dates, venues, certificate descriptions, and courses are **dummy data**, not official offerings or certification claims. No images or external assets are included.

**Phase 9 QA result (developer-reported):** On WordPress 7.2 / PHP 8.2.29 with Fresh Training Core 1.0.0, the first fresh import after BUG-001 created 26, skipped 0, failed 0; a sequential reimport created 0, skipped 26, failed 0. A later one-record recovery created 1, skipped 25, failed 0. Lock contention was rejected and import resumed after the other connection released the lock. This was not a test of two complete concurrent imports. A fresh 26-record import from the final post-commit version remains to be checked. See `docs/QA-REPORT.md`.

## Import through WordPress Admin (recommended for reviewers)

1. Install and activate **Fresh Training Core** and activate the theme using a normal WordPress installation. LocalWP and WP-CLI are not required.
2. Sign in as an administrator with `manage_options` capability.
3. Open **Tools → Fresh Consultant Demo Data**.
4. Review the stated count and disclaimer, then click **Import Demo Data** once.
5. Read the `created`, `skipped`, and `failed` summary on the same page. Review the training list and catalog. Run the import again to check that completed records are skipped.

The import is an explicit POST action with nonce and capability checks. Other HTTP methods receive status 405 after the capability check. It never runs on plugin activation and has no public import endpoint or bulk-delete action.

## Import through WP-CLI (optional for developers)

From the WordPress root, with the plugin active:

```sh
wp core is-installed
wp plugin is-active fresh-training-core
wp eval-file "<absolute repository path>/demo-data/seed.php"
```

If the shell is outside the WordPress root, add `--path="<WordPress root>"` to the `wp` command. Use the actual paths on your machine. The wrapper calls the same plugin service used by the Admin button. It has not been executed by Codex.

## Idempotency and recovery

The service validates all 26 records and confirms the CPT and taxonomies before writing. It creates missing terms by slug, inserts each new training as a draft, writes `_fc_demo_id`, assigns terms and metadata, then publishes and records `_fc_demo_complete`. Method slugs are explicitly `online`, `offline`, and `hybrid`. Existing terms are reused by slug without changing their labels; the developer may adjust the existing Offline label in the dashboard. A completed identifier is skipped, including when its post is in Trash; it is never restored or overwritten. Manual training without a demo identifier is untouched.

`training_certificate` is optional and may be an empty string in the canonical dataset. Empty values for this field pass dataset validation and do not create a postmeta row. Certification grouping is determined by `training_certification` taxonomy, independently of certificate display text. BUG-001 was caused by the older validation/write path treating this empty optional field as a failure; all other required dataset metadata checks remain.

The importer uses the MySQL/MariaDB `GET_LOCK()` named lock for the current WordPress database and table prefix. Acquisition is atomic. Only the owning database connection releases it with `RELEASE_LOCK()`; the server releases it automatically if that connection closes. A competing import reports an error without writing. If a database connection is lost and WordPress reconnects during a run, the lock can be released; the importer checks ownership before each record and stops if it detects the loss. A connection loss inside a record can still leave a partial draft, so inspect errors before retrying. There is no persistent option lock to clear manually.

An incomplete identifier is reported as failed and is not automatically overwritten. Inspect the post ID in the error message. If the record is disposable, remove that specific draft completely (including from Trash) in WordPress Admin, then rerun the import. A failure before its identifier is stored can leave an unmarked draft; inspect the reported post ID before removing it. Failed imports are not fully transactional; previously created records and terms remain and are skipped or reused on retry.

The schedule format is `Tanggal | Venue | Lokasi`, one row per line. Date labels match the ISO start/end metadata, including dates that cross months. Location matches the taxonomy term. Curriculum groups use blank lines; other multiline fields use one item per line. Featured images are intentionally empty.
