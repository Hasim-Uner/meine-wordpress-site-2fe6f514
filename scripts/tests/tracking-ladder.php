<?php
/**
 * Contract test for the tracking product ladder in
 * blocksy-child/inc/canon/pricing-canon.php.
 *
 * Bis 2026-09-26 stand derselbe Betrag auf zwei Seiten fuer zwei verschiedene
 * Produkte (docs/decisions/tracking-preisleiter.md). Dieser Test haelt die
 * Regeln fest, die das verhindern: vier Stufen in fester Reihenfolge, jede
 * teurer als die vorige, der Server-Side-Preis ist Stufe 2, und Agenturen
 * zahlen fuer dasselbe Setup weniger als Endkunden. Laedt den echten Kanon.
 */

define( 'ABSPATH', sys_get_temp_dir() . '/' );
require __DIR__ . '/../../blocksy-child/inc/canon/pricing-canon.php';

function check( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } echo "PASS $message\n"; }

$ladder = hu_tracking_product_ladder();

check( [ 'measurement', 'standard', 'pro', 'individual' ] === array_keys( $ladder ), 'ladder has four stages under the canon package keys' );
check( [ 1, 2, 3, 4 ] === array_column( $ladder, 'stage' ), 'stages are numbered 1 to 4 in order' );

foreach ( $ladder as $key => $product ) {
	check( '' !== $product['name'] && '' !== $product['scope'] && '' !== $product['lead'] && '' !== $product['terms'], "stage $key has name, scope, lead and terms" );
	check( count( $product['items'] ) >= 3, "stage $key lists its scope items" );
	check( $product['price'] === hu_tracking_price( $key, 'setup' ), "stage $key shows the canon setup price" );
}

check( 4 === count( array_unique( array_column( $ladder, 'name' ) ) ), 'every stage has its own name' );

$values = array_map( static fn( $key ) => (int) hu_tracking_price( $key, 'setup', 'value' ), array_keys( $ladder ) );
for ( $i = 1; $i < count( $values ); $i++ ) {
	check( $values[ $i ] > $values[ $i - 1 ], sprintf( 'stage %d costs more than stage %d', $i + 1, $i ) );
}

check( HU_TRACKING_STANDARD_SETUP === (int) hu_tracking_price( 'standard', 'setup', 'value' ), 'the Server-Side price is stage 2' );
check( HU_WHITELABEL_SERVER_SIDE_MIN < HU_TRACKING_STANDARD_SETUP, 'agencies pay less than end customers for the Server-Side setup' );
check( HU_TRACKING_MEASUREMENT_WEEKS_MAX <= HU_TRACKING_DURATION_WEEKS_MIN, 'stage 1 is delivered no later than the Server-Side stages start' );

check( str_starts_with( $ladder['standard']['items'][0], 'Alles aus ' . $ladder['measurement']['name'] ), 'stage 2 includes stage 1 by name' );
check( str_starts_with( $ladder['pro']['items'][0], 'Alles aus ' . $ladder['standard']['name'] ), 'stage 3 includes stage 2 by name' );

check( str_ends_with( hu_tracking_ladder_display(), ' netto' ) && 4 === substr_count( hu_tracking_ladder_display(), ' €' ), 'ladder phrase names all four prices once' );
check( 3 === substr_count( hu_tracking_ladder_display( 2 ), ' €' ), 'ladder phrase from stage 2 leaves stage 1 out' );

