#!/usr/bin/env python3
"""Show what one canon price touches: getters, consumers, literals, tests, guard rules.

Input is a canon constant (HU_LANDINGPAGE_PRICE) or an amount (2490). Read-only.
"""
import argparse
from collections import Counter
from pathlib import Path
import re
import signal
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[4]
CANON = 'blocksy-child/inc/canon/'
RULES = 'scripts/canon-forbidden-values.txt'
# History is allowed to keep old prices.
HISTORY = ('docs/audits/', 'docs/archive/', 'docs/briefings/', 'docs/plans/', 'docs/qa/', 'plans/',
           'seo-research/', 'CHANGELOG.md', 'agents/', '.agents/', '.claude/', '.ai/', 'package-lock.json',
           'composer.lock')
MAX_FILES = 25


def constants(root=ROOT):
    found = {}
    for path in sorted((root / CANON).glob('*.php')):
        for name, value in re.findall(r"define\(\s*'(HU_\w+)',\s*(\d+)\s*\)", path.read_text()):
            found[name] = int(value)
    return found


def functions(root=ROOT):
    """Canon functions as {name: body}; every one starts and ends in column 0."""
    found = {}
    for path in sorted((root / CANON).glob('*.php')):
        for name, body in re.findall(r'^function (\w+)\(.*?\{\n(.*?)^\}', path.read_text(), re.M | re.S):
            found[name] = body
    return found


def getters(constant, bodies):
    """Functions that read the constant, then those built on top of them."""
    direct = {name for name, body in bodies.items() if re.search(rf'\b{constant}\b', body)}
    # The collection arrays feed everything; following them would name the whole canon.
    hubs = {name for name in direct if len(set(re.findall(r'\bHU_\w+', bodies[name]))) > 6}
    follow = direct - hubs
    built = {name for name, body in bodies.items()
             if name not in direct and any(re.search(rf'\b{other}\(', body) for other in follow)}
    return sorted(direct - hubs), sorted(built), sorted(hubs)


def keys(constant, bodies):
    found = set()
    for body in bodies.values():
        found |= set(re.findall(rf"'(\w+)'\s*=>\s*(?:hu_format_eur\(\s*)?{constant}\b", body))
    return sorted(found - {'value', 'display', 'price', 'min', 'setup', 'care'})


def amount_pattern(value):
    """The amount as prose, code or markup writes it, never as part of a longer number."""
    plain = str(value)
    grouped = f'{value:,}'.replace(',', '.')
    forms = '|'.join(sorted({re.escape(plain), re.escape(grouped), re.escape(grouped.replace('.', ' '))}))
    return re.compile(rf'(?<![\w.,#-])(?:{forms})(?:,00)?(?![\w%]|[.,]\d|-)')


def tracked(root=ROOT):
    names = subprocess.run(['git', 'ls-files', '-z', '--cached', '--others', '--exclude-standard'], cwd=root,
                           stdout=subprocess.PIPE, check=True).stdout.decode().split('\0')
    return [name for name in names if name and not name.startswith(HISTORY)
            and Path(name).suffix in {'.php', '.js', '.cjs', '.py', '.sh', '.md', '.txt', '.html', '.csv', '.json'}
            and (root / name).is_file()]


def money_only(line, value):
    """Three-digit amounts collide with pixels and weights; keep lines that talk about money."""
    return value >= 1000 or re.search(r'€|euro|eur\b|preis|price|netto|HU_', line, re.I)


def scan(pattern, files, root=ROOT, line_filter=None):
    counts = Counter()
    for name in files:
        for line in (root / name).read_text(errors='replace').splitlines():
            hits = len(pattern.findall(line))
            if hits and (line_filter is None or line_filter(line)):
                counts[name] += hits
    return counts


def show(title, counts, empty):
    print(f'\n{title}')
    if not counts:
        print(f'  {empty}')
    for name in sorted(counts)[:MAX_FILES]:
        print(f'  {counts[name]:3} {name}')
    if len(counts) > MAX_FILES:
        print(f'  (+{len(counts) - MAX_FILES} more files)')


def matching_rules(value, root=ROOT):
    """Rule ids that name the amount; a new price needs its old value on this list."""
    number = f'{value:,}'.replace(',', '.')
    wanted = re.compile(r'(?<!\d)' + re.escape(number).replace(r'\.', r'(?:\\\.\??|\.)?') + r'(?!\d)')
    ids = []
    for line in (root / RULES).read_text().splitlines():
        fields = line.split('\t')
        if fields[0] == 'rule' and wanted.search(fields[2]):
            ids.append(fields[1])
    return ids


def report(name, value, siblings, files, bodies):
    direct, built, hubs = getters(name, bodies)
    print(f'{name} = {value}')
    if siblings:
        print('  same amount, separate price: ' + ', '.join(siblings))
    print('  read by:    ' + (', '.join(direct + hubs) or 'nothing in the canon'))
    if built:
        print('  built on it: ' + ', '.join(built))
    accessors = sorted(other for other, body in bodies.items()
                       if other not in hubs and any(re.search(rf'\b{hub}\(', body) for hub in hubs))
    if accessors:
        print('  also reachable by argument through: ' + ', '.join(accessors))
    canon_keys = keys(name, bodies)
    if canon_keys:
        print('  canon keys: ' + ', '.join(canon_keys))
    names = [name] + direct + built + [f"'{key}'" for key in canon_keys] + [f'"{key}"' for key in canon_keys]
    pattern = re.compile('|'.join(rf'(?<!\w){re.escape(entry)}(?!\w)' for entry in names))
    outside = [entry for entry in files if not entry.startswith(CANON)]
    show('Consumers (follow the canon on their own, wording needs a look):',
         scan(pattern, [entry for entry in outside if entry.startswith('blocksy-child/')]), 'none')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('price', help='canon constant or amount in euro, e.g. HU_LANDINGPAGE_PRICE or 2490')
    args = parser.parse_args()
    known, bodies, files = constants(), functions(), tracked()
    digits = re.sub(r'[.\s€]', '', args.price)
    if digits.isdigit():
        value = int(digits)
        names = [name for name, amount in known.items() if amount == value]
        if not names:
            print(f'{value} is no current canon price; the lists below show leftovers.')
    elif args.price in known:
        value, names = known[args.price], [args.price]
    else:
        near = [name for name in known if args.price.upper().replace('HU_', '') in name]
        print(f'FAIL: {args.price} is not in {CANON}' + (f'; did you mean {", ".join(near)}?' if near else ''),
              file=sys.stderr)
        return 2
    for index, name in enumerate(names):
        print() if index else None
        report(name, value, [other for other, amount in known.items() if amount == value and other not in names],
               files, bodies)
    literals = scan(amount_pattern(value), [name for name in files if not name.startswith(CANON) and name != RULES],
                    line_filter=lambda line: money_only(line, value))
    theme = {name: count for name, count in literals.items() if name.startswith('blocksy-child/')}
    tests = {name: count for name, count in literals.items() if name.startswith('scripts/')}
    rest = {name: count for name, count in literals.items() if name not in theme and name not in tests}
    show(f'Amount written out in the theme ({value}):', theme, 'none')
    show('Amount written out in checks:', tests, 'none')
    show('Amount written out in llms.txt, docs, drafts:', rest, 'none')
    rules = matching_rules(value)
    print(f'\nGuard rules in {RULES}: ' + (', '.join(rules) or 'none for this amount'))
    return 0


if __name__ == '__main__':
    signal.signal(signal.SIGPIPE, signal.SIG_DFL)
    sys.exit(main())
