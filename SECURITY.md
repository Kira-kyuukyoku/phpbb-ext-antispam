# Security policy

## Report a vulnerability

**Please do not open a public issue or pull request for a vulnerability**: everyone could read it before a fix exists.

Use GitHub's private form instead, which only the maintainer can read: [Report a
vulnerability](https://github.com/Kira-kyuukyoku/phpbb-ext-antispam/security/advisories/new). It is also in the
**Security** tab of the repository.

A good report says:

- the versions of the extension, of phpBB, of PHP and of the database;
- the steps that show the problem, with the smallest setup that does;
- what an attacker gets, and what access they need to begin with.

Only test on an installation of your own, with made-up data.

## What happens next

Anti-Spam Guard is maintained in personal time. The aim is to:

- answer within 7 days;
- say within 14 days whether the problem is confirmed, and how serious it is;
- publish the fix in a new version and credit you in the changelog, unless you prefer not to be named.

Please keep the problem private until the fix is published, or for 90 days if you get no answer.

## Supported versions

Only the latest version receives fixes.

## What counts

For example:

- a form accepted without a solved calculation, or with a forged or expired one;
- a solution accepted more than once;
- a way around the limits for each IP address;
- an IP address, a name or an e-mail address that can be read in what the extension stores;
- a way to lock the real visitors of a board out.

Not here:

- a problem of phpBB itself: report it to its authors;
- a problem of the ALTCHA widget or of its PHP library: report it to [ALTCHA](https://github.com/altcha-org);
- a person paid to post spam, or a robot that really solves the calculation: no proof of work stops them.
