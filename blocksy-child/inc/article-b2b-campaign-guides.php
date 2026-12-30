<?php
/**
 * Guarded one-time refresh of the two B2B campaign guides.
 *
 * The February 2026 bodies carried unsourced market averages, a promised cost
 * curve and case values that contradict the proof canon. The reviewed bodies in
 * assets/content/blog/ replace them once, and only while fingerprints of the
 * old text are still present. Afterwards the posts are editor-owned again.
 * WordPress keeps the previous body as a revision.
 *
 * Seit 28.12.2026 uebernimmt hu_refresh_b2b_campaign_guide_body() je Ratgeber
 * einmalig die mit Studien ueberarbeitete Fassung (Meta Ads am 28.12.,
 * Owned Leads am 29.12.2026), und nur, solange der Beitrag noch der Fassung
 * vom 24.12.2026 entspricht. Titel, Vorspann und SEO-Felder bleiben.
 * hu_correct_b2b_campaign_guide() berichtigt seit 30.12.2026 einmalig einzelne
 * Saetze im gespeicherten Beitrag, auch wenn er im Editor geaendert wurde.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editorial identity and legacy fingerprints per guide.
 *
 * @return array<string, array<string, mixed>>
 */
function hu_b2b_campaign_guides() : array {
	return [
		'meta-ads-fuer-b2b'          => [
			'title'        => 'Meta Ads für B2B: Fünf Kampagnenstrukturen und wann sie passen',
			'excerpt'      => 'Welche Kampagne auf Facebook und Instagram passt zu Ihrem Angebot? Fünf Strukturen im Vergleich, jeweils mit dem Kriterium, an dem Sie den Erfolg messen.',
			'seo_title'    => 'Meta Ads für B2B: 5 Kampagnenstrukturen im Vergleich',
			'fingerprints' => [ 'Spray-and-Pray', 'Vanity Metrics' ],
		],
		'owned-leads-statt-ad-miete' => [
			'title'        => 'Owned Leads statt Ad-Miete: Was Ihnen nach der Kampagne gehört',
			'excerpt'      => 'Die Kampagne endet oder die Agentur wechselt. Welche Konten, Kontakte und Seiten bleiben bei Ihnen? Mit Prüftabelle und Checkliste für die Übergabe.',
			'seo_title'    => 'Owned Leads: Was nach der Kampagne Ihnen gehört',
			'fingerprints' => [ 'Compound Returns', 'Ad-Blindheit' ],
		],
	];
}

/**
 * Read one reviewed article body from the theme.
 *
 * @param string $slug Post slug.
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_b2b_campaign_guide_source( string $slug ) : string {
	$path = get_stylesheet_directory() . '/assets/content/blog/' . $slug . '.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $path ) ) );

	return false !== strpos( $content, '[/hu_quellen]' ) ? $content : '';
}

/**
 * Whether stored content is still the known legacy body.
 *
 * @param string             $content      Stored post content.
 * @param array<int, string> $fingerprints Phrases that must all be present.
 * @return bool
 */
function hu_b2b_campaign_guide_is_legacy( string $content, array $fingerprints ) : bool {
	foreach ( $fingerprints as $fingerprint ) {
		if ( false === strpos( $content, $fingerprint ) ) {
			return false;
		}
	}

	return [] !== $fingerprints;
}

/**
 * Replace each legacy guide once with its reviewed body.
 *
 * @return void
 */
