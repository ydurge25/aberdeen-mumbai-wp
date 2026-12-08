# Task Understanding — University of Aberdeen Mumbai WordPress Practical

## 1. Summary
I am building a custom, responsive WordPress classic theme (`aberdeen-mumbai`) for the University of Aberdeen Mumbai campus without any third-party or custom plugins. The theme converts the provided University Website design (Home page, Lead form popup, Thank You alert, and Related/Programs screens) into WordPress templates powered by a `program` Custom Post Type and `program-type` hierarchical taxonomy (`Undergraduate`, `Postgraduate`). On the backend, program metadata (Academic Year, Duration, and a reorderable, collapsible Content Sections repeater with Media Library integration) is registered via `register_post_meta()` (`show_in_rest => true`) and edited through a custom-styled React UI built with `@wordpress/element` and `@wordpress/scripts`. On the frontend, custom rewrite rules serve `/programmes`, `/programmes/{term}`, and `/programmes/{slug}` without slug collisions, using a single reusable program card component, a WordPress Interactivity API filter bar backed by REST API fetches, and a delegated `data-track` click-tracking pipeline that logs sanitized JSON Lines events to a protected server log file.

---

## 2. Task Breakdown & Order of Execution (8-Hour Estimate)

| Order | Work Package | Est. Time | Details |
| :--- | :--- | :--- | :--- |
| 1 | Task Understanding & Git Setup | 0.5h | Read brief, initialize `main -> uat -> dev -> feature/programs-module`, write `TASK-UNDERSTANDING.md`. |
| 2 | Theme Foundation & Static Port | 1.0h | Set up `aberdeen-mumbai` classic theme, `functions.php`, enqueue assets, port Home page, header, footer, lead modal, and thank-you banner. |
| 3 | CPT, Taxonomy & Meta Registration | 0.75h | Register `program` CPT, `program-type` taxonomy (`Undergraduate`, `Postgraduate`), and `register_post_meta()` fields with REST schema & sanitization. |
| 4 | React Admin Metabox UI (`@wordpress/element`) | 1.5h | Configure `@wordpress/scripts`, build custom-styled React metabox (Academic Year, Duration, Content Sections repeater with add, remove, drag/button reorder, collapse/expand, `wp.media` picker) + nonce/capability save handler. |
| 5 | Frontend Routing, Breadcrumbs & Reusable Card | 1.0h | Add priority-ordered rewrite rules for `/programmes`, `/programmes/{term}`, `/programmes/{slug}`, activation flush, dynamic `<title>`, breadcrumbs, and `aberdeen_render_program_card()` / `template-parts/program-card.php`. |
| 6 | Program Archive, Term Archive & Detail Page | 1.0h | Build `archive-program.php`, `taxonomy-program-type.php`, and `single-program.php` (detail layout, dynamic repeater sections, related programmes, Apply/Enquire CTAs, JSON-LD schema). |
| 7 | Interactivity API Filter & REST Endpoint | 1.0h | Implement `GET /wp-json/programs/v1/list`, `data-wp-interactive` filter bar (`All / Undergraduate / Postgraduate`) with `history.pushState`, loading/empty states, and non-JS `<a href>` fallbacks. |
| 8 | Click Tracking, Seeder, Tests & Docs | 1.25h | Build `program_track_attr()`, delegated frontend beacon/keepalive tracker, `POST /wp-json/programs/v1/track` with strict validation & `LOCK_EX` logging, WP-CLI seeder (10+ programs), unit tests, README, and DB/WXR export. |

---

## 3. Architecture & Planned Folder Structure

Everything lives inside the custom theme (`wp-content/themes/aberdeen-mumbai/`) so zero third-party or custom plugins are required.

