#!/usr/bin/env python3
"""Show where a route, file or term lives, so only the matching sections are read.

  npm run -s context -- /ga4-tracking-setup/        template, assets, modules, tests, docs
  npm run -s context -- blocksy-child/inc/mail.php  functions, consumers, tests, docs
  npm run -s context -- "Consent Mode"              files and doc sections with the term
  npm run -s context -- /kontakt/ --read            additionally print the doc sections

Everything is derived from the sources on each run; there is no map to maintain.
Assets are read from the template and the conditions in enqueue.php: a starting
point, not proof.
"""
import argparse
import csv
from pathlib import Path
import re
import sys

ROOT = Path(__file__).resolve().parents[1]
THEME = 'blocksy-child'
DOCS = ['docs/architecture', 'docs/standards', 'docs/systems']
DOC_INDEX = 'docs/architecture/LIVE_STATUS.md'
OWNERS = 'docs/seo/query-ownership.csv'
ROW_LIMIT = 8
READ_LIMIT = 20_000


def read(path):
    return path.read_text(encoding='utf-8', errors='replace')


def files(root, *patterns):
    found = {path for pattern in patterns for path in root.glob(pattern) if path.is_file()}
    return sorted(path for path in found if '/fixtures/' not in path.as_posix())


def closing(text, start, pair='{}'):
    """Index of the bracket that closes the one at start; strings are not parsed."""
    depth = 0
    for index in range(start, len(text)):
        if text[index] == pair[0]:
            depth += 1
        elif text[index] == pair[1]:
            depth -= 1
            if not depth:
                return index
    return len(text)


def php_functions(text):
    """(name, first line, last line, body) for every top-level function."""
    result = []
    for match in re.finditer(r'^function\s+(\w+)\s*\(', text, re.M):
        end = closing(text, text.find('{', match.end()))
        result.append((match[1], text.count('\n', 0, match.start()) + 1,
                       text.count('\n', 0, end) + 1, text[match.start():end + 1]))
    return result


def template_for(root, slug):
    if not slug:
        return 'front-page.php'
    provisioning = root / THEME / 'inc/helpers-provisioning.php'
    if provisioning.is_file():
        match = re.search(rf"'slug'\s*=>\s*'{re.escape(slug)}',(.*?)'template'\s*=>\s*'([^']*)'",
                          read(provisioning), re.S)
        if match and "'slug'" not in match[1]:
            return match[2]
    if (root / THEME / f'page-{slug}.php').is_file():
        return f'page-{slug}.php'
    # Cluster routes and local pages name their template next to the slug.
    counts = {}
    for path in files(root, f'{THEME}/inc/**/*.php'):
        for line in read(path).splitlines():
            if f"'{slug}'" in line:
                for name in re.findall(r"'(page-[\w-]+\.php)'", line):
                    counts[name] = counts.get(name, 0) + 1
    if counts:
        return max(sorted(counts), key=counts.get)
    # Local variants may use the general page: /wordpress-agentur-hannover/ is page-wordpress-agentur.php.
    general = f"page-{slug[:-len('-hannover')]}.php" if slug.endswith('-hannover') else ''
    return general if general and (root / THEME / general).is_file() else ''


def asset_files(root, keys, template):
    """Files the template enqueues itself or enqueue.php ties to one of the keys."""
    enqueue = root / THEME / 'inc/enqueue.php'
    if not enqueue.is_file():
        return []
    call = r"hu_enqueue_(?:css|js)\(\s*'[^']+',\s*'([^']+)'"
    names = {f"'{key}'" for key in keys if key} | ({'is_front_page()'} if 'front-page.php' in keys else set())
    for path in files(root, f'{THEME}/inc/**/*.php'):
        for name, _, _, body in php_functions(read(path)):
            if '_is_' in name and body.count('\n') < 40 and any(key in body for key in names):
                names = names | {name + '('}
    text = read(enqueue)

    def named(condition):
        return any(re.search(r'(?<!!)(?<!! )' + re.escape(name) + (r'\b' if name[-1].isalnum() else ''), condition)
                   for name in names)

    for match in re.finditer(r'^\s*(\$is_\w+)\s*=\s*(.*?);$', text, re.M | re.S):
        if named(match[2]):
            names.add(match[1])
    own = root / THEME / template
    found = re.findall(call, read(own)) if template and own.is_file() else []
    for match in re.finditer(r'\bif \(', text):
        end = closing(text, match.end() - 1, '()')
        opening = text.find('{', end)
        if named(text[match.end():end]):
            found += re.findall(call, text[opening:closing(text, opening)])
    paths = []
    for name in dict.fromkeys(found):
        path = f"{THEME}/assets/{'css' if name.endswith('.css') else 'js'}/{name}"
        if (root / path).is_file():
            paths.append(path)
    return paths


def sections(path):
    """Split Markdown at headings: (heading, first line, last line, text)."""
    lines, result, start, title, fenced = read(path).splitlines(), [], 0, '', False
    for number, line in enumerate(lines + ['# end']):
        fenced ^= line.startswith('```')
        if re.match(r'#{1,4} ', line) and not fenced or number == len(lines):
            body = '\n'.join(lines[start:number])
            if len(body.strip().splitlines()) > 1:  # a bare parent heading carries nothing
                result.append((title or '(Anfang)', start + 1, number, body))
            start, title = number, line.lstrip('# ')
    return result


