# Anti-Spam Guard (with ALTCHA)

![Tests](https://github.com/Kira-kyuukyoku/phpbb-ext-antispam/actions/workflows/tests.yml/badge.svg?branch=main)
![phpBB](https://img.shields.io/badge/phpBB-3.3-105289)
![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?logo=php&logoColor=white)
![PHPStan](https://img.shields.io/badge/PHPStan-level_10-1099A8)
![License](https://img.shields.io/badge/license-GPL--2.0--only-green)

An extension that protects the forms of a phpBB 3.3 board against spam. It uses [ALTCHA](https://altcha.org/): the visitor's browser solves a small calculation in the background. No puzzle, no third-party service, no tracking.

![The registration form, with the calculation done](docs/screenshots/registration.png)

Independent extension, not affiliated with ALTCHA or phpBB.

## What it does

| Protection | Where | Default |
|---|---|---|
| Signed calculation, valid for a limited time and usable once | Every form where phpBB asks for a captcha: registration, login after several failures, guest posts, reports | Low difficulty, 5 minutes |
| Trap field, invisible to visitors | Same forms | On |
| Minimum time to fill in the form | Registration | 3 seconds |
| Disposable e-mail addresses refused (12,700 domains, shipped with the extension) | Registration, and change of address in the profile | On |
| Limit per IP address | Same forms | 10 attempts, 5 regained per minute |
| Fixed limit on requests for a calculation | Same forms | 10 per minute and per IP address |

It stops automated registrations. It does not stop a human paid to post spam: combine it with phpBB's own settings (see below).

### Activity

![The activity of the registration form](docs/screenshots/activity.png)

The settings page shows what happened on each form today, over 7 days and over 30 days: forms displayed, calculations requested, checks passed, accounts created, and refusals by reason. It tells a board that nobody visits from a board that blocks everyone:

- no form displayed: nobody came;
- forms displayed but no calculation requested: robots without JavaScript, visitors who left at once, or a widget that does not work;
- many checks passed but few accounts created: phpBB refuses the rest, for a name already taken or a password too short;
- many "too many attempts": an insistent robot, or a proxy that hides the visitors' addresses.

A button resets the counters, for example once a problem is fixed. Otherwise, each day is erased after 90 days.

## Requirements

- phpBB 3.3, PHP 8.4 or later
- **HTTPS**: browsers only allow the calculation over HTTPS, or on `localhost`
- JavaScript in the visitor's browser

## Installation

1. Download the archive from the [releases page](../../releases) and extract it into `ext/`, to get `ext/kirakyuukyoku/antispam/`. A plain copy of the repository lacks the `vendor/` directory: run `composer install --no-dev` in it.
2. *Customise → Manage extensions → Anti-Spam Guard (with ALTCHA) → Enable*.
3. *General → Spambot countermeasures*: select **Anti-Spam Guard (with ALTCHA)**, submit. **Configure** opens its settings.
4. Open the registration form in a private window and check that the box gets ticked.

Disabling the extension selects phpBB's image captcha again, so that registration keeps working. *Delete data* removes its tables and settings.

### Updating

Disable the extension, replace its files, enable it again: phpBB only updates the tables at that moment. The image captcha protects the board in between, then Anti-Spam Guard is selected again, unless you chose another captcha. Your settings are kept, as long as you do not click *Delete data*.

### Recommended phpBB settings

- *User registration settings*: account activation by e-mail; new member post limit of 1, so that the first message waits for a moderator.
- If your board is behind a proxy or a CDN, make sure PHP receives the visitor's address. Otherwise every visitor shares the proxy's quota, and one bot can block registration for all of them. Only private addresses (`10.x`, `192.168.x`…) are exempt from the limit. The settings page shows a warning when it detects this.

### Content security policy

Nothing is loaded from another site. The calculation runs in `ext/kirakyuukyoku/antispam/styles/all/template/js/pbkdf2.js`, so `worker-src 'self'` is enough; `blob:` is not needed. The widget sets inline styles.

## Privacy

IP addresses are stored only as a fingerprint signed with the board's secret key, and erased within a day or so by phpBB's cron. The activity is only a number per day, form and result, erased after 90 days. No cookie is added and nothing is sent to a third party.

## Known limits

- A visitor whose clock is wrong by more than the validity of a calculation sees it expire at once.
- After a refused login, phpBB only says that the captcha is required: it does not display the reason given by a captcha, such as too many attempts.

## Development

Docker is the only requirement.

```sh
make install      # image, dependencies, git hooks
make quality      # coding standard, static analysis, layers, Rector, unit tests
make integration  # database and phpBB adapters, on SQLite
make functional   # a disposable board: administration, registration, disabling
make infection    # mutation testing
make epv          # builds the archive and runs phpBB's pre-validator
```

`domain/` holds the rules and depends on nothing. `application/` holds the use cases. `infrastructure/` implements the domain's interfaces with phpBB and the ALTCHA library. `captcha/`, `cron/`, `event/` and `migrations/` are what phpBB calls. Deptrac enforces these directions.

`sh dev/update_widget.sh <version>` updates the widget, `sh dev/update_disposable_domains.sh` the list of domains.

## Licence

Created by [Kira-kyuukyoku](https://www.nekoro.fr), under the [GPL-2.0-only](license.txt) license.

Bundled: the [ALTCHA widget](https://github.com/altcha-org/altcha) and [PHP library](https://github.com/altcha-org/altcha-lib-php) (MIT), the [disposable e-mail domains](https://github.com/disposable-email-domains/disposable-email-domains) list (CC0 1.0).
