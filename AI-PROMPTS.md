# AI Tool Disclosure & Prompt Log

## AI Tool Used
- **Tool**: Antigravity AI Coding Assistant (Google DeepMind)

## Summary of Prompts & Usage
1. **Requirements Analysis & Task Understanding**:
   - Prompted with the WordPress Practical Test brief (`WordPress_Practical.docx (3).pdf`), Figma link, and starter `University_Website_WP` HTML/CSS/JS template to produce a structured implementation plan (`TASK-UNDERSTANDING.md`), identify edge cases (rewrite collision between `/programmes/{term}` and `/programmes/{slug}`, tracking nonce/beacon safety, log file protection), and define the modular theme architecture.
2. **Custom Post Type, Taxonomy & React Admin UI**:
   - Generated custom post type (`program`), hierarchical taxonomy (`program-type`), `register_post_meta()` definitions with REST schemas, and a custom-styled `@wordpress/element` React metabox (`src/admin/`) featuring drag-and-drop and button reordering, collapsible repeater rows, and `wp.media` integration.
3. **Frontend Templates, Interactivity API & Click Tracking**:
   - Converted the static HTML/CSS/JS template into a classic WordPress theme (`header.php`, `footer.php`, `front-page.php`, `archive-program.php`, `taxonomy-program-type.php`, `single-program.php`), implemented the reusable `template-parts/program-card.php` component, built the `@wordpress/interactivity` REST-powered filter bar (`src/interactivity/programmes-filter.js`), and created the `program_track_attr()` helper + `POST /wp-json/programs/v1/track` JSON Lines logging endpoint.
4. **Verification, Seeding & Documentation**:
   - Built the WP-CLI seeder (`wp aberdeen seed`) to import Media Library images and seed 10 sample programmes, wrote the automated test suite (`tests/test-programs-module.php`), and verified live HTTP routes and tracking logs.
