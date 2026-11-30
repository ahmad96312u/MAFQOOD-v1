# Project Structure Implementation Plan

**Goal:** Apply the Front/User separation demonstrated by the Balqis reference to Luqya, preserving behavior.

**Architecture:** Front controllers render public pages; User controllers handle authenticated workflows; Admin and RolePermession retain their existing access boundaries. Routes and Blade directories mirror those areas. Actions and services are grouped by their real responsibility without adding generic layers.

**Tech Stack:** Laravel 13, PHP 8.4, Blade, existing vanilla JavaScript and CSS.

## Constraints

- Preserve URLs, route names, middleware, policies, translations, schema and appearance.
- Preserve all existing local work. No commits, push, migration, seeding or new dependencies.
- Reference: https://github.com/muhammed-bedran/balqis/tree/main/app/Http/Controllers
- Keep project-specific Admin naming rather than importing the reference's Dashboard URL scheme.

## Tasks

- [x] Capture current route contracts and source snapshots under ignored local logs.
- [x] Move public controllers to `app/Http/Controllers/Front` and authenticated controllers to `User`; split public Item read actions from owner mutations.
- [x] Make `routes/web.php` a small loader for `front.php`, `user.php`, `admin.php`, and the existing role-permission routes. Preserve route registration order.
- [x] Group user requests under `Http/Requests/User`, actions under `Actions/Items` and `Actions/Profile`, administration services under `Services/Admin`, and ownership verification under `Services/Ownership`.
- [x] Move authenticated Blade views under `views/user`, public authentication views to `views/auth`, and the admin login to `views/admin/auth`. Keep shared item partials under their existing shared location.
- [x] Extract repeated category validation and user profile/password validation into Form Requests; preserve validation rules, Gate behavior and checkbox defaults.
- [x] Update imports, view references and existing tests together. Keep historical audit documents historical.
- [x] Add behavior tests for the extracted validation and compare route signatures and middleware against the snapshot.
- [x] Run focused/full tests, Pint, Blade/route caching, and frontend build. Clear generated development caches afterwards.
- [x] Document the resulting file map and request flow in `docs/project-structure.md`.

## Review focus

- Public item route must not absorb `/items/create`.
- Resource route binding variable names must remain stable.
- FormRequest authorization must use the correct guard and precede validation.
- Both full and JSON conversation responses must reference the moved message partial.
- Admin login must keep its separate language selector and guard.
- New file paths must be loadable through PSR-4 with no leftover imports of old classes.

Execution remains in the current checkout to preserve the user's existing uncommitted work; no delegation or integration actions are required.