function hu_maybe_refresh_b2b_campaign_guides() : void {
	$option_key = 'hu_b2b_campaign_guides_refreshed_2026_12';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	foreach ( hu_b2b_campaign_guides() as $slug => $guide ) {
		$post_id = hu_article_content_hygiene_find_post_id( $slug );

		// Missing or already edited by hand: leave the post alone.
		if ( $post_id <= 0 || ! hu_b2b_campaign_guide_is_legacy( (string) get_post_field( 'post_content', $post_id, 'raw' ), $guide['fingerprints'] ) ) {
			continue;
		}

		$content = hu_b2b_campaign_guide_source( $slug );
		if ( '' === $content ) {
			return;
		}

		$result = wp_update_post(
			wp_slash(
				[
					'ID'           => $post_id,
					'post_title'   => $guide['title'],
					'post_excerpt' => $guide['excerpt'],
					'post_content' => $content,
					'meta_input'   => [
						'seo_title'  => $guide['seo_title'],
						'_seo_title' => 'field_seo_title',
					],
				]
			),
			true
		);

		if ( is_wp_error( $result ) || ! $result ) {
			error_log( '[HU B2B-Ratgeber] Aktualisierung fehlgeschlagen: ' . $slug );
			return;
		}
	}

	update_option( $option_key, '1', false );
}
add_action( 'init', 'hu_maybe_refresh_b2b_campaign_guides', 45 );

/**
 * Reviewed bodies that replace the guides rolled out on 24.12.2026 once.
 *
 * `marker` steht nur in der neuen Fassung. `previous` ist der Fingerabdruck
 * der abgeloesten Fassung (Text ohne Markup und Leerraum). `phrases` erkennen
 * sie zusammen mit dem Aenderungsdatum, wenn seither niemand gespeichert hat.
 *
 * @return array<string, array<string, mixed>>
 */
function hu_b2b_campaign_guide_updates() : array {
	return [
		'meta-ads-fuer-b2b'          => [
			'option'   => 'hu_meta_ads_guide_version',
			'version'  => '2026-12-28-1',
			'marker'   => 'gordon_2026_experiments',
			'previous' => 'd21786f06b204ffe1a2aca82b2fdab5ba09a9bd9550ae0806840b4302e6c5585',
			'modified' => '2026-12-24 17:27:46',
			'phrases'  => [ 'rund 50 Optimierungsereignisse je Anzeigengruppe', '<h3>Brauche ich die Conversions API?</h3>' ],
		],
		'owned-leads-statt-ad-miete' => [
			'option'   => 'hu_owned_leads_guide_version',
			'version'  => '2026-12-29-1',
			'marker'   => 'beknazarova_2026_brands',
			'previous' => '88c08f5558c84a831bb24a0e17db02cd42e25f01378c37b21360f957c403ca8f',
			'modified' => '2026-12-24 17:27:46',
			'phrases'  => [ 'Die dritte Frage steht in keinem Kampagnenbericht', '<h3>Wem gehören die Leads nach einem Agenturwechsel?</h3>' ],
		],
	];
}

/**
 * Whether stored content is still the body rolled out on 24.12.2026.
 *
 * @param string $slug         Post slug.
 * @param string $content      Raw post content.
 * @param string $modified_gmt Stored post_modified_gmt.
 * @return bool
 */
