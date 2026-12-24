#!/usr/bin/env bash

set -euo pipefail

title="${1:-Landing Page Title}"
slug_input="${2:-$title}"

slug="$(
  printf '%s' "$slug_input" \
    | tr '[:upper:]' '[:lower:]' \
    | sed 's/ä/ae/g; s/ö/oe/g; s/ü/ue/g; s/ß/ss/g' \
    | sed 's/[^a-z0-9]/-/g' \
    | sed 's/-\{2,\}/-/g; s/^-//; s/-$//'
)"

file="blocksy-child/page-${slug}.php"

cat <<EOF
Landing Page Scaffold
=====================

File:  ${file}
Slug:  /${slug}/
Title: ${title}

Provisioning (blocksy-child/inc/helpers.php, nexus_get_provisioned_pages()):
  [
    'slug'     => '${slug}',
    'title'    => '${title}',
    'excerpt'  => '',
    'template' => 'page-${slug}.php',
  ],
The theme creates the page on deploy; nothing to assign in WordPress.

Styles: assets/css/${slug}.css, depends on nexus-system-css, this route only.

--- Template Structure ---

<?php
/**
 * Template Name: ${title}
 */
// Route nach Intent, siehe docs/architecture/CONVERSION_ROUTING.md:
// 'project_request' (WordPress, Tracking, CRO, technisches SEO),
// 'whitelabel' (Agenturen) oder 'marketcheck' (Solar, Wärmepumpe, Speicher).
\$cta_url   = hu_get_commercial_route( 'project_request' );
\$cta_label = 'Projekt anfragen';

get_header();
?>
<div id="primary" class="doku" data-track-page="${slug//-/_}">
<!-- Section: Hero -->
<section class="lp-hero" data-track-section="hero">
  <h1><!-- Ad-aligned headline --></h1>
  <p><!-- Supporting subline --></p>
  <a href="<?php echo esc_url( \$cta_url ); ?>"
     class="tun"
     data-track-action="cta_hero"
     data-track-category="lead_gen">
    <?php echo esc_html( \$cta_label ); ?>
  </a>
</section>

<!-- Section: Problem -->
<section class="lp-problem" data-track-section="problem">
</section>

<!-- Section: Mechanism -->
<section class="lp-mechanism" data-track-section="mechanism">
</section>

<!-- Section: Proof -->
<section class="lp-proof" data-track-section="proof">
</section>

<!-- Section: CTA -->
<section class="lp-cta" data-track-section="cta_bottom">
  <a href="<?php echo esc_url( \$cta_url ); ?>"
     class="tun"
     data-track-action="cta_bottom"
     data-track-category="lead_gen">
    <?php echo esc_html( \$cta_label ); ?>
  </a>
</section>

</div>
<?php get_footer(); ?>

--- SEO ---

Meta title:
Meta description:
Ad headline alignment:
EOF
