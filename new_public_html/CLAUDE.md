<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

# Project: zharkov.com.ua

Business site of Serhii Zharkov (corporate trainings, open trainings, coaching, consulting). Laravel 13, PHP 8.5, SQLite, Filament v3.3 admin at `/admin`, Blade + Bootstrap 5. Public UI is static-asset driven: no `@vite` in views, no npm build step.

## Architecture

**Stack and layout**
- DB: SQLite, `database/database.sqlite` (`DB_CONNECTION=sqlite`, `DB_DATABASE` optional absolute path).
- Admin: Filament panel `admin` (`/admin`). Resources in `app/Filament/Admin/Resources`: ContentBlock, Entry, FeedbackMessage, Page, Review, SiteSetting, Slider, Video. Only `User` with panel `admin` can log in.
- Public Blade: `resources/views/frontend/`. Live layout is `layout.blade.php`. `layout_legacy.blade.php` and `public/frontend/*.html|*.php` are legacy copies: do not edit or use as source.
- Styling: single file `public/frontend/css/site.css`. Dark mode via `[data-bs-theme="dark"]`, toggle stored in `localStorage` key `theme`. Scripts: `public/frontend/js/app.js`, Owl Carousel.
- Do not create new top-level folders without approval.

**Routes** (`routes/web.php`)
- `/` HomeController: sliders, future on-main events, on-main cases, 3 on-main articles, 6 published reviews, all `content_blocks`. Sections in `views/frontend/sections/home_*.blade.php`.
- `/articles`, `/events`, `/cases` (+ `/{slug}`): EntryController. `/entries/{slug}` 301s to the typed route.
- `/reviews` (12 per page), `/video` (VideoController), `/contacts` (SiteSetting key/value pairs).
- `/lang/{locale}` (uk|ru|en): sets session and forever cookie `locale`, redirects back.
- `POST /feedback`: FeedbackController@store, `throttle:3,1`.
- `/sitemap.xml`.
- Redirects: `/business-coaching` to `/about-me`, `/poleznoe` to `/articles`.
- Catch-all `/{slug}` (must stay last): PageController. Looks up `pages` by slug; falls back to hardcoded pages (about-me, corporate-trainings, open-trainings, coaching, counseling) and 301s article slugs. Regex excludes `admin|livewire|filament`.

**Models** (`app/Models`)
- `Entry`: `type` in article|case|event; slug, title, preview_body, body, images (array), on_main, category, sort_order, published_at.
- `Page`: slug, name, caption, body, is_active.
- `Review`: author_name, author_title, content, rating, avatar, source_image(_2), source_caption, is_published.
- `Slider` (is_active, sort_order), `ContentBlock` (key), `Video` (youtube_url, is_active), `SiteSetting` (key, value), `FeedbackMessage`.
- `Group`: empty unused stub.
- All content models use `guarded = []`.

**Views**
- `frontend/home.blade.php` includes `sections/`: home_intro, home_services, home_info, home_cases, home_reviews, home_feedme, home_clients.
- `frontend/includes/`: header, footer, turnstile.
- Other pages: case_list, case_page, events, page, reviews, video, contacts, `partials/article_catalog`.

## i18n

- Locales: `uk` (default and fallback, `APP_LOCALE=uk`), `ru`, `en`.
- `App\Http\Middleware\SetLocale` (appended to the web group): cookie `locale`, then session `locale`, then `uk`. Invalid values fall back to `uk`.
- UI strings: `lang/uk.json`, `lang/ru.json`, `lang/en.json`. Keys are the Ukrainian source strings or dotted keys (e.g. `stats.title`). Add a new key to all three files.
- DB content: base column is Ukrainian (`title`). Translations live in `{field}_ru` and `{field}_en` columns on `entries`, `pages`, `reviews`, `sliders`, `content_blocks` (migrations `2026_11_25_000001`, `000002`).
- `App\Models\Concerns\HasTranslations`: `translated('field')` returns the uk value for `uk`, else the `_ru`/`_en` value, falling back to uk when empty.
- Filament: translatable forms use a `Tabs` component titled "Переклади" with three tabs (UA, RU, EN) in EntryResource, PageResource, ReviewResource, SliderResource. Keep this structure when adding translatable fields.
- URLs are not localized: locale comes only from cookie/session.

