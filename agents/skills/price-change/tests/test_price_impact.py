import importlib.util
from pathlib import Path
import subprocess
import sys
import unittest

SCRIPT = Path(__file__).resolve().parents[1] / 'scripts/price-impact.py'
spec = importlib.util.spec_from_file_location('price_impact', SCRIPT)
price = importlib.util.module_from_spec(spec)
spec.loader.exec_module(price)


class PriceImpactTests(unittest.TestCase):
    def test_amount_in_every_spelling(self):
        # Invented amount: a real one would trip the guard this skill explains.
        pattern = price.amount_pattern(7777)
        for text in ('7777', '7.777 €', '7 777 €', "'7777'", '7.777,00 €'):
            self.assertTrue(pattern.search(text), text)

    def test_amount_never_matches_inside_other_numbers(self):
        pattern = price.amount_pattern(7777)
        for text in ('17777', '7.7771', '77.777 €', '7777px', '#7777', '7777-01-02'):
            self.assertFalse(pattern.search(text), text)

    def test_small_amounts_need_a_money_context(self):
        self.assertFalse(price.money_only('width: 777', 777))
        self.assertTrue(price.money_only('777 € netto', 777))

    def test_getters_follow_the_canon_and_stop_at_collections(self):
        many = ' '.join(f'HU_X{i}' for i in range(8))
        bodies = {'hu_one': 'return HU_DEMO_PRICE;', 'hu_two': 'return hu_one() . HU_OTHER;',
                  'hu_all': f'return [ HU_DEMO_PRICE {many} ];', 'hu_far': 'return hu_all();'}
        self.assertEqual(price.getters('HU_DEMO_PRICE', bodies), (['hu_one'], ['hu_two'], ['hu_all']))

    def test_real_canon_is_readable(self):
        known, bodies = price.constants(), price.functions()
        self.assertGreater(len(known), 30)
        self.assertIn('hu_pricing_canon', bodies)
        unread = [name for name in known if name.endswith('_PRICE')
                  and not any(name in body for body in bodies.values())]
        self.assertLess(len(unread), 5, unread)

    def test_guard_rule_is_found_for_a_blocked_amount(self):
        self.assertIn('preis-landingpage', price.matching_rules(price.constants()['HU_LANDINGPAGE_PRICE']))

    def test_unknown_constant_fails_and_suggests(self):
        result = subprocess.run([sys.executable, str(SCRIPT), 'landing'], stdout=subprocess.PIPE,
                                stderr=subprocess.PIPE, universal_newlines=True)
        self.assertEqual(result.returncode, 2)
        self.assertIn('HU_LANDINGPAGE_PRICE', result.stderr)


if __name__ == '__main__':
    unittest.main()
