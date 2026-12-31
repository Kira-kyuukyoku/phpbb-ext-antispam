#!/bin/sh
# Builds the installable archive from the last commit, with production dependencies only.
set -e
build=.cache/build
rm -rf "$build" && mkdir -p "$build/kirakyuukyoku/antispam"
git -c safe.directory=/app archive HEAD | tar -x -C "$build/kirakyuukyoku/antispam"
# Without the lock file, Composer would install versions that nobody reviewed.
test -f "$build/kirakyuukyoku/antispam/composer.lock"
( cd "$build/kirakyuukyoku/antispam" && composer install --no-dev --no-interaction --no-progress --optimize-autoloader --quiet )
version=$(php -r 'echo json_decode(file_get_contents("composer.json"))->version;')
( cd "$build" && php -r '
$zip = new ZipArchive();
$zip->open($argv[1], ZipArchive::CREATE);
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("kirakyuukyoku", FilesystemIterator::SKIP_DOTS)) as $file) { $zip->addFile($file, $file); }
$zip->close();' "antispam_$version.zip" )
echo "$build/antispam_$version.zip"
