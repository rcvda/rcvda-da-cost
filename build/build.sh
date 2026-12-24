#!/usr/bin/env bash
# Package the plugin zip. This dashboard is static (its figures are bundled in
# assets/data/da-cost-estimates.json and change only on a release), so there is
# no data-refresh step — the build just validates the payload and repackages.
#
# Zip-root rule (WEB-PLATFORM.md): the zip must contain a single top-level
# folder named exactly rcvda-da-cost/ (unversioned), so it is built from the
# plugin/ parent, including the folder name — never from inside it.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PLUG="$ROOT/plugin/rcvda-da-cost"

python3 -c "import json,sys; json.load(open('$PLUG/assets/data/da-cost-estimates.json')); print('payload JSON OK')"

mkdir -p "$ROOT/dist"
rm -f "$ROOT/dist/rcvda-da-cost.zip"
( cd "$ROOT/plugin" && zip -rq "$ROOT/dist/rcvda-da-cost.zip" rcvda-da-cost -x '*.DS_Store' )
echo "Build complete: dist/rcvda-da-cost.zip"
ROOTDIR="$(unzip -Z1 "$ROOT/dist/rcvda-da-cost.zip" | sed -n '1p')"
case "$ROOTDIR" in
  rcvda-da-cost/*) echo "Zip root OK: $ROOTDIR" ;;
  *) echo "ERROR: zip root is '$ROOTDIR', expected rcvda-da-cost/"; exit 1 ;;
esac
