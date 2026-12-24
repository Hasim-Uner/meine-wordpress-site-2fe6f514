#!/usr/bin/env bash
# The checklist must render the live contract. Labels and order are asserted once,
# in scripts/tests/navigation-contract.php; repeating them here broke this suite
# with every relabelled footer link.
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../../.." && pwd -P)"
cd "$ROOT"
output="$(bash agents/skills/navigation-migration/scripts/print-checklist.sh)"
CHECKLIST="$output" php -r '
require "scripts/tests/navigation-harness.php";
nav_test_use_context( "imprint" );
$footer = hu_get_site_footer_navigation_contract();
$items  = array_merge( hu_get_primary_navigation_contract(), ...array_column( $footer["directory"], "items" ), ...[ $footer["legal"] ] );
$text   = (string) getenv( "CHECKLIST" );
$missing = 0;
foreach ( $items as $item ) {
	$path = (string) parse_url( $item["url"], PHP_URL_PATH );
	foreach ( [ $item["label"], $path ] as $needle ) {
		if ( false === strpos( $text, $needle ) ) {
			fwrite( STDERR, "FAIL checklist lacks contract entry: {$item["label"]} ({$needle})\n" );
			++$missing;
		}
	}
}
// The specialised Marktcheck stays off the global navigation.
if ( false !== strpos( $text, "#marktcheck" ) ) {
	fwrite( STDERR, "FAIL checklist lists a Marktcheck target in the global navigation\n" );
	++$missing;
}
if ( count( $items ) < 10 ) {
	fwrite( STDERR, "FAIL contract returned too few entries to prove anything\n" );
	++$missing;
}
exit( $missing ? 1 : 0 );
'
