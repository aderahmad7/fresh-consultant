# Architecture

Status: Phase 5 frontend and page implementation completed through Step 5.8, with developer-reported manual verification (19/19 after the business-flow correction). The training CPT, taxonomies, metadata, demo importer, and catalog/detail/request presentation exist. Search/filter/pagination and registration processing remain planned. This status does not mark the master acceptance criteria complete.

## Confirmed planning decisions

The developer approved the Classic Theme and companion plugin, CPTs `training` and `fc_registration`, all four training taxonomies, exactly one certification status per training, native meta boxes with simple textareas, the metadata formats below, plugin-owned query helpers, independent pagination, up to three related trainings by category, and private registration storage. After Step 5.7, the developer clarified two distinct flows: enrollment for an existing training and a free-text training request without `training_id`. Submission, validation, and security implementation remain Phase 7 work.

The companion plugin directory is `plugin/fresh-training-core` and its main file is `fresh-training-core.php`. The developer uses LocalWP and has configured the WordPress Page with slug `registration` and the primary navigation item. Prioritize core user flows before edge cases and additional features; avoid overengineering.

Initial visuals use a text-based logo, neutral image placeholders, inline SVG dummy icons, CSS gradients/decorative shapes, and system fonts. Do not search for or download external assets at this stage. Main visuals may be replaced during UI refinement if time permits and usage permission is clear. Do not create certification logos or unverified certification claims. See ASSET-AUDIT.md.

## System and technology

WordPress Core provides CMS, authentication, database APIs, and admin UI. A custom Classic Theme renders PHP templates, semantic HTML5, native CSS (Grid/Flexbox), and Vanilla JavaScript. A custom companion plugin owns content types, metadata, queries, validation, and submission handling. Storage uses WordPress tables in MySQL/MariaDB. LocalWP on Windows runs the local site; Git/GitHub manage the source repository under developer control.

```mermaid
flowchart LR
    Visitor[Visitor browser] --> Theme[Classic Theme: templates, CSS, JS]
    Theme --> Plugin[Companion plugin: queries and form handling]
    Admin[Authorized administrator] --> WP[WordPress Admin and Core APIs]
    Plugin --> WP
    WP --> DB[(MySQL / MariaDB: posts, postmeta, terms)]
```

## Responsibilities

| Theme | Companion plugin |
| --- | --- |
| Header/footer, archive/detail/page templates, card partials, layout, responsive CSS, accordion and step UI, accessible messages | CPT/taxonomy registration, native meta boxes/save callbacks, field schemas, query helpers, admin registration management, Admin Post handlers, server validation and persistence |

Developer owns theme foundation, plugin/backend/security/integration/testing, plus header/navbar, training card, and curriculum accordion. AI supports scoped frontend work, planning, documentation, and review per AGENTS.md. Future implementation requires its own phase instruction.

## Data model

### WordPress content

| Entity | Storage and behavior |
| --- | --- |
| training | Public CPT for administrator-published training; title = training name, content = overview, featured image = training photo; published items only on public queries. A request never creates or publishes this CPT automatically. |
| fc_registration | Planned non-public CPT for enrollment and training requests with authorized admin UI; no public archive/single/search/feed/REST exposure; private post status; internal record title must avoid contact details |
| training_category | Training category taxonomy |
| training_method | Delivery mode taxonomy, e.g. online/offline |
| training_certification | Certification classification; certified/non-certified terms, exactly one per training |
| training_location | Location taxonomy |

Reviewed taxonomies use simple native term management; category may be hierarchical, remaining taxonomies flat. Registration access is administrator-only using mapped capabilities; implementation must verify listing, editing, deletion, and metadata access, not merely hide the menu.

### Training post meta

| Key | Reviewed representation |
| --- | --- |
| training_start_date / training_end_date | ISO YYYY-MM-DD dates; validate calendar dates and end >= start when both supplied |
| training_certificate | Plain-text certificate/banner description; does not determine catalog classification |
| training_curriculum | Textarea: group headings separated by blank lines, first line heading and remaining lines module entries; document parsing format in admin help |
| training_requirements / training_facilities / training_learning_methods | Plain-text textarea, one item per non-empty line |
| training_schedules | Textarea, one row per line: date label \| venue \| city; require three cells; no embedded pipe in a cell |

Use simple native meta boxes, not repeater interfaces. Schedule date labels may contain a readable date range; top-level ISO dates remain the source for sorting. Taxonomy location is the filter value; schedule city is descriptive. This avoids a separate session model at the cost of duplicated display data. Empty optional sections should be omitted with their anchor links.

### Registration post meta and rules (reviewed)

| Key | Meaning and validation |
| --- | --- |
| registration_type | Server-controlled semantic value: `enrollment` or `training_request`; validate independently from form origin |
| training_id | Required for enrollment and validated against an existing published training; absent for training requests; never trust a hidden field |
| training_title | Required; derive canonical title server-side for enrollment; sanitized free text for training requests; snapshot for admin history |
| participant_count | Required positive integer for training requests; not part of the current enrollment preview |
| company_name | Required in both forms |
| contact_name / contact_email / contact_phone | Required; valid email; phone kept as text with reasonable permitted characters and digit count |
| message | Required in enrollment per screenshot; optional in training requests |
| registration_source | Optional server-controlled origin value (`quick`/`full`), distinct from `registration_type`; never arbitrary client text |

