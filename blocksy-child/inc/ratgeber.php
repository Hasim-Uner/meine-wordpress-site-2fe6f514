<?php
/**
 * Ratgeber mit Werkzeug: vier Fachartikel, aus denen man etwas mitnimmt.
 *
 * Diese Artikel bekommen einen Kopf mit Bild und kurzer Bewegung, je ein
 * Werkzeug zum Selbstbenutzen ([hu_werkzeug]) und keinen Angebotskasten vor
 * dem Text. Der Weg zum Kontakt steht am Ende als Abschluss-Tafel
 * ([hu_abschluss]) und leise unter dem Ergebnis des Werkzeugs.
 *
 * CSS und JS laden nur auf den Slugs aus hu_ratgeber_registry(). Andere
 * Beitraege, auch solche mit denselben Artikel-Bausteinen, bleiben unberuehrt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editorial identity, artwork and source fingerprint per article.
 *
 * `vorher` nennt den Fingerabdruck der zuletzt veroeffentlichten Fassung (oder
 * mehrere), siehe hu_ratgeber_fingerprint(). Nur ein solcher Stand wird ersetzt.
 * Fuer eine neue Fassung den bisherigen Stand ergaenzen und den Optionsnamen in
 * hu_maybe_refresh_ratgeber() weiterzaehlen.
 *
 * @return array<string, array<string, string|array<int, string>>>
 */
function hu_ratgeber_registry() : array {
	return [
		'agentic-coding'               => [
			'motiv'           => 'agentic-coding-schlussstein-butter',
			'alt'             => 'Ein Steinbogen, in den zuletzt ein butterfarbener Schlussstein gesetzt wird.',
			'title'           => 'Agentic Coding: Was es ist und wo der Mensch entscheidet',
			'excerpt'         => 'Ein Coding-Agent schreibt Code, testet ihn und bessert nach. Was Sie davon haben, wo es schiefgeht und wie Sie einen Auftrag schreiben, den man abnehmen kann.',
			'seo_title'       => 'Agentic Coding: Bedeutung, Beispiel, Vibe-Coding-Vergleich',
			'seo_description' => 'Was Agentic Coding ist, was es von Vibe Coding unterscheidet und was die Studien wirklich zeigen. Mit Vorlage für den eigenen Auftrag zum Kopieren.',
			'vorher'          => [
				'c3cc42d2053027b8749e7006c4e949fa1f094748b24d8e4e169d1869d451d965',
				'c1234f896f8670737416f1ef0b61bb23762af244b3f34972a0aeeaca6468ca2f',
			],
		],
		'website-relaunch'             => [
			'motiv'           => 'website-relaunch-tragende-steine-butter',
			'alt'             => 'Ein Turm aus hellen Steinen mit einigen butterfarbenen, tragenden Steinen. Ein heller Stein wird herausgezogen, der Turm bleibt stehen.',
			'title'           => 'Website-Relaunch im B2B: Planung, SEO-Absicherung und Checkliste',
			'excerpt'         => 'Welche Seiten tragen, welche dürfen weg? So planen Sie den Relaunch, ohne Anfragen und Rankings zu verlieren. Mit Rechner und Checkliste für den Livegang.',
			'seo_title'       => 'Website-Relaunch planen: SEO, Checkliste & Kosten für B2B',
			'seo_description' => 'Website-Relaunch ohne Ranking- und Anfrageverlust: URL-Inventar, 301-Weiterleitungen, Rechner und Livegang-Checkliste zum Kopieren. Plus Kosten.',
			'vorher'          => [
				'343cc7c5fc9a395ab02b1f7d34d9b77240daae76ba7824076799f4e38a5a1898',
				'6d475e745b74fe93748de16b78e51ebfbda9a7f772676cb58e78b0e1410bcf09',
			],
		],
		'wordpress-projekte-auslagern' => [
			'motiv'           => 'wordpress-projekte-auslagern-passstueck-butter',
			'alt'             => 'Eine Platte mit neun Feldern. Eine butterfarbene Kachel gleitet passgenau in das letzte freie Feld.',
			'title'           => 'WordPress-Projekte auslagern: Was Ihre Agentur vorher klären sollte',
			'excerpt'         => 'Auslagern spart nur dann Zeit, wenn die Aufgabe passt. Mit Rechner, Ticketvorlage und Checkliste für Agenturen, die WordPress-Arbeit abgeben wollen.',
			'seo_title'       => 'WordPress-Projekte auslagern: Leitfaden für Agenturen',
			'seo_description' => 'Wann sich Auslagern für Agenturen lohnt, was ins Ticket gehört und wer was abnimmt. Mit Kostenrechner, Ticketvorlage und Checkliste zum Kopieren.',
			'vorher'          => [
				'fce7a686d49343f06d9b2b35f93e1e462b0747e438a8fccda0457060d1b6b74f',
				'3af2514784ffc7561badbcaf3e6ee0a83eb04af0d0c85c07289ee2d2e90a0aa5',
				'99770384656804131c45720ab8b2a97299d91f8914c919f3ac22ca75e3259a23',
			],
		],
		'wordpress-seo-keine-anfragen' => [
			'motiv'           => 'website-keine-anfragen-rinne-butter',
			'alt'             => 'Butterfarbene Kugeln rollen durch eine unterbrochene Rinne. Die meisten fallen durch die Lücken, nur eine erreicht die Schale am Ende.',
			'title'           => 'Website bringt keine Anfragen? So finden Sie die undichte Stelle',
			'excerpt'         => 'Besucher kommen, das Postfach bleibt leer. Sieben Lecks, ein Selbsttest und zehn Fragen, mit denen Sie Ihre Website heute selbst prüfen.',
			'seo_title'       => 'Website bringt keine Anfragen? 7 Gründe und ein Selbsttest',
			'seo_description' => 'Ihre Website hat Besucher, aber keine Anfragen? Finden Sie mit sieben Fragen die Stelle, an der es hakt, und prüfen Sie das Wichtigste gleich selbst.',
			'vorher'          => [
				'211216796dbd70712073c6658040854a2ac944517e0cee9686a2ba104a08c230',
				'd76aa43536e7ce97bcbae96e08d5b733a3d000cf4becc5de2264973d3adf1855',
				'a498cbefbd877144f99f5cabea2d05db345873beafc3b4d826943c1466f0176c',
			],
		],
	];
}

