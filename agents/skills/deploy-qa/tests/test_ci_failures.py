import importlib.util
from pathlib import Path
import unittest

SCRIPT = Path(__file__).resolve().parents[1] / 'scripts/ci-failures.py'
spec = importlib.util.spec_from_file_location('ci_failures', SCRIPT)
ci = importlib.util.module_from_spec(spec)
spec.loader.exec_module(ci)


def log(*lines):
    return '\n'.join('2026-12-24T17:08:41.1234567Z ' + line for line in lines)


class ReasonTests(unittest.TestCase):
    def test_check_group_keeps_only_marked_lines(self):
        found = ci.reasons(log('FAIL navigation (0.1s)', '##[group]navigation failure', 'PASS header order',
                               'FAIL footer has four groups', '##[endgroup]',
                               '##[error]Process completed with exit code 1.'))
        self.assertEqual(found, {'navigation': ['FAIL footer has four groups']})

    def test_unmarked_group_keeps_headline_and_end(self):
        body = ['Guard failed.', *[f'noise {i}' for i in range(20)], 'the cause']
        lines = ci.reasons(log('##[group]theme-build failure', *body, '##[endgroup]'))['theme-build']
        self.assertEqual((lines[0], lines[-1], len(lines)), ('Guard failed.', 'the cause', ci.MAX_LINES))

    def test_playwright_title_and_error(self):
        found = ci.reasons(log('  1) scripts/tests/navigation.spec.cjs:162:3 › footer 390 ────',
                               '    Error: expect(locator).toHaveText(expected) failed'))
        self.assertEqual(found['playwright'][0], 'scripts/tests/navigation.spec.cjs:162:3 › footer 390')
        self.assertIn('toHaveText', found['playwright'][1])

    def test_phpstan_row_gets_its_file(self):
        found = ci.reasons(log('  Line   front-page.php', ' ------ -----',
                               '  412    Strict comparison will always evaluate to'))
        self.assertEqual(found['phpstan'], ['front-page.php, line 412: Strict comparison will always evaluate to'])

    def test_unknown_step_falls_back_to_its_own_output(self):
        found = ci.reasons(log('earlier step', '##[endgroup]', 'curl-Fehler 92',
                               '##[error]Process completed with exit code 2.'))
        self.assertEqual(found, {'end of step': ['curl-Fehler 92']})

    def test_long_output_is_capped_and_says_so(self):
        lines = ci.shorten([f'line {i}' for i in range(30)])
        self.assertEqual(len(lines), ci.MAX_LINES + 1)
        self.assertIn('22 more', lines[-1])


if __name__ == '__main__':
    unittest.main()