Reviewed limits: names/company/title 200 characters, email 254, phone 40 with 7–15 digits, message 2,000; participant count 1–10,000. Store only relevant fields. No public participant list or registration detail endpoint.

## User flows and catalog queries

- Catalog -> apply GET search/filter/sort -> open a card -> detail -> anchor to the sidebar enrollment form for that published training.
- Catalog or primary navigation -> published WordPress Page with slug `registration` -> free-text training request -> contact details -> confirmation -> submit -> result notification. The Page has no `training_id` dependency.
- Admin -> create terms and training -> enter metadata/photo -> publish -> inspect public output; separately review private requests and enrollments. Admin may manually create a training after approving a request; no automatic creation or publication occurs.
- Plugin query helper builds two WP_Query instances with 12 posts each and separate positive integer parameters, e.g. certified_page and noncertified_page. Shared search/taxonomy/sort state is allowlisted; intersect certification filter with section status rather than overwrite it. Use deterministic ID tie-breaking; proposed missing-date items appear last in date sorting. Reset both counters on changed criteria; preserve the other section counter on pagination; invalid/out-of-range pages receive a clear empty/reset state.

## Form submission flow

```mermaid
flowchart TD
    A[Quick form or full form steps] --> B[POST to WordPress admin-post.php]
    B --> C[Plugin handler: logged-in and guest actions]
    C --> D[Verify nonce, source and field schema]
    D --> E{Valid input?}
    E -->|No| F[Show safe field errors and retain entered values]
    E -->|Yes| G[Insert private registration and metadata]
    G --> H{Saved successfully?}
    H -->|No| F
    H -->|Yes| I[Safe redirect to success notification]
```

The training request is one form with three fieldsets controlled by JS: step 1 free-text training title/count/company; proposed step 2 name/email/phone/message; proposed step 3 escaped summary, Back, and Submit. The detail sidebar is a separate single-step enrollment form with a validated training ID and server-derived title. Validate visible fields before Next and all inputs server-side. Keep field values in the DOM across request steps; do not disable submitted fields accidentally. Provide a usable all-fields fallback when JS is unavailable.

Use admin_post and admin_post_nopriv actions. Reviewed validation failure handling renders the public form with safe values/errors in the response; never put personal data in query strings. Redirect after successful storage to avoid refresh resubmission. Disable repeated clicks as a UX measure; this is not a guarantee of idempotency. Do not show success until post and required metadata writes succeed; clean up incomplete records on failure. Response must not expose internal errors or private record IDs. No email delivery is assumed.

## Current repository structure and planned components

```text
fresh-consultant/
  AGENTS.md
  .gitignore
  docs/                             # requirements, architecture, acceptance, assets, design, AI disclosure
  demo-data/                        # WP-CLI entry point and usage guide
  references/                       # local only, not distributable
  theme/fresh-consultant/
    style.css
    functions.php
    index.php
    header.php
    footer.php
    page.php
    404.php
    archive-training.php
    single-training.php
    page-registration.php
    template-parts/training-card.php
    inc/theme-setup.php
    inc/enqueue.php
    assets/css/main.css
    assets/css/catalog.css
    assets/css/training-detail.css
    assets/css/registration.css
    assets/js/main.js
  plugin/fresh-training-core/
    fresh-training-core.php
    includes/post-types.php
    includes/taxonomies.php
    includes/meta-boxes.php
    includes/admin.php
    includes/demo-seeder.php
    includes/demo-admin.php
    demo-data/trainings.php
```

The listed files exist in the current workspace. The WordPress Page and assigned navigation menu are database configuration performed by the developer, not repository files. `fc_registration` registration, private storage, submission handlers, and dedicated query helpers for Phase 6 are planned; they are not represented by current plugin files. The existing demo-data files serve import and review, not public registration.

## Local development strategy

The developer created the LocalWP site and connected theme and plugin directories to WordPress using directory junctions. WordPress runtime stays outside the repository. Exclude runtime, database dumps, credentials, private submissions, and unapproved references from submission. Phase 10 still needs installation and configuration instructions in the final README, including activation, permalink refresh, Page/menu setup, and safe demo content.

## Security and trade-offs

- Validate and sanitize independently of browser checks; escape HTML, attributes and URLs in their output contexts. Use Core data APIs and check errors.
- Nonces verify requests, not authorization or spam prevention. Admin saves also require capability checks, autosave/revision guards, and valid post types.
- Do not expose registrations through REST, search, feeds, archives, sitemaps, or public query helpers; verify unauthorized access directly. Return no PII in URLs or logs; never store credentials/real applicant data in Git.
- Query parameters and sorting map to known options; never accept raw SQL/order expressions. Safe redirects use controlled local destinations.
- Theme should fail gracefully with a clear admin notice when companion plugin is inactive.
- Native textareas reduce development effort but require documented formatting. Two queries make independent pagination straightforward with some extra query cost. In-page state is simpler and avoids browser PII storage but does not survive reload. No custom tables or booking/session engine are needed for this scope.