function hu_b2b_campaign_guide_is_previous_body( string $slug, string $content, string $modified_gmt ) : bool {
	$update = hu_b2b_campaign_guide_updates()[ $slug ] ?? null;

	if ( null === $update ) {
		return false;
	}

	if ( function_exists( 'hu_ratgeber_fingerprint' ) && $update['previous'] === hu_ratgeber_fingerprint( $content ) ) {
		return true;
	}

	if ( $update['modified'] !== $modified_gmt ) {
		return false;
	}

	foreach ( $update['phrases'] as $phrase ) {
		if ( false === strpos( $content, $phrase ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Replace one guide of 24.12.2026 once with its reviewed body.
 *
 * Die Option wird auch gesetzt, wenn der Beitrag im Editor geaendert wurde:
 * Dieser Zustand aendert sich nicht von selbst. Fehlt der Beitrag oder ist die
 * Quelle unvollstaendig (etwa waehrend eines Deploys), bleibt die Option offen
 * und der naechste Aufruf versucht es erneut. Titel und Vorspann bleiben.
 *
 * @param string $slug Post slug.
 * @return void
 */
function hu_refresh_b2b_campaign_guide_body( string $slug ) : void {
	$update = hu_b2b_campaign_guide_updates()[ $slug ] ?? null;

	if ( null === $update || (string) get_option( $update['option'], '' ) === $update['version'] ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( $slug );
	$source  = hu_b2b_campaign_guide_source( $slug );

	// Waehrend eines Deploys kann neues PHP kurz auf die alte oder eine halbe
	// Quelldatei treffen. Dann nichts schreiben und die Option offen lassen.
	// Beide Fassungen enden mit zwei Quellenlisten.
	if ( $post_id <= 0 || false === strpos( $source, $update['marker'] ) || ! str_ends_with( $source, '[/hu_quellen]' ) || 2 !== substr_count( $source, '[/hu_quellen]' ) ) {
		return;
	}

	$stored = (string) get_post_field( 'post_content', $post_id, 'raw' );

	// Schon die neue Fassung, etwa nach der ersten Erneuerung auf einer frischen Installation.
	if ( false !== strpos( $stored, $update['marker'] ) ) {
		update_option( $update['option'], $update['version'], false );
		return;
	}

	if ( ! hu_b2b_campaign_guide_is_previous_body( $slug, $stored, (string) get_post_field( 'post_modified_gmt', $post_id, 'raw' ) ) ) {
		error_log( '[HU B2B-Ratgeber] Im Editor geändert, nicht ersetzt: ' . $slug ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- einmaliger Hinweis fuer den Betrieb.
		update_option( $update['option'], $update['version'], false );
		return;
	}

	$result = wp_update_post( wp_slash( [ 'ID' => $post_id, 'post_content' => $source ] ), true );

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	update_option( $update['option'], $update['version'], false );
}

/**
 * Run the one-time body replacement for every guide that has one.
 *
 * @return void
 */
function hu_maybe_refresh_b2b_campaign_guide_bodies() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	foreach ( array_keys( hu_b2b_campaign_guide_updates() ) as $slug ) {
		hu_refresh_b2b_campaign_guide_body( $slug );
	}
}
add_action( 'init', 'hu_maybe_refresh_b2b_campaign_guide_bodies', 46 );

/**
 * Sentence corrections of 30.12.2026 for the stored guides, old => new.
 *
 * @return array<string, array<string, mixed>>
 */
function hu_b2b_campaign_guide_corrections() : array {
	return [
		'meta-ads-fuer-b2b'          => [
			'option'  => 'hu_meta_ads_guide_correction',
			'version' => '2026-12-30-1',
			'pairs'   => [
				'zusätzliche Anfragen gegenüber einem Zeitraum ohne diese Kampagne'
					=> 'zusätzliche Anfragen gegenüber einer gleichzeitigen, zufällig gebildeten Gruppe ohne diese Kampagne',
				'Dass Meta die Adressen verschlüsselt abgleicht, macht den Vorgang noch nicht zulässig. Der Bayerische Verwaltungsgerichtshof hat 2018 entschieden, dass ein solcher Upload die vorherige Einwilligung der Betroffenen braucht. Klären Sie das mit Ihrem Datenschutzbeauftragten, bevor Sie eine Liste exportieren.'
					=> 'Die Kontaktdaten werden dabei vor der Übertragung gehasht, also in feste Zeichenketten umgewandelt. Meta kann sie trotzdem Nutzerkonten zuordnen, der Datenschutz gilt also weiter. 2018 bestätigte der Bayerische Verwaltungsgerichtshof im Eilverfahren eine Anordnung gegen einen Online-Shop: Ohne vorherige Einwilligung war der Abgleich dort unzulässig. Klären Sie vor dem Export mit Ihrem Datenschutzbeauftragten, auf welcher Rechtsgrundlage Ihr Abgleich laufen soll und ob die nötigen Einwilligungen vorliegen.',
			],
		],
		'owned-leads-statt-ad-miete' => [
			'option'  => 'hu_owned_leads_guide_correction',
			'version' => '2026-12-30-1',
			'pairs'   => [
				'[hu_markt key="beknazarova_2026_experiments"] Feldversuche).'
					=> '[hu_markt key="beknazarova_2026_experiments"] Feldversuche). Zu dieser Arbeit erschien im Dezember 2026 eine Berichtigung, deren Inhalt ich noch nicht prüfen konnte.',
				'Welcher Fall auf Sie zutrifft, zeigt nur ein eigener Versuch. Pausieren Sie die Anzeigen auf Ihren Firmennamen für einige Wochen.'
					=> 'Welcher Fall auf Sie zutrifft, sagt Ihnen keine fremde Studie. Einen Hinweis gibt ein eigener Versuch: Pausieren Sie die Anzeigen auf Ihren Firmennamen für einige Wochen.',
				'etwa so stark steigen, wie die bezahlten wegfallen. Die Zahl der Anfragen'
					=> 'etwa so stark steigen, wie die bezahlten wegfallen. Ein Beweis ist das nicht: Die Nachfrage kann sich im selben Zeitraum aus anderen Gründen ändern, und sehr seltene Suchanfragen zeigt die Search Console nicht an. Die Zahl der Anfragen',
			],
		],
	];
}

/**
 * Correct single sentences in one stored guide once.
 *
 * Alles ausserhalb der Paare bleibt, wie es im Editor steht. Fehlt der Beitrag
 * oder scheitert das Schreiben, bleibt die Option offen.
 *
 * @param string $slug Post slug.
 * @return void
 */
function hu_correct_b2b_campaign_guide( string $slug ) : void {
	$correction = hu_b2b_campaign_guide_corrections()[ $slug ] ?? null;

	if ( null === $correction || (string) get_option( $correction['option'], '' ) === $correction['version'] ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( $slug );
	if ( $post_id <= 0 ) {
		return;
	}

	$stored  = (string) get_post_field( 'post_content', $post_id, 'raw' );
	$content = $stored;

	foreach ( $correction['pairs'] as $old => $new ) {
		// Zuerst den neuen Text pruefen: Er kann den alten als Anfang enthalten.
		if ( false !== strpos( $content, $new ) ) {
			continue;
		}

		if ( 1 !== substr_count( $content, $old ) ) {
			error_log( '[HU B2B-Ratgeber] Satz nicht eindeutig gefunden, nicht korrigiert: ' . $slug . ': ' . mb_substr( $old, 0, 60 ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- einmaliger Hinweis fuer den Betrieb.
			continue;
		}

		$content = str_replace( $old, $new, $content );
	}

	if ( $content !== $stored ) {
		$result = wp_update_post( wp_slash( [ 'ID' => $post_id, 'post_content' => $content ] ), true );

		if ( is_wp_error( $result ) || ! $result ) {
			return;
		}
	}

	update_option( $correction['option'], $correction['version'], false );
}

/**
 * Run the one-time sentence corrections, after the body replacements.
 *
 * @return void
 */
function hu_maybe_correct_b2b_campaign_guides() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	foreach ( array_keys( hu_b2b_campaign_guide_corrections() ) as $slug ) {
		hu_correct_b2b_campaign_guide( $slug );
	}
}
add_action( 'init', 'hu_maybe_correct_b2b_campaign_guides', 47 );

/**
 * Give the server-side tracking guide a written lead.
 *
 * Without an excerpt the reader header shows the first words of the body,
 * including its first heading, cut off mid-sentence. An excerpt written in
 * the editor is never replaced.
 *
 * @return void
 */
function hu_maybe_set_tracking_guide_excerpt() : void {
	$option_key = 'hu_tracking_guide_excerpt_2026_12';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'server-side-tracking-gtm' );
	if ( $post_id <= 0 ) {
		return;
	}

	if ( '' === trim( (string) get_post_field( 'post_excerpt', $post_id, 'raw' ) ) ) {
		$result = wp_update_post(
			wp_slash(
				[
					'ID'           => $post_id,
					'post_excerpt' => 'Browser, Einwilligung und Werbenetzwerke zählen dieselbe Anfrage oft unterschiedlich. Der Beitrag erklärt, was ein eigener Tagging-Server daran ändert und was nicht.',
				]
			),
			true
		);
		if ( is_wp_error( $result ) || ! $result ) {
			return;
		}
	}

	update_option( $option_key, '1', false );
}
add_action( 'init', 'hu_maybe_set_tracking_guide_excerpt', 45 );
