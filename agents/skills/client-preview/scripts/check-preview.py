#!/usr/bin/env python3
"""Check from outside what a stranger can learn about a protected client preview.

Without arguments it reads the preview routes from inc/event-demo.php. Sends no
password and submits nothing.
"""
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
import re
import signal
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[4]
BASE = 'https://hasimuener.de'
OWN_HOSTS = {'hasimuener.de', 'www.hasimuener.de'}


def fetch(url):
    """Return (status, lower-case headers, body); status 0 when nothing answered."""
    result = subprocess.run(['curl', '-sS', '-i', '--max-time', '20', '-A', 'preview-check', url],
                            stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    text = result.stdout.decode(errors='replace').replace('\r\n', '\n')
    # A proxy puts its own CONNECT answer in front.
    while re.match(r'HTTP/\S+ 200 [Cc]onnection', text) or re.match(r'HTTP/\S+ 1\d\d', text):
        text = text.split('\n\n', 1)[-1]
    head, _, body = text.partition('\n\n')
    status = re.match(r'HTTP/\S+ (\d+)', head)
    headers = dict((key.lower(), value.strip().lower()) for key, value in re.findall(r'^([\w-]+):(.*)$', head, re.M))
    return int(status[1]) if status else 0, headers, body


def routes(source):
    body = re.search(r'function hu_event_demo_routes\(\).*?\n\}', source, re.S)
    return re.findall(r"'([\w/-]+)'\s*=>\s*'[\w-]+\.php'", body[0]) if body else []


def findings(status, headers, body):
    """What is wrong with one preview answer, seen by a visitor without the password."""
    problems = []
    if status == 404:
        return []
    if status != 200:
        return [f'unexpected status {status}']
    robots = headers.get('x-robots-tag', '') + ' '.join(re.findall(r'<meta[^>]+name=.robots.[^>]*>', body, re.I)).lower()
    if 'noindex' not in robots:
        problems.append('no noindex')
    if 'no-store' not in headers.get('cache-control', '') and 'private' not in headers.get('cache-control', ''):
        problems.append('cacheable answer')
    if not re.search(r'<input[^>]+type=.password', body, re.I):
        problems.append('content without a password field')
    # `rel=profile` and canonical are plain references; only loading tags contact a host.
    tags = [tag for tag in re.findall(r'<(?:script|link|img|iframe|source|video)\b[^>]*>', body, re.I)
            if not re.match(r'<link\b(?![^>]*rel=.(?:stylesheet|preload|preconnect|modulepreload|icon))', tag, re.I)]
    hosts = {host.lower() for tag in tags for host in re.findall(r'(?:src|href)=["\'](?:https?:)?//([^/"\']+)', tag, re.I)}
    if hosts - OWN_HOSTS:
        problems.append('third-party requests: ' + ', '.join(sorted(hosts - OWN_HOSTS)))
    return problems


def main():
    slugs = [arg.strip('/') for arg in sys.argv[1:]] or routes(
        (ROOT / 'blocksy-child/inc/event-demo.php').read_text())
    if not slugs:
        print('FAIL: no preview routes found')
        return 2
    with ThreadPoolExecutor(8) as pool:
        answers = list(pool.map(lambda slug: fetch(f'{BASE}/{slug}/'), slugs))
        public = list(pool.map(lambda path: fetch(BASE + path), ['/wp-sitemap.xml', '/wp-sitemap-posts-page-1.xml',
                                                                 '/llms.txt', '/']))
    listed = '\n'.join(body for _, _, body in public)
    failed = 0
    for slug, (status, headers, body) in zip(slugs, answers):
        problems = findings(status, headers, body)
        if f'/{slug}/' in listed:
            problems.append('named in sitemap, llms.txt or on the home page')
        title = re.search(r'<title>(.*?)</title>', body, re.S)
        failed += bool(problems)
        print(f"{'FAIL' if problems else 'ok  '} /{slug}/ {status} {'; '.join(problems)}")
        print(f"     public title: {title[1].strip() if title else '-'}")
    print('\nNot covered: the public repository. Template source, asset names, commit and PR texts are readable there.')
    return 1 if failed else 0


if __name__ == '__main__':
    signal.signal(signal.SIGPIPE, signal.SIG_DFL)
    sys.exit(main())
