#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"
PYTHONDONTWRITEBYTECODE=1 python3 -m unittest discover -p 'test_*.py'
# The wrapper must refuse an unknown part instead of silently checking nothing.
if bash ../scripts/local-check.sh nonsense >/dev/null 2>&1; then
  echo 'local-check.sh accepted an unknown part' >&2
  exit 1
fi
bash -n ../scripts/local-check.sh
