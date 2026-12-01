# Archive: design-system redesign, removed (27 Nov 2026)

The owner decided not to go ahead with the redesign. The site is back to how it was
before design-system phase 1. This folder keeps a copy of the removed work in case any
of it is wanted later.

## What was rolled back
- Phase 3 (pages):
  - SSL page: restored from _backup/2026-11-27-ds-ssl, together with the footer,
    layout, components.css, ssl-catalogue.js, config/pages.php and PagesTest.
  - Domains page: restored from _backup/2026-11-27-ds-domains.
- Phase 2 (components):
  - Removed resources/views/components/ds/, resources/views/pages/styleguide.blade.php,
    public/assets/css/components.css and public/assets/css/styleguide.css.
  - routes/web.php and tests/Feature/SeoTest.php restored from
    _backup/2026-11-27-design-components (the /styleguide route and its test are gone).
- Phase 1 (tokens): public/assets/css/tokens.css restored from
  _backup/2026-11-27-design-tokens (the original seven brand colours).

No other work changed (live prices, new pages, home links and so on).

## Checked after the rollback
- No file references `x-ds`, `ds-` classes, `--ds-` tokens, components.css,
  styleguide or hide_footer_help.
- Every page loads, and the footer help banner shows on every page again.
- /styleguide returns 404.
- SSL and Domains match their "before" screenshots.
- 12 tests pass.

## Contents of this folder
- The final versions of the removed files: the ds components, styleguide page and CSS,
  components.css and tokens.css with the --ds- tokens.
- The half-migrated Domains view.
- routes/web.php and SeoTest.php with the styleguide additions.
