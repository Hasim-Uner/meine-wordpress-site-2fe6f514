#!/usr/bin/env bash
set -euo pipefail

ROOT="${1:-blocksy-child}"

fail() {
  echo "lead-path smoke failed: $*" >&2
  exit 1
}

require_file() {
  [[ -f "$1" ]] || fail "missing file: $1"
}

require_pattern() {
  local pattern="$1"
  local file="$2"
  grep -Eq "$pattern" "$file" || fail "missing pattern in $file: $pattern"
}

forbid_pattern() {
  local pattern="$1"
  local file="$2"
  if grep -Eq "$pattern" "$file"; then
    fail "forbidden pattern in $file: $pattern"
  fi
}

CORE_JS="$ROOT/assets/js/nexus-core.js"
SOLAR_PAGE="$ROOT/page-solar-waermepumpen-leadgenerierung.php"
SOLAR_JS="$ROOT/assets/js/fahrplan-marktcheck.js"
SOLAR_CSS="$ROOT/assets/css/marktcheck.css"
# Shared engine of every inquiry form: steps, validation, submit, confirmation.
FORM_JS="$ROOT/assets/js/fahrplan.js"
FORM_PHP="$ROOT/inc/fahrplan.php"
ENQUEUE_PHP="$ROOT/inc/enqueue.php"
SOLAR_EVENTS="$ROOT/inc/solar-events.php"
# The intake lives in review-crm.php plus its review-crm-*.php modules; check them as one.
CRM_PHP="$(mktemp)"
trap 'rm -f "$CRM_PHP"' EXIT
cat "$ROOT"/inc/review-crm*.php > "$CRM_PHP"
CRM_CONTACT="$ROOT/inc/crm.php"
DIAGNOSE_CANON="$ROOT/inc/canon/diagnose-canon.php"
PRICING_CANON="$ROOT/inc/canon/pricing-canon.php"

require_file "$CORE_JS"
require_file "$SOLAR_PAGE"
require_file "$SOLAR_JS"
require_file "$SOLAR_CSS"
require_file "$FORM_JS"
require_file "$FORM_PHP"
[[ -s "$CRM_PHP" ]] || fail "missing intake modules: $ROOT/inc/review-crm*.php"
require_file "$CRM_CONTACT"
require_file "$DIAGNOSE_CANON"
require_file "$PRICING_CANON"

# The solar money page names the paid marketcheck as its low-friction entry.
# Ready buyers can configure the full system; portal-lead buyers leave the page
# through the separate Sofortkontakt contact route.
require_pattern 'data-track-action="cta_strecke_kopf_to_marktcheck"' "$SOLAR_PAGE"
require_pattern 'Marktcheck anfragen' "$SOLAR_PAGE"
require_pattern 'data-system-konfigurator' "$SOLAR_PAGE"
require_pattern 'HU_MARKETCHECK_PRICE' "$PRICING_CANON"
require_pattern 'HU_FOUNDATION_EXTRA_PRODUCT_PRICE' "$PRICING_CANON"
require_pattern 'data-track-action="cta_strecke_kopf_to_sofortkontakt"' "$SOLAR_PAGE"

# The guided form is server-rendered; its engine, controller and stylesheet are
# enqueued directly instead of being injected by a bootstrap script.
require_pattern "fahrplan-marktcheck" "$ENQUEUE_PHP"
require_pattern "marktcheck\.css" "$ENQUEUE_PHP"
require_pattern 'data-fahrplan="marktcheck"' "$SOLAR_PAGE"

# Frontend attribution helper must still expose the fields consumed by the CRM.
require_pattern "getLeadAttributionPayload" "$CORE_JS"
for field in landing_page_url entry_page_url previous_internal_url referrer_url ads_source ads_keyword; do
  require_pattern "$field" "$CORE_JS"
  require_pattern "$field" "$SOLAR_JS"
  require_pattern "$field" "$CRM_PHP"
done

