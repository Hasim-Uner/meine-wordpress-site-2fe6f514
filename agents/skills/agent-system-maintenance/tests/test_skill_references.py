"""Skill texts must not cite repository files or canon functions that are gone."""
import importlib.util
from pathlib import Path
import re
import subprocess
import unittest

ROOT = Path(__file__).resolve().parents[4]
SKILLS = ROOT / 'agents/skills'
# Vendored upstream texts talk about foreign projects.
VENDORED = {'emil-design-eng', 'animate', 'review-animations', 'improve-animations', 'modern-web-guidance'}
SPAN = re.compile(r'`([^`\n]+)`')
REPO_PATH = re.compile(r'^(?:blocksy-child|docs|scripts|content|seo-research|agents|\.github)/[\w./-]*\w$')
THEME_FUNCTION = re.compile(r'^((?:hu|nexus)_\w+)\(')

spec = importlib.util.spec_from_file_location('skill_learnings', SKILLS / 'agent-system-maintenance/scripts/skill-learnings.py')
learnings = importlib.util.module_from_spec(spec)
spec.loader.exec_module(learnings)


def documents():
    for path in sorted(SKILLS.glob('*/SKILL.md')) + sorted(SKILLS.glob('*/references/*.md')):
        if path.relative_to(SKILLS).parts[0] not in VENDORED:
            yield path


def stale(text, functions, *bases):
    """Paths count from the repository or, for a skill's own scripts, from its folder."""
    problems = []
    for span in SPAN.findall(text):
        for word in span.split():
            if REPO_PATH.match(word) and not any((base / word).exists() for base in (ROOT, *bases)):
                problems.append(word)
        name = THEME_FUNCTION.match(span)
        if name and name[1] not in functions:
            problems.append(name[1] + '()')
    return problems


class SkillReferenceTests(unittest.TestCase):
    def test_cited_files_and_functions_exist(self):
        source = subprocess.run(['git', 'grep', '-hoE', r'function (hu|nexus)_\w+', '--', 'blocksy-child'],
                                cwd=ROOT, stdout=subprocess.PIPE, universal_newlines=True).stdout
        functions = set(re.findall(r'function (\w+)', source))
        self.assertGreater(len(functions), 200)
        for path in documents():
            with self.subTest(document=str(path.relative_to(ROOT))):
                folder = SKILLS / path.relative_to(SKILLS).parts[0]
                self.assertEqual(stale(path.read_text(), functions, folder), [])

    def test_scan_reports_what_is_gone(self):
        text = '`docs/gone.md` `docs/CONTEXT.md` `hu_gone( \'x\' )` `hu_here()` `python3 scripts/gone.py --x`'
        self.assertEqual(stale(text, {'hu_here'}), ['docs/gone.md', 'hu_gone()', 'scripts/gone.py'])


class LearningTests(unittest.TestCase):
    def test_changes_are_counted_per_merge(self):
        entries = [('a', {'canon.php', 'llms.txt'}), ('b', {'canon.php'}), ('c', {'llms.txt'})]
        count, counts = learnings.together(entries, 'canon.php')
        self.assertEqual((count, dict(counts)), (2, {'llms.txt': 1}))

    def test_missing_local_run_is_recognised(self):
        self.assertTrue(learnings.NOT_RUN.search('`npm run check` lokal nicht lauffähig'))
        self.assertFalse(learnings.NOT_RUN.search('`npm run check`: 25 Checks grün'))


if __name__ == '__main__':
    unittest.main()
