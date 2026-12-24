import importlib.util
from pathlib import Path
import subprocess
import sys
import tempfile
import unittest

SCRIPT = Path(__file__).resolve().parents[1] / 'scripts/route-surfaces.py'
spec = importlib.util.spec_from_file_location('route_surfaces', SCRIPT)
routes = importlib.util.module_from_spec(spec)
spec.loader.exec_module(routes)


def run(*args):
    result = subprocess.run([sys.executable, str(SCRIPT), *args], stdout=subprocess.PIPE,
                            stderr=subprocess.STDOUT, universal_newlines=True)
    return result.returncode, result.stdout


class RouteSurfaceTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.data = routes.registries()

    def test_slug_matches_whole_segments_only(self):
        pattern = routes.slug_pattern('referenzen')
        self.assertEqual(len(pattern.findall("'/referenzen/' 'referenzen' /referenzen-alt/ meine-referenzen")), 2)

    def test_declared_surfaces_exist(self):
        for path, _ in routes.REQUIRED + routes.OPTIONAL:
            for name in path.split('|'):
                self.assertTrue((routes.ROOT / name).is_file(), name)

    def test_registries_carry_real_entries(self):
        self.assertGreater(len(self.data['nexus_get_provisioned_pages']), 5)
        self.assertGreater(len(routes.redirects(self.data)), 5)
        self.assertGreater(len(routes.flat_paths(self.data['nexus_get_retired_gone_paths'])), 5)

    def test_unknown_route_is_open_everywhere(self):
        code, output = run('route-that-does-not-exist')
        self.assertEqual(code, 1)
        self.assertIn('MISSING nexus_get_provisioned_pages()', output)

    def test_every_provisioned_route_reports_its_template(self):
        # The page list comes from the theme, so a new route is covered on its own.
        for page in self.data['nexus_get_provisioned_pages']:
            self.assertTrue((routes.ROOT / 'blocksy-child' / page['template']).is_file(), page['slug'])

    def test_retired_routes_are_recognised_without_a_flag(self):
        source = next(iter(self.data['nexus_get_consolidated_solar_redirect_map'])).strip('/')
        self.assertIn('checked as retired route', run(source)[1])

    def test_removal_without_answer_is_a_finding(self):
        code, output = run('route-that-does-not-exist', '--retired')
        self.assertEqual(code, 1)
        self.assertIn('no 301 or 410', output)

    def test_alternative_files_count_together(self):
        with tempfile.TemporaryDirectory() as folder:
            root = Path(folder)
            (root / 'b.php').write_text("'demo-route'")
            self.assertEqual(routes.surface_rows('demo-route', [('a.php|b.php', '')], root)[0][0], 1)


if __name__ == '__main__':
    unittest.main()
