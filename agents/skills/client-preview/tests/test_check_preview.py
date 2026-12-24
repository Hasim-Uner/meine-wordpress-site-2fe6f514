import importlib.util
from pathlib import Path
import unittest

SCRIPT = Path(__file__).resolve().parents[1] / 'scripts/check-preview.py'
spec = importlib.util.spec_from_file_location('check_preview', SCRIPT)
preview = importlib.util.module_from_spec(spec)
spec.loader.exec_module(preview)

SAFE = {'x-robots-tag': 'noindex, nofollow', 'cache-control': 'no-store, private'}
GATE = '<link rel="profile" href="https://gmpg.org/xfn/11"><form><input type="password"></form>'


class PreviewTests(unittest.TestCase):
    """Offline: judges captured answers, never the live site."""

    def test_locked_page_is_clean(self):
        self.assertEqual(preview.findings(200, SAFE, GATE), [])

    def test_closed_preview_is_clean(self):
        self.assertEqual(preview.findings(404, {}, ''), [])

    def test_open_or_indexable_page_is_reported(self):
        problems = preview.findings(200, {}, '<h1>Entwurf</h1>')
        self.assertEqual(problems, ['no noindex', 'cacheable answer', 'content without a password field'])

    def test_third_party_request_is_reported(self):
        problems = preview.findings(200, SAFE, GATE + '<script src="//cdn.example.com/a.js"></script>')
        self.assertEqual(problems, ['third-party requests: cdn.example.com'])

    def test_no_answer_is_not_a_pass(self):
        self.assertTrue(preview.findings(0, {}, ''))

    def test_routes_come_from_the_theme(self):
        source = (preview.ROOT / 'blocksy-child/inc/event-demo.php').read_text()
        self.assertTrue(preview.routes(source))
        self.assertEqual(preview.routes("function hu_event_demo_routes() {\n\treturn [ 'a/b' => 'x-y.php' ];\n}"), ['a/b'])


if __name__ == '__main__':
    unittest.main()
