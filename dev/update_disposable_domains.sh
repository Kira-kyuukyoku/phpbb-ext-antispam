#!/bin/sh
# Refreshes data/disposable_domains.txt from a CC0 list. Run it before a release, then review the diff.
set -e
source_url=https://raw.githubusercontent.com/disposable-email-domains/disposable-email-domains/main/disposable_email_blocklist.conf
mkdir -p data
curl -fsS "$source_url" -o data/disposable_domains.txt.new
[ "$(wc -l < data/disposable_domains.txt.new)" -gt 1000 ]
mv data/disposable_domains.txt.new data/disposable_domains.txt
