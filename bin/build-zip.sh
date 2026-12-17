#!/usr/bin/env bash
# Build an installable theme zip from the ttc/ folder.
# Output: dist/ttc-<version>.zip (top-level folder inside the zip is "ttc").
set -euo pipefail
cd "$(dirname "$0")/.."
VERSION=$(grep -m1 '^Version:' ttc/style.css | awk '{print $2}')
mkdir -p dist
rm -f "dist/ttc-${VERSION}.zip"
zip -rq "dist/ttc-${VERSION}.zip" ttc -x '*.DS_Store' -x 'ttc/node_modules/*'
echo "dist/ttc-${VERSION}.zip ($(du -h "dist/ttc-${VERSION}.zip" | cut -f1))"