// Anfrage-Website und Landingpage:
// Grundprodukt und Seitentypen bleiben unter einer eigenständigen Landingpage;
// Tracking/CRM sind projektweite Beiträge, nicht pro URL.
check( HU_FREELANCER_WEBSITE_MIN === 1900 && HU_FREELANCER_WEBSITE_PAGES === 1, 'approved request website includes its first main page' );
check( HU_WEBSITE_PAGE_STANDARD === 300 && HU_WEBSITE_PAGE_SALES === 590 && HU_WEBSITE_PAGE_UTILITY === HU_WEBSITE_PAGE_STANDARD, 'two public page types; a short page is priced as a standard page' );
check( HU_WEBSITE_COPY_BASE === 290 && HU_WEBSITE_COPY_UTILITY === HU_WEBSITE_COPY_STANDARD && HU_WEBSITE_COPY_STANDARD === 150 && HU_WEBSITE_COPY_SALES === 290, 'copy is priced independently by page type' );
check( HU_LANDINGPAGE_PRICE === 2490, 'landing page price follows the decision of 2026-12-24' );
check( [ 1290, 1690, 2290, 3500 ] === [ HU_TRACKING_MEASUREMENT_SETUP, HU_TRACKING_STANDARD_SETUP, HU_TRACKING_PRO_SETUP, HU_TRACKING_CUSTOM_SETUP_MIN ], 'tracking ladder follows the decision of 2026-12-24' );
check( HU_ANFRAGESTRECKE_PRICE < HU_LANDINGPAGE_PRICE + HU_TRACKING_MEASUREMENT_SETUP, 'the request route costs less than its two main parts' );
check( HU_CAMPAIGN_CARE_TWO_CHANNELS < 2 * HU_CAMPAIGN_CARE_ONE_CHANNEL, 'two channels cost less than twice one channel' );
// Laufende Betreuung (Entwurf 2026-12-29): nie teurer als die Summe ihrer
// Bausteine, sonst waere "Kein Paketaufschlag" auf der Seite falsch.
$development = 2 * array_column( HU_FREELANCER_RETAINER_TIERS, 'price', 'hours' )[8];
check( hu_format_eur( $development ) === hu_care_role_development_price( 2 ), 'care role reads its development blocks from the retainer tiers' );
check( HU_CARE_ROLE_PRICE <= HU_CAMPAIGN_CARE_TWO_CHANNELS + HU_MAINTENANCE_PRICE + $development, 'care role costs no more than its parts' );
check( HU_CARE_ROLE_ONE_CHANNEL <= HU_CAMPAIGN_CARE_ONE_CHANNEL + HU_MAINTENANCE_PRICE + $development, 'care role with one channel costs no more than its parts' );
check( hu_format_eur( HU_CARE_ROLE_PRICE ) . ' netto' === hu_care_role_price( 'standard', true ) && hu_format_eur( HU_CARE_ROLE_ONE_CHANNEL ) === hu_care_role_price( 'one_channel' ), 'care role getter returns both variants' );
check( HU_WEBSITE_PAGE_SALES < HU_LANDINGPAGE_PRICE, 'an additional sales page reusing the website system costs less than a standalone landing page' );
check( HU_WHITELABEL_LANDINGPAGE_MIN <= (int) round( HU_LANDINGPAGE_PRICE * 0.75 ), 'agencies pay at least 25 % less than end customers for a landing page' );
check( str_contains( hu_freelancer_website_scope_display(), hu_format_eur( HU_WEBSITE_PAGE_STANDARD ) ), 'website scope phrase names the starting additional-page price' );

$ready = hu_website_quote( 1 );
check( 1900 === $ready['price'] && 2 === $ready['days'] && 0 === $ready['preparation_days'], 'prepared base scope is 1900 euros and two production days' );

$mixed = hu_website_quote( 5, 'neubau', false, [
	'utility_pages' => 1,
	'standard_pages' => 1,
	'sales_pages' => 2,
] );
check( 3680 === $mixed['price'] && 5 === $mixed['days'] && [ 'utility' => 1, 'standard' => 1, 'sales' => 2 ] === $mixed['page_types'], 'mixed five-page scope prices and schedules each page type' );

$mixed_copy = hu_website_quote( 5, 'neubau', false, [
	'utility_pages' => 1,
	'standard_pages' => 1,
	'sales_pages' => 2,
	'texte' => 1,
] );
check( 1170 === $mixed_copy['text_price'] && 4850 === $mixed_copy['price'] && 2.0 === $mixed_copy['components']['texts'], 'copy price and time follow the selected page types' );

check( 3 === hu_website_quote( 1, 'neubau', true )['days'], 'tracking adds one project day' );
check( 5 === hu_website_quote( 1, 'neubau', true, [ 'design' => 'neu', 'design_layouts' => 1 ] )['days'], 'one custom layout and tracking add their distinct phases' );
check( 2 === hu_website_quote( 1, 'neubau', false, [ 'design' => 'vorhanden' ] )['days'] && hu_website_quote( 1, 'neubau', false, [ 'design' => 'vorhanden' ] )['price_review'], 'supplied designs avoid a new design phase but require preflight' );

$shared = hu_website_quote( 4, 'neubau', false, [ 'design' => 'neu', 'design_layouts' => 2 ] );
check( 3740 === $shared['price'] && 940 === $shared['design_price'] && 6 === $shared['days'], 'legacy four-page scope still reuses two custom layouts and remains price-compatible' );

