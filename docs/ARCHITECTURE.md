# Architecture

Status: Phase 1 planning reviewed based on developer confirmation on 2026-12-08 (Asia/Makassar). No runtime, theme, or plugin created; all application acceptance tests remain pending.

## Confirmed planning decisions

The developer approved the Classic Theme and companion plugin, CPTs `training` and `fc_registration`, all four training taxonomies, exactly one certification status per training, native meta boxes with simple textareas, the metadata formats below, plugin-owned query helpers, independent pagination, up to three related trainings by category, optional `training_id` for general registration, private registration storage, and the designed form validation and security requirements. These decisions and validation limits are reviewed; remaining route and environment choices are setup decisions.

The companion plugin directory is `fresh-training-core` and its main file is `fresh-training-core.php`. Prioritize core user flows before edge cases and additional features; avoid overengineering. Environment versions and exact routes remain setup decisions. Phase 2 starts only on developer instruction.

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
| training | Public CPT; title = training name, content = overview, featured image = training photo; published items only on public queries |
| fc_registration | Non-public CPT with authorized admin UI; no public archive/single/search/feed/REST exposure; private post status; internal record title must avoid contact details |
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
| training_id | Optional for general requests; when supplied must resolve to an existing published training; never trust a hidden field |
| training_title | Required; derive canonical title server-side for selected training; sanitized free text for general requests; snapshot for admin history |
| participant_count | Required positive integer for full form; optional for quick form |
| company_name | Required in both forms |
| contact_name / contact_email / contact_phone | Required; valid email; phone kept as text with reasonable permitted characters and digit count |
| message | Required in quick form per screenshot; optional in full form |
| registration_source | Server-controlled allowlisted quick/full value, never arbitrary client text |

Reviewed limits: names/company/title 200 characters, email 254, phone 40 with 7–15 digits, message 2,000; participant count 1–10,000. Store only relevant fields. No public participant list or registration detail endpoint.

## User flows and catalog queries

- Catalog -> apply GET search/filter/sort -> open a card -> detail -> full registration with selected training, or submit quick form directly.
- General registration -> free-text training request -> contact details -> confirmation -> submit -> result notification.
- Admin -> create terms and training -> enter metadata/photo -> publish -> inspect public output; separately inspect/delete private registrations.
- Proposed routes: training archive from CPT, training single from CPT, and a WordPress page with registration template. Exact slugs remain a setup decision.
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

The full form is one form with three fieldsets controlled by JS: step 1 training title/count/company; proposed step 2 name/email/phone/message; proposed step 3 escaped summary, Back, and Submit. Validate visible fields before Next and all inputs server-side. Keep field values in the DOM across steps; do not disable submitted fields accidentally. Provide a usable all-fields fallback when JS is unavailable.

Use admin_post and admin_post_nopriv actions. Reviewed validation failure handling renders the public form with safe values/errors in the response; never put personal data in query strings. Redirect after successful storage to avoid refresh resubmission. Disable repeated clicks as a UX measure; this is not a guarantee of idempotency. Do not show success until post and required metadata writes succeed; clean up incomplete records on failure. Response must not expose internal errors or private record IDs. No email delivery is assumed.

## Proposed repository structure

```text
fresh-consultant/
  AGENTS.md
  .gitignore
  README.md                         # later installation/use instructions
  docs/                             # current planning documents
  references/                       # local only, not distributable
  theme/fresh-consultant/
    style.css
    functions.php
    index.php
    header.php
    footer.php
    archive-training.php
    single-training.php
    page-registration.php
    template-parts/
    assets/css/
    assets/js/
    assets/images/
  plugin/fresh-training-core/
    fresh-training-core.php
    includes/                       # CPTs, taxonomies, meta boxes, queries, registrations
```

Only docs exist at this stage; the tree is a proposal, not generated files.

## Local development strategy

Developer creates a LocalWP site in Phase 2 and confirms PHP/WordPress/database versions. Keep WordPress runtime outside the repository. Connect theme and plugin directories to wp-content/themes and wp-content/plugins using Windows directory junctions if suitable, or copy files with a documented synchronization step. Confirm exact paths and existing targets before creating links. No links or installations are performed in Phase 1. Exclude runtime, database dumps, credentials, private submissions, and unapproved references from submission. Document activation, permalink refresh, registration page assignment, and safe demo content in the later README.

## Security and trade-offs

- Validate and sanitize independently of browser checks; escape HTML, attributes and URLs in their output contexts. Use Core data APIs and check errors.
- Nonces verify requests, not authorization or spam prevention. Admin saves also require capability checks, autosave/revision guards, and valid post types.
- Do not expose registrations through REST, search, feeds, archives, sitemaps, or public query helpers; verify unauthorized access directly. Return no PII in URLs or logs; never store credentials/real applicant data in Git.
- Query parameters and sorting map to known options; never accept raw SQL/order expressions. Safe redirects use controlled local destinations.
- Theme should fail gracefully with a clear admin notice when companion plugin is inactive.
- Native textareas reduce development effort but require documented formatting. Two queries make independent pagination straightforward with some extra query cost. In-page state is simpler and avoids browser PII storage but does not survive reload. No custom tables or booking/session engine are needed for this scope.
