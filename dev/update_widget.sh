#!/bin/sh
# Copies the ALTCHA widget (MIT) from its npm package. Usage: sh dev/update_widget.sh <version>
set -e
version=${1:?version expected, for example 3.9.2}
work=.cache/widget-$version
mkdir -p "$work"
curl -fsS "https://registry.npmjs.org/altcha/-/altcha-$version.tgz" | tar -xz -C "$work"
dist=$work/package/dist
cp "$dist/external/altcha.umd.min.cjs" styles/all/template/js/altcha.min.js
cp "$dist/workers/pbkdf2.js" styles/all/template/js/pbkdf2.js
cp "$dist/external/altcha.css" styles/all/theme/altcha.css
cp "$work/package/LICENSE.txt" styles/all/template/js/altcha_license.txt
