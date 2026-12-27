#!/usr/bin/env python3
"""One read-only look at the live site: revision, deploys, routes, mail, monitor.

Usage: live-state.py [/route/ ...]
Exit 0 = healthy, 1 = finding, 2 = site not reachable from here.
Never writes, never sends an inquiry, never triggers a workflow.
"""
from concurrent.futures import ThreadPoolExecutor
import json
import os
from pathlib import Path
import re
import subprocess
import sys
import time

RUNNING = 'a deploy is still running'
ROOT = Path(__file__).resolve().parents[4]
BASE = os.environ.get('SMOKE_BASE_URL', 'https://hasimuener.de').rstrip('/')


def run(command, timeout=40):
    try:
        result = subprocess.run(command, cwd=ROOT, capture_output=True, text=True, timeout=timeout)
    except (OSError, subprocess.TimeoutExpired) as exc:
        return 124, str(exc)
    return result.returncode, result.stdout


def fetch(path):
    """Return (curl exit code, body). Curl keeps error numbers comparable with the CI smoke."""
    joiner = '&' if '?' in path else '?'
    return run(['curl', '-fsSL', '--connect-timeout', '5', '--max-time', '12',
                f'{BASE}{path}{joiner}ops={int(time.time())}'], timeout=20)


def deployed_revision(stylesheet):
    """The build appends the first 12 digits of the commit to the theme version."""
    match = re.search(r'^Version:\s*\S+-([0-9a-f]{12})\s*$', stylesheet, re.M)
    return match[1] if match else ''


def revision_line(live, head, pending_deploys):
    if not live:
        return False, 'revision marker missing in style.css'
    if head.startswith(live):
        return True, f'{live} = main'
    if pending_deploys is None:
        return False, f'{live} is not in the local history of main; fetch main or check for a manual deploy'
    if not pending_deploys:
        return True, f'{live}, main {head[:12]} is ahead by docs or skills only, no deploy expected'
    return False, f'{live} is behind main {head[:12]}: runtime changes are not live yet'


def monitor_line(status):
    if not status.get('enabled', True):
        return False, 'monitor not configured'
    parts, healthy = [], True
    for key in ('anfragen', 'aktuell', 'stille'):
        field = status.get(key) or {}
        state = field.get('state', 'unknown')
        # 'none' is "too little data": neutral by contract, not an alarm.
        healthy = healthy and state in {'ok', 'none'}
        failed = f" at {field['failedAt']}" if field.get('failedAt') else ''
        date = f" ({field['at'][:10]})" if field.get('at') else ''
        parts.append(f"{key}: {state}, {field.get('label', '')}{failed}{date}")
    return healthy, '; '.join(parts)


def mail_line(data):
    event = data.get('last_event') or {}
    healthy = bool(data.get('api_key_present')) and not event.get('error_code')
    return healthy, (f"{data.get('provider', '?')}, key {'present' if data.get('api_key_present') else 'MISSING'}, "
                     f"last {event.get('event', 'none')} {str(event.get('timestamp', ''))[:16]}")


def cache_line(data):
    done = time.strftime('%Y-%m-%d %H:%M UTC', time.gmtime(data['zeit'])) if data.get('zeit') else 'never'
    return data.get('ergebnis') == 'geleert', f"{data.get('ergebnis', '?')} for {str(data.get('stand', ''))[:8]} at {done}"


def json_check(path, interpret):
    code, body = fetch(path)
    if code:
        return False, f'{path} not readable (curl {code})'
    try:
        return interpret(json.loads(body))
    except (ValueError, AttributeError, TypeError):
        return False, f'{path} returned no usable JSON'


def check_revision():
    code, css = fetch('/wp-content/themes/blocksy-child/style.css')
    if code:
        return False, f'style.css not readable (curl {code})'
    head = run(['git', 'rev-parse', 'origin/main'])[1].strip()
    live = deployed_revision(css)
    pending = None
    if live and run(['git', 'merge-base', '--is-ancestor', live, 'origin/main'])[0] == 0:
        sys.path.insert(0, str(ROOT / 'scripts'))
        from check import classify
        paths = run(['git', 'diff', '--name-only', '--no-renames', live, 'origin/main'])[1].split('\n')
        pending = classify([p for p in paths if p])['deploy']
    return revision_line(live, head, pending)


