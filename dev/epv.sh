#!/bin/sh
# Runs phpBB's extension pre-validator on the archive built by `make zip`.
set -e
epv=.cache/epv
[ -d "$epv" ] || git clone -q --depth 1 https://github.com/phpbb/epv.git "$epv"
[ -d "$epv/vendor" ] || composer install --working-dir="$epv" --no-interaction --no-progress --quiet --ignore-platform-reqs
rm -rf .cache/epv_input && mkdir -p .cache/epv_input && cp -r .cache/build/kirakyuukyoku .cache/epv_input/
php -d error_reporting=0 "$epv/src/EPV.php" run --dir="$PWD/.cache/epv_input"
