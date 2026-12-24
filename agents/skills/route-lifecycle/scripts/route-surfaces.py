#!/usr/bin/env python3
"""Show which repo surfaces carry a public route, or what is left of a retired one.

Reads the live registries from the theme (provisioning, 410 list, redirect maps,
noindex list) through the test harness; the surface list below names only files.
"""
import argparse
import json
from pathlib import Path
import re
import signal
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[4]
INC = 'blocksy-child/inc/'
# Checked against all provisioned routes on 2026-12-24: every one had these.
REQUIRED = [
    (INC + 'helpers.php', 'provisioning and route resolver'),
    (INC + 'seo-meta.php|' + INC + 'service-cluster-pages.php', 'title, description, canonical'),
    ('llms.txt', 'regenerate with scripts/lint-entity-crawler-signals.php --write-llms'),
    ('docs/architecture/LIVE_STATUS.md', 'route status'),
    ('docs/architecture/CONVERSION_ROUTING.md', 'CTA target'),
    ('docs/seo/query-ownership.csv', 'query owner; a page without a search query of its own needs none'),
]
OPTIONAL = [
    (INC + 'commercial-routing.php', 'route key, header, footer; needed as soon as anything links here'),
    (INC + 'org-schema.php', 'Service, FAQ or breadcrumb schema'),
    (INC + 'llms-txt.php', 'hand-written route summary'),
    (INC + 'enqueue.php', 'route CSS or JS outside the template'),
    (INC + 'funnel-doors.php', 'header door and mode'),
    (INC + 'weg.php', 'path signal across the service pages'),
    (INC + 'sitemap.php', 'lastmod, from the first visible content change after creation'),
    ('scripts/tests/navigation-harness.php', 'request context for navigation checks'),
    ('scripts/tests/navigation.spec.cjs', 'browser check of header, footer and overflow'),
    ('scripts/smoke-live.sh', 'live smoke, only for routes that carry revenue'),
]
REGISTRIES = ['nexus_get_provisioned_pages', 'nexus_get_retired_gone_paths', 'nexus_get_legacy_offer_redirect_map',
              'nexus_get_consolidated_solar_redirect_map', 'hu_get_noindex_follow_slugs',
              'hu_get_commercial_route_map']
SKIP = ('docs/audits/', 'docs/archive/', 'docs/briefings/', 'docs/plans/', 'docs/qa/', 'plans/', 'seo-research/', 'CHANGELOG.md',
        '.ai/')


