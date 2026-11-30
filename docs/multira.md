# Multira integration

This project uses the same `melbedran/multira` package and public API as
[Balqis](https://github.com/muhammed-bedran/balqis).
The upstream documentation is at https://github.com/muhammed-bedran/Multira.

## Laravel 13 compatibility

The upstream package declares Laravel 11/12 support. Its source is retained under
`packages/Melbedran/Multira`, with the Illuminate dependency constraints extended
to Laravel 13. Composer installs that local path package; Laravel is not downgraded.
The application integration is verified by `MultiraLocalizationTest` on Laravel 13.

`App\Support\SiteLocalization` extends the package's route registration so both
languages are registered together and remain available with Laravel route caching.
Application middleware applies the URL locale and supplies URL defaults, then removes
the locale parameter before dispatching existing controllers.

## Routing and UI text

Only public pages are wrapped in `Multira::routes(...)`: `/ar`, `/en`, search,
categories, item details, and information pages. Auth, admin, and private user
panels keep their existing URLs. Previous public URLs redirect to the chosen locale.
The package switch-route name is retained and preserves public paths and query strings.
Switching language on a private panel preserves that panel's URL.

Fixed UI translations use normal Laravel PHP language files, including
`lang/ar/website.php`, `lang/en/website.php`, and the `pages.php` files. The homepage report strip's existing
markup and animation are intentionally preserved.

The `interface.php` catalogs cover authentication, private user pages, admin
resources, validation messages, action confirmations, and accessibility labels.
JavaScript receives only the interface keys it uses through the shared
`<x-interface-translations />` payload and the `translate()` module.

Public login/register pages have a language switcher. Admin language is selected
only on `/admin/login` using `/admin/login/language/{locale}` before authentication.
It is saved in `admin_locale`, independently of the public site's `locale` session
value. Authenticated admin pages apply that preference without showing a switcher;
changing it requires signing out and selecting the language at login.

## Model translations

- Categories: source field `name_ar`.
- Items: source fields `title` and `description`.
- Source language: Arabic; target language: English.
- Storage: `lang/en.json`, keyed by source text, as designed by Multira.
- Missing entries fall back to the source text. Existing category `name_en` values
  are preserved and were imported without overwriting existing JSON translations.

Use `<x-multira-translations ... />` inside the admin category/item edit forms.
The application publishes the package view with the site's existing form components.
Save/delete translation buttons submit the surrounding form to Multira's controller
without saving unrelated fields. Save the ordinary form separately to change the
underlying model. No machine translation service is used.

Translation mutation routes are under `/admin/multira`, require an active admin
session, and check `categories.update` or `items.update`. Package default public
translation-writing routes are disabled. Ownership questions, answers, contact
details, and user records are not registered as translatable fields.

## Verification

```sh
php artisan test --filter=MultiraLocalizationTest
php artisan route:cache
# Verify both /ar and /en, then clear the cache in development if desired.
php artisan route:clear
npm run build
```
