#!/usr/bin/env python3
"""Check public skill budgets and links; never claim to measure model quality."""
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SKILLS = ROOT / 'agents/skills'
# Review these ceilings deliberately when a workflow needs a larger entrypoint.
MAX_LINES, MAX_BYTES, MAX_DESCRIPTION = 60, 4500, 240


def inspect_skill(path):
    text = path.read_text()
    errors = []
    header = re.match(r'\A---\n(.*?)\n---\n', text, re.S)
    if not header:
        return ['missing YAML frontmatter'], 0, 0
    fields = dict(re.findall(r'^(name|description):\s*([^\n]+)$', header[1], re.M))
    name = fields.get('name', '').strip('"\'')
    description = fields.get('description', '').strip('"\'')
    if name != path.parent.name:
        errors.append('name must match directory')
    # Public entrypoints use a single-line scalar for predictable discovery cost.
    if not description or description in ('>', '|') or len(description) > MAX_DESCRIPTION:
        errors.append(f'description must be a nonempty single line <= {MAX_DESCRIPTION} characters')
    size, lines = len(text.encode()), len(text.splitlines())
    if lines > MAX_LINES or size > MAX_BYTES:
        errors.append(f'entrypoint exceeds {MAX_LINES} lines / {MAX_BYTES} bytes; split conditional guidance')
    return errors, lines, size


def broken_links(path, root=ROOT):
    errors = []
    for link in re.findall(r'\[[^\]\n]+\]\(([^)]+)\)', path.read_text()):
        target = link.split('#', 1)[0]
        if not target or re.match(r'[a-z]+://', target):
            continue
        resolved = (path.parent / target).resolve()
        try:
            resolved.relative_to(root.resolve())
        except ValueError:
            errors.append(f'link outside repository: {target}')
            continue
        if not resolved.exists():
            errors.append(f'broken reference: {target}')
    return errors


LINE_REFERENCE = re.compile(r'([\w./-]+\.(?:php|js|mjs|css|py|sh|md)):\d+')


def line_references(path, root=ROOT):
    """Line numbers into repo files rot with the next edit; cite a function or section."""
    bases = (root, root / 'blocksy-child', root / 'blocksy-child/inc', path.parent)
    return [f'line reference {target}:N goes stale; cite the function or section name'
            for target in sorted(set(LINE_REFERENCE.findall(path.read_text())))
            if any((base / target).is_file() for base in bases)]


THEME_PATH = re.compile(r'(?<![\w./-])blocksy-child/[\w./-]+\.(?:php|css|js)\b')


def missing_theme_files(root=ROOT):
    """Skills and their scripts must not name theme files that no longer exist."""
    errors = []
    for path in sorted((root / 'agents/skills').rglob('*')):
        relative = path.relative_to(root)
        # Tests use invented files; the vendored web guides know no theme.
        if (path.suffix not in {'.md', '.py', '.sh'} or 'tests' in relative.parts
                or 'modern-web-guidance' in relative.parts):
            continue
        errors += [f'{relative}: names missing theme file {target}'
                   for target in sorted(set(THEME_PATH.findall(path.read_text(errors='ignore'))))
                   if not (root / target).is_file()]
    return errors


def document_errors(path, root=ROOT):
    return broken_links(path, root) + line_references(path, root)


def delegation_map(root=ROOT):
    """Parse the primary -> specialist table in agents/skills/CONTEXT.md."""
    text = (root / 'agents/skills/CONTEXT.md').read_text()
    section = text.split('## Internal delegation map', 1)[-1].split('\n## ', 1)[0]
    mapping = {}
    for line in section.splitlines():
        cells = [c.strip() for c in line.strip().strip('|').split('|')]
        if len(cells) == 2 and re.fullmatch(r'`[a-z0-9-]+`', cells[0]):
            mapping[cells[0].strip('`')] = re.findall(r'`([a-z0-9-]+)`', cells[1])
    return mapping


ROUTING_TABLE = re.compile(r'(?im)^#{1,6}\s*routing table\b|^\|[^\n]*\broute to\b')
# `-> `skill`` style hand-off; a path such as `skill/references/x.md` does not match.
SPECIALIST_HANDOFF = re.compile(r'(?:→|->|goes to|hand off to)\s*`([a-z0-9-]+)`(?!/)')
SKILL_PATH = re.compile(r'agents/skills/([a-z0-9-]+)/')
PATH_SOURCES = ['AGENTS.md', 'CLAUDE.md', 'agents/skills', 'scripts', '.github/workflows']


