import contextlib
import importlib.util
import io
from pathlib import Path
import sys
import tempfile
import unittest

ROOT = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT / 'scripts'))
import context

spec = importlib.util.spec_from_file_location('context_budget', ROOT / 'scripts/context-budget.py')
budget = importlib.util.module_from_spec(spec)
spec.loader.exec_module(budget)


class Fixture(unittest.TestCase):
    def setUp(self):
        temporary = tempfile.TemporaryDirectory(prefix='context-')
        self.addCleanup(temporary.cleanup)
        self.root = Path(temporary.name)

    def write(self, path, text):
        target = self.root / path
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_text(text)


class ContextTests(Fixture):
    def setUp(self):
        super().setUp()
        self.write('blocksy-child/inc/helpers-provisioning.php',
                   "<?php\n[ 'slug' => 'angebot',\n 'title' => 'A',\n 'template' => 'page-produkt.php' ],\n")
        self.write('blocksy-child/inc/offer.php',
                   "<?php\nfunction hu_is_offer_page() {\n\treturn is_page( 'angebot' );\n}\n")
        self.write('blocksy-child/page-produkt.php', "<?php\nhu_enqueue_js( 'a', 'own.js' );\n")
        self.write('blocksy-child/inc/enqueue.php', """<?php
$is_offer = function_exists( 'hu_is_offer_page' ) && hu_is_offer_page();
if ( $is_offer ) { hu_enqueue_css( 'a', 'offer.css' ); }
if ( ! $is_offer ) { hu_enqueue_css( 'b', 'other.css' ); }
""")
        for name in ('css/offer.css', 'css/other.css', 'js/own.js'):
            self.write(f'blocksy-child/assets/{name}', '')
        self.write('docs/architecture/live-status/offer.md',
                   '# Status\n\n## `/angebot/`\n\nInhalt\n\n## Anderes\n\nsiehe /angebot/ und /angebot/\n')

    def test_route_resolves_template_assets_and_sections(self):
        with contextlib.redirect_stdout(io.StringIO()) as output:
            hits = context.report(self.root, '/angebot/', with_text=True)
        text = output.getvalue()
        self.assertIn('blocksy-child/page-produkt.php', text)
        self.assertIn('assets/css/offer.css', text)
        self.assertIn('assets/js/own.js', text)
        self.assertNotIn('other.css', text)
        self.assertEqual([hit[4] for hit in hits], ['`/angebot/`', 'Anderes'])
        self.assertIn('Inhalt', text)

    def test_every_route_with_a_live_status_section_finds_its_template(self):
        for route, template in {'': 'front-page.php', 'ga4-tracking-setup': 'page-ga4.php',
                                'performance-marketing': 'page-performance.php',
                                'wordpress-agentur-hannover': 'page-wordpress-agentur.php',
                                'kontakt': 'page-kontakt.php'}.items():
            self.assertEqual(context.template_for(ROOT, route), template)

    def test_printed_line_range_matches_the_section(self):
        path = ROOT / 'docs/architecture/CONVERSION_ROUTING.md'
        lines = path.read_text().splitlines()
        for title, first, last, body in context.sections(path):
            self.assertEqual('\n'.join(lines[first - 1:last]), body)


class BudgetTests(Fixture):
    def test_repository_is_within_budget(self):
        self.assertEqual(budget.doc_errors(ROOT) + budget.module_errors(ROOT), [])

    def test_new_module_and_grown_document_fail(self):
        self.write('blocksy-child/inc/new.php', '\n' * (budget.MODULE_LINES + 1))
        self.write('blocksy-child/inc/x-registry-data.php', '\n' * (budget.MODULE_LINES + 1))
        self.write('docs/architecture/LIVE_STATUS.md', 'x' * 5000)
        self.assertEqual(len(budget.module_errors(self.root)), 1)
        self.assertEqual(len(budget.doc_errors(self.root)), 1)

    def test_baseline_allows_known_size_but_no_growth_and_no_leftovers(self):
        self.write(budget.BASELINE, 'blocksy-child/a.php\t950\nblocksy-child/b.php\t950\nblocksy-child/gone.php\t950\n')
        self.write('blocksy-child/a.php', '\n' * 950)
        self.write('blocksy-child/b.php', '\n' * 10)
        errors = budget.module_errors(self.root)
        self.assertEqual(len(errors), 2)
        self.assertIn('b.php', errors[0])
        self.assertIn('gone.php', errors[1])
        self.write('blocksy-child/a.php', '\n' * 951)
        self.assertEqual(len(budget.module_errors(self.root)), 3)


if __name__ == '__main__':
    unittest.main()
