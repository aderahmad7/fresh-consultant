# Requirements

Status: Phase 1 planning reviewed based on developer confirmation on 2026-12-08 (Asia/Makassar). No application is implemented; application acceptance tests remain pending.

## Project overview

Build a functional, responsive Fresh Consultant WordPress Classic Theme and companion plugin for the PT Arena Wisata Mandiri Fullstack Website Developer take-home test. The personal target is one day, using learning by doing and disclosed AI assistance.

## Requirement sources

- **Company (reported by developer):** functional and responsive WordPress theme based on supplied designs; maximum three days; estimated effort 4–6 hours; GitHub submission with visible work history; README installation instructions and AI disclosure, including manual corrections. Animation, transitions, form validation, and notifications are additional evaluation value.
- **Developer scope:** all functional features below, architecture, data model, and collaboration boundaries. These are project commitments, not independently verified company requirements.
- **Visual observations:** three local PNG screenshots, inspected directly. They establish desktop appearance, not interactive behavior or mobile layouts.
- **Reviewed decisions:** architecture, data model, metadata formats, query helpers, pagination, related training, registration, validation, security, and temporary asset policy are approved per ARCHITECTURE.md. Proposal wording records their planning origin; outstanding setup/content choices remain separate.

## Functional requirements and visual interpretation

| Area | Observed in design | Developer-required behavior |
| --- | --- | --- |
| Shared layout | Logo, navigation, search icon, contact CTA; navy footer with address, contact, badges, social icons | Reusable header/footer and responsive navigation |
| Catalog | Dark photo hero; search; category, method, certification, location and sorting controls; white certified section and pale-blue non-certified section; three-column cards and separate pagination | Dynamic cards; search and combined filters; sorting; maximum 12 cards per section per page; independent pagination; empty state and reset |
| Detail | Title/photo hero, certificate banner and registration CTA; date/method/location strip; six section links; content beside quick form; grouped curriculum, lists, schedule table, three related cards | Dynamic training content; anchor navigation; accessible accordion; quick submission; related recommendations |
| Registration | Two-column panel with worker image; three-part progress indicator; only step 1 visible: training title, participant count, company name | Three steps: training information, contact information, confirmation; preserve inputs between steps; frontend and server validation; private persistence; success/error notifications |

Quick form visually marks name, company, email, phone, training title, and message as required. Step 1 visibly marks company only; other required rules are reviewed in ARCHITECTURE.md. Step 2 and step 3 layouts are proposed, not supplied designs.

## Non-functional requirements

- Simple native WordPress implementation; presentation in theme, application logic in plugin; no Core edits.
- PHP, semantic HTML5, native CSS/Grid/Flexbox, Vanilla JavaScript; no additional framework, dependency, page builder, or third-party plugin without approval.
- Responsive layout, keyboard access, visible focus, explicit labels, meaningful image alternatives, accessible error/status messages, and reduced-motion support for added animation.
- Sanitized/validated inputs, contextual escaping, nonce verification, capability checks, and private registration records across public access paths.
- Optimize production image sizes; do not ship full-page screenshots as UI. No performance score is promised before measurement.
- English repository documentation and code identifiers; Indonesian developer communication and visitor-facing copy matching references.

## Scope and priorities

| Priority | Features |
| --- | --- |
| P0: foundation and core flows | Installation, training CRUD/data model, catalog/detail/registration templates, dynamic content, private submissions, server validation/security, responsive layout, installation and AI disclosure documentation |
| P1: required completion | Combined search/filter/sort, independent pagination, reset/empty states, curriculum interaction, related items, three-step UX, frontend validation and notifications |
| P2: polish | Subtle animation/transitions, closer visual refinement using available authorized assets |

Priorities sequence work; they do not remove developer-required features. All P0/P1 items remain in scope unless the developer changes scope.

Out of scope: payment, accounts/member portal, LMS/course delivery, automated certificates, email/CRM integration, file uploads, custom database tables, advanced booking/capacity management, production hosting, and full implementation of About/Articles/Activities pages. Navigation destinations for those pages require review; do not invent working pages.

## Assumptions, constraints, and open decisions

1. Actual references are Design1.1.png, Design1.2.png, Design1.3.png; keep these filenames unchanged. References remain local and must not be published without permission.
2. The developer confirms no additional assets beyond the three PNGs. Use a text-based logo, neutral image placeholders, inline SVG dummy icons, CSS gradients/decorative shapes, and system fonts. Do not search for or download external assets at this stage. Consider replacing main visuals during UI refinement only if time permits and usage permission is clear. Do not create certification logos or unverified certification claims. Mobile designs, structured content, and exact typography specifications remain unavailable.
3. Reviewed taxonomy classification: exactly one certification status per training, using certified/non-certified terms. Certificate display text is separate metadata. Review vocabulary before data entry.
4. Proposed sorting: newest publication by default, title A–Z, and start date ascending. Include past courses by default because screenshots contain sample dates; no automatic expiry requirement is supplied. Review missing-date placement.
5. Reviewed filters apply to both sections with AND between taxonomies; certification may leave the opposite section empty. A search/filter/sort change resets both page counters. Pagination changes only its own counter and preserves the other state.
6. Reviewed related items: up to three published trainings sharing a category, excluding the current item; no unrelated fallback unless approved.
7. Step navigation retains values within the current page. Reload/browser-close recovery is not required; avoid persistent browser storage of contact data.
8. Time budget is tight for the requested scope. Use simple native meta boxes and focused manual acceptance tests; do not silently drop features.
9. Environment versions, exact routes, content, and navigation destinations remain setup/content choices. Field rules, metadata formats, taxonomy policy, and temporary asset choices are reviewed. Phase 1 planning is ready for Phase 2 — Development Environment & Git Setup, which begins only on developer instruction. Environment readiness has not been tested.
