import importlib.util
from pathlib import Path
import unittest

SCRIPT = Path(__file__).resolve().parents[1] / 'scripts/live-state.py'
spec = importlib.util.spec_from_file_location('live_state', SCRIPT)
live = importlib.util.module_from_spec(spec)
spec.loader.exec_module(live)
HEAD = 'f0ad12e27c68' + '0' * 28


class LiveStateTests(unittest.TestCase):
    """Offline: only the judgement is tested, never the network."""

    def test_cache_line(self):
        self.assertTrue(live.cache_line({'ergebnis': 'geleert', 'stand': HEAD, 'zeit': 1})[0])
        self.assertFalse(live.cache_line({'ergebnis': 'funktion_fehlt', 'stand': HEAD, 'zeit': 1})[0])
        self.assertFalse(live.cache_line({'ergebnis': 'noch_nie'})[0])

    def test_revision_comes_from_the_theme_version_suffix(self):
        self.assertEqual(live.deployed_revision('/*\nVersion: 7.5.2-anfrage-ui-f0ad12e27c68\n*/'), HEAD[:12])
        self.assertEqual(live.deployed_revision('/*\nVersion: 7.5.2\n*/'), '')

    def test_revision_verdicts(self):
        self.assertTrue(live.revision_line(HEAD[:12], HEAD, False)[0])
        self.assertTrue(live.revision_line('a' * 12, HEAD, False)[0], 'docs successor is no finding')
        self.assertFalse(live.revision_line('a' * 12, HEAD, True)[0], 'missing runtime change is a finding')
        self.assertFalse(live.revision_line('a' * 12, HEAD, None)[0], 'unknown revision is a finding')
        self.assertFalse(live.revision_line('', HEAD, None)[0])

    def test_monitor_grey_is_neutral_but_missing_fields_are_not(self):
        status = {'anfragen': {'state': 'ok'}, 'aktuell': {'state': 'ok'}, 'stille': {'state': 'none'}}
        self.assertTrue(live.monitor_line(status)[0])
        self.assertFalse(live.monitor_line({**status, 'aktuell': {'state': 'warn'}})[0])
        failed = live.monitor_line({**status, 'anfragen': {'state': 'fail', 'failedAt': 'mailAdmin'}})
        self.assertFalse(failed[0])
        self.assertIn('mailAdmin', failed[1])
        self.assertFalse(live.monitor_line({})[0])

    def test_mail_needs_key_and_clean_last_event(self):
        good = {'api_key_present': True, 'last_event': {'event': 'api_success', 'error_code': ''}}
        self.assertTrue(live.mail_line(good)[0])
        self.assertFalse(live.mail_line({**good, 'api_key_present': False})[0])
        self.assertFalse(live.mail_line({**good, 'last_event': {'error_code': 'timeout'}})[0])


if __name__ == '__main__':
    unittest.main()