```text
aberdeen-mumbai/
├── style.css                       # Theme metadata header
├── functions.php                   # Modular loader for inc/ files
├── header.php / footer.php         # Global header, navigation, footer, lead modal
├── front-page.php                  # Home page matching Figma / University_Website_WP
├── archive-program.php             # /programmes (grouped by type + Interactivity API filter)
├── taxonomy-program-type.php       # /programmes/undergraduate & /programmes/postgraduate
├── single-program.php              # /programmes/{slug} detail page + related programs + JSON-LD
├── inc/
│   ├── setup.php                   # Theme supports, menus, asset & script-module registration
│   ├── cpt-program.php             # program CPT & program-type taxonomy + default terms
│   ├── meta-program.php            # register_post_meta() + React metabox + nonce save
│   ├── routing.php                 # Conflict-free rewrite rules, rewrite flush, document title
│   ├── cache.php                   # Transient caching & invalidation hooks
│   ├── template-tags.php           # Reusable card helper, breadcrumbs, JSON-LD helper
│   ├── rest-programs.php           # GET /programs/v1/list for Interactivity API filtering
│   ├── tracking.php                # program_track_attr(), POST /programs/v1/track, LOCK_EX logger, WP-Cron rotation
│   └── seeder.php                  # WP-CLI `wp aberdeen seed` + idempotent 10-program seeder
├── template-parts/
│   ├── program-card.php            # Reusable card (image, title, academic year, duration ONLY)
│   ├── breadcrumbs.php             # Context-aware tracked breadcrumbs
│   └── lead-modal.php              # Register-your-interest popup + Thank You view
├── src/
│   ├── admin/                      # React (@wordpress/element) metabox source + custom CSS
│   └── interactivity/              # WordPress Interactivity API module (store + actions)
├── build/                          # Compiled production assets from @wordpress/scripts
├── assets/
│   ├── css/main.css                # Full responsive design system & programme views
│   ├── js/main.js                  # Navigation drawer, hero slider, modal interactions
│   ├── js/tracker.js               # Vanilla JS delegated click-tracking sender
│   └── images/                     # Theme & seed image assets
└── tests/
    └── test-programs-module.php    # Automated verification suite
```

---

## 4. Technical Approach

- **(a) Theme, CPT, React Admin UI & Routing**:
  A classic PHP theme preserves pixel-accurate parity with the provided design tokens (`#0B1E2D` navy, `#FAB825` gold, `#FEF5DE` cream, `Plus Jakarta Sans` & `Outfit`) without block-wrapper CSS interference. Custom meta keys (`program_academic_year`, `program_duration`, `program_content_sections`) are registered with `register_post_meta()` (`show_in_rest => true` and explicit JSON schema). The React admin metabox uses `@wordpress/element` + `@wordpress/scripts`, styled purely with custom CSS cards, drag-and-drop / up-down reordering, collapsible rows, and `wp.media` image selection, saved through nonce- and capability-protected server handlers. Custom rewrite rules explicitly match `^programmes/(undergraduate|postgraduate)/?$` before `^programmes/([^/]+)/?$` so taxonomy archives and single programs never collide.

- **(b) Click-Event Data Tracking**:
  A single PHP helper `program_track_attr( $event, $label, $section, $component )` constructs the payload array and returns `data-track="' . esc_attr( wp_json_encode( $payload ) ) . '"`. A lightweight vanilla JS module uses event delegation on `document` (`e.target.closest('[data-track]')`), parses JSON inside `try/catch`, and dispatches via `fetch(..., { keepalive: true })` (with `navigator.sendBeacon()` fallback) so navigation is never blocked and dynamically rendered cards work automatically without re-binding. On the server, `POST /wp-json/programs/v1/track` validates REST nonce + rate-limit transient + strict schema (whitelisting `type`, `event`, `label`, `sectionName`, `uiComponent` and dropping unknown keys), appends JSON Lines with `LOCK_EX` to `wp-content/uploads/logs/data-track.log` (protected by `.htaccess`, `web.config`, and `index.php`, and filterable via `apply_filters`), and excludes all PII.