def specialist_errors(primary, root=ROOT):
    """Guard the internal layer: ownership, no nested routers, no dead skill paths."""
    skills_dir = root / 'agents/skills'
    names = {p.name for p in skills_dir.iterdir() if p.is_dir()}
    errors, mapping = [], delegation_map(root)
    if set(mapping) != set(primary):
        errors.append(f'CONTEXT.md delegation map must list exactly the primaries: '
                      f'{sorted(set(mapping) ^ set(primary))}')
    owned = set()
    for owner, delegates in mapping.items():
        for name in delegates:
            owned.add(name)
            if name not in names:
                errors.append(f'{owner}: delegate {name} does not exist')
            elif name in primary:
                errors.append(f'{owner}: delegate {name} is a primary; hand off instead')
    for owner in primary:
        entry = skills_dir / owner / 'SKILL.md'
        if not entry.is_file():
            continue
        named = set(re.findall(r'`([a-z0-9-]+)`', entry.read_text())) & (names - set(primary))
        for name in sorted(named - set(mapping.get(owner, []))):
            errors.append(f'{owner}: names specialist {name} that its CONTEXT.md delegation row '
                          f'does not list')
    for name in sorted(names - set(primary)):
        path = skills_dir / name / 'SKILL.md'
        if not path.is_file():
            errors.append(f'{name}: missing SKILL.md')
            continue
        if name not in owned:
            errors.append(f'{name}: specialist has no owner in the CONTEXT.md delegation map')
        text = path.read_text()
        declared = re.search(r'^name:\s*["\']?([^"\'\n]+)', text, re.M)
        if not declared or declared[1].strip() != name:
            errors.append(f'{name}: frontmatter name must match directory')
        if ROUTING_TABLE.search(text):
            errors.append(f'{name}: specialists must not route; move routing to the primary')
        for target in sorted(set(SPECIALIST_HANDOFF.findall(text))):
            if target != name and target in names and target not in primary:
                errors.append(f'{name}: specialists must not hand off to specialist {target}; '
                              f'cite its criteria file path or return to the owning primary')
        for document in [path, *sorted((path.parent / 'references').glob('*.md'))]:
            errors.extend(f'{document.relative_to(root)}: {e}' for e in document_errors(document, root))
    for source in PATH_SOURCES:
        base = root / source
        files = [base] if base.is_file() else [
            f for f in base.rglob('*') if f.is_file() and f.suffix in {'.md', '.sh', '.py', '.yml', '.json'}]
        for file in files:
            for name in set(SKILL_PATH.findall(file.read_text(errors='ignore'))) - names:
                errors.append(f'{file.relative_to(root)}: path to missing skill {name}')
    return errors, mapping


def main():
    primary = [s for s in (SKILLS / 'PRIMARY_SKILLS.txt').read_text().splitlines()
               if s and not s.startswith('#')]
    internal_errors, mapping = specialist_errors(primary)
    errors, total = [], 0
    for name in primary:
        path = SKILLS / name / 'SKILL.md'
        if not path.is_file():
            errors.append(f'{name}: missing SKILL.md')
            continue
        issues, lines, size = inspect_skill(path)
        total += size
        chain = size + sum((SKILLS / d / 'SKILL.md').stat().st_size
                           for d in mapping.get(name, []) if (SKILLS / d / 'SKILL.md').is_file())
        print(f'{name}: {lines} lines, {size} bytes; with all delegates {chain} bytes')
        errors.extend(f'{name}: {e}' for e in issues)
        references = path.parent / 'references'
        for document in [path, *sorted(references.glob('*.md'))]:
            errors.extend(f'{document.relative_to(ROOT)}: {e}' for e in document_errors(document))
    workflow = (ROOT / '.github/workflows/ci.yml').read_text()
    for event, following in [('pull_request', 'workflow_dispatch')]:
        event_start = re.search(rf'^  {event}:', workflow, re.M)
        if not event_start:
            errors.append(f'CI: missing {event} event')
            continue
        event_block = workflow[event_start.end():].split(f'  {following}:', 1)[0]
        if re.search(r'^    paths(?:-ignore)?:', event_block, re.M):
            errors.append(f'CI {event}: path filters bypass conservative check selection')
    if re.search(r'^  push:', workflow, re.M):
        errors.append('CI: push event would duplicate the pull-request integration gate')

    deploy_workflow = (ROOT / '.github/workflows/deploy.yml').read_text()
    push_start = re.search(r'^  push:', deploy_workflow, re.M)
    workflow_call_start = re.search(r'^  workflow_call:', deploy_workflow, re.M)
    if not push_start or not workflow_call_start:
        errors.append('Deploy: missing push or workflow_call event')
    else:
        push_block = deploy_workflow[push_start.end():workflow_call_start.start()]
        if not re.search(r'^    branches: \[main\]$', push_block, re.M):
            errors.append('Deploy push: only main may trigger automatic production deployment')
        if re.search(r'^    paths(?:-ignore)?:', push_block, re.M):
            errors.append('Deploy push: path filters would bypass the conservative scope selector')
    benchmark = SKILLS / 'agent-system-maintenance/scripts/benchmark.py'
    result = subprocess.run([sys.executable, str(benchmark), '--check'], cwd=ROOT)
    if result.returncode:
        errors.append('benchmark contract validation failed')
    errors.extend(internal_errors)
    errors.extend(missing_theme_files())
    for error in errors:
        print(f'FAIL {error}', file=sys.stderr)
    print(f'{len(primary)} public entrypoints, {total} bytes, {len(errors)} failures. '
          'Bytes are a size proxy, not measured tokens; agent behavior is not evaluated.')
    return bool(errors)


if __name__ == '__main__':
    sys.exit(main())
