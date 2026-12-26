#!/bin/sh
# Runs the tests that need phpBB, on an in-memory SQLite database.
set -e
extension=.cache/phpbb/phpBB/ext/kirakyuukyoku/altcha
rm -rf "$extension" && mkdir -p "$extension"
mkdir -p "$extension/vendor" && cp -r vendor/altcha-org "$extension/vendor/"
# Copied rather than linked: the test configuration climbs up to phpBB through relative paths.
tar -c --exclude=./.cache --exclude=./.git --exclude=./vendor --exclude=./.superpowers . | tar -x -C "$extension"
cd .cache/phpbb
PHPBB_TEST_DBMS='phpbb\db\driver\sqlite3' PHPBB_TEST_DBHOST=/dev/shm/altcha_tests.sqlite3 PHPBB_TEST_TABLE_PREFIX=phpbb_ \
	phpBB/vendor/bin/phpunit -c phpBB/ext/kirakyuukyoku/altcha/phpunit.xml.dist "$@"
