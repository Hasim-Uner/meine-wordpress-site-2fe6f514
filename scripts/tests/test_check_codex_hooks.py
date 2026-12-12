"""Codex hook payloads, including invocation from a repository subdirectory."""
import json
from pathlib import Path
import subprocess
import sys
import tempfile
import unittest

ROOT = Path(__file__).resolve().parents[2]


def hook(script, payload, *flags, cwd=ROOT):
    runner = 'bash' if script.endswith('.sh') else sys.executable
    result = subprocess.run([runner, str(ROOT / 'scripts' / script), *flags],
                            cwd=cwd, input=json.dumps(payload), text=True,
                            stdout=subprocess.PIPE, check=True)
    return json.loads(result.stdout) if result.stdout else {}


class CodexHooks(unittest.TestCase):
    def guard(self, tool, command):
        event = {'tool_name': tool, 'tool_input': {'command': command},
                 'cwd': str(ROOT / 'scripts')}
        return hook('claude-guardrails.py', event, '--codex', cwd=ROOT / 'scripts')

    def test_patch_paths_and_per_file_tracking(self):
        for body in (
            '*** Update File: ../.github/workflows/deploy.yml\n@@\n-a\n+b',
            '*** Update File: x\n*** Move to: ../.github/workflows/deploy.yml',
            '*** Add File: x\n+data-track-a\n*** Update File: y\n@@\n-data-track-a\n+text',
            '*** Delete File: claude-guardrails.py',  # contains data-track-* literals
        ):
            with self.subTest(body=body):
                patch = '*** Begin Patch\n' + body + '\n*** End Patch'
                result = self.guard('apply_patch', patch)['hookSpecificOutput']
                self.assertEqual(result['permissionDecision'], 'deny')
                self.assertTrue(result['permissionDecisionReason'])
        edit = '*** Begin Patch\n*** Update File: a\n@@\n-data-track-x="a"\n+data-track-x="b"\n*** End Patch'
        self.assertFalse(self.guard('apply_patch', edit))

    def test_bash_does_not_emit_unsupported_ask(self):
        self.assertFalse(self.guard('Bash', 'cat .github/workflows/deploy.yml'))
        result = self.guard('Bash', 'rm .github/workflows/deploy.yml')
        self.assertEqual(result['hookSpecificOutput']['permissionDecision'], 'deny')

    def test_prompt_context_is_host_neutral(self):
        result = hook('claude-rule-router.py', {'prompt': 'Ab jetzt nur auf Deutsch.'})
        context = result['hookSpecificOutput']['additionalContext']
        self.assertIn('AGENTS.md', context)
        self.assertNotIn('AskUserQuestion', context)

    def test_stop_reports_once_without_continuation(self):
        with tempfile.TemporaryDirectory() as repo:
            subprocess.run(['git', 'init', '-q', repo], check=True)
            Path(repo, 'work').touch()
            result = hook('claude-main-branch-reminder.sh', {}, '--codex', cwd=repo)
            self.assertEqual(set(result), {'systemMessage'})
            self.assertFalse(hook('claude-main-branch-reminder.sh', {}, '--codex', cwd=repo))
