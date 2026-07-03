# AGENTS.md

## Read the spec first (before any work)

The `.agents/` directory holds the authoritative project spec. Read all three before touching code — `task-instruction.md` makes this mandatory:

- `.agents/prd.md` — full product spec for a Temporary Chat Room ("TempChat"). Written in **Indonesian**.
- `.agents/design.md` — design system; UI/UX rules are strict.
- `.agents/task-instruction.md` — workflow rules.

## What this project is

Temporary anonymous chat room app. **No auth/login** by design. Rooms auto-expire after 24h with cascade-delete cleanup via a scheduled command. "Realtime" is **AJAX polling every 2s, not websockets**.

Typing indicator has a non-obvious split that's easy to get wrong: POST `/room/{code}/typing` updates `typing_at` (debounced 300ms, only when actually typing); a **separate read-only** GET `/room/{code}/typing/status` is polled — never POST to read typing state.

## Tasklist workflow (required)

After completing each task or task group, update `.agents/tasklist.md`: mark items `[x]` with a ✅, note the files touched, and refresh the overall `Progress: NN%` line. Do this **before** reporting back.

## Commands

- `composer dev` — primary dev command. Runs `artisan serve` + `queue:listen` + `pail` (logs) + `npm run dev` (Vite) concurrently via `concurrently`.
- `composer test` — clears config cache, then runs `php artisan test`.
- Single test: `php artisan test --filter=TestName` (or pass a path: `php artisan test tests/Feature/MyTest.php`).
- Lint/format: `vendor/bin/pint` (no `pint.json` → defaults).
- Build assets: `npm run build`. Dev Vite is started by `composer dev`.

## Testing

- PHPUnit 12 (no Pest). Tests run on **in-memory sqlite** with array cache/session/mail and sync queue — no DB server or external services needed.
- `phpunit.xml` sets the testing env; don't rely on `.env` for tests.

## Stack

- PHP `^8.3`, Laravel framework `^13.8` (Tinker 3), PHPUnit 12. The folder is named `laravel11` but this is **Laravel 13** — trust `composer.json`.
- Frontend: Tailwind CSS v4 (via `@tailwindcss/vite`), Vite 8, `laravel-vite-plugin`.
- `.npmrc` sets `ignore-scripts=true` — `npm install` skips postinstall scripts by design.
- PRD targets MySQL; the default `.env.example` and tests use sqlite.

## Design system — non-default constraints

From `.agents/design.md` (follow strictly for all UI; overrides Tailwind defaults):

- Dark mode only. Palette: primary `#E5E4DF`, secondary `#7B7A74`, accent `#5FB5D6`, bg `#161614`, surface `#1D1D1B`.
- Single-accent rule: cyan `#5FB5D6` is the only interactive color — exactly one accent action per screen.
- No gradients; flat only. Fonts: JetBrains Mono (display/headings/labels) + Inter (body).