# Solar marketcheck must submit the energy intake to the shared REST contract.
require_pattern "nexus/v1/audit-request" "$ENQUEUE_PHP"
require_pattern "restEndpoint" "$SOLAR_JS"
require_pattern "intake_variant:[[:space:]]*'energy_systems'" "$SOLAR_JS"
require_pattern "audit_type:[[:space:]]*'b2b_system_intake'" "$SOLAR_JS"
require_pattern "HuFahrplan\.herkunft" "$SOLAR_JS"
require_pattern "getLeadAttributionPayload" "$FORM_JS"

# The active intake must submit actual answers. Team size and portal pressure
# used to fabricate lead volume, CPL and a bottleneck in the browser, which made
# CRM qualification look more precise than the visitor's answers allowed.
for field in solution_focus business_fit sales_team_size project_timing; do
  require_pattern "'$field'" "$SOLAR_PAGE"
  require_pattern "$field" "$CRM_PHP"
done
forbid_pattern "mapSalesTeamToLeadVolume" "$SOLAR_JS"
forbid_pattern "mapMarginLossToCplRange" "$SOLAR_JS"
forbid_pattern "mapMarginLossToBottleneck" "$SOLAR_JS"
require_pattern "no_owner" "$SOLAR_PAGE"
require_pattern "no_owner" "$CRM_PHP"