def doc_sections(root, needles):
    """Rank sections: a needle in the heading beats mentions in the body."""
    pattern = re.compile('|'.join(needles), re.I)
    hits = []
    for path in files(root, *(f'{base}/**/*.md' for base in DOCS)):
        if path == root / DOC_INDEX:
            continue
        for title, first, last, body in sections(path):
            count = len(pattern.findall(body))
            if count:
                score = count + (20 if pattern.search(title) else 0)
                hits.append((score, path.relative_to(root).as_posix(), first, last, title, body))
    return sorted(hits, key=lambda hit: (-hit[0], hit[1], hit[2]))


def mentions(root, patterns, needles, skip=()):
    regex = re.compile('|'.join(needles), re.I)
    rows = []
    for path in files(root, *patterns):
        relative = path.relative_to(root).as_posix()
        if relative in skip:
            continue
        numbers = [number for number, line in enumerate(read(path).splitlines(), 1) if regex.search(line)]
        if numbers:
            rows.append((len(numbers), f"{relative}:{','.join(map(str, numbers[:4]))}"
                                       + (f' (+{len(numbers) - 4})' if len(numbers) > 4 else '')))
    return [text for _, text in sorted(rows, key=lambda row: (-row[0], row[1]))]


def show(title, rows, limit=ROW_LIMIT):
    if rows:
        print(f'\n{title}')
        for row in rows[:limit]:
            print(f'  {row}')
        if len(rows) > limit:
            print(f'  … {len(rows) - limit} weitere (--all)')


def report(root, term, show_all=False, with_text=False):
    limit = 10_000 if show_all else ROW_LIMIT
    code = [f'{THEME}/*.php', f'{THEME}/inc/**/*.php', f'{THEME}/template-parts/**/*.php']
    if term.startswith('/') and not (root / term.lstrip('/')).is_file() or term == '/':
        slug = term.split('?')[0].split('#')[0].strip('/')
        template = template_for(root, slug)
        # "/" matches everything, so the homepage is found by its names instead.
        doc_needles = [rf'(?<![\w-])/{re.escape(slug)}/'] if slug else ['`/`', r'\bstartseite\b', r'\bhomepage\b', r'front-page\.php']
        needles = [rf"'{re.escape(slug)}'", rf'/{re.escape(slug)}/'] if slug else [r'front-page\.php', r'is_front_page\(\)']
        if template and slug:
            needles.append(re.escape(template))
        print(f"Route /{slug + '/' if slug else ''}")
        skip = {f'{THEME}/{template}'}
        show('Template', [f'{THEME}/{template}'] if template and (root / THEME / template).is_file() else [])
        show('Assets', asset_files(root, [slug, template], template), limit)
        owners = root / OWNERS
        if owners.is_file():
            rows = csv.reader((line for line in read(owners).splitlines() if not line.startswith('#')), delimiter=';')
            show(f'Suchanfragen ({OWNERS})', [row[0] for row in rows if len(row) > 1 and row[1] == f"/{slug + '/' if slug else ''}"], limit)
    elif (root / term.lstrip('/')).is_file():
        path, skip = root / term.lstrip('/'), {term.lstrip('/')}
        needles = doc_needles = [r'(?<![\w-])' + re.escape(path.name)]
        print(f"Datei {term} ({len(read(path).splitlines())} Zeilen)")
        functions = php_functions(read(path)) if path.suffix == '.php' else []
        show('Funktionen', [f'{first}-{last} {name}' for name, first, last, _ in functions], 10_000)
        if functions:
            names = '|'.join(name for name, *_ in functions)
            needles = needles + [rf'\b(?:{names})\b']
    else:
        needles = doc_needles = [re.escape(term)]
        skip = set()
        print(f'Begriff „{term}“')
    show('Code', mentions(root, code, needles, skip), limit)
    show('Tests und Guards', mentions(root, ['scripts/*.py', 'scripts/*.sh', 'scripts/*.php', 'scripts/tests/*'], needles,
                                      skip | {'scripts/context.py'}), limit)
    hits = doc_sections(root, doc_needles)
    show('Doku-Abschnitte (sed -n VON,BISp DATEI)',
         [f'{path}:{first}-{last}  {len(body.encode()) / 1000:.1f} KB  {title[:70]}'
          for _, path, first, last, title, body in hits], limit)
    if with_text:
        budget = READ_LIMIT
        for _, path, first, last, _, body in hits[:limit]:
            size = len(body.encode())
            if size <= budget:
                budget -= size
                print(f'\n--- {path}:{first}-{last}\n{body}')
    return hits


def main(argv=None):
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('term', help='/route/, repo path or search term')
    parser.add_argument('--read', action='store_true', help=f'print matching doc sections, at most {READ_LIMIT // 1000} KB')
    parser.add_argument('--all', action='store_true', help='do not shorten the lists')
    args = parser.parse_args(argv)
    report(ROOT, args.term, args.all, args.read)
    return 0


if __name__ == '__main__':
    sys.exit(main())
