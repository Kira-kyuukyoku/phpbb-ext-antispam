# Contributing to Anti-Spam Guard

Thank you for your interest. Issues and pull requests are welcome in English or in French. The code is in English.

## Before you write code

- **A vulnerability** never goes in a public issue: see [`SECURITY.md`](SECURITY.md).
- **A bug**: open an issue with the versions of the extension, of phpBB, of PHP and of the database, what you did, what
  you expected and what happened.
- **A new feature**: open an issue first, so that we agree on it before you spend time on it.

## Set up the project

Docker and make are needed.

```sh
make install   # image, dependencies, and a git hook that runs make quality before each commit
```

The [Development](README.md#development) part of the README lists the other commands.

## What a pull request needs

- **A test** that fails without your change. A bug gets a test that reproduces it.
- **`make quality` passes**, and the other checks that [`AGENTS.md`](AGENTS.md) asks for, depending on what you changed.
- **English and French texts**, with the same keys in the same order.
- **Queries that work** on SQLite, MariaDB and PostgreSQL.
- **The README** changes with the behaviour it describes, and [`CHANGELOG.md`](CHANGELOG.md) with what an administrator
  notices.
- **Commits** that follow [Conventional Commits](https://www.conventionalcommits.org/), in English.

Some rules are not up for discussion: nothing is loaded from or sent to another site, no IP address is kept in clear,
and a solved calculation is used once. [`AGENTS.md`](AGENTS.md) holds them all. It is written for coding agents, and
just as useful to people.

The widget and the list of disposable domains come from elsewhere: update them with the scripts in `dev/`, never by
hand.

One subject for each pull request. Say what it changes for the people who use the project, and how you tested it.

The project is maintained in personal time: an answer may take a few days.

## Licence

Your contribution is published under the licence of the project, [GPL-2.0-only](license.txt).