def check_deploys():
    remote = run(['git', 'remote', 'get-url', 'origin'])[1].strip()
    slug = '/'.join(re.sub(r'\.git$', '', remote).replace(':', '/').split('/')[-2:])
    code, body = run(['gh', 'api', f'repos/{slug}/actions/workflows/deploy.yml/runs?per_page=8'])
    if code:
        return None, 'GitHub API not available here'
    runs = json.loads(body).get('workflow_runs', [])
    if not runs:
        return None, 'no runs'
    text = ', '.join(f"{r['head_sha'][:8]} {r['conclusion'] or r['status']}" for r in runs[:5])
    if any(r['status'] != 'completed' for r in runs[:3]):
        text += f'; {RUNNING}'
    red = next((r for r in runs if r['conclusion'] in {'success', 'failure'}), {})
    note = f"; latest finished run is red: {red['html_url']}" if red.get('conclusion') == 'failure' else ''
    return not note, text + note


def check_routes(routes):
    env_routes = ['env', f"ROUTES={' '.join(routes)}"] if routes else []
    code, body = run([*env_routes, 'bash', 'scripts/smoke-live.sh', BASE], timeout=60)
    detail = [line.strip() for line in body.splitlines() if re.match(r'\s+(FEHL|- )', line)]
    summary = next((line for line in body.splitlines() if 'Routen geprueft' in line), 'no result')
    return code == 0, ' | '.join([summary, *detail])


def check_llms():
    code, body = fetch('/llms.txt')
    if code:
        return False, f'not readable (curl {code})'
    expected = run(['git', 'show', 'origin/main:llms.txt'])[1]
    return body.strip() == expected.strip(), 'equals main' if body.strip() == expected.strip() else 'differs from main'


def main():
    routes = sys.argv[1:]
    if any(not re.fullmatch(r'/[\w/-]*', route) for route in routes):
        print('Routes look like /kontakt/', file=sys.stderr)
        return 2
    jobs = [
        ('revision', check_revision),
        ('deploys', check_deploys),
        ('routes', lambda: check_routes(routes)),
        ('llms.txt', check_llms),
        ('mail', lambda: json_check('/wp-json/nexus/v1/mail-diagnostics-public', mail_line)),
        ('monitor', lambda: json_check('/wp-json/nexus/v1/monitor/status', monitor_line)),
        ('cache', lambda: json_check('/wp-json/nexus/v1/seitencache', cache_line)),
    ]
    run(['git', 'fetch', '-q', 'origin', 'main'])
    with ThreadPoolExecutor(len(jobs)) as pool:
        results = list(zip([name for name, _ in jobs], pool.map(lambda job: job[1](), jobs)))
    if RUNNING in results[1][1][1] and results[0][1][0] is False:
        results[0] = ('revision', (None, results[0][1][1] + f'; {RUNNING}, look again when it ends'))
    print(f'Live state {BASE}, {time.strftime("%Y-%m-%d %H:%M UTC", time.gmtime())}')
    for name, (healthy, text) in results:
        print(f"{'n/a ' if healthy is None else 'ok  ' if healthy else 'LOOK'}  {name:<9} {text}")
    findings = [name for name, (healthy, _) in results if healthy is False]
    print(f"\n{'No findings.' if not findings else 'Look at: ' + ', '.join(findings)}")
    unreachable = {'revision', 'routes', 'llms.txt'} <= set(findings) and 'nicht erreichbar' in results[2][1][1]
    if unreachable:
        print('Nothing was reachable from here. Compare with a second network before calling it an outage.')
    return 2 if unreachable else int(bool(findings))


if __name__ == '__main__':
    sys.exit(main())
