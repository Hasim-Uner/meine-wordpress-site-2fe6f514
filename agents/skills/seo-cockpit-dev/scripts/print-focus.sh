#!/usr/bin/env bash
set -euo pipefail

printf '%s\n' \
  blocksy-child/inc/seo-meta.php \
  blocksy-child/inc/org-schema.php \
  blocksy-child/inc/acf.php \
  blocksy-child/inc/robots-txt.php \
  blocksy-child/inc/sitemap.php \
  blocksy-child/inc/seo-cockpit/seo-cockpit-indexnow.php \
  blocksy-child/inc/seo-cockpit-retirement.php \
  docs/systems/seo-cockpit.md