def registries(root=ROOT):
    code = ('require "scripts/tests/navigation-harness.php"; '
            'require_once "blocksy-child/inc/seo-meta.php"; foreach ( json_decode( $argv[1] ) as $f ) '
            '{ $o[ $f ] = $f(); } echo json_encode( $o );')
    result = subprocess.run(['php', '-r', code, '--', json.dumps(REGISTRIES)], cwd=root,
                            stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    if result.returncode or not result.stdout.startswith(b'{'):
        raise ValueError('registries not readable: ' + (result.stderr or result.stdout).decode(errors='replace')[:300])
    return json.loads(result.stdout.decode())


def slug_pattern(slug):
    """The whole slug only: `referenzen` must not match `/referenzen-alt/`."""
    return re.compile(r'(?<![\w-])' + re.escape(slug) + r'(?![\w-])')


def flat_paths(value):
    """Registry entries as bare slugs, whether list, map or nested."""
    if isinstance(value, dict):
        return {str(key).strip('/') for key in value if not str(key).isdigit()} | (
            flat_paths(list(value.values())) if all(str(key).isdigit() for key in value) else set())
    if isinstance(value, list):
        return {str(entry).strip('/') for entry in value if isinstance(entry, str)}
    return set()


def routed_slugs(data):
    """Slugs the site already serves: route map plus the rendered route index in llms.txt."""
    urls = [str(url) for url in data['hu_get_commercial_route_map'].values()]
    return ({re.sub(r'[?#].*', '', url).strip('/').split('/')[-1] for url in urls}
            | set(re.findall(r'/([a-z0-9-]+)/(?![\w-])', (ROOT / 'llms.txt').read_text())))


def redirects(data):
    merged = {}
    for name in REGISTRIES[2:4]:
        for source, target in (data[name] or {}).items():
            merged[str(source).strip('/')] = target if isinstance(target, str) else json.dumps(target)
    return merged


def surface_rows(slug, surfaces, root=ROOT):
    pattern = slug_pattern(slug)
    rows = []
    for path, note in surfaces:
        files = [root / name for name in path.split('|')]
        rows.append((sum(len(pattern.findall(f.read_text())) for f in files if f.is_file()), path, note))
    return rows


def leftovers(slug, root=ROOT):
    """Tracked files that still name the slug, history documents excluded."""
    found = subprocess.run(['git', 'grep', '-lIF', '--untracked', slug, '--', '.', ':!agents', ':!.ai'], cwd=root,
                           stdout=subprocess.PIPE, universal_newlines=True).stdout.split('\n')
    pattern = slug_pattern(slug)
    rows = []
    for path in filter(None, found):
        if not path.startswith(SKIP):
            count = len(pattern.findall((root / path).read_text(errors='replace')))
            if count:
                rows.append((count, path))
    return sorted(rows, key=lambda row: (not row[1].startswith('blocksy-child/'), row[1]))


def report_live(slug, data, page):
    problems = []
    if page:
        print('ok      provisioned in nexus_get_provisioned_pages()')
    elif slug in routed_slugs(data):
        print('manual  page was created in WordPress, the theme only routes to it')
    else:
        print('MISSING nexus_get_provisioned_pages(): the deploy would ship a template without a page')
        problems.append('provisioning')
    template = page['template'] if page else f'page-{slug}.php'
    if (ROOT / 'blocksy-child' / template).is_file():
        print(f'ok      template blocksy-child/{template}')
    elif slug in routed_slugs(data) and not page:
        print(f'manual  no {template}; another template is assigned in WordPress')
    else:
        print(f'MISSING template blocksy-child/{template}')
        problems.append('template')
    for count, path, note in surface_rows(slug, REQUIRED):
        print(f"{'ok     ' if count > 0 else 'MISSING'} {path}: {note}")
        problems += [path] if not count else []
    print('\nDepends on the page:')
    for count, path, note in surface_rows(slug, OPTIONAL):
        print(f"{'named  ' if count > 0 else '-      '} {path}: {note}")
    return problems


def report_retired(slug, data, page):
    problems = []
    target = redirects(data).get(slug)
    gone = slug in flat_paths(data['nexus_get_retired_gone_paths'])
    print('Answer:  ' + (f'301 to {target}' if target else '410' if gone else 'MISSING, neither 301 nor 410'))
    if not target and not gone:
        problems.append('no 301 or 410')
    if target and gone:
        problems.append('both 301 and 410')
    end = str(target or '').split('#')[0].split('?')[0].strip('/').split('/')[-1]
    if end and (end in redirects(data) or end in flat_paths(data['nexus_get_retired_gone_paths'])):
        problems.append(f'redirect chain: {end} is itself retired')
    if page:
        problems.append('still provisioned: the page would come back')
    if (ROOT / f'blocksy-child/page-{slug}.php').is_file():
        print(f'Note:    page-{slug}.php still ships. Fine only as a deliberate alias; otherwise delete it with its CSS.')
    print('\nStill named in (redirect map, 410 list, legacy guards and their tests are expected):')
    rows = leftovers(slug)
    for count, path in rows[:40]:
        print(f'  {count:3} {path}')
    if len(rows) > 40:
        print(f'  (+{len(rows) - 40} more files)')
    if any(path in ('llms.txt', INC + 'sitemap.php') for _, path in rows):
        problems.append('still listed as a public route in llms.txt or sitemap.php')
    return problems


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('slug', help='route slug, with or without slashes')
    parser.add_argument('--retired', action='store_true', help='check the removal instead of the route')
    args = parser.parse_args()
    slug = args.slug.strip('/')
    if not re.fullmatch(r'[a-z0-9][a-z0-9-]*', slug):
        parser.error('expected one slug such as wordpress-wartung')
    try:
        data = registries()
    except (ValueError, OSError) as error:
        print(f'FAIL: {error}', file=sys.stderr)
        return 2
    page = next((entry for entry in data['nexus_get_provisioned_pages'] if entry['slug'] == slug), None)
    known_retired = slug in redirects(data) or slug in flat_paths(data['nexus_get_retired_gone_paths'])
    retired = args.retired or (known_retired and not page)
    print(f"/{slug}/ checked as {'retired' if retired else 'public'} route\n")
    problems = (report_retired if retired else report_live)(slug, data, page)
    if not retired and slug in flat_paths(data['hu_get_noindex_follow_slugs']):
        problems.append('public route is on the noindex list')
    print('\n' + (f"{len(problems)} open: " + '; '.join(problems) if problems else 'Nothing open.'))
    return 1 if problems else 0


if __name__ == '__main__':
    signal.signal(signal.SIGPIPE, signal.SIG_DFL)  # `| head` is a normal way to read this
    sys.exit(main())