- **(c) WordPress Interactivity API Usage**:
  The `/programmes` filter bar uses `wp_enqueue_script_module` with `@wordpress/interactivity` (`data-wp-interactive="aberdeen/programmes"`, `data-wp-on--click`, `data-wp-bind--aria-current`, `data-wp-bind--hidden`, `data-wp-class--is-active`). Filter links remain standard `<a href>` URLs so filtering works cleanly without JS. With JS enabled, clicks call `actions.filterByType`, set loading state, fetch JSON/HTML cards from `GET /wp-json/programs/v1/list` (implementing the REST API bonus), update the URL via `history.pushState()`, handle `popstate` navigation, and render either grouped sections (for `All`), filtered grids, or an accessible empty state.

---

## 5. Assumptions

1. **Related Program Screen Layout**: Since `University_Website_WP` includes the Home page, Lead form popup, and Thank You screen, and Figma remote inspection was unavailable, the `/programmes`, `/programmes/{term}`, and `/programmes/{slug}` screens are built using the exact same design system tokens, typography, card styles, and responsive grid rules.
2. **Log File Naming**: The brief mentions both *"Use daily log files (e.g. tracking-2026-10-01.log)"* and *"Log file should be inside the `uploads/logs/` with name `data-track.log`"*. I default the active log file to `wp-content/uploads/logs/data-track.log` (filterable via `program_tracking_log_path`), and implement WP-Cron log rotation that archives logs into daily `tracking-YYYY-MM-DD.log` files and prunes archives older than 30 days.
3. **Classic Theme Choice**: A classic theme is chosen over a block theme for direct template/rewrite control and exact CSS parity with the Figma HTML export while still using modern WP APIs (Interactivity API script modules, React `@wordpress/element`, REST API).
4. **Build Artifacts**: Per the brief's rule (*"Always commit build/ only if you state that in the README"*), `build/` is committed to Git so the theme works immediately on activation without requiring `npm run build`, while `node_modules/` and `*.log` remain gitignored.

---

## 6. Questions (Proceeding with Stated Assumptions if Unanswered)

1. Are there any additional programme fields beyond Academic Year, Duration, and Content Sections expected on the `/programmes` listing cards? *(Proceeding with strict adherence to "The card displays only: Image, Program name, Academic year, Duration".)*
2. Should the "Apply now" link on the Single Program page navigate to an application route/section or trigger the registration flow? *(Proceeding with a tracked `"Apply now"` link pointing to `#apply` / admissions anchor and a tracked `"Enquire now"` button that opens the Lead Form popup pre-selecting the current programme.)*
3. Should `uploads/logs/data-track.log` be the active write target with daily rotation? *(Proceeding with `uploads/logs/data-track.log` + filter hook + WP-Cron 30-day rotation.)*

---

## 7. Risks & Mitigation

| Risk | Impact | Mitigation / Cut Priority |
| :--- | :--- | :--- |
| Rewrite rule collision between `/programmes/{term}` and `/programmes/{slug}` | 404s on term or single pages | Register explicit top-priority regex matching valid `program-type` slugs before generic single slug rule; auto-flush on activation. |
| `@wordpress/scripts` module bundling for both classic React (`admin.js`) and ESM Interactivity (`programmes-filter.js`) | Build errors or missing `@wordpress/interactivity` import | Configure `webpack.config.js` or separate ESM build target with `wp_register_script_module` externalizing `@wordpress/interactivity`. |
| `navigator.sendBeacon` cannot send `X-WP-Nonce` headers | 403 on tracking endpoint | Use `fetch(url, { method: 'POST', keepalive: true, headers: { 'X-WP-Nonce': nonce } })` with `sendBeacon` fallback carrying `_wpnonce` query parameter. |
| Time overrun on bonus items | Incomplete core tasks | Core CPT, React UI, routing, card, detail page, Interactivity API, and tracking are prioritized first; bonus items (WP-Cron, JSON-LD, transients, unit tests) follow after core verification. |