$rounded = hu_website_quote( 2, 'neubau', false, [ 'texte' => 1, 'design' => 'neu', 'design_layouts' => 2 ] );
check( 0.75 === $rounded['components']['texts'] && 2.5 === $rounded['components']['design'] && 6 === $rounded['days'], 'partial-day phases are summed before rounding, not rounded independently' );

$all = hu_website_quote( 3, 'neubau', true, [ 'crm' => 1, 'design' => 'neu', 'design_layouts' => 3 ] );
check( 5970 === $all['price'] && 10 === $all['days'] && ! $all['duration_open'], 'all standardized extras form a complete legacy-compatible price and duration' );

foreach ( range( 1, HU_WEBSITE_CALCULATOR_MAX ) as $pages ) {
	$plain = hu_website_quote( $pages );
	$tracked = hu_website_quote( $pages, 'neubau', true );
	check( 1 === $tracked['days'] - $plain['days'], "tracking setup is project-based at $pages pages" );
	$crm = hu_website_quote( $pages, 'neubau', false, [ 'crm' => 1 ] );
	check( 990 === $crm['price'] - $plain['price'] && 3 === $crm['days'] - $plain['days'] && ! $crm['duration_open'] && $crm['price_review'], "CRM has one fixed contribution and requires preflight at $pages pages" );
	$dashboard = hu_website_quote( $pages, 'neubau', false, [ 'dashboard' => 1 ] );
	check( $dashboard['duration_open'] && $dashboard['price_review'] && $plain['price'] === $dashboard['price'] && $plain['days'] === $dashboard['days'], "dashboard remains an explicitly unpriced extension at $pages pages" );
}

// Kein "netto netto": Liefert ein Preis-Helper den Zusatz schon mit, darf im
// selben Ausgabetext kein weiteres "netto" direkt folgen (sprintf-Platzhalter,
// Verkettung, Interpolation, Template-Ausgabe, auch ueber eine Variable).
$net_helpers = [ 'hu_freelancer_retainer_display' => null, 'hu_tracking_ladder_display' => null, 'hu_whitelabel_price' => null ];
foreach ( get_defined_functions()['user'] as $name ) {
	foreach ( ( new ReflectionFunction( $name ) )->getParameters() as $param ) {
		if ( 'with_net' === $param->getName() ) {
			$net_helpers[ $name ] = $param->getPosition();
		}
	}
}

/** Top-level arguments of the call whose "(" sits at $open, plus the index of its ")". */
function call_args( array $tokens, $open ) {
	$args  = [ [] ];
	$depth = 0;
	for ( $i = $open; isset( $tokens[ $i ] ); $i++ ) {
		$text = $tokens[ $i ]->text;
		if ( '(' === $text || '[' === $text ) {
			if ( 1 === ++$depth ) {
				continue;
			}
		} elseif ( ( ')' === $text || ']' === $text ) && 0 === --$depth ) {
			break;
		} elseif ( ',' === $text && 1 === $depth ) {
			$args[] = [];
			continue;
		}
		$args[ count( $args ) - 1 ][] = $tokens[ $i ];
	}
	return [ $args, $i ];
}

/** Whether an expression carries the output of a helper that already says "netto". */
function has_net_price( array $tokens, array $helpers, array $vars ) {
	foreach ( $tokens as $i => $token ) {
		if ( isset( $vars[ $token->text ] ) ) {
			return true;
		}
		if ( ! array_key_exists( $token->text, $helpers ) || '(' !== ( $tokens[ $i + 1 ]->text ?? '' ) ) {
			continue;
		}
		list( $args ) = call_args( $tokens, $i + 1 );
		$flag         = $helpers[ $token->text ];
		if ( null === $flag ? "'value'" !== ( $args[1][0]->text ?? '' ) : 'true' === ( $args[ $flag ][0]->text ?? '' ) ) {
			return true;
		}
	}
	return false;
}

