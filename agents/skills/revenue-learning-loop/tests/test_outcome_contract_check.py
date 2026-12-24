from __future__ import annotations

import importlib.util
import tempfile
import unittest
from pathlib import Path


SCRIPT = Path(__file__).resolve().parents[1] / "scripts" / "outcome-contract-check.py"
SPEC = importlib.util.spec_from_file_location("outcome_contract_check", SCRIPT)
assert SPEC and SPEC.loader
MODULE = importlib.util.module_from_spec(SPEC)
SPEC.loader.exec_module(MODULE)


class OutcomeContractCheckTests(unittest.TestCase):
    def setUp(self) -> None:
        self.tempdir = tempfile.TemporaryDirectory()
        self.addCleanup(self.tempdir.cleanup)
        self.root = Path(self.tempdir.name).resolve()

    def write_contract(self, sales: str) -> None:
        intake = """
            return [ 'status' => 'qualified' ];
            return [ 'status' => 'nurture' ];
            update_post_meta( $id, '_nexus_review_qualification_status', $status );
            update_post_meta( $id, '_nexus_review_landing_page_url', $url );
        """
        sources = {path: intake for path in MODULE.INTAKE_PATHS}
        sources[MODULE.SALES_PATH] = sales
        for relative, content in sources.items():
            path = self.root / relative
            path.parent.mkdir(parents=True, exist_ok=True)
            path.write_text(content, encoding="utf-8")

    def failed_ids(self) -> list[str]:
        report = MODULE.build_report(self.root)
        return [check["id"] for check in report["checks"] if not check["ok"]]

    def test_real_repository_satisfies_the_contract(self) -> None:
        # Synthetic sources alone hid that the checked files had been deleted.
        report = MODULE.build_report(Path(__file__).resolve().parents[4])
        self.assertEqual([c["id"] for c in report["checks"] if not c["ok"]], [])
        self.assertTrue(report["ready"])

    def test_detects_missing_sync_and_stale_enum(self) -> None:
        self.write_contract("$stage = 'green' === $qual ? 'qualified' : 'new';")
        self.assertEqual(
            self.failed_ids(),
            ["sales_syncs_on_qualification", "sales_stage_matches_intake", "opportunity_links_request"],
        )
        self.assertIn("not decision-ready", MODULE.build_report(self.root)["decision_metric_gate"])

    def test_requires_both_meta_hooks(self) -> None:
        self.write_contract(
            """
            '_nexus_review_qualification_status' '_nexus_opportunity_review_request_id'
            'qualified' === $qual 'nurture' === $qual
            add_action( 'added_post_meta', 'nexus_crm_sales_on_review_qualification', 20, 4 );
            """
        )
        self.assertEqual(self.failed_ids(), ["sales_syncs_on_qualification"])

    def test_missing_source_is_an_error(self) -> None:
        with self.assertRaises(ValueError):
            MODULE.build_report(self.root)


if __name__ == "__main__":
    unittest.main()
