#!/usr/bin/env bash

set -euo pipefail

THEME="blocksy-child"
FAIL=0

# --- Helpers ---
header() { printf '\n=== %s ===\n' "$1"; }
pass()   { printf '  ✓ %s\n' "$1"; }
fail()   { printf '  ✗ %s\n' "$1"; FAIL=1; }

# --- 1. PHP Lint on changed files ---
header "PHP Lint"

changed_php="$(git diff --name-only HEAD -- '*.php' 2>/dev/null || true)"
staged_php="$(git diff --cached --name-only -- '*.php' 2>/dev/null || true)"
untracked_php="$(git ls-files --others --exclude-standard -- '*.php' 2>/dev/null || true)"
all_php="$(printf '%s\n%s\n%s' "$changed_php" "$staged_php" "$untracked_php" | sort -u | grep -v '^$' || true)"
theme_php="$(printf '%s\n' "$all_php" | grep "^$THEME/.*\\.php$" || true)"

if [[ -z "$all_php" ]]; then
  pass "No changed PHP files"
else
  lint_ok=true
  while IFS= read -r f; do
    [[ -f "$f" ]] || continue
    if ! php -l "$f" 2>&1 | grep -q "No syntax errors"; then
      fail "$f"
      php -l "$f" 2>&1 | grep -v "^$"
      lint_ok=false
    fi
  done <<< "$all_php"
  $lint_ok && pass "All PHP files pass lint"
fi

# --- 2. Hardcoded domain check ---
header "Hardcoded URLs"

hardcoded=""
if [[ -n "$theme_php" ]]; then
  while IFS= read -r f; do
    [[ -f "$f" ]] || continue
    found="$(grep -n 'https\?://hasimuener\.de' "$f" 2>/dev/null || true)"
    [[ -n "$found" ]] && hardcoded+="${found/#/$f:}"$'\n'
  done <<< "$theme_php"
fi
if [[ -n "${hardcoded%$'\n'}" ]]; then
  fail "Hardcoded domain found (use home_url() instead):"
  echo "$hardcoded"
else
  pass "No hardcoded domain URLs in changed PHP files"
fi

# --- 3. Raw echo check ---
header "Escaping Hygiene"

# Ausgenommen sind Zeilen mit "// raw-ok" und Zeilen mit einer begruendeten
# phpcs:ignore-Annotation fuer EscapeOutput. Letztere ist die im Repo bereits
# verwendete Markierung fuer geprueften Roh-Output (z. B. get_avatar(), das
# fertiges Core-HTML zurueckgibt). Der Check prueft geaenderte Dateien, deshalb
# tauchen solche Altzeilen sonst erst auf, wenn die Datei aus einem anderen
# Grund angefasst wird.
raw_echo=""
if [[ -n "$theme_php" ]]; then
  while IFS= read -r f; do
    [[ -f "$f" ]] || continue
    found="$(grep -n 'echo \$' "$f" 2>/dev/null \
      | grep -v 'esc_' \
      | grep -v '// raw-ok' \
      | grep -v 'phpcs:ignore[[:space:]].*EscapeOutput' || true)"
    [[ -n "$found" ]] && raw_echo+="${found/#/$f:}"$'\n'
  done <<< "$theme_php"
fi
if [[ -n "${raw_echo%$'\n'}" ]]; then
  fail "Unescaped echo found (use esc_html/esc_attr/esc_url):"
  echo "$raw_echo" | head -20
else
  pass "No unescaped echo statements in changed PHP files"
fi

# --- 4. Asset existence ---
header "Asset References"

