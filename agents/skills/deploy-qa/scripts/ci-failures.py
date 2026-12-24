#!/usr/bin/env python3
"""Reduce the red GitHub Actions jobs of a PR, branch or run to their reasons.

Reads through `gh api` (REST) only; never re-runs, cancels or comments.
"""
import argparse
import json
import re
import subprocess
import sys

MAX_LINES, MAX_WIDTH = 8, 240
NOISE = re.compile(r'Process completed with exit code|^FAIL [\w-]+ \(\d')
# The aggregate job only repeats that another job failed.
AGGREGATE = 'Require every CI partition'


def clean(log):
    """Drop the timestamp and ANSI colours GitHub puts on every line."""
    return [re.sub(r'\x1b\[[0-9;]*m', '', re.sub(r'^\ufeff?\S+Z ', '', line)).rstrip()
            for line in log.splitlines()]


def shorten(lines):
    lines = list(dict.fromkeys(re.sub(r'\s+', ' ', line).strip()[:MAX_WIDTH] for line in lines))
    extra = len(lines) - MAX_LINES
    return lines[:MAX_LINES] + ([f'(+{extra} more in the job log)'] if extra > 0 else [])


def excerpt(body):
    """Without FAIL markers: headline first, then the end, where builds report the cause."""
    lines = [entry for entry in body if entry.strip()]
    return shorten(lines if len(lines) <= MAX_LINES else lines[:2] + lines[-(MAX_LINES - 2):])


def reasons(log):
    """Return {check: [lines]} from one job log: check.py groups, Playwright, PHPStan, rest."""
    found, group, body, file, title, tail = {}, None, [], '', '', []
    for line in clean(log):
        start = re.match(r'##\[group\](\S+) failure$', line)
        if start:
            group, body = start[1], []
        elif group and line == '##[endgroup]':
            marked = [entry for entry in body if re.match(r'\s*(FAIL|ERROR|not ok)\b', entry)]
            found[group] = shorten(marked) if marked else excerpt(body)
            group = None
        elif group:
            body.append(line)
        elif line == '##[endgroup]':
            tail = []
        elif 'Process completed with exit code' in line:
            if not found:
                found['end of step'] = excerpt(tail)
        elif re.match(r'\s+\d+\) scripts/tests/', line):
            title = re.sub(r'^\s+\d+\) |[\s─]+$', '', line)
            found.setdefault('playwright', []).append(title)
        elif title and re.match(r'\s+(Error|Expected|Received)\b', line):
            found['playwright'].append('  ' + line.strip())
        elif re.match(r'\s+Line\s+\S+', line):
            file = line.split()[1]
        elif file and re.match(r'\s+\d+\s{2,}\S', line):
            number, text = line.split(None, 1)
            found.setdefault('phpstan', []).append(f'{file}, line {number}: {text}')
        elif re.match(r'(FAIL|##\[error\])', line) and not NOISE.search(line) and not file:
            found.setdefault('log', []).append(line.replace('##[error]', ''))
        else:
            tail.append(line)
    return {name: lines if name not in ('playwright', 'phpstan', 'log') else shorten(lines)
            for name, lines in found.items()}


def api(path, raw=False):
    result = subprocess.run(['gh', 'api', path], stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    if result.returncode:
        raise ValueError(f'gh api {path.split("?")[0]}: {result.stderr.decode(errors="replace").strip()[:200]}')
    text = result.stdout.decode(errors='replace')
    return text if raw else json.loads(text)


def repository():
    url = subprocess.run(['git', 'remote', 'get-url', 'origin'], stdout=subprocess.PIPE,
                         universal_newlines=True, check=True).stdout.strip()
    return re.search(r'([^/:]+/[^/]+?)(?:\.git)?$', url)[1]


def runs_for(target, repo):
    """A long number is a run id, a short one a PR; anything else is a branch."""
    if target.isdigit() and len(target) > 7:
        return [api(f'repos/{repo}/actions/runs/{target}')]
    if target.isdigit():
        sha = api(f'repos/{repo}/pulls/{target}')['head']['sha']
        return api(f'repos/{repo}/actions/runs?head_sha={sha}&per_page=30')['workflow_runs']
    runs = api(f'repos/{repo}/actions/runs?branch={target}&per_page=30')['workflow_runs']
    return [run for run in runs if run['head_sha'] == runs[0]['head_sha']] if runs else []


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('target', help='PR number, branch name or workflow run id')
    args = parser.parse_args()
    try:
        repo = repository()
        runs = runs_for(args.target, repo)
        if not runs:
            print(f'No workflow run for {args.target}.')
            return 2
        red = 0
        for run in runs:
            print(f"{run['name']} {run['id']} {run['head_sha'][:8]} attempt {run['run_attempt']}: "
                  f"{run['conclusion'] or run['status']}")
            jobs = api(f"repos/{repo}/actions/runs/{run['id']}/jobs?per_page=100")['jobs']
            for job in jobs:
                steps = [step['name'] for step in job.get('steps', []) if step['conclusion'] == 'failure']
                if job['conclusion'] != 'failure' or steps == [AGGREGATE]:
                    continue
                red += 1
                print(f"  {job['name']} > {', '.join(steps) or 'no step reported'} (job {job['id']})")
                try:
                    found = reasons(api(f"repos/{repo}/actions/jobs/{job['id']}/logs", raw=True))
                except ValueError as error:
                    print(f'    log not available: {error}')
                    continue
                for name, lines in found.items() or [('log', ['no known pattern, read the job log'])]:
                    print(f'    [{name}]')
                    for line in lines:
                        print(f'      {line}')
        if not red:
            print('No failed job.')
        return 1 if red else 0
    except (ValueError, OSError, subprocess.CalledProcessError) as error:
        print(f'FAIL: {error}', file=sys.stderr)
        return 2


if __name__ == '__main__':
    sys.exit(main())
