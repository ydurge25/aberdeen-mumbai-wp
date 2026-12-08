# Git Workflow & Pull Request Guide

## Branching Model
This repository follows the mandatory branching hierarchy:

```text
main -> uat -> dev -> feature/*
```

- **`main`**: Initialized with only the baseline theme skeleton (`.gitignore`, `style.css`). No direct feature commits.
- **`uat`**: Branched from `main`. Receives tested changes from `dev` via Pull Request (`dev -> uat`).
- **`dev`**: Branched from `uat`. Receives completed feature work via Pull Request (`feature/programs-module -> dev`).
- **`feature/programs-module`**: Branched from `dev`. Contains all incremental, atomic commits (`docs:`, `feat:`, `test:`).

## Pull Requests to Open (in Exact Order)

### PR 1: `feature/programs-module` -> `dev`
- **Title**: `feat: implement University of Aberdeen Mumbai theme and Programs module`
- **Description**:
  - **What Changed**:
    - Added `TASK-UNDERSTANDING.md`, `AI-PROMPTS.md`, and `README.md`.
    - Built the classic `aberdeen-mumbai` theme matching the responsive Figma/HTML design (Home page, Lead form modal, Thank You banner, Programmes listing, and Program detail page).
    - Registered `program` CPT, `program-type` taxonomy (`Undergraduate`, `Postgraduate`), and `register_post_meta()` fields with REST schemas.
    - Built custom-styled React metabox UI (`@wordpress/element` + `@wordpress/scripts`) with reorderable, collapsible Content Sections repeater and `wp.media` image selection.
    - Implemented priority-ordered rewrite rules (`/programmes`, `/programmes/{term}`, `/programmes/{slug}`), dynamic `<title>`, and tracked breadcrumbs.
    - Created reusable `aberdeen_render_program_card()` / `template-parts/program-card.php` component (3/2/1 responsive grid).
    - Built WordPress Interactivity API filter bar (`All` / `Undergraduate` / `Postgraduate`) backed by `GET /wp-json/programs/v1/list` with `history.pushState`, loading/empty states, and non-JS `<a href>` fallbacks.
    - Implemented `program_track_attr()`, delegated frontend click tracker (`fetch` `keepalive` + `sendBeacon` fallback), and `POST /wp-json/programs/v1/track` writing sanitized JSON Lines (`LOCK_EX`) to `wp-content/uploads/logs/data-track.log`.
    - Added WP-CLI seeder (`wp aberdeen seed`), transient caching, JSON-LD schema, WP-Cron log rotation, and `tests/test-programs-module.php`.
  - **How to Test**:
    1. Activate `aberdeen-mumbai` theme in WordPress Admin (or `wp theme activate aberdeen-mumbai`).
    2. Run `wp aberdeen seed` to generate 10 programmes (5 Undergraduate, 5 Postgraduate) with featured images.
    3. Visit `/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, and `/programmes/{slug}` — verify zero 404s, Interactivity API filtering, and `history.pushState`.
    4. Click cards, filter tabs, breadcrumbs, `"Apply now"`, and `"Enquire now"`, then inspect `wp-content/uploads/logs/data-track.log`.
    5. Run `wp eval-file wp-content/themes/aberdeen-mumbai/tests/test-programs-module.php`.
  - **Known Limitations**:
    - Lead modal submission displays the Thank You confirmation UI client-side per the provided HTML template and does not persist leads to a database table (no custom lead CPT/table was requested).

### PR 2: `dev` -> `uat`
- **Title**: `release(uat): promote Programs module and responsive theme to UAT`
- **Description**: Promotes verified `feature/programs-module` changes from `dev` to `uat` for staging/QA acceptance testing.

### PR 3: `uat` -> `main`
- **Title**: `release(main): release University of Aberdeen Mumbai theme v1.0.0`
- **Description**: Final production merge after UAT verification of routing, React admin metabox, Interactivity API filtering, click-tracking logs, and responsive layout.
