# Anti-Spam Guard: rules for whoever changes the code

A phpBB 3.3 extension (PHP 8.4): a self-hosted ALTCHA captcha and other checks against spam. `README.md` describes what it does. This file holds what the code does not say.

## Commands

Everything runs in Docker, through `make`.

| You changed | Run |
|---|---|
| Anything | `make quality` (also the pre-commit hook) |
| `infrastructure/`, `captcha/`, `cron/`, `event/`, `migrations/`, `config/` | `make integration` |
| Forms, settings page, enabling or disabling | `make functional` (slow: once the code is final) |
| A rule of `domain/` or `application/` | `make infection`, to see whether the tests prove it |
| What goes into the archive | `make epv`, after the commit: the archive is built from `HEAD` |

Locally, the tests run on SQLite. GitHub runs them on MariaDB and PostgreSQL too: write queries that the three accept. Write the failing test first. Commits follow Conventional Commits, in English.

## Layers

`domain/` depends on nothing; `application/` on `domain/` only; `infrastructure/` implements their interfaces, and alone uses the ALTCHA library. phpBB calls `captcha/`, `cron/`, `event/` and `migrations/`.

A new top-level directory needs a layer in `deptrac.yaml` and a line in `phpstan.neon`. If it is not for a board, it also needs `export-ignore` in `.gitattributes`.

## Style

- phpBB's: tabs, `snake_case` for classes and methods, braces on their own line.
- Comments say why, never what.
- `ext.php` is written for old PHP versions on purpose: it is what refuses them.
- `tests/integration` and `tests/functional` run with phpBB's PHPUnit 9, `tests/unit` with ours: no attributes in the first two.
- Every text exists in `language/en` and `language/fr`, with the same keys in the same order.

## Rules that no change may loosen

- A solved calculation is used once. The primary key decides between simultaneous requests, through `tolerant_insert`: never a `SELECT` before the `INSERT`.
- No third party: nothing is loaded from, or sent to, another site, and no cookie is added.
- An IP address is stored only as a signed fingerprint, for a day or so. The activity is numbers only, erased after 90 days.
- Disabling the extension selects phpBB's image captcha again. Otherwise the registration form stops working.
- The captcha service is not shared (`shared: false`): phpBB keeps the state of a form in it.

## Files that are not ours

Never edit them by hand: `altcha.min.js`, `pbkdf2.js` and `altcha.css` come from `dev/update_widget.sh`, `data/disposable_domains.txt` from `dev/update_disposable_domains.sh`. Read the diff after an update.

## Before you finish

- The README changes with the behaviour it describes, and `CHANGELOG.md` with what an administrator notices.
- A released migration never changes: add another one.
- A release is a tag `v<version>` equal to the `version` of `composer.json`. Pushing it publishes the archive, with the first section of `CHANGELOG.md` as notes: only when the maintainer asks.
- Never correct the copy installed on a board: correct this repository, then install the archive.
