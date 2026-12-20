# PHP API client (`packages/api-client/`)

`rocketeers-app/rocketeers-api-client`: a small client that reports errors from any PHP app to
Rocketeers. Split automatically to `rocketeers-app/api-client`; change it here, never in the split.

- **PHP 7.0 and up, no dependencies.** It runs in old apps: no typed properties, enums, `match`,
  named arguments or other syntax newer than 7.0, and no Composer packages. This overrides the
  PHP style in the root `AGENTS.md` where they clash.
- **Shared test vectors:** `tests/Fixtures/vectors/redactor.json` is shared with
  `packages/laravel-rust`. After an intended change to `Redactor`, regenerate with
  `php packages/laravel-rust/tests/vectors/generate.php` from the repository root, and run the
  tests of both packages.
- Note every change in `CHANGELOG.md`.

## Running the checks

```bash
composer test          # Pest
```
