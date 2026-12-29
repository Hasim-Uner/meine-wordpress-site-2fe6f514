#!/usr/bin/env bash
#
# Live-Smoke: nach dem Deploy die wichtigsten Seiten abrufen und Vitalzeichen
# pruefen. Kein Test des Aussehens, kein Test des Formulars — nur die Frage,
# ob der Patient atmet.
#
# Geprueft wird je Route:
#   - HTTP 200
#   - <title> vorhanden und nicht leer
#   - genau eine <h1>
#   - KEIN noindex im robots-Meta
#   - <link rel="canonical"> vorhanden und absolut
#
# Die Routen laufen parallel. So blockiert ein langsamer oder vom GitHub-Runner
# schlecht erreichbarer Host nicht Route fuer Route den gesamten Deploy.
# Ein kurzer Retry faengt transiente Netzwerkfehler ab, ohne den Job minutenlang
# festzuhalten.
#
# Nutzung:
#   smoke-live.sh                             gegen https://hasimuener.de
#   smoke-live.sh https://staging.example.de  gegen eine andere Basis
#   ROUTES="/ /kontakt/" smoke-live.sh        eigene Routenliste
#
# Optionale Tuning-Variablen:
#   SMOKE_CONNECT_TIMEOUT=4  TCP/TLS-Verbindungsaufbau in Sekunden
#   SMOKE_MAX_TIME=8         maximale Dauer pro Curl-Versuch
#   SMOKE_RETRIES=1          zusaetzliche Versuche bei transienten Fehlern
#   SMOKE_RETRY_MAX_TIME=18  Obergrenze inkl. Retry pro Route
#   SMOKE_SECOND_PASS_DELAY=20  Pause vor dem zweiten Durchgang, wenn keine
#                               einzige Route erreichbar war
#
# Scheitern alle Routen am Transport, folgt eine kurze Diagnose ueber HTTP/1.1
# (hoechstens zwei Abrufe). Sie erklaert den Befund, aendert den Exit-Code nicht.
#
# Exit 0 = alle Routen gesund, 1 = mindestens ein Befund, 2 = Aufrufproblem.

set -uo pipefail

BASE="${1:-https://hasimuener.de}"
BASE="${BASE%/}"
CONNECT_TIMEOUT="${SMOKE_CONNECT_TIMEOUT:-4}"
MAX_TIME="${SMOKE_MAX_TIME:-8}"
RETRIES="${SMOKE_RETRIES:-1}"
RETRY_MAX_TIME="${SMOKE_RETRY_MAX_TIME:-18}"
SECOND_PASS_DELAY="${SMOKE_SECOND_PASS_DELAY:-20}"

# Die Money-Pages und der Anfragepfad. Bewusst kurz: ein Smoke prueft die
# Seiten, deren Ausfall wehtut, nicht den ganzen Bestand.
DEFAULT_ROUTES="/ /solar-waermepumpen-leadgenerierung/ /solar-leads-kaufen-alternative/ /wordpress-agentur-hannover/ /server-side-tracking-b2b/ /checkfox-solar-waermepumpe-einordnung/ /aroundhome-solar-einordnung/ /kontakt/"
read -r -a ROUTE_LIST <<< "${ROUTES:-$DEFAULT_ROUTES}"

command -v curl >/dev/null 2>&1 || { echo "FEHLER: curl fehlt." >&2; exit 2; }

TMP_DIR="$(mktemp -d)" || exit 2
trap 'rm -rf "$TMP_DIR"' EXIT

# Letzte Fehlermeldung von curl als eine Zeile, auf 200 Zeichen gekuerzt.
curl_error_text() {
  local text
  text="$(grep '^curl: ' "$1" | tail -1 | tr -d '\r')"
  printf '%s' "${text:0:200}"
}

