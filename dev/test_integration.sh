#!/bin/sh
# Runs the tests that need phpBB. Usage: sh dev/test_integration.sh integration|functional
# On SQLite, unless PHPBB_TEST_DBMS and phpBB's other PHPBB_TEST_* variables name another database.
set -e
suite=${1:?integration or functional}
extension=.cache/phpbb/phpBB/ext/kirakyuukyoku/antispam
rm -rf "$extension" && mkdir -p "$extension"
# Copied rather than linked: the test configuration climbs up to phpBB through relative paths.
tar -c --exclude=./.cache --exclude=./.git --exclude=./vendor --exclude=./.superpowers . | tar -x -C "$extension"
composer install --working-dir="$extension" --no-dev --no-interaction --no-progress --quiet
cd .cache/phpbb
if [ -z "$PHPBB_TEST_DBMS" ]; then
	export PHPBB_TEST_DBMS='phpbb\db\driver\sqlite3' PHPBB_TEST_DBHOST=/dev/shm/altcha_tests.sqlite3
fi
export PHPBB_TEST_TABLE_PREFIX=phpbb_
if [ "$suite" = functional ]; then
	# phpBB's own framework installs a disposable board, served by PHP's development server.
	export PHPBB_FUNCTIONAL_URL=http://127.0.0.1:8080/
	PHP_CLI_SERVER_WORKERS=8 php -S 127.0.0.1:8080 -t phpBB > /tmp/server.log 2>&1 &
	trap "kill $!" EXIT
fi
phpBB/vendor/bin/phpunit -c phpBB/ext/kirakyuukyoku/antispam/phpunit.xml.dist --testsuite "$suite"
