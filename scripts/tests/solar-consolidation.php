<?php
/** Real routing and editor repairs against the existing WordPress boundary. */
require __DIR__ . '/navigation-harness.php';
require __DIR__ . '/../../blocksy-child/inc/blog-provider-posts.php';

function solar_check( $condition, $message ) {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
	echo 'PASS ' . $message . "\n";
}

nav_test_use_context( 'solar' );
$map = nexus_get_consolidated_solar_redirect_map();
solar_check( 11 === count( $map ), 'Eleven standalone routes are consolidated' );
solar_check( home_url( '/solar-waermepumpen-leadgenerierung/#gewerbe' ) === $map['/b2b-solar-leads/'], 'Commercial PV lands in the hub section' );
solar_check( home_url( '/solar-leads-kaufen-alternative/#kosten' ) === $map['/cost-per-lead-photovoltaik/'], 'October redirect points straight at the final cost section' );
foreach ( $map as $target ) {
	solar_check( ! isset( $map[ (string) parse_url( $target, PHP_URL_PATH ) ] ), 'No redirect chain to ' . $target );
}
foreach ( [ '/aroundhome-solar-einordnung/', '/checkfox-solar-waermepumpe-einordnung/', '/meta-ads-solar-betreuung/', '/case-study-solar-leadgenerierung/' ] as $kept ) {
	solar_check( ! isset( $map[ $kept ] ), $kept . ' stays untouched' );
}
$seeded = array_column( hu_get_lead_provider_posts_seed_data(), 'slug' );
foreach ( hu_get_retired_solar_provider_post_slugs() as $slug ) {
	solar_check( ! in_array( $slug, $seeded, true ) && isset( $map[ '/' . $slug . '/' ] ), $slug . ' is not reseeded and redirects' );
}
$provisioned = array_column( nexus_get_provisioned_pages(), 'slug' );
foreach ( array_keys( $map ) as $path ) {
	solar_check( ! in_array( trim( $path, '/' ), $provisioned, true ), $path . ' is not recreated on deploy' );
}
$related = hu_get_solar_cluster_related_links( 'solar-leads-kaufen-alternative' );
solar_check( 2 === count( $related ), 'Buy comparison links the two retained provider assessments' );
foreach ( $related as $link ) {
	solar_check( ! isset( $map[ parse_url( $link['url'], PHP_URL_PATH ) ] ), 'Related link lands on a retained route' );
}
$target = hu_get_internal_redirect_target( '/qualifizierte-pv-anfragen/?utm_source=mail#old-section' );
solar_check( home_url( '/solar-leads-kaufen-alternative/?utm_source=mail#qualitaet' ) === $target, 'Campaign query stays before the new quality fragment' );
solar_check( '' === hu_get_internal_redirect_target( 'https://external.example/qualifizierte-pv-anfragen/' ), 'External source is not rewritten' );
solar_check( '' === hu_get_internal_redirect_target( '/qualifizierte-pv-anfragen-extra/' ), 'Unrelated paths are not matched by prefix' );

