#!/usr/bin/env bash
# Run the repository checks in a container that lacks the pinned toolchain.
# Same commands as CI, split like CI (core, analysis, browser) and run side by
# side. Installs only the locked npm/Composer packages; never deploys.
set -uo pipefail

PART="${1:-auto}"
case "$PART" in auto|all|core|analysis|browser) ;; *)
  echo 'usage: local-check.sh [core|analysis|browser|all]   (default: what the diff needs)' >&2
  exit 2 ;;
esac

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../../.." && pwd -P)"
cd "$ROOT"
LOGS="$(mktemp -d "${TMPDIR:-/tmp}/local-check.XXXXXX")"
export PYTHONDONTWRITEBYTECODE=1

# A shallow clone has no merge base; check.py would then validate everything.
if [[ "$(git rev-parse --is-shallow-repository)" == true ]]; then
  git fetch --quiet --unshallow origin || echo 'NOTE  history stays shallow: the full check is selected'
fi
git fetch --quiet origin main || echo 'NOTE  origin/main could not be refreshed'

runtime="$(python3 scripts/check.py --plan | python3 -c 'import json,sys; print(json.load(sys.stdin)["runtime"])')" || exit 2
core=0 analysis=0 browser=0 full=()
case "$PART" in
  auto) core=1; [[ "$runtime" == True ]] && analysis=1 browser=1 ;;
  all) core=1 analysis=1 browser=1 full=(--full) ;;
  *) printf -v "$PART" 1 ;;
esac

fail_setup() { echo "FAIL  setup: $1" >&2; exit 2; }
if [[ "$runtime" == True || "$PART" != auto ]]; then
  [[ -d node_modules/@playwright/test ]] || npm ci --silent --no-audit --no-fund >"$LOGS/npm.log" 2>&1 \
    || fail_setup "npm ci, see $LOGS/npm.log"
  if [[ $analysis -eq 1 && ! -f vendor/phpstan/phpstan/phpstan.phar ]]; then
    composer install --no-interaction --no-progress --prefer-dist >"$LOGS/composer.log" 2>&1 \
      || fail_setup "composer install, see $LOGS/composer.log"
  fi
  [[ $core -eq 0 ]] || command -v rsync >/dev/null \
    || fail_setup 'rsync is missing (theme-build): apt-get update && apt-get install -y rsync'
fi

pinned="$(python3 -c 'import json; print(json.load(open(".toolchain.json"))["php"]["version"])' 2>/dev/null)"
actual="$(php -r 'echo PHP_VERSION;')"
[[ "$pinned" == "$actual" ]] || echo "NOTE  PHP $actual instead of $pinned: CI stays the reference for version-specific findings"

if [[ -z "${PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH:-}" && -x /opt/pw-browsers/chromium ]]; then
  export PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH=/opt/pw-browsers/chromium
fi

echo "PLAN  runtime change: $runtime (a merge deploys only if True); running:$([[ $core -eq 1 ]] && echo ' core')$([[ $analysis -eq 1 ]] && echo ' analysis')$([[ $browser -eq 1 ]] && echo ' browser')"

names=() pids=()
start() { local name="$1"; shift; "$@" >"$LOGS/$name.log" 2>&1 & names+=("$name"); pids+=("$!"); }
[[ $core -eq 0 ]] || start core python3 scripts/check.py "${full[@]}" --skip-doctor --skip-browser --skip-analysis
[[ $analysis -eq 0 ]] || start analysis php vendor/phpstan/phpstan/phpstan.phar analyse --no-progress --memory-limit=4G
if [[ $browser -eq 1 ]]; then
  for suite in forms navigation; do
    for shard in 1 2; do
      start "browser-$suite-$shard" npx playwright test --config "scripts/tests/$suite.config.cjs" \
        --trace off --shard="$shard/2" --output "$LOGS/results-$suite-$shard"
    done
  done
fi

status=0
for i in "${!names[@]}"; do
  log="$LOGS/${names[$i]}.log"
  if wait "${pids[$i]}"; then
    echo "PASS  ${names[$i]}: $(grep -E '\[OK\]| passed|checks, ' "$log" | tail -1 | sed 's/^ *//')"
  else
    status=1
    echo "FAIL  ${names[$i]} ($log)"
    # check.py marks failures with FAIL, Playwright with [project] or N) titles.
    grep -E '^(FAIL|  +[0-9]+\) |  +[0-9]+ (failed|passed))' "$log" | sort -u | head -20
    [[ "${names[$i]}" != analysis ]] || tail -25 "$log"
  fi
done
echo "Logs: $LOGS"
[[ $browser -eq 0 || $status -eq 0 ]] || \
  echo 'A browser failure that main shows here too is local: see references/failure-patterns.md.'
exit "$status"
