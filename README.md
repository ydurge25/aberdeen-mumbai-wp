# University of Aberdeen Mumbai — WordPress Theme & Programs Module

Custom responsive WordPress classic theme built for the University of Aberdeen Mumbai campus without any third-party or custom plugins.

---

## 1. Architecture Choice: Classic Theme vs Block Theme

I chose a **Classic Theme** (`aberdeen-mumbai`) paired with modern WordPress APIs (`@wordpress/element`, `@wordpress/scripts`, `@wordpress/interactivity` script modules, `register_post_meta()` with `show_in_rest => true`, and custom REST endpoints):

- **Pixel-accurate layout parity**: Maps directly to the provided responsive HTML/CSS design (`#0B1E2D` navy, `#FAB825` gold, `#FEF5DE` cream, `Plus Jakarta Sans` & `Outfit`) without Gutenberg block-wrapper CSS collisions.
- **Deterministic frontend routing**: Full control over `archive-program.php`, `taxonomy-program-type.php`, and `single-program.php` alongside priority-ordered rewrite rules for `/programmes`, `/programmes/{term}`, and `/programmes/{slug}`.
- **Modern WordPress APIs**: Still leverages React (`@wordpress/element`) for the custom admin metabox and the native WordPress Interactivity API (`@wordpress/interactivity`) for zero-reload frontend filtering.

---

## 2. Setup & Installation

1. Copy the `aberdeen-mumbai` folder into `wp-content/themes/aberdeen-mumbai/`.
2. Activate the theme in **WordPress Admin → Appearance → Themes** (or via WP-CLI):
   ```bash
   wp theme activate aberdeen-mumbai
   ```
   Activating the theme automatically registers the `program` CPT, `program-type` taxonomy (`Undergraduate`, `Postgraduate`), custom rewrite rules, and flushes permalinks.
3. *(Optional)* Seed 10 sample programmes (5 Undergraduate, 5 Postgraduate) with Media Library featured images and repeatable content sections:
   ```bash
   wp aberdeen seed
   ```
   Use `wp aberdeen seed --force` to refresh existing seeded entries.
4. Set permalinks to **Post name** (`/%postname%/`) if not already configured, and visit:
   - `/` (Home page + Lead Form modal & Thank You screen)
   - `/programmes/` (All programmes grouped by type + Interactivity API filter bar)
   - `/programmes/undergraduate/` (Undergraduate programmes)
   - `/programmes/postgraduate/` (Postgraduate programmes)
   - `/programmes/{program-slug}/` (Program detail page + dynamic sections + Related Programmes)

---

## 3. Build Steps & Committed `build/` Artifacts

**Note on `build/`**: The compiled `build/` directory (`build/admin/*` and `build/interactivity/*`) **is committed** to the repository so the theme works immediately on activation without needing a Node.js build step. `node_modules/` and `*.log` files are excluded via `.gitignore`.

To rebuild frontend/admin assets during development:

```bash
cd wp-content/themes/aberdeen-mumbai
npm install
npm run build
```

- `webpack.config.js` outputs two bundles via `@wordpress/scripts`:
  - `build/admin/index.js` + `index.css` (`@wordpress/element` React metabox UI)
  - `build/interactivity/programmes-filter.js` (ES Module externalizing `@wordpress/interactivity`)

---

## 4. Folder Structure

```text
aberdeen-mumbai/
├── style.css                       # WordPress theme header
├── functions.php                   # Modular bootstrapper for inc/
├── header.php / footer.php         # Global header, navigation, footer, lead modal
├── front-page.php                  # Home page matching design tokens & layout
├── archive-program.php             # /programmes archive + Interactivity API filter
├── taxonomy-program-type.php       # /programmes/{term} archive (delegates cleanly)
├── single-program.php              # /programmes/{slug} detail + repeater sections + JSON-LD + related cards
├── page.php / index.php / 404.php  # Standard fallback templates
├── package.json / webpack.config.js
├── TASK-UNDERSTANDING.md           # Task 1 written summary & architecture plan
├── AI-PROMPTS.md                   # AI tool disclosure & prompt summary
├── GIT-WORKFLOW.md                 # Branching & PR descriptions
├── inc/
│   ├── setup.php                   # Theme supports, menus, asset & script-module registration
│   ├── cpt-program.php             # program CPT + program-type taxonomy + default terms
│   ├── meta-program.php            # register_post_meta() + React metabox + nonce/capability save
│   ├── routing.php                 # Priority rewrite rules, activation flush, document_title_parts
│   ├── cache.php                   # Transient caching & automatic invalidation hooks
│   ├── template-tags.php           # aberdeen_render_program_card(), grid, breadcrumbs, JSON-LD
│   ├── rest-programs.php           # GET /wp-json/programs/v1/list for Interactivity API
│   ├── leads.php                   # Private lead_enquiry CPT + POST /wp-json/programs/v1/leads + WP Admin table
│   ├── home-content.php            # Dynamic Home Page content manager + WP Admin page + REST API
│   ├── tracking.php                # program_track_attr(), POST /wp-json/programs/v1/track, LOCK_EX logger, WP-Cron rotation
│   └── seeder.php                  # WP-CLI `wp aberdeen seed` + Media Library sideloader
├── template-parts/
│   ├── program-card.php            # Single reusable card (image, title, academic year, duration ONLY)
│   ├── breadcrumbs.php             # Context-aware tracked breadcrumbs
│   └── lead-modal.php              # Register-your-interest popup + Thank You confirmation banner
├── src/
│   ├── admin/                      # React (@wordpress/element) metabox source + custom CSS
│   ├── home-admin/                 # React (@wordpress/element) Home Content Manager UI
│   └── interactivity/              # @wordpress/interactivity store & REST filter actions
├── build/                          # Compiled production assets (committed)
├── assets/
│   ├── css/main.css                # Complete responsive stylesheet (3 / 2 / 1 card grid)
│   ├── js/main.js                  # Mobile nav, hero slider, modal & form validation
│   ├── js/tracker.js               # Vanilla JS delegated click-tracking sender (keepalive / sendBeacon)
│   └── images/                     # Theme imagery
└── tests/
    └── test-programs-module.php    # WP-CLI integration & unit test suite
```

