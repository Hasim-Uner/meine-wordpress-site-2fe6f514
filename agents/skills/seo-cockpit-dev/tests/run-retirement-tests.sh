#!/usr/bin/env bash
set -euo pipefail

repo_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../../.." && pwd)"
php "$repo_dir/scripts/tests/seo-cockpit-retirement.php"