// Invalid historical input is assembled separately from public runtime facts.
$legacy_rate = implode( ' ', [ '12', '%' ] );
$content = '<p>Eigener redaktioneller Absatz bleibt.</p><p>Der [Solar Case Study](/case-study-solar-leadgenerierung/) demonstriert das mit 1.750 qualifizierten Anfragen und ' . $legacy_rate . ' Abschlussquote.</p><p>[Vergleich](/eigene-leadgenerierung-vs-portale/)</p>';
$after = hu_normalize_solar_provider_editor_content( $content );
solar_check( str_contains( $after, '<p>Eigener redaktioneller Absatz bleibt.</p>' ), 'Editor-owned paragraphs are preserved' );
solar_check( ! str_contains( $after, '12 %' ) && ! str_contains( $after, '1.750 qualifizierten' ), 'Known stale case paragraph is repaired without inventing figures' );
solar_check( str_contains( $after, home_url( '/solar-leads-kaufen-alternative/#vergleich' ) ), 'Relative provider Markdown points directly at the retained comparison' );
solar_check( $after === hu_normalize_solar_provider_editor_content( $after ), 'Provider repair is idempotent' );
$custom = '<p>Eigene Erfahrung: 12 % im eigenen Betrieb.</p>';
solar_check( $custom === hu_normalize_solar_provider_editor_content( $custom ), 'Unrelated author figures are not replaced' );
$future_seed = hu_lead_provider_format_inline_markdown( '[Kosten](/solar-leads-kaufen-alternative/)' );
solar_check( str_contains( $future_seed, '<a href="' . home_url( '/solar-leads-kaufen-alternative/' ) . '">' ), 'Future seeds support root-relative internal links' );
$label = '<p>[TCO-Vergleich Portal-Leads vs. eigenes Anfragesystem über 24 Monate](/eigene-leadgenerierung-vs-portale/)</p>';
solar_check( ! str_contains( hu_normalize_solar_provider_editor_content( $label ), 'über 24 Monate' ), 'Known provider anchor describes the retained comparison' );

$tracked_link = '<a href="/solar-waermepumpen-leadgenerierung/#marktcheck" data-track-action="market_check">Marktcheck</a>';
$provider_copy = '<!-- wp:quote --><blockquote><p>Hinweis: Dieser Beitrag ist eine Einordnung aus Sicht eines Systemarchitekten für Anfrage-Systeme. Er ist kein Erfahrungsbericht. Alle Angaben beruhen auf öffentlich zugänglichen Informationen, marktüblichen Mechaniken und wirtschaftlicher Systemanalyse. Markenrechte verbleiben bei den jeweiligen Inhabern.</p></blockquote><!-- /wp:quote -->'
	. '<p>Konkrete Preise stehen im Vertrag. Marktüblich sind <strong>25&nbsp;&ndash;&nbsp;60&nbsp;&euro;</strong> und <strong>80–150 €</strong>. Fragen zum Vertrag bleiben. Wirtschaftlich relevant ist der Preis pro Auftrag: Beispiel mit 2.667&nbsp;€.</p>'
	. '<p>Wirtschaftlich relevant ist der <strong>Cost per Auftrag</strong>. Beispiel mit <strong>2&#8239;500</strong>&nbsp;Euro.</p>'
	. '<p>Ein Satz mit ' . $tracked_link . '. Der Link bleibt.</p>';
$changes = [];
$cleaned = hu_clean_provider_editor_claims( $provider_copy, $changes );
solar_check( [ 'Rollenhinweis', 'Preisspanne', 'Beispielrechnung', 'Beispielrechnung' ] === $changes, 'Provider hygiene records each corrected sentence' );
solar_check( 1 === substr_count( $cleaned, 'Alle Angaben beruhen auf öffentlich zugänglichen Informationen.' ) && ! str_contains( $cleaned, 'Systemarchitekten' ), 'The notice is replaced without duplicate qualifications' );
solar_check( str_contains( $cleaned, '<p>Konkrete Preise stehen im Vertrag. Fragen zum Vertrag bleiben.' ) && ! str_contains( $cleaned, '&euro;' ), 'The range sentence is removed and surrounding contract copy is preserved' );
solar_check( 2 === substr_count( $cleaned, 'Anfragepreis geteilt durch Ihre Abschlussquote' ) && ! str_contains( $cleaned, 'Beispiel mit' ) && ! str_contains( $cleaned, 'Cost per Auftrag' ), 'Cost examples and their formula introductions are replaced' );
solar_check( str_contains( $cleaned, '<!-- wp:quote --><blockquote><p>' ) && str_contains( $cleaned, '<p>Ein Satz mit ' . $tracked_link . '. Der Link bleibt.</p>' ), 'Block markup and tracked link stay byte-identical' );
$changes = [];
solar_check( $cleaned === hu_clean_provider_editor_claims( $cleaned, $changes ) && [] === $changes, 'Content hygiene is idempotent and reports no hits on retry' );
echo "OK solar-consolidation\n";