if [[ -f "$THEME/inc/enqueue.php" ]]; then
  # Extract filenames from helper calls without GNU grep-only flags.
  css_files="$(sed -nE "s/.*hu_enqueue_css\\([^,]+,[[:space:]]*'([^']+)'.*/\\1/p" "$THEME/inc/enqueue.php" || true)"
  js_files="$(sed -nE "s/.*hu_enqueue_js\\([^,]+,[[:space:]]*'([^']+)'.*/\\1/p" "$THEME/inc/enqueue.php" || true)"
  direct_css="$(sed -nE "s/.*\\\$css_uri[[:space:]]*\\.[[:space:]]*'([^']+)'.*/\\1/p" "$THEME/inc/enqueue.php" || true)"
  direct_js="$(sed -nE "s/.*\\\$js_uri[[:space:]]*\\.[[:space:]]*'([^']+)'.*/\\1/p" "$THEME/inc/enqueue.php" || true)"

  all_assets="$(printf '%s\n%s\n%s\n%s' "$css_files" "$js_files" "$direct_css" "$direct_js" | sort -u | grep -v '^$' || true)"
  asset_ok=true
  while IFS= read -r asset; do
    [[ -z "$asset" ]] && continue
    # Determine directory based on extension
    if [[ "$asset" == *.css ]]; then
      full="$THEME/assets/css/$asset"
    elif [[ "$asset" == *.js ]]; then
      full="$THEME/assets/js/$asset"
    else
      continue
    fi
    if [[ ! -f "$full" ]]; then
      fail "Missing asset: $full"
      asset_ok=false
    fi
  done <<< "$all_assets"
  $asset_ok && pass "All enqueued assets exist"
else
  pass "No enqueue.php found (skipped)"
fi

# --- 5. Unclosed PHP tags ---
header "Template Integrity"

unclosed_ok=true
for tpl in "$THEME"/template-parts/*.php "$THEME"/front-page.php "$THEME"/home.php "$THEME"/single.php "$THEME"/archive.php; do
  [[ -f "$tpl" ]] || continue
  # grep -c already prints 0 on no match; only tolerate its no-match status.
  open="$(grep -c '<?php' "$tpl" || [[ $? -eq 1 ]])"
  close="$(grep -c '?>' "$tpl" || [[ $? -eq 1 ]])"
  # Files that end in PHP mode legitimately have open > close by 1
  if (( open - close > 1 )); then
    fail "Possible unclosed PHP tag in $tpl (open=$open close=$close)"
    unclosed_ok=false
  fi
done
$unclosed_ok && pass "Template PHP tags balanced"

# --- 6. Absolute tracking-claim guard ---
header "Tracking Claim Guard"

# Diese Muster sind technisch oder rechtlich zu absolut fuer produktive Copy.
# Erlaubt bleiben praezise Aussagen ueber Signalqualitaet, Paralleltests,
# Consent-Grenzen und explizite Hinweise, dass 100-%-Attribution nicht zugesagt wird.
tracking_claims="$(
  grep -RInE \
    --include='*.php' --include='*.js' --include='*.html' \
    'abgelehnten Cookies.*zurückverfolgbar|zurückverfolgbar.*abgelehnten Cookies|Saubere Attribution trotz Cookieless|Cookieless.*Attribution nicht mehr|macht jede Anfrage.*zurückverfolgbar|Jede Anfrage bleibt.*zurückverfolgbar' \
    "$THEME" 2>/dev/null || true
)"

if [[ -n "$tracking_claims" ]]; then
  fail "Absolute tracking/attribution claim found:"
  echo "$tracking_claims" | head -20
else
  pass "No blocked absolute tracking claims in deployable theme code"
fi

# --- 7. Energy proof-scope guard ---
header "Energy Proof Scope"

# Der E3-Canon ist ein dokumentierter PV-Referenzfall. Wärmepumpe und
# Gewerbe-PV dürfen ihn verlinken, aber seine Ergebniskennzahlen nicht als
# segmentspezifischen Proof laden oder ausgeben.
proof_scope_hits=""
for f in "$THEME/page-solar-leads-kaufen-alternative.php" "$THEME/page-solar-waermepumpen-leadgenerierung.php"; do
  [[ -f "$f" ]] || continue
  found="$(grep -nE 'hu_e3_canon|\$e3_(canon|metrics|case_label|lead_count|sales_conversion|conv_uplift|conv_before|cpl_reduction|cpl_before|cpl_after|timeframe)' "$f" 2>/dev/null || true)"
  [[ -n "$found" ]] && proof_scope_hits+="${found/#/$f:}"$'\n'
done

if [[ -n "${proof_scope_hits%$'\n'}" ]]; then
  fail "Cross-segment E3 result metrics found on Wärmepumpe/Gewerbe-PV pages:"
  echo "$proof_scope_hits" | head -20
else
  pass "Wärmepumpe and Gewerbe-PV keep E3 results outside segment-specific proof"
fi

# --- Verdict ---
header "VERDICT"
if (( FAIL )); then
  echo "  ⛔ FIX BEFORE PUSH"
  exit 1
else
  echo "  ✅ SAFE TO PUSH"
  exit 0
fi