/** Source lines on which such an output is followed by a literal "netto". */
function double_netto_lines( $source, array $helpers ) {
	$tokens  = array_values( array_filter( PhpToken::tokenize( $source ), static fn( $t ) => ! $t->is( [ T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ] ) ) );
	$follows = '/^(?:\s|\x{00A0}|&nbsp;|<[^>]*>)*netto\b/iu';
	$vars    = [];
	$lines   = [];

	foreach ( $tokens as $i => $token ) {
		$next = $tokens[ $i + 1 ]->text ?? '';

		if ( $token->is( T_FUNCTION ) && '(' !== $next ) {
			$vars = [];
		}
		if ( $token->is( T_VARIABLE ) && '=' === $next ) {
			$end = $i + 2;
			while ( isset( $tokens[ $end ] ) && ! in_array( $tokens[ $end ]->text, [ ';', '{' ], true ) && ! $tokens[ $end ]->is( T_CLOSE_TAG ) ) {
				$end++;
			}
			$value = array_slice( $tokens, $i + 2, $end - $i - 2 );
			unset( $vars[ $token->text ] );
			if ( $value && ! in_array( $value[0]->text, [ '[', 'sprintf' ], true ) && has_net_price( $value, $helpers, $vars ) ) {
				$vars[ $token->text ] = true;
			}
			continue;
		}

		if ( 'sprintf' === $token->text && '(' === $next ) {
			list( $args ) = call_args( $tokens, $i + 1 );
			$format       = implode( '', array_map( static fn( $t ) => $t->is( T_CONSTANT_ENCAPSED_STRING ) ? substr( $t->text, 1, -1 ) : '', $args[0] ) );
			preg_match_all( '/%(?:(\d+)\$)?[sd]/', $format, $slots, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
			foreach ( $slots as $n => $slot ) {
				$arg = empty( $slot[1][0] ) ? $n + 1 : (int) $slot[1][0];
				if ( preg_match( $follows, substr( $format, $slot[0][1] + strlen( $slot[0][0] ) ) ) && has_net_price( $args[ $arg ] ?? [], $helpers, $vars ) ) {
					$lines[] = $token->line;
				}
			}
		}

		if ( isset( $vars[ $token->text ] ) ) {
			$end = $i;
		} elseif ( '(' === $next && array_key_exists( $token->text, $helpers ) && has_net_price( array_slice( $tokens, $i, call_args( $tokens, $i + 1 )[1] - $i + 1 ), $helpers, [] ) ) {
			$end = call_args( $tokens, $i + 1 )[1];
		} else {
			continue;
		}
		// Skip wrapper calls such as esc_html( ... ) and the end of the statement.
		do {
			$after = $tokens[ ++$end ] ?? null;
		} while ( $after && in_array( $after->text, [ ')', ';', '}' ], true ) );
		if ( ! $after ) {
			continue;
		}
		if ( '.' === $after->text || $after->is( T_CLOSE_TAG ) ) {
			$after = $tokens[ $end + 1 ] ?? null;
		}
		if ( $after && $after->is( [ T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE, T_INLINE_HTML ] )
			&& preg_match( $follows, $after->is( T_CONSTANT_ENCAPSED_STRING ) ? substr( $after->text, 1 ) : $after->text ) ) {
			$lines[] = $token->line;
		}
	}

	return array_values( array_unique( $lines ) );
}

foreach ( [
	'sprintf'  => "sprintf( '%1\$s und %2\$s netto.', \$a, hu_landingpage_price( true ) );",
	'concat'   => "echo esc_html( hu_anfragestrecke_price( false, true ) ) . ' netto';",
	'template' => "echo esc_html( hu_seo_finding_price( true ) ); ?></b> netto",
	'variable' => "\$p = hu_analysis_price( true ); echo \"{\$p} netto\";",
] as $form => $sample ) {
	check( [ 1 ] === double_netto_lines( '<?php ' . $sample, $net_helpers ), "double-netto guard detects the $form form" );
}
check( [] === double_netto_lines( "<?php sprintf( '%s netto', hu_landingpage_price() ); echo hu_landingpage_price( true ) . '.';", $net_helpers ), 'double-netto guard accepts a single netto' );

$double = [];
$theme  = dirname( __DIR__, 2 ) . '/blocksy-child';
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $theme, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	if ( 'php' !== $file->getExtension() ) {
		continue;
	}
	foreach ( double_netto_lines( file_get_contents( $file->getPathname() ), $net_helpers ) as $line ) {
		$double[] = substr( $file->getPathname(), strlen( $theme ) + 1 ) . ':' . $line;
	}
}
check( [] === $double, rtrim( 'no price helper output is followed by a second "netto" ' . implode( ', ', $double ) ) );

echo "OK tracking-ladder\n";