# One question per screen: HU_MARKETCHECK_STEPS remains the canonical number of
# data groups (four fit signals + contact), HU_MARKETCHECK_FIT_QUESTIONS guards
# the actual qualification inputs. The visible steps are counted in the template,
# so the canon cannot promise fewer steps than the page shows.
fit_questions="$(grep -oE "define\( 'HU_MARKETCHECK_FIT_QUESTIONS', [0-9]+" "$DIAGNOSE_CANON" | grep -oE '[0-9]+$')"
canon_steps="$(grep -oE "define\( 'HU_MARKETCHECK_STEPS', [0-9]+" "$DIAGNOSE_CANON" | grep -oE '[0-9]+$')"
visible_steps="$(grep -oE "define\( 'HU_MARKETCHECK_VISIBLE_STEPS', [0-9]+" "$DIAGNOSE_CANON" | grep -oE '[0-9]+$')"
[[ -n "$fit_questions" ]] || fail "missing HU_MARKETCHECK_FIT_QUESTIONS in $DIAGNOSE_CANON"
[[ -n "$canon_steps" ]] || fail "missing HU_MARKETCHECK_STEPS in $DIAGNOSE_CANON"
[[ -n "$visible_steps" ]] || fail "missing HU_MARKETCHECK_VISIBLE_STEPS in $DIAGNOSE_CANON"
[[ "$canon_steps" == "$((fit_questions + 1))" ]] || fail "marketcheck contract groups must equal fit questions + contact"
page_steps="$(grep -c 'data-fp-schritt="' "$SOLAR_PAGE" || true)"
[[ "$visible_steps" == "$page_steps" ]] || fail "marketcheck shows $page_steps steps, canon says $visible_steps"

page_fit_questions=0
for field in solution_focus business_fit sales_team_size project_timing; do
  if grep -Eq "hu_fahrplan_antworten\( '$field'" "$SOLAR_PAGE"; then
    page_fit_questions=$((page_fit_questions + 1))
  fi
done
[[ "$page_fit_questions" == "$fit_questions" ]] || fail "marketcheck exposes $page_fit_questions fit fields, canon says $fit_questions"
require_pattern "marketcheck_visible_steps" "$SOLAR_PAGE"
require_pattern "Fit-Fragen plus Kontaktdaten" "$SOLAR_PAGE"
forbid_pattern '\$marketcheck_steps' "$SOLAR_PAGE"
forbid_pattern "%d Fragen" "$SOLAR_PAGE"

# Funnel observability and post-submit trust are part of the public lead-path
# contract. The backend already returns a precise response deadline and public
# ticket reference; the frontend must surface them instead of collapsing the
# success state to a generic thank-you. Validation/attempt events let the
# conversion report distinguish hesitation from transport errors.
for event_name in form_step_two form_validation_error form_submitted; do
  require_pattern "$event_name" "$SOLAR_JS"
  require_pattern "$event_name" "$SOLAR_EVENTS"
done
require_pattern "response_deadline_human" "$SOLAR_JS"
require_pattern "ticket_id" "$SOLAR_JS"
require_pattern "qualification" "$SOLAR_JS"
require_pattern "error_details" "$FORM_JS"

# Freemail addresses are valid contacts. The server records the provider
# attribute without rejecting the request or pretending it is a company domain.
require_pattern "email_freemail" "$CRM_PHP"

# The build price may not live as literal copy in templates. It drifted once
# already: the money page moved to the canon, three other routes kept quoting
# the retired 12.000-18.000 range.
require_pattern "HU_FOUNDATION_HOSTING_MONTHLY" "$PRICING_CANON"
require_pattern "function hu_foundation_total_display" "$PRICING_CANON"

# REST route, schema, sanitization and CRM meta persistence must remain wired.
require_pattern "register_rest_route" "$CRM_PHP"
require_pattern "'nexus/v1'" "$CRM_PHP"
require_pattern "'/audit-request'" "$CRM_PHP"
require_pattern "nexus_validate_energy_review_request_payload" "$CRM_PHP"
require_pattern "nexus_sanitize_review_request_internal_url" "$CRM_PHP"
require_pattern "_nexus_review_landing_page_url" "$CRM_PHP"
require_pattern "_nexus_review_entry_page_url" "$CRM_PHP"
require_pattern "_nexus_review_previous_internal_url" "$CRM_PHP"
require_pattern "_nexus_review_referrer_url" "$CRM_PHP"
require_pattern "energy_systems_landing" "$CRM_PHP"

# Generic CRM acquisition attribution must stay connected to UTM campaign data.
require_pattern "getCampaignContext" "$CORE_JS"
require_pattern "utm_medium" "$CRM_CONTACT"
require_pattern "utm_campaign" "$CRM_CONTACT"

# ---------------------------------------------------------------------------
# Kontaktformular: Thema/Typ-Kombination
#
# Am 2026-07-09 bot das Themen-Select alle $focus_options an, waehrend nur eine
# Teilmenge der Anfragetypen angeboten wurde. Jede unpassende Kombination
# quittierte das Backend mit einem stillen invalid_focus_type-400 — der
# Besucher sah nichts, die Anfrage war weg (494788d, "verlorene Leads").
#
# Der Fehler war eine statische Vertragsverletzung zwischen Formular und
# Validator, also hier pruefbar: kein Browser, keine Live-Seite, kein
# Test-Lead. Faellt eine der vier Zusicherungen, ist der Weg wieder offen.
# ---------------------------------------------------------------------------

CONTACT_PAGE="$ROOT/page-kontakt.php"
CONTACT_JS="$ROOT/assets/js/fahrplan-kontakt.js"
CONTACT_INC="$ROOT/inc/contact-page-rest.php"

require_file "$CONTACT_PAGE"
require_file "$CONTACT_JS"
require_file "$CONTACT_INC"

# 1. Der Server lehnt unpassende Kombinationen weiterhin ab. Ohne diese Pruefung
#    waere der Client-Guard die einzige Verteidigung.
require_pattern "invalid_focus_type" "$CONTACT_INC"

# 2. Die Auswahl bietet ausschliesslich die gefilterten Themen an. Die Rohliste
#    zu iterieren war genau der Fehler.
require_pattern 'public_focus_options[[:space:]]*=[[:space:]]*array_filter' "$CONTACT_PAGE"
require_pattern 'foreach \([[:space:]]*\$public_focus_options as' "$CONTACT_PAGE"
forbid_pattern 'foreach \([[:space:]]*\$focus_options' "$CONTACT_PAGE"

# 3. Jede Option traegt ihre erlaubten Typen, damit der JS-Guard sie lesen kann.
require_pattern "'data-types' =>" "$CONTACT_PAGE"

# 4. Der Client-Guard prueft die Kombination vor dem Absenden — die zweite
#    Verteidigungslinie, wenn der Options-Filter durch Cache oder Race umgangen
#    wird.
require_pattern "getAttribute\\('data-types'\\)" "$CONTACT_JS"

echo "lead-path smoke ok"
