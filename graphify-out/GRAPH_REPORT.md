# Graph Report - JavaFit (2026-05-09)

## Summary
- Scope updated for the current `2026-05-09` project layout.
- Root pages now map cleanly to `assets/php/*_init.php` controllers.
- Core runtime is centered around `bootstrap.php`, `connection.php`, `lang.php`, shared config, and Composer autoload.
- Legacy references from the old graph such as stale doc nodes and the outdated `assets/lang/*` path assumptions were removed.

## Current Shape
- 87 nodes
- 123 edges
- 9 communities
- 6 hyperedges

## Architecture Hubs
1. `assets/php/connection.php`
2. `assets/php/bootstrap.php`
3. `assets/php/lang.php`
4. `assets/php/enviarcorreos.php`
5. `assets/php/stripe_utils.php`
6. `assets/php/pending_registration_utils.php`

## Main Communities
- `Entry Pages`: root-facing PHP pages plus shared `header.php` and `footer.php`.
- `Init Controllers`: the `*_init.php` layer that now defines page bootstrapping.
- `Shared Runtime Core`: bootstrap, connection, i18n, config files, autoload, and shared partials.
- `Auth and Profile Services`: login, registration, password recovery/change, profile updates, and Google auth entrypoints.
- `Routine and Exercise Services`: routine persistence, chatbot, and exercise access.
- `Billing and Stripe`: checkout creation, Stripe success/webhook sync, cancellation, and shared Stripe helper logic.
- `Admin and Messaging`: admin bulk email flow and contact-mail backend.
- `Frontend Assets`: JS modules bound to pages and POST endpoints.
- `Tooling and Data`: service worker, asset minifier, and SQL schema entrypoint.

## Important Flows
- `Root Page -> *_init.php Pattern`
  The project now consistently routes page setup through `assets/php/*_init.php` files.
- `Bootstrap + Connection + i18n Core`
  `connection.php` pulls in `bootstrap.php`, `lang.php`, `google_auth.php`, Composer autoload, and maintenance state.
- `Registration and Verification Flow`
  Registration now clearly depends on `pending_registration_utils.php` plus shared mail delivery.
- `Routine Generation and Persistence`
  `rutina.php`, `cuerpo.php`, `rutina.js`, and routine endpoints form a coherent workflow.
- `Plans, Checkout, and Subscription Sync`
  Billing is now easier to navigate through `stripe_utils.php` as the shared helper node.
- `Admin Messaging and Contact Mail`
  Both admin bulk email and public contact mail meet at `assets/php/enviarcorreos.php`.

## What Changed From The Previous Graph
- Replaced stale language-file assumptions with the real `assets/lang/es.php` and `assets/lang/en.php`.
- Added the newer helpers `pending_registration_utils.php` and `stripe_utils.php`.
- Added `status.php`, `maintenance.php`, `adminlogs.php`, and their init/config dependencies.
- Reframed the graph around the actual architectural split described in the current README.
- Removed old noise from obsolete report/document nodes that no longer represent the live structure.
- `graph.html` now reads the maintained `graph.json` model instead of shipping a stale embedded dump.

## Suggested Questions
- Which pages bypass `connection.php` and rely only on `bootstrap.php` or shared partials?
- Where does maintenance state enter the request lifecycle?
- Which JS files talk directly to backend endpoints versus only enhancing a local page?
- Which billing handlers depend on `stripe_utils.php` and Composer autoload?
- Which auth flows share `enviarcorreos.php`, and where is temporary registration state persisted?