/**
 * Return the registry entry of one article.
 *
 * @param string $slug Post slug.
 * @return array<string, string|array<int, string>>|null
 */
function hu_ratgeber( string $slug ) : ?array {
	return hu_ratgeber_registry()[ $slug ] ?? null;
}

/**
 * Whether the current request is one of the four articles.
 *
 * @return bool
 */
function hu_is_ratgeber_request() : bool {
	return is_singular( 'post' )
		&& null !== hu_ratgeber( (string) get_post_field( 'post_name', get_queried_object_id() ) );
}

/**
 * Load styles and behaviour after the building blocks (105).
 *
 * @return void
 */
function hu_enqueue_ratgeber_assets() : void {
	if ( ! hu_is_ratgeber_request() ) {
		return;
	}

	hu_enqueue_css( 'hu-ratgeber-css', 'ratgeber.css', [ 'nexus-single-reader-unified-css', 'hu-editorial-bausteine-css' ] );
	hu_enqueue_js( 'hu-ratgeber-js', 'ratgeber.js' );
}
add_action( 'wp_enqueue_scripts', 'hu_enqueue_ratgeber_assets', 110 );

/**
 * Print the hero artwork: a still image, plus the address of its short clip.
 *
 * Das Standbild ist das erste Bild des Clips. ratgeber.js laedt den Clip erst
 * nach dem Seitenaufbau und nur, wenn weder Datensparen noch reduzierte
 * Bewegung gewuenscht ist.
 *
 * @param array<string, string|array<int, string>> $ratgeber Registry entry.
 * @return void
 */
function hu_ratgeber_hero( array $ratgeber ) : void {
	$bild = get_stylesheet_directory_uri() . '/assets/img/blog/ratgeber/' . $ratgeber['motiv'];
	$clip = get_stylesheet_directory_uri() . '/assets/video/blog/' . $ratgeber['motiv'] . '.mp4';
	?>
	<figure class="hu-ratgeber-hero" data-track-section="article_cover" data-hu-film="<?php echo esc_url( $clip ); ?>">
		<img src="<?php echo esc_url( $bild . '-960.webp' ); ?>"
			srcset="<?php echo esc_url( $bild . '-640.webp' ); ?> 640w, <?php echo esc_url( $bild . '-960.webp' ); ?> 960w"
			sizes="(max-width: 980px) calc(100vw - 2.2rem), 480px"
			width="960" height="840" alt="<?php echo esc_attr( $ratgeber['alt'] ); ?>"
			loading="eager" fetchpriority="high" decoding="async">
	</figure>
	<?php
}

