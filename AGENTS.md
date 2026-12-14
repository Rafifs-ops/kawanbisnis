# Project: KawanBisnis

Laravel 13 + Livewire 4 (Flux UI) platform for UMKM AI growth diagnosis. User-facing copy and AI prompts are Bahasa Indonesia (`lang/id.json`); write new code comments/PHPDoc in English.

`README.md` is a detailed, mostly-accurate reference for routes, page hierarchy, DB schema, and the AI pipeline — consult it, but trust `config/` and scripts over prose when they conflict.

## Essential Commands

```bash
composer setup       # deps + .env + key + migrate + npm install + build
composer dev         # serve + queue:listen + Vite (needs Node 22+)
composer test        # config:clear -> lint:check -> phpstan (lvl 7) -> pest
composer ci:check    # same gate as `composer test` (only adds disableProcessTimeout)
composer lint        # fix style with Pint
composer types:check # PHPStan level 7
```

- `composer test` runs Pint in *check* mode, so it fails before tests if style or types fail. Fix style with `composer lint`.
- Single test: `php artisan test tests/Feature/SomeTest.php` or `--filter=testName`.
- After editing PHP: `vendor/bin/pint --dirty --format agent`.

## Architecture Notes

- **No REST API** - All UI is full-page Livewire via `Route::livewire()` (`routes/web.php`). Components in `app/Livewire/`; Filament admin in `app/Filament/Resources/`.
- **AI pipeline** - `ProcessGrowthDiagnosisJob` (3 tries, 300s timeout) runs 4 agents sequentially Analytics → Customer → Marketing → Strategy. It deletes prior `AgentAnalysis`/`ActionPlan` first, so retries are idempotent. Agents implement the `Laravel\Ai\` SDK (`laravel/ai`, not raw HTTP): `Agent`, `HasStructuredOutput` (schema), `HasTools` (`SimilaritySearch` for RAG). The job still `json_decode`s `$response->text` and expects a JSON object. It requires a `BusinessSnapshot` to exist (latest snapshot of the diagnosis's passport), otherwise the diagnosis is marked `failed`.
- **AI config is `config/ai.php`** - single source of truth for provider/model names. OpenRouter models are env-overridable (`OPENROUTER_TEXT_MODEL`, `OPENROUTER_EMBEDDINGS_MODEL`, `OPENROUTER_EMBEDDINGS_DIMENSIONS`); defaults: text `nvidia/nemotron-3.5-super-vl:free`, embeddings `nvidia/nemotron-3.5-embed-1b:free`, 2048-dim. Free models get retired — if diagnoses start failing, check the model still exists on OpenRouter.
- **RAG** - `AgentKnowledge` stores per-agent-type embeddings. Marking an action plan "Tandai Selesai" saves the check-in as strategy knowledge, feeding future diagnoses.
- **Admin** (`/admin`) - requires `users.is_admin = true`, which is not mass-assignable. Tests: `User::factory()->admin()`. To promote a real user: `User::where('email', $x)->update(['is_admin' => true])`.
- **Auth** - Fortify (passkeys + 2FA) + Google OAuth (`app/Http/Controllers/Auth/GoogleController.php`).
- **Models** - fillability uses the PHP 8 attribute `#[Fillable([...])]` (not a `$fillable` property) on all models; follow that style for new models.

## Deployment (Docker)

- Multi-stage `Dockerfile` (vendor build → Vite build → runtime); `docker/entrypoint.sh` is the entrypoint. The runtime frontend build copies `vendor/` in because `resources/css/app.css` imports Flux CSS from it.
- `docker/entrypoint.sh` behavior depends on `CONTAINER_ROLE` (`web` default, `worker`, `scheduler`). Web runs `migrate --force` then `artisan serve` with a background `queue:work`. A queue worker is mandatory — the AI pipeline runs on the DB queue.
- `APP_KEY` must be set at runtime (entrypoint fails fast otherwise); `DATABASE_URL` is mapped to `DB_URL`/`pgsql` for Heroku-style hosts. Healthcheck hits `/up`.

## Gotchas

- **AI is always faked in tests** - never call real OpenRouter. Use `AnalyticsAgent::fake([...])` etc. (all 4 agents must be faked) and run the job with `ProcessGrowthDiagnosisJob::dispatchSync($diagnosis)`. `->preventStrayPrompts()` is used in idempotency tests. Embeddings: `Embeddings::fake([...])`. No `OPENROUTER_API_KEY` needed. Test fixture chain for pipeline tests: `User` → `BusinessPassport` → `BusinessSnapshot` + `GrowthGoal` → `GrowthDiagnosis` (see `tests/Feature/ProcessGrowthDiagnosisJobTest.php`).
- **Build tool is vite-plus** - use `npm run dev`/`build` (or `vp dev`/`build`), not bare `vite`.
- `.npmrc` sets `ignore-scripts=true`, so npm postinstall scripts are skipped.
- Feature tests get `RefreshDatabase` automatically (`tests/Pest.php`); Unit tests do not, so DB-touching Unit tests fail. Tests run sqlite `:memory:` with `QUEUE_CONNECTION=sync` and array cache/mail/session (`phpunit.xml`).
- Root-level `kawan-bisnis*` files are local libsql/Turso DB artifacts - do not commit them. `.ai/`, `.agents/`, and `.github/` are gitignored (Boost-generated) — including the GitHub Actions workflow `README.md` documents, which does not exist here.
- `filament:upgrade` runs on composer autoload dump; `boost:update` runs on `composer update` (and rewrites the `<laravel-boost-guidelines>` block below — don't hand-edit it).
- `database/seeders/AgentKnowledgeSeeder` calls the real embeddings API (needs `OPENROUTER_API_KEY`); it is **not** run by `DatabaseSeeder` (which only creates an admin user).

## Key Files

- AI agents / responses: `app/AI/Agents/` (`AnalyticsAgent`, `CustomerAgent`, `MarketingAgent`, `StrategyAgent`), `app/AI/Responses/`
- Factories exist for every domain model in `database/factories/`.
- MCP server for Boost: `opencode.json` (`php artisan boost:mcp`); skills configured in `boost.json`.

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.5. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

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

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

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

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record durable rules with `record-rule` so the next agent or teammate inherits them instead of working them out again. Pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Always use `record-rule`, never your native memory or notes tool — native memory is personal and session-scoped; only `.ai/rules` is shared with the team and persists in the repo.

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

- Test every code change by adding or updating a test.
- Run the affected tests and ensure they pass.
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

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the feature tests pass, ask the user to run the complete suite with `php artisan test --compact`.

</laravel-boost-guidelines>