## Seeders (source of truth for content)

- `DatabaseSeeder` calls `SiteContentSeeder`, which calls `TranslationsSeeder` at the end.
- `SiteContentSeeder`: contact settings, 5 pages, 12 entries, 10 reviews, 2 videos. Uses `updateOrCreate` keyed by slug / setting key / author_name / youtube_url. Legacy data: `database/seeders/data/legacy_events.json`, `legacy_training_programs.json`.
- `TranslationsSeeder`: reads `database/seeders/data/translations.json`, writes `_ru`/`_en` columns for tables entries, pages, reviews, sliders, content_blocks. Matches rows by `id` plus `slug` / `author_name` / `key`.
- Rules:
  1. Content changes go into the seeders or `data/*.json`, then re-run: `php artisan db:seed --class=SiteContentSeeder --force`.
  2. Re-seeding overwrites matching records. Admin edits to seeded slugs are lost unless mirrored in the seeder.
  3. Never run `migrate:fresh`, `db:wipe`, or delete/replace `database/database.sqlite` without re-seeding right after (`db:seed --force`). On production, back up the DB file first.
  4. Do not change existing `slug` values: they are seeder identities and public URLs.
  5. Do not renumber or reorder ids in `translations.json`: its matching depends on ids.

## Forbidden

- Touching `vendor/`, or changing `composer.json` / `package.json` dependencies without approval.
- Wiping the DB without re-seeding (see Seeders).
- Breaking `public/frontend/img/infograf-{uk,ru,en}.png`. `sections/home_info.blade.php` loads `infograf-{locale}.png` (declared 1280x576). Keep all three names.
- Removing the UBA badge: `.uba-badge` links to uba.top in `home.blade.php` (2x) and `page.blade.php`. Its CSS lives in `site.css`.
- The clients section (`sections/home_clients.blade.php`, anchor `#clients`): 41-company matrix with sector filters and search (`showcase.js`/`showcase.css`). Do not remove companies or the filter. Scan lightbox lives in `showcase.js` too.
- Forms (contact/feedback): do not remove the `website` honeypot, the `throttle:3,1`, Turnstile verification (`includes/turnstile.blade.php`, `services.turnstile.*`), `TelegramFeedbackNotifier`, or `FeedbackEmailNotifier` (both in `app/Services`). In production, submissions are refused when Turnstile keys are missing (by design).
- Committing or printing `.env` values, bot tokens, or Turnstile secrets.
- Editing legacy static files: `public/frontend/*.html`, `public/frontend/feedback.php`, `main.css.bak`, `public/admin_legacy`.

## Environment keys

See `.env.example`. Relevant: `APP_URL`, `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `DB_*`, `MAIL_*`, `FEEDBACK_NOTIFICATION_EMAIL`, `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID`, `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY`. Deploy steps: Obsidian note `01-Projects/Zharkov-Business-Site/02_Production_Deploy_Checklist.md`.

## Anti-Sterile UI Rule
- Unslop removes only cheap AI cliches: stock purple gradients, pointless blur/glow, uniform SaaS card grids.
- NEVER make UI boring or monotone as a side effect of cleanup.
- NEVER silently remove 3D, Canvas, WebGL or complex interactive elements.
- Major redesign or removal of such elements requires 2-3 concepts approved by the user first.

## Verification First
- Backend (Laravel): run `php artisan test` (PHPUnit) and keep it green before reporting done.
- Frontend: verify with Playwright MCP at 1440px and 390px; zero console errors required.