/**
 * [hu_werkzeug id="…"] — Werkzeug aus template-parts/editorial/werkzeug-{id}.php.
 *
 * Alle Werkzeuge rechnen im Browser. Nichts wird gespeichert oder gesendet.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function hu_werkzeug_shortcode( $atts ) : string {
	$atts = shortcode_atts( [ 'id' => '' ], $atts, 'hu_werkzeug' );
	$id   = sanitize_key( (string) $atts['id'] );

	return hu_editorial_bausteine_skip_faq(
		hu_editorial_bausteine_partial( 'werkzeug', $id, [ 'dom_id' => hu_editorial_bausteine_dom_id( 'werkzeug', $id ) ] )
	);
}
add_shortcode( 'hu_werkzeug', 'hu_werkzeug_shortcode' );

/**
 * Quiet contact line below a tool result.
 *
 * @param string $satz   Sentence before the link.
 * @param string $label  Link label.
 * @param string $url    Target.
 * @param string $action Tracking action.
 * @return void
 */
function hu_werkzeug_kontakt( string $satz, string $label, string $url, string $action ) : void {
	printf(
		'<p class="hu-werkzeug__kontakt">%1$s <a href="%2$s" data-track-action="%3$s" data-track-category="lead_gen" data-track-section="werkzeug">%4$s</a></p>',
		esc_html( $satz ),
		esc_url( $url ),
		esc_attr( $action ),
		esc_html( $label )
	);
}

/**
 * Fingerprint of article text that ignores markup and whitespace.
 *
 * @param string $content Raw post content.
 * @return string
 */
function hu_ratgeber_fingerprint( string $content ) : string {
	$text = strip_tags( (string) preg_replace( '/<!--.*?-->/s', '', $content ) );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

	return hash( 'sha256', (string) preg_replace( '/[\s\x{00A0}]+/u', '', $text ) );
}

/**
 * Read one reviewed article body from the theme.
 *
 * @param string $slug Post slug.
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_ratgeber_source( string $slug ) : string {
	$path = get_stylesheet_directory() . '/assets/content/blog/' . $slug . '.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $path ) ) );

	return false !== strpos( $content, '[hu_werkzeug' ) && false !== strpos( $content, '[/hu_abschluss]' ) ? $content : '';
}

/**
 * Replace each known previous body once. Afterwards the posts are editor-owned.
 *
 * Wurde ein Text im Editor geaendert, passt der Fingerabdruck nicht mehr. Dann
 * bleibt der ganze Beitrag, wie er ist, und das Protokoll nennt den Slug.
 *
 * @return void
 */
function hu_maybe_refresh_ratgeber() : void {
	$option_key = 'hu_ratgeber_refreshed_2027_01_02';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	foreach ( hu_ratgeber_registry() as $slug => $ratgeber ) {
		$post_id = hu_article_content_hygiene_find_post_id( $slug );
		$content = hu_ratgeber_source( $slug );

		if ( '' === $content ) {
			// Quelle fehlt oder ist unvollstaendig, etwa mitten in einem Deploy:
			// nichts festschreiben, die naechste Anfrage prueft neu.
			return;
		}
		if ( $post_id <= 0 ) {
			continue;
		}

		$reviewed = hu_ratgeber_fingerprint( $content );
		if ( in_array( $reviewed, (array) $ratgeber['vorher'], true ) ) {
			// Waehrend eines Deploys kann neues PHP kurz auf die alte Quelldatei
			// treffen. Dann nichts festschreiben, die naechste Anfrage prueft neu.
			return;
		}

		$stored = hu_ratgeber_fingerprint( (string) get_post_field( 'post_content', $post_id, 'raw' ) );
		if ( $stored === $reviewed ) {
			continue;
		}
		if ( ! in_array( $stored, (array) $ratgeber['vorher'], true ) ) {
			error_log( '[HU Ratgeber] Im Editor geändert, nicht ersetzt: ' . $slug );
			continue;
		}

		$result = wp_update_post(
			wp_slash(
				[
					'ID'           => $post_id,
					'post_title'   => $ratgeber['title'],
					'post_excerpt' => $ratgeber['excerpt'],
					'post_content' => $content,
					'meta_input'   => [
						'seo_title'        => $ratgeber['seo_title'],
						'_seo_title'       => 'field_seo_title',
						'seo_description'  => $ratgeber['seo_description'],
						'_seo_description' => 'field_seo_description',
					],
				]
			),
			true
		);

		if ( is_wp_error( $result ) || ! $result ) {
			error_log( '[HU Ratgeber] Aktualisierung fehlgeschlagen: ' . $slug );
			return;
		}
	}

	update_option( $option_key, '1', false );
}
add_action( 'init', 'hu_maybe_refresh_ratgeber', 46 );
