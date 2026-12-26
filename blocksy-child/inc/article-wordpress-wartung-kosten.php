<?php
/**
 * Fachartikel: Was WordPress-Wartung kostet und was es kostet, wenn sie fehlt.
 *
 * Seeds the reviewed article once into WordPress and leaves it editor-owned
 * after the seed. Other posts are never touched. Muster: inc/article-website-relaunch.php.
 * Der Artikel ist Zubringer für /wordpress-wartung/ und trägt den Rechner
 * [hu_wartung_rechner] aus inc/wartung-rechner.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable slug of the article.
 *
 * @return string
 */
function hu_wartung_kosten_article_slug() : string {
	return 'wordpress-wartung-kosten';
}

/**
 * Find the article by slug across public and editor statuses.
 *
 * @return int
 */
function hu_find_wartung_kosten_article_id() : int {
	if ( function_exists( 'hu_blog_pillar_find_post_id_by_slug' ) ) {
		return (int) hu_blog_pillar_find_post_id_by_slug( hu_wartung_kosten_article_slug() );
	}

	$posts = get_posts(
		[
			'name'                   => hu_wartung_kosten_article_slug(),
			'post_type'              => 'post',
			'post_status'            => [ 'publish', 'draft', 'pending', 'future', 'private' ],
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);

	return ! empty( $posts ) ? (int) $posts[0] : 0;
}

/**
 * Resolve the "WordPress & technisches SEO" dossier term.
 *
 * @return int Term ID or 0.
 */
function hu_wartung_kosten_category_id() : int {
	if ( function_exists( 'hu_get_positioned_blog_dossier_taxonomy' ) && function_exists( 'hu_ensure_positioned_blog_dossier_term' ) ) {
		$canonical = hu_get_positioned_blog_dossier_taxonomy();

		if ( ! empty( $canonical['wordpress-performance'] ) ) {
			return hu_ensure_positioned_blog_dossier_term( 'wordpress-performance', $canonical['wordpress-performance'], false );
		}
	}

	$term = get_term_by( 'slug', 'wordpress-performance', 'category' );

	return $term instanceof WP_Term ? (int) $term->term_id : 0;
}

/**
 * Read the reviewed article body from the theme.
 *
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_wartung_kosten_article_source() : string {
	$source_path = get_stylesheet_directory() . '/assets/content/blog/wordpress-wartung-kosten.html';

	if ( ! is_readable( $source_path ) ) {
		return '';
	}

	$content = file_get_contents( $source_path );

	if ( false === $content ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', $content ) );

	if ( '' === $content || false === strpos( $content, '[hu_wartung_rechner]' ) || false === strpos( $content, '[hu_abschluss' ) || false === strpos( $content, '[hu_quellen]' ) ) {
		return '';
	}

	return $content;
}

/**
 * Editorial identity shared by the initial seed and the targeted update.
 *
 * @return array<string, mixed>
 */
function hu_wartung_kosten_editorial_post_data() : array {
	return [
		'post_title'   => 'WordPress-Wartung Kosten: Was sie kostet und was ein stiller Ausfall kostet',
		'post_excerpt' => 'Marktpreise für WordPress-Wartung, die Leistungsstufen im Vergleich und woran sich seriöse Wartungsverträge unterscheiden, mit Fokus auf funktionierende Kontaktformulare und Tracking nach jedem Update.',
		'meta_input'   => [
			'seo_title'        => 'WordPress-Wartung Kosten: Preise, Stufen & Ausfallrisiko',
			'_seo_title'       => 'field_seo_title',
			'seo_description'  => 'Was kostet WordPress-Wartung pro Monat? Vier Leistungsstufen, Vertrags-Warnsignale und was ein unbemerkter Formularausfall kostet. Mit eigenem Rechner.',
			'_seo_description' => 'field_seo_description',
		],
	];
}

/**
 * Seed the reviewed article once per managed content version.
 *
 * Existing editor-owned content at the same slug is never overwritten.
 *
 * @return void
 */
function hu_maybe_seed_wartung_kosten_article() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = '2026-10-26-wartung-kosten-v1';
	$option_key = 'hu_wartung_kosten_article_version';

	if ( (string) get_option( $option_key, '' ) === $version ) {
		return;
	}

	$existing_id = hu_find_wartung_kosten_article_id();

	if ( $existing_id > 0 ) {
		$is_managed = '1' === (string) get_post_meta( $existing_id, '_hu_wartung_kosten_seeded', true );

		if ( ! $is_managed || $version === (string) get_post_meta( $existing_id, '_hu_wartung_kosten_seed_version', true ) ) {
			update_option( $option_key, $version, false );
			return;
		}
	}

	$content     = hu_wartung_kosten_article_source();
	$category_id = hu_wartung_kosten_category_id();

	if ( '' === $content || $category_id <= 0 ) {
		return;
	}

	$post_data = hu_wartung_kosten_editorial_post_data() + [
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'post_name'      => hu_wartung_kosten_article_slug(),
		'post_content'   => $content,
		'post_author'    => function_exists( 'hu_blog_pillar_seed_author_id' ) ? hu_blog_pillar_seed_author_id() : 1,
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	];
	// Set before save_post so the FAQ cache sees the seed's own questions.
	$post_data['meta_input']['enable_faq_schema'] = '1';
	$post_data['meta_input']['_enable_faq_schema'] = 'field_enable_faq_schema';

	if ( $existing_id > 0 ) {
		$post_data['ID'] = $existing_id;
		$result          = wp_update_post( wp_slash( $post_data ), true );
	} else {
		$result = wp_insert_post( wp_slash( $post_data ), true );
	}

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	$post_id = (int) $result;

	wp_set_post_terms( $post_id, [ $category_id ], 'category', false );
	wp_set_post_terms(
		$post_id,
		[
			'WordPress-Wartung',
			'Wartungsvertrag',
			'Kontaktformular',
			'Conversion-Tracking',
		],
		'post_tag',
		false
	);

	$image_id = function_exists( 'hu_blog_pillar_ensure_featured_image' )
		? (int) hu_blog_pillar_ensure_featured_image(
			$post_id,
			'assets/img/blog/wordpress-wartung-kosten-hero-butter.png',
			$post_data['post_title'],
			'Titelbild: ein Monatstest mit vier grünen Prüfpunkten für Updates, Backup und Erreichbarkeit, darunter zwei rote: Die Anfrage kommt nicht im Postfach an und wird nicht gezählt.'
		)
		: 0;

	if ( $image_id > 0 ) {
		update_post_meta( $post_id, 'og_image', $image_id );
		update_post_meta( $post_id, '_og_image', 'field_og_image' );
	}

	if ( function_exists( 'hu_update_post_faq_schema_cache' ) ) {
		$post = get_post( $post_id );

		if ( $post instanceof WP_Post ) {
			hu_update_post_faq_schema_cache( $post_id, $post );
		}
	}

	update_post_meta( $post_id, '_hu_wartung_kosten_seeded', '1' );
	update_post_meta( $post_id, '_hu_wartung_kosten_seed_version', $version );
	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_seed_wartung_kosten_article', 33 );

/**
 * Update only the reviewed passages in the stored editor copy.
 *
 * @param string $content Raw post content.
 * @return string
 */
function hu_migrate_wartung_kosten_passages( string $content ) : string {
	$content = strtr(
		$content,
		[
			'Was kostet WordPress-Wartung?</h2>' => 'Was kostet WordPress-Wartung im Monat?</h2>',
			'Was gehört zu einer WordPress-Wartung?</h2>' => 'Was im Preis einer WordPress-Wartung stecken muss</h2>',
			'Worauf achten Sie bei einem WordPress-Wartungsvertrag?</h2>' => 'WordPress-Wartungsvertrag: Sechs Stellen, die den Preis erklären</h2>',
			'darüber, bei mir [hu_price key="maintenance_price"] netto</td>' => 'darüber, bei mir <a href="/wordpress-wartung/">WordPress-Wartung</a> für [hu_price key="maintenance_price"] netto</td>',
			'Shops wegen des Kassentests noch einmal mehr.</p>' => 'Shops wegen des Kassentests noch einmal mehr. Den Umfang und Preis meiner <a href="/wordpress-wartung/">WordPress-Wartung mit Anfrage-Test</a> finden Sie auf der Leistungsseite.</p>',
		]
	);

	$content = preg_replace_callback(
		'~\[hu_kurz\](.*?)\[/hu_kurz\]~s',
		static function ( $match ) {
			$lead = '<li>Wer ein konkretes Angebot statt einer Marktübersicht sucht: Umfang und Preis meiner <a href="/wordpress-wartung/">WordPress-Wartung mit monatlichem Anfrage-Test</a> stehen auf der Leistungsseite.</li>';
			if ( str_contains( $match[1], '/wordpress-wartung/' ) ) {
				return $match[0];
			}

			$updated = str_replace( '<li>Teuer wird der Ausfall, den niemand sieht.', $lead . "\n" . '<li>Teuer wird der Ausfall, den niemand sieht.', $match[0], $count );
			return $count ? $updated : str_replace( '</ol>', $lead . "\n</ol>", $match[0] );
		},
		$content,
		1
	) ?? $content;

	return preg_replace(
		'~<p>\s*Ein Beispiel mit vorsichtigen Werten:[^<]*</p>~u',
		'<p>Die Rechnung dahinter: entgangene Anfragen im unbemerkten Zeitraum mal Abschlussquote mal Deckungsbeitrag je Auftrag. Rechnen Sie mit dem Deckungsbeitrag nach Material und Fremdleistung, nicht mit dem Umsatz. Dann sehen Sie, ob sich eine Wartung für [hu_price key="maintenance_price"] netto im Monat gegen einen einzigen stillen Ausfall rechnet.</p>',
		$content,
		1
	) ?? $content;
}

/** Apply the brief to the existing article with the normal WordPress revision hooks. */
function hu_maybe_migrate_wartung_kosten_article() : void {
	$option = 'hu_wartung_kosten_intent_2026_12';
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option ) ) {
		return;
	}

	$id = hu_find_wartung_kosten_article_id();
	if ( ! $id ) {
		return;
	}

	global $wpdb;
	$db_name = defined( 'DB_NAME' ) ? (string) DB_NAME : '';
	$lock    = 'hu_wartung_kosten_' . md5( $db_name . '|' . $wpdb->options );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
		return;
	}

	try {
		$before = (string) get_post_field( 'post_content', $id, 'raw' );
		$after  = hu_migrate_wartung_kosten_passages( $before );
		$update = hu_wartung_kosten_editorial_post_data();

		if ( $after !== $before ) {
			$update['post_content'] = $after;
		}

		foreach ( [ 'post_title', 'post_excerpt' ] as $field ) {
			if ( $update[ $field ] === get_post_field( $field, $id, 'raw' ) ) {
				unset( $update[ $field ] );
			}
		}
		foreach ( $update['meta_input'] as $key => $value ) {
			if ( $value === get_post_meta( $id, $key, true ) ) {
				unset( $update['meta_input'][ $key ] );
			}
		}
		if ( empty( $update['meta_input'] ) ) {
			unset( $update['meta_input'] );
		}

		if ( $update ) {
			$result = wp_update_post( wp_slash( [ 'ID' => $id ] + $update ), true );
			if ( is_wp_error( $result ) || ! $result ) {
				error_log( '[HU Wartungskosten] Aktualisierung fehlgeschlagen: wordpress-wartung-kosten' );
				return;
			}
		}

		update_option( $option, '1', false );
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
}
add_action( 'init', 'hu_maybe_migrate_wartung_kosten_article', 45 );
