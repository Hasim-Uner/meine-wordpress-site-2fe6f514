#!/usr/bin/env bash
# Run every specialist suite; print successful suites once, failed logs in full.
set -uo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd -P)"
cd "$ROOT"
export PYTHONDONTWRITEBYTECODE=1
for dependency in python3 php rg; do
  if ! command -v "$dependency" >/dev/null 2>&1; then
    printf 'FAIL: missing test dependency %s (rg is supplied by ripgrep)\n' "$dependency" >&2
    exit 127
  fi
done
shopt -s nullglob
suites=(agents/skills/*/tests/*.sh)
if [[ ${#suites[@]} -eq 0 ]]; then
  echo 'FAIL: no skill test suites discovered' >&2
  exit 1
fi
log_dir="$(mktemp -d "${TMPDIR:-/tmp}/skill-tests.XXXXXX")"
trap 'rm -rf "$log_dir"' EXIT
# Suites work in their own temporary directories, so they can run side by side.
# A suite passes only if its marker file exists afterwards.
printf '%s\0' "${suites[@]}" | LOG_DIR="$log_dir" xargs -0 -n1 -P4 bash -c '
  name="${1//\//_}"
  if bash "$1" >"$LOG_DIR/$name.log" 2>&1; then touch "$LOG_DIR/$name.ok"; fi
' _ || true
failures=0
for suite in "${suites[@]}"; do
  name="${suite//\//_}"
  if [[ -f "$log_dir/$name.ok" ]]; then
    printf 'PASS %s\n' "$suite"
  else
    printf 'FAIL %s\n' "$suite" >&2
    cat "$log_dir/$name.log" >&2 2>/dev/null || echo 'suite did not start' >&2
    failures=$((failures + 1))
  fi
done
printf '%s suites, %s failures\n' "${#suites[@]}" "$failures"
[[ "$failures" -eq 0 ]]
