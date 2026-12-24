#!/usr/bin/env python3
"""Check whether intake qualification and route reach the CRM sales pipeline."""

from __future__ import annotations

import argparse
import json
import re
import subprocess
import sys
from pathlib import Path


INTAKE_PATHS = (
    Path("blocksy-child/inc/review-crm-qualification.php"),
    Path("blocksy-child/inc/review-crm-rest.php"),
    Path("blocksy-child/inc/review-crm-storage.php"),
)
SALES_PATH = Path("blocksy-child/inc/crm-sales/sync.php")
QUALIFICATION_META = "_nexus_review_qualification_status"
ROUTE_META = "_nexus_review_landing_page_url"
REQUEST_LINK_META = "_nexus_opportunity_review_request_id"


def repo_root(explicit: str | None = None) -> Path:
    if explicit:
        root = Path(explicit).expanduser().resolve()
    else:
        result = subprocess.run(
            ["git", "rev-parse", "--show-toplevel"],
            check=False,
            capture_output=True,
            text=True,
        )
        if result.returncode != 0:
            raise ValueError("not inside a git repository; pass --root")
        root = Path(result.stdout.strip()).resolve()
    if not root.is_dir():
        raise ValueError(f"repo root does not exist: {root}")
    return root


def read_required(root: Path, relative: Path) -> str:
    path = (root / relative).resolve()
    try:
        path.relative_to(root)
    except ValueError as error:
        raise ValueError(f"path escapes repo root: {relative}") from error
    if not path.is_file():
        raise ValueError(f"required file missing: {relative}")
    try:
        return path.read_text(encoding="utf-8")
    except OSError as error:
        raise ValueError(f"cannot read {relative}: {error}") from error


def syncs_on_qualification(text: str) -> bool:
    """The sync callback must react to both the first and later status writes."""
    callback = r"add_action\(\s*'%s',\s*'nexus_crm_sales_on_review_qualification'"
    return all(re.search(callback % hook, text) for hook in ("added_post_meta", "updated_post_meta"))


def mapped_stages(text: str) -> list[str]:
    return sorted(set(re.findall(r"'([a-z_]+)'\s*===\s*\$qual\b", text)))


def crm_returned_statuses(text: str) -> list[str]:
    start = text.find("function nexus_compute_lead_qualification")
    if start >= 0:
        end = text.find("\n/**", start)
        text = text[start:] if end < 0 else text[start:end]
    return sorted(
        set(
            re.findall(
                r"['\"]status['\"]\s*=>\s*['\"]([a-z][a-z0-9_]*)['\"]",
                text,
            )
        )
    )


def build_report(root: Path) -> dict:
    root = root.resolve()
    intake = "\n".join(read_required(root, path) for path in INTAKE_PATHS)
    sales = read_required(root, SALES_PATH)

    statuses = crm_returned_statuses(intake)
    stages = mapped_stages(sales)
    checks = [
        {
            "id": "crm_persists_qualification",
            "ok": QUALIFICATION_META in intake and "update_post_meta" in intake,
            "detail": f"Intake writes {QUALIFICATION_META}",
        },
        {
            "id": "crm_enum_is_explicit",
            "ok": {"qualified", "nurture"}.issubset(statuses),
            "detail": f"Intake returned statuses: {', '.join(statuses) or 'none detected'}",
        },
        {
            "id": "crm_persists_route",
            "ok": ROUTE_META in intake,
            "detail": f"Intake writes {ROUTE_META}",
        },
        {
            "id": "sales_syncs_on_qualification",
            "ok": QUALIFICATION_META in sales and syncs_on_qualification(sales),
            "detail": "Sales sync runs when the qualification is written",
        },
        {
            "id": "sales_stage_matches_intake",
            "ok": {"qualified", "nurture"}.issubset(stages),
            "detail": f"Sales sync maps: {', '.join(stages) or 'none detected'}",
        },
        {
            "id": "opportunity_links_request",
            "ok": REQUEST_LINK_META in sales,
            "detail": f"Opportunity keeps {REQUEST_LINK_META}, so the route stays traceable",
        },
    ]

    failures = [check for check in checks if not check["ok"]]
    return {
        "ready": not failures,
        "checks": checks,
        "failure_count": len(failures),
        "decision_metric_gate": (
            "qualified counts may be taken from the repo-owned CRM"
            if not failures
            else "qualified counts are not decision-ready from the repo-owned CRM"
        ),
        "manual_gate": (
            "No repo code aggregates these counts per route and window; take them from the CRM by "
            "hand. Verify status freshness, attribution, external event mapping, and whether "
            "progressed/won semantics are qualification-scoped."
        ),
    }


def render_text(report: dict) -> None:
    print("# Revenue Outcome Contract")
    print()
    for check in report["checks"]:
        label = "PASS" if check["ok"] else "FAIL"
        print(f"[{label}] {check['id']}: {check['detail']}")
    print()
    print(f"Decision metric gate: {'READY' if report['ready'] else 'BLOCKED'}")
    print(report["decision_metric_gate"] + ".")
    print()
    print(f"> {report['manual_gate']}")


def parse_args(argv: list[str] | None = None) -> argparse.Namespace:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--root", help="Repository root; defaults to git root")
    parser.add_argument("--format", choices=("text", "json"), default="text")
    return parser.parse_args(argv)


def main(argv: list[str] | None = None) -> int:
    args = parse_args(argv)
    try:
        report = build_report(repo_root(args.root))
    except (OSError, ValueError) as error:
        print(f"outcome contract error: {error}", file=sys.stderr)
        return 2

    if args.format == "json":
        print(json.dumps(report, ensure_ascii=False, indent=2))
    else:
        render_text(report)
    return 0 if report["ready"] else 1


if __name__ == "__main__":
    raise SystemExit(main())
