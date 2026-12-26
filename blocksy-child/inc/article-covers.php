<?php
/**
 * Import article covers as native WordPress featured images.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the cover artwork and media-library metadata by article slug.
 *
 * @return array<string, array{asset: string, title: string, alt: string, post_type?: 'page', allow_draft?: bool}>
 */
function hu_get_article_covers() : array {
	$solar_cover = [
		'asset' => 'assets/img/blog/solar-leads-vom-lead-zum-auftrag-butter.webp',
		'title' => 'Solar-Leads: Vom Lead zum Auftrag',
		'alt'   => 'Vom Lead zum Auftrag. Ein butterfarbener Weg führt von einer Kontaktkarte zu einem Dachmodell mit Solarmodulen.',
	];
	$tracking_cover = [
		'asset' => 'assets/img/blog/server-side-gtm-paralleltest-butter.webp',
		'title' => 'Server-Side GTM: Was kommt wirklich an?',
		'alt'   => 'Was kommt wirklich an? Zwei butterfarbene Marken liegen am Ende paralleler Testbahnen.',
	];

	return [
		'wordpress-ttfb-google-ads-ladezeit' => [
			'asset' => 'assets/img/blog/wordpress-ttfb-server-antwortzeit-butter.webp',
			'title' => 'WordPress TTFB: Wann antwortet der Server?',
			'alt'   => 'Wann antwortet der Server? Eine butterfarbene Platte tritt aus einer dunklen Öffnung.',
		],
		'server-side-tracking-gtm' => $tracking_cover,
		'server-side-tracking-kosten' => $tracking_cover + [ 'allow_draft' => true ],
		'core-web-vitals-wachstum-seo-und-roas' => [
			'asset' => 'assets/img/blog/core-web-vitals-wordpress-butter.webp',
			'title' => 'Core Web Vitals: Was Nutzer wirklich spüren',
			'alt'   => 'Was Nutzer wirklich spüren: Helle Flächen und eine butterfarbene Schaltfläche bilden ein Seitenlayout.',
		],
		'aroundhome-solar-einordnung' => [
			'asset' => 'assets/img/blog/aroundhome-kosten-handwerker-butter.webp',
			'title' => 'Aroundhome: Was kostet ein Auftrag?',
			'alt'   => 'Aroundhome: Was kostet ein Auftrag? Neben gestapelten Auftragskarten liegen Münzen.',
		],
		'checkfox-solar-waermepumpe-einordnung' => [
			'asset' => 'assets/img/blog/checkfox-vertragscheck-solar-butter.webp',
			'title' => 'Checkfox: Was steht im Vertrag?',
			'alt'   => 'Checkfox: Was steht im Vertrag? Eine butterfarbene Lasche markiert eine Zeile auf einem Vertragsblatt.',
		],
		'wattfox-solar-leads-einordnung' => [
			'asset' => 'assets/img/blog/wattfox-leads-solarteure-butter.webp',
			'title' => 'Wattfox: Wer bekommt die Anfrage?',
			'alt'   => 'Wattfox: Wer bekommt die Anfrage? Hinter einem geöffneten butterfarbenen Umschlag fächern sich helle Umschläge auf.',
			'allow_draft' => true,
		],
		'design-ist-mehr-als-aesthetik' => [
			'asset' => 'assets/img/blog/design-aesthetik-lichtspur.webp',
			'title' => 'Lichtspur: Design ist Architektur',
			'alt'   => 'Ein Lichtstreifen verschwindet hinter einer schwarzen Wand und führt durch einen kobaltblauen Raum zu einer hellen Öffnung.',
		],
		'daa-photovoltaik-leads-einordnung' => [
			'asset' => 'assets/img/blog/daa-photovoltaik-leads-butter.webp',
			'title' => 'DAA: Was bringt der PV-Fokus?',
			'alt'   => 'DAA: Was bringt der PV-Fokus? Eine butterfarbene Karte steckt unter einem Dachmodell mit Photovoltaikmodulen.',
			'allow_draft' => true,
		],
		'leadfluss-pv-leads-einordnung' => [
			'asset' => 'assets/img/blog/leadfluss-videomarketing-solar-butter.webp',
			'title' => 'Leadfluss: Was bleibt nach dem Video?',
			'alt'   => 'Leadfluss: Was bleibt nach dem Video? Ein gewellter butterfarbener Filmstreifen endet in einer hellen Kontaktkarte.',
			'allow_draft' => true,
		],
		'wordpress-seo-keine-anfragen' => [
			'asset' => 'assets/img/blog/website-keine-anfragen-rinne-butter.webp',
			'title' => 'Website: Wo gehen Ihre Anfragen verloren?',
			'alt'   => 'Wo gehen Ihre Anfragen verloren? Butterfarbene Kugeln fallen durch die Lücken einer unterbrochenen Rinne, die Schale am Ende bleibt fast leer.',
		],
		'agentic-coding' => [
			'asset' => 'assets/img/blog/agentic-coding-schlussstein-butter.webp',
			'title' => 'Agentic Coding: Der Agent baut. Sie geben frei.',
			'alt'   => 'Der Agent baut. Sie geben frei. Über einem hellen Steinbogen schwebt der butterfarbene Schlussstein.',
		],
		'website-relaunch' => [
			'asset' => 'assets/img/blog/website-relaunch-tragende-steine-butter.webp',
			'title' => 'Website-Relaunch: Was trägt, bleibt.',
			'alt'   => 'Was trägt, bleibt. Aus einem Turm mit butterfarbenen, tragenden Steinen wird ein heller Stein gezogen.',
		],
		'wordpress-projekte-auslagern' => [
			'asset' => 'assets/img/blog/wordpress-projekte-auslagern-passstueck-butter.webp',
			'title' => 'WordPress-Projekte auslagern: Abgeben, was passt.',
			'alt'   => 'Abgeben, was passt. Eine butterfarbene Kachel nähert sich dem freien Feld einer Platte mit neun Feldern.',
		],
		'technisches-seo-performance-fundament' => [
			'asset' => 'assets/img/blog/technisches-seo-website-fundament-butter.webp',
			'title' => 'Technisches SEO: Was trägt Ihre Website?',
			'alt'   => 'Was trägt Ihre Website? Ein Hausmodell aus Schiefer und hellem Papier steht auf einem breiten butterfarbenen Fundament.',
		],
		'meta-ads-fuer-b2b' => [
			'asset' => 'assets/img/blog/meta-ads-b2b-fuenf-kampagnen-butter.webp',
			'title' => 'Meta Ads für B2B: Fünf Wege zur Anfrage',
			'alt'   => 'Fünf Wege zur Anfrage. Fünf Keramikplatten mit unterschiedlichen Rillen führen zu einer butterfarbenen Kartenöffnung.',
		],
		'wordpress-wartung-kosten' => [
			'asset' => 'assets/img/blog/wordpress-wartung-kosten-hero-butter.png',
			'title' => 'WordPress-Wartung: Was sie kostet und was es kostet, wenn sie fehlt',
			'alt'   => 'Titelbild: ein Monatstest mit vier grünen Prüfpunkten für Updates, Backup und Erreichbarkeit, darunter zwei rote: Die Anfrage kommt nicht im Postfach an und wird nicht gezählt.',
		],
		'b2b-landingpage-optimieren' => [
			'asset' => 'assets/img/blog/b2b-landingpage-anfrageweg-butter.webp',
			'title' => 'B2B-Landingpage: Der Anfrageweg',
			'alt'   => 'Ein butterfarbenes Band verläuft über drei helle Papierflächen. An der ersten Kante setzt es versetzt wieder an.',
		],
		'solar-leads-kaufen-lohnt-sich' => $solar_cover + [ 'allow_draft' => true ],
		'solar-leads-kaufen-alternative' => $solar_cover + [ 'post_type' => 'page' ],
		'owned-leads-statt-ad-miete' => [
			'asset' => 'assets/img/blog/owned-leads-eigener-anfrageweg-butter.webp',
			'title' => 'Ad-Miete und Owned Leads: Wem gehört der Anfrageweg?',
			'alt'   => 'Wem gehört der Anfrageweg? Ein heller Weg führt durch ein dunkles Tor, ein butterfarbener Weg endet in einer eigenen Kartenöffnung.',
		],
	];
}

