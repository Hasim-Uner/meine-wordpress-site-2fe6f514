#!/usr/bin/env python3
"""Keep canonical docs and PHP modules small enough to read in one go.

Bytes and lines stand in for reading cost; they are not token counts. When a
file hits its ceiling, split it by topic instead of raising the number.
Known large modules may shrink but not grow: scripts/baselines/php-module-lines.tsv.
"""
from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]
BASELINE = 'scripts/baselines/php-module-lines.tsv'
MODULE_LINES = 900
DATA_SUFFIX = '-registry-data.php'  # pure data grows with its content
# First matching pattern wins.
DOC_BYTES = [
    ('AGENTS.md', 7_000),
    ('docs/architecture/LIVE_STATUS.md', 4_000),
    ('docs/architecture/live-status/*.md', 16_000),
    ('docs/architecture/CONVERSION_ROUTING.md', 24_000),
    ('docs/architecture/conversion-routing/*.md', 22_000),
    ('docs/architecture/SYSTEM_MAP.md', 34_000),
    ('docs/standards/BRAND_AND_COPY.md', 44_000),
    ('docs/architecture/*.md', 28_000),
    ('docs/systems/*.md', 16_000),
]


def doc_errors(root):
    seen, errors = set(), []
    for pattern, ceiling in DOC_BYTES:
        for path in sorted(root.glob(pattern)):
            if path in seen:
                continue
            seen.add(path)
            size = path.stat().st_size
            if size > ceiling:
                errors.append(f'{path.relative_to(root)}: {size} bytes > {ceiling}; '
                              'replace outdated paragraphs or split by topic')
    return errors


def read_baseline(root):
    path = root / BASELINE
    rows = (line.split('\t') for line in path.read_text().splitlines()
            if line and not line.startswith('#')) if path.is_file() else ()
    return {name: int(lines) for name, lines in rows}


def module_errors(root):
    baseline, errors = read_baseline(root), []
    for path in sorted(root.glob('blocksy-child/**/*.php')):
        name = path.relative_to(root).as_posix()
        if name.endswith(DATA_SUFFIX):
            continue
        lines = path.read_bytes().count(b'\n')
        ceiling = baseline.pop(name, MODULE_LINES)
        if lines > ceiling:
            errors.append(f'{name}: {lines} lines > {ceiling}; split it into dash-named siblings '
                          '(blocksy-child/inc/CONTEXT.md)')
        elif ceiling > MODULE_LINES >= lines:
            errors.append(f'{name}: {lines} lines fit the general ceiling; remove its line from {BASELINE}')
    errors += [f'{name}: listed in {BASELINE} but missing' for name in baseline]
    return errors


def main():
    errors = doc_errors(ROOT) + module_errors(ROOT)
    for error in errors:
        print(f'FAIL: {error}')
    if not errors:
        print('Context budget guard passed.')
    return 1 if errors else 0


if __name__ == '__main__':
    sys.exit(main())