---

## 5. Click Tracking & Log Storage

### Storage Location & Protection
- **Path**: `wp-content/uploads/logs/data-track.log`
- **Filterable**: Override via `add_filter( 'program_tracking_log_path', ... )` (for example to store outside web root in production).
- **Directory protection**: Automatically creates `wp-content/uploads/logs/` along with `index.php`, `.htaccess` (`Require all denied` / `Deny from all`), and `web.config`. (On Nginx production servers, add `location ~* /wp-content/uploads/logs/ { deny all; return 403; }`).
- **Concurrency & Rotation**: Uses `file_put_contents( ..., FILE_APPEND | LOCK_EX )` with graceful error handling. A daily WP-Cron job (`aberdeen_rotate_tracking_logs`) archives prior-day logs to `tracking-YYYY-MM-DD.log` and prunes archives older than 30 days.

### Public Endpoint Security (`POST /wp-json/programs/v1/track`)
Because anonymous campus visitors must have their link and button clicks tracked without logging into WordPress, the REST route accepts public requests protected by:
1. **REST Nonce Verification**: `permission_callback` verifies `X-WP-Nonce` (or `_wpnonce` fallback) against `wp_rest`.
2. **Rate Limiting**: Transient-based rate limit (120 requests/minute) keyed by a daily salted HMAC hash—no raw IP addresses are stored or logged.
3. **Body Size & JSON Validation**: Rejects bodies over 2,048 bytes (`413`) and malformed JSON (`400`).
4. **Strict Schema Whitelisting**: Enforces `type === "click"`, `event` in `["link", "button"]`, sanitized `label` slug (`<= 100` chars), sanitized `sectionName`/`uiComponent`, and drops all unknown keys.
5. **Zero PII**: Strips query strings/tokens from `page_url` and logs no emails, cookies, or IP addresses.

### Sample Log Lines (`uploads/logs/data-track.log`)

```json
{"timestamp":"2026-12-08T09:36:19+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"home-see-undergraduate"},"content_data":{"sectionName":"home-programmes","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:20+00:00","page_url":"/","payload":{"type":"click","event":"button","button":{"label":"header-apply-now"},"content_data":{"sectionName":"site-header","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-08T09:36:21+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-filter-bar","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:21+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-filter-bar","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:22+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-filter-bar","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:22+00:00","page_url":"/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"bsc-hons-computer-science-artificial-intelligence"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-08T09:36:23+00:00","page_url":"/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"msc-artificial-intelligence-machine-learning"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-08T09:36:24+00:00","page_url":"/programmes/bsc-computer-science-artificial-intelligence/","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-programmes"},"content_data":{"sectionName":"breadcrumbs","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:24+00:00","page_url":"/programmes/bsc-computer-science-artificial-intelligence/","payload":{"type":"click","event":"link","link":{"label":"program-type-undergraduate"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:25+00:00","page_url":"/programmes/bsc-computer-science-artificial-intelligence/","payload":{"type":"click","event":"link","link":{"label":"back-to-programmes"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:25+00:00","page_url":"/programmes/bsc-computer-science-artificial-intelligence/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-08T09:36:26+00:00","page_url":"/programmes/bsc-computer-science-artificial-intelligence/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
```

---

## 6. Bonus Features Implemented

- **REST API Interactivity Filtering**: `GET /wp-json/programs/v1/list` feeds live grouped/filtered programme cards to `@wordpress/interactivity` without pre-rendering hidden DOM grids.
- **Transient Caching**: `aberdeen_get_cached_program_ids()` and `aberdeen_get_ordered_program_types()` cache queries for 1 hour and invalidate automatically on `save_post_program`, `deleted_post`, and `program-type` term mutations.
- **JSON-LD Schema**: `EducationalOccupationalProgram` structured data rendered on `single-program.php`.
- **WP-CLI Seeder**: `wp aberdeen seed` idempotently imports Media Library assets and creates 10 sample programmes.
- **WP-Cron Log Rotation**: Daily archive + 30-day retention cleanup.
- **Automated Test Suite**: `wp eval-file wp-content/themes/aberdeen-mumbai/tests/test-programs-module.php`.

---

## 7. Git Workflow Note

The repository enforces `main -> uat -> dev -> feature/*`:
- `main`: Initialized with `.gitignore` and `style.css` theme header only.
- `uat`: Created from `main`.
- `dev`: Created from `uat`.
- `feature/programs-module`: Branched from `dev`, containing all incremental commits (`docs:`, `feat:`, `test:`).
- Ready-to-open PR sequence (see [GIT-WORKFLOW.md](GIT-WORKFLOW.md)): `feature/programs-module -> dev` → `dev -> uat` → `uat -> main`.

---

## 8. Plan vs Actual

- **No major deviations** from `TASK-UNDERSTANDING.md`.
- **Webpack configuration**: Added a lightweight `webpack.config.js` extending `@wordpress/scripts` so both the classic React admin bundle (`build/admin/index.js`) and the Interactivity API ES module (`build/interactivity/programmes-filter.js`) compile in one `npm run build` pass without overwriting each other's output folders.
- **Single consolidated feature branch**: Kept all logical, atomic commits on `feature/programs-module` branched from `dev` so the local WordPress site remains fully testable while keeping `dev`, `uat`, and `main` clean for PR-only promotion.
