#!/bin/sh
# Installs phpBB and its test framework in .cache/phpbb, following phpBB's own .github/setup-phpbb.sh.
set -e
[ -d .cache/phpbb ] || git clone -q --depth 1 -b 3.3.x https://github.com/phpbb/phpbb.git .cache/phpbb
cd .cache/phpbb/phpBB
if [ ! -e vendor/misantron/dbunit ]; then
	composer install --no-interaction --no-progress --ignore-platform-reqs
	composer remove phpunit/dbunit --dev --update-with-dependencies --no-interaction --no-progress --ignore-platform-reqs
	composer require symfony/yaml:^4.4 misantron/dbunit:5.2.1 phpunit/phpunit:^9.3 doctrine/instantiator:^1.4 \
		--dev --update-with-all-dependencies --ignore-platform-reqs --no-security-blocking --no-interaction --no-progress
fi