/**
 * Update only cover metadata on the existing posts, keeping editor-owned copy.
 */
function hu_maybe_import_article_covers() : void {
	$version = '2026-12-26-1';

	// Retain the first import's stored keys so previously assigned covers are not replayed.
	$option_key = 'hu_article_technical_covers_version';
	$marker     = '_hu_article_technical_cover_asset';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || $version === get_option( $option_key ) ) {
		return;
	}

	// Run after route provisioning releases this lock, and serialize media imports.
	if ( ! nexus_acquire_route_pages_lock() ) {
		return;
	}

	try {
		$complete = true;

		foreach ( hu_get_article_covers() as $slug => $cover ) {
			if ( isset( $cover['post_type'] ) ) {
				$target  = get_page_by_path( $slug, 'OBJECT', $cover['post_type'] );
				$post_id = $target instanceof WP_Post ? $target->ID : 0;
			} else {
				$post_id = hu_article_content_hygiene_find_post_id( $slug );
			}
			$statuses = ! empty( $cover['allow_draft'] ) ? [ 'publish', 'draft' ] : [ 'publish' ];
			if ( ! $post_id || ! in_array( get_post_status( $post_id ), $statuses, true ) ) {
				$complete = false;
				continue;
			}

			$asset = $cover['asset'];
			if ( $asset === get_post_meta( $post_id, $marker, true ) ) {
				continue;
			}

			$image_id = hu_blog_pillar_ensure_featured_image( $post_id, $asset, $cover['title'], $cover['alt'] );
			if ( ! $image_id || $image_id !== (int) get_post_thumbnail_id( $post_id ) ) {
				$complete = false;
				continue;
			}

			// A stored ACF image takes precedence over the featured image in SEO output.
			$og_image = get_post_meta( $post_id, 'og_image', true );
			if ( $og_image && $image_id !== (int) $og_image && ! update_post_meta( $post_id, 'og_image', $image_id ) ) {
				$complete = false;
				continue;
			}

			if ( ! update_post_meta( $post_id, $marker, $asset ) ) {
				$complete = false;
			}
		}

		if ( $complete ) {
			update_option( $option_key, $version, false );
		}
	} finally {
		nexus_release_route_pages_lock();
	}
}
add_action( 'init', 'hu_maybe_import_article_covers', 100 );