check_route() {
  local route="$1"
  local index="$2"
  local url="${BASE}${route}"
  local body rc status html title h1_count
  local -a problems=()
  local result_file="$TMP_DIR/${index}.result"
  local fail_file="$TMP_DIR/${index}.fail"
  local transport_file="$TMP_DIR/${index}.transport"
  local stderr_file="$TMP_DIR/${index}.stderr"
  local curl_error=""

  body="$(curl -sSL \
    --connect-timeout "$CONNECT_TIMEOUT" \
    --max-time "$MAX_TIME" \
    --retry "$RETRIES" \
    --retry-delay 1 \
    --retry-max-time "$RETRY_MAX_TIME" \
    --retry-all-errors \
    -w '\n__STATUS__%{http_code}' \
    "$url" 2>"$stderr_file")"
  rc=$?
  status="$(printf '%s' "$body" | tail -1 | sed 's/^__STATUS__//')"
  html="$(printf '%s' "$body" | sed '$d')"
  title=""

  if [[ $rc -ne 0 ]]; then
    problems+=("nicht erreichbar (curl-Fehler $rc)")
    status="—"
    curl_error="$(curl_error_text "$stderr_file")"
    printf '%s\n' "$rc" > "$transport_file"
  else
    [[ "$status" == "200" ]] || problems+=("HTTP $status statt 200")
  fi

  if [[ $rc -eq 0 && "$status" == "200" ]]; then
    # Herestring statt Pipe: ein frueh beendetes grep/head darf unter pipefail
    # keinen falschen Fehler durch SIGPIPE erzeugen.
    title="$(grep -oiE '<title[^>]*>[^<]*</title>' <<< "${html//$'\n'/ }" | head -1 \
             | sed -E 's/<[^>]*>//g' | sed 's/^ *//;s/ *$//')"
    [[ -n "$title" ]] || problems+=("kein oder leerer <title>")

    h1_count="$(grep -oiE '<h1[ >]' <<< "$html" | wc -l | tr -d ' ')"
    [[ "$h1_count" == "1" ]] || problems+=("$h1_count H1-Elemente statt genau einer")

    if grep -qiE '<meta[^>]+name=["'"'"']robots["'"'"'][^>]*content=["'"'"'][^"'"'"']*noindex' <<< "${html//$'\n'/ }"; then
      problems+=("NOINDEX gesetzt")
    fi

    if ! grep -qiE '<link[^>]+rel=["'"'"']canonical["'"'"'][^>]*href=["'"'"']https?://' <<< "$html"; then
      problems+=("kein absolutes canonical")
    fi
  fi

  if [[ ${#problems[@]} -eq 0 ]]; then
    printf '  ok    %-46s %s\n' "$route" "${title:0:40}" > "$result_file"
    return 0
  fi

  : > "$fail_file"
  {
    printf '  FEHL  %-46s HTTP %s\n' "$route" "$status"
    for problem in "${problems[@]}"; do
      printf '          - %s\n' "$problem"
    done
    [[ -z "$curl_error" ]] || printf '            %s\n' "$curl_error"
  } > "$result_file"
}

# Nur nach einem Totalausfall auf Transportebene: Antwortet die Seite ueber
# HTTP/1.1? Die zweite Route wird nur gefragt, wenn die Startseite nicht
# antwortet. Kein Retry, weil der Hoster nach rund 30 Abrufen mit 429 drosselt.
diagnose_transport() {
  local stderr_file="$TMP_DIR/diagnose.stderr"
  local route status rc curl_error cause
  local -a routes=("/")

  for route in "${ROUTE_LIST[@]}"; do
    [[ "$route" == "/" ]] || { routes+=("$route"); break; }
  done

  # HTTP/2 nur beschuldigen, wenn curl auf jeder Route einen HTTP/2-Fehler
  # gemeldet hat (16 = Framing, 92 = Stream).
  cause="HTTP/2 scheitert"
  if grep -qvxE '16|92' "$TMP_DIR"/*.transport; then
    cause="der normale Abruf scheiterte"
  fi

  printf '\nDiagnose ueber HTTP/1.1:\n'
  for route in "${routes[@]}"; do
    status="$(curl -sSL --http1.1 \
      --connect-timeout "$CONNECT_TIMEOUT" \
      --max-time "$MAX_TIME" \
      -o /dev/null -w '%{http_code}' \
      "${BASE}${route}" 2>"$stderr_file")"
    rc=$?
    if [[ $rc -eq 0 ]]; then
      printf '  %-46s HTTP %s\n' "$route" "$status"
      break
    fi
    curl_error="$(curl_error_text "$stderr_file")"
    printf '  %-46s HTTP —  %s\n' "$route" "${curl_error:-curl-Fehler $rc}"
  done

  if [[ $rc -ne 0 ]]; then
    echo "Diagnose: auch ueber HTTP/1.1 nicht erreichbar – moeglicher echter Ausfall."
  elif [[ "$status" == "200" ]]; then
    echo "Diagnose: ueber HTTP/1.1 erreichbar (200), $cause – Seite laeuft, Problem liegt zwischen Runner und Hoster."
  else
    echo "Diagnose: Server antwortet ueber HTTP/1.1, aber mit HTTP $status statt 200 – Seite von Hand pruefen."
  fi
}

printf '\n########## Live-Smoke: %s ##########\n' "$BASE"
printf 'Parallel · connect=%ss · attempt=%ss · retry=%s · cap=%ss\n\n' \
  "$CONNECT_TIMEOUT" "$MAX_TIME" "$RETRIES" "$RETRY_MAX_TIME"

# Acht typische GETs sind fuer WordPress/Hosting unkritisch, reduzieren aber den
# Worst Case bei Runner-/WAF-Problemen von mehreren Minuten auf rund 20 Sekunden.
for index in "${!ROUTE_LIST[@]}"; do
  check_route "${ROUTE_LIST[$index]}" "$index" &
done
wait

CHECKED=${#ROUTE_LIST[@]}
count_marks() { find "$TMP_DIR" -name "*.$1" | wc -l | tr -d ' '; }

# Direkt nach dem Upload bricht der Hoster manchmal alle parallelen Abrufe ab
# (curl-Fehler 92), obwohl die Seite laeuft. Nur wenn wirklich jede Route schon
# an der Verbindung scheitert, einmal warten und nacheinander wiederholen. Ein
# echter Ausfall bleibt auch im zweiten Durchgang rot.
if [[ "$(count_marks transport)" -eq $CHECKED ]]; then
  printf 'Keine Route erreichbar. Zweiter Durchgang nacheinander in %s s.\n\n' "$SECOND_PASS_DELAY"
  sleep "$SECOND_PASS_DELAY"
  rm -f "$TMP_DIR"/*.result "$TMP_DIR"/*.fail "$TMP_DIR"/*.transport
  for index in "${!ROUTE_LIST[@]}"; do
    check_route "${ROUTE_LIST[$index]}" "$index"
  done
fi

for index in "${!ROUTE_LIST[@]}"; do
  cat "$TMP_DIR/${index}.result"
done
FAILED="$(count_marks fail)"
TRANSPORT_FAILED="$(count_marks transport)"

printf '\n%s Routen geprueft, %s mit Befund.\n' "$CHECKED" "$FAILED"

if [[ $FAILED -gt 0 ]]; then
  if [[ $TRANSPORT_FAILED -eq $CHECKED ]]; then
    cat <<'EOF'

Alle Routen sind bereits auf Transportebene fehlgeschlagen. Das spricht eher
fuer Runner-, Netzwerk-, Firewall- oder WAF-Erreichbarkeit als fuer acht
unabhaengige WordPress-Fehler. Der Deploy bleibt trotzdem rot, damit ein echter
Totalausfall nicht still durchrutscht.
EOF
    diagnose_transport
    exit 2
  fi

  cat <<'EOF'

Der Smoke prueft nur Vitalzeichen — Aussehen, Layout und Formular sind nicht
dabei. Ein Befund heisst: nachsehen, bevor die naechste Aenderung draufgeht.
Zurueckgerollt wird von Hand (git revert), das kann dieser Lauf nicht.
EOF
  exit 1
fi

echo "Alle geprueften Routen antworten gesund."
