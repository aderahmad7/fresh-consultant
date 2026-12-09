# Phase 9 QA report

**Status:** Developer-reported testing on a separate LocalWP QA site, through Step 9.6. Codex reviewed source and documentation but did not independently run WordPress, browser, importer, or database tests for this report. Phase 9 has not been committed or pushed.

## Tested environment and results

The developer cloned the repository from GitHub, installed and activated Fresh Consultant theme 1.0.0 and Fresh Training Core plugin 1.0.0 on WordPress 7.2 / PHP 8.2.29, used `/%postname%/` permalinks, created the `registration` Page with `page-registration.php`, and used no additional plugin. Fresh installation, empty catalog, homepage fallback, navigation, forms, and plugin deactivation/reactivation were tested. The Admin dependency notice was verified during Step 9.5. This is the tested QA environment, not a universal compatibility claim.

| Work | Developer-confirmed result | Evidence scope |
| --- | ---: | --- |
| Step 9.2 — demo importer and data integrity | 25/25 | Fresh data, importer, catalog and related flows |
| BUG-001 retest | 12/12 | Optional empty `training_certificate` on fresh import |
| Step 9.3 — data management and edge cases | 29/29 | CRUD, optional metadata, dates, certification, schedules, invalid queries, empty results, plain permalinks, cleanup |
| Step 9.5 — hardening retest | 39/39 | Ten runtime files copied with matching hashes; certification, Admin validation feedback, both forms, replay/concurrency, dependency handling, regression |
| Step 9.6 — final integration and regression | 29/29 | Import lock contention/recovery, end-to-end and security smoke checks, responsive regression |

**Total: 134/134 cumulative checklist items**, with overlap between steps. These are not 134 unique test cases. Step 9.4 was a read-only Codex audit reviewed with ChatGPT and the developer; no proven public data leak or unauthorized access was found in the audited source. That finding is not a production security guarantee.

On fresh import after BUG-001, the developer reported **26 created, 0 skipped, 0 failed**; a sequential reimport reported **0 created, 26 skipped, 0 failed**. The dataset has 13 `sertifikasi` and 13 `nonsertifikasi` records. Step 9.6 used another connection to hold the importer named lock: import was refused during contention and worked after release. Recreating one demo record then reported **1 created, 25 skipped, 0 failed**, with the 13/13 distribution preserved. The lock test was not two complete importers creating records simultaneously.

Step 9.6 also confirmed homepage/catalog, search, combined filters, sorting, independent pagination, detail CTA, enrollment, training request, success feedback, private persistence, correct metadata, and no automatic `training` post from a request. Security smoke checks covered GET submission rejection, missing nonce, no public registration REST endpoint, no public registration single/search/sitemap exposure, Editor denial, Administrator read access, and no personal data in submission URLs. Catalog, detail, and request pages were rechecked at 1440px and 375px with no reported visual regression or horizontal overflow. No PHP warning, JavaScript error, or database error was reported in the tested scenarios.

Final QA database snapshot: **26 published trainings and 0 registration records** after temporary-data cleanup. The development database was unchanged by QA.

## BUG-001 and findings F01–F09

BUG-001 root cause: the original demo dataset validator rejected empty `training_certificate`, although this field is optional and certification classification comes from `training_certification` taxonomy. The original write path also treated a false result for empty metadata as a failure. Codex adjusted validation and skipped writing empty certificate metadata; other required metadata and importer completion checks remain. The developer confirmed the fresh-import and replay results above.

| Finding | Current status based on evidence |
| --- | --- |
| F01 — BUG-001 changes uncommitted | Runtime retest passed; changes remain in the main repository working tree pending developer Git work. |
| F02 — certification integrity beyond REST | WordPress post/term hooks added; draft without classification and tested REST/non-REST publish and taxonomy paths passed Step 9.5. No database constraint or exhaustive manipulated-request claim. |
| F03 — schedule validation | Three nonempty pipe-separated fields per nonblank line; invalid input retains old value and shows Admin feedback. Tested in Step 9.5. |
| F04 — duplicate submissions | Per-submission token, private hashed marker, MySQL named lock, client submit guard, retry and history handling. Sequential replay and same-token concurrent submissions for both forms passed Step 9.5; limitations below remain. |
| F05 — asset provenance | Developer confirmed a Step 8.8 checklist permission status, but source/license/redistribution basis was not supplied. Remains open for documentation before distribution. |
| F06 — plugin dependency | Authorized Admin notice, unavailable form state, configured/fallback menu, and deactivation/reactivation passed Step 9.5. |
| F07 — date feedback | Invalid calendar/range dates retain previous values and show Admin feedback; tested in Step 9.5. |
| F08 — import lock and concurrency | Lock contention and release/recovery tested in Step 9.6. Concurrent full-import creation and reconnect mid-lock remain untested. |
| F09 — repository hygiene and stale documentation | The developer reported handling `fa` during Step 9.5, but `git status --short` still shows `?? fa` in the main repository at Step 9.7. It contains Git LF/CRLF warnings and is not recommended for staging. Documentation is updated here; final file disposition, staging/repository audit, and Git history remain developer work. |

## Known limits and Phase 10 handoff

- Guest WordPress nonces are not individually bound to each visitor session; there is no anti-spam or rate limiting.
- Submission idempotency uses a token and database named lock, not a database uniqueness constraint. Database reconnect during a lock has not been tested. Storage and cleanup failures after the idempotency change have not been thoroughly retested.
- Importer lock contention was tested, but not simultaneous full imports. A fresh import of all 26 records from the **final post-commit version** still needs verification.
- Manipulated Admin requests have not been exhaustively tested. Certification integrity applies to handled WordPress paths, not direct database writes.
- Production requires HTTPS and appropriate cache configuration for nonce/form/flash responses. No full WCAG compliance or production security certification is claimed.
- The specific basis for redistributing the six WebP assets and for the sample identity/contact/affiliation content remains undocumented; see `ASSET-AUDIT.md`.
- Phase 10 remains: final installation README based on tested setup, language/comment consistency review, asset/provenance decision, final repository and disclosure review, post-commit fresh-import verification, and developer-controlled Git submission. This report does not start Phase 10.
