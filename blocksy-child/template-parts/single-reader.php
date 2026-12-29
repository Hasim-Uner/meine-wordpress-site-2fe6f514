<?php
/**
 * Unified single-post reader.
 *
 * Every post receives the same article header, cover, context bridge, sticky
 * table of contents, reading column and closing surfaces. Provider decision
 * posts keep their calculators/checklists as content modules only.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_aroundhome_decision_request = is_single( 'aroundhome-solar-einordnung' );
$is_checkfox_decision_request   = is_single( 'checkfox-solar-waermepumpe-einordnung' );
$is_provider_decision_request   = $is_aroundhome_decision_request || $is_checkfox_decision_request;
$is_design_aesthetics_request   = is_single( 'design-ist-mehr-als-aesthetik' );

get_header();
get_template_part( 'template-parts/blog-header' );
?>

<div class="nexus-reading-progress" aria-hidden="true"></div>

<aside class="nexus-share-rail<?php echo esc_attr( $is_design_aesthetics_request ? ' nexus-share-rail--design-essay' : '' ); ?>" aria-label="<?php esc_attr_e( 'Artikel teilen', 'blocksy-child' ); ?>">
	<span class="nexus-share-rail__label"><?php esc_html_e( 'Teilen', 'blocksy-child' ); ?></span>
	<button class="nexus-share-rail__btn" type="button" data-nexus-share="linkedin" aria-label="LinkedIn">in</button>
	<button class="nexus-share-rail__btn" type="button" data-nexus-share="x" aria-label="X">X</button>
	<button class="nexus-share-rail__btn" type="button" data-nexus-share="email" aria-label="<?php esc_attr_e( 'Per E-Mail teilen', 'blocksy-child' ); ?>">@</button>
	<button class="nexus-share-rail__btn" type="button" data-nexus-share="copy" aria-label="<?php esc_attr_e( 'Link kopieren', 'blocksy-child' ); ?>">↗</button>
</aside>

<div class="site-main nexus-single-container nexus-single-container--with-blog-header nexus-single-container--editorial hu-hp<?php echo esc_attr( $is_design_aesthetics_request ? ' nexus-single-container--design-essay' : '' ); ?>">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$post_id         = get_the_ID();
		$post_slug       = (string) get_post_field( 'post_name', $post_id );
		$is_design_aesthetics = $is_design_aesthetics_request;
		$has_hero_image  = has_post_thumbnail();
		$article_summary = wp_strip_all_tags( get_the_excerpt() );
		if ( $is_design_aesthetics ) {
			$article_summary = 'Bevor wir einen Weg wählen, hat der Raum uns längst gezeigt, welche Wege wir sehen. Auf einer Website übernehmen Schrift, Kontrast und Abstand diese Aufgabe.';
		} elseif ( '' === $article_summary ) {
			$article_summary = wp_trim_words( wp_strip_all_tags( get_the_content() ), 30, '...' );
		}
		if ( $is_aroundhome_decision_request ) {
			// Quelle: Aroundhome-Partnerseite, im Artikel unter „Quellen und Stand“ verlinkt.
			$article_summary = 'Aroundhome veröffentlicht keinen Preis für Handwerker. Fachbetriebe zahlen einen Festpreis je übermittelter Anfrage. Die Höhe hängt vom angebotenen Produkt ab und ist erst im digitalen Vertragsprozess einsehbar. Eine Provision auf den Auftragsumsatz fällt nicht an. Der Preis für die Anfrage wird auch fällig, wenn daraus kein Auftrag entsteht.';
		}
		$reading_time = function_exists( 'nexus_get_reading_time' ) ? (int) nexus_get_reading_time() : 0;

		$primary_urls = function_exists( 'nexus_get_primary_public_url_map' ) ? nexus_get_primary_public_url_map() : [];
		$audit_url    = function_exists( 'nexus_get_audit_url' ) ? nexus_get_audit_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
		$energy_url   = function_exists( 'nexus_get_energy_systems_url' ) ? nexus_get_energy_systems_url() : home_url( '/solar-waermepumpen-leadgenerierung/' );
		$agentur_url  = $primary_urls['agentur'] ?? home_url( '/wordpress-agentur-hannover/' );
		$seo_url      = $primary_urls['seo'] ?? home_url( '/technisches-seo-wordpress/' );
		$tracking_url = home_url( '/server-side-tracking-b2b/' );
		$portal_url   = home_url( '/solar-leads-kaufen-alternative/#vergleich' );
		$cpl_url      = home_url( '/solar-leads-kaufen-alternative/#kosten' );

		$ratgeber              = function_exists( 'hu_ratgeber' ) ? hu_ratgeber( $post_slug ) : null;
		$is_agency_outsourcing = function_exists( 'hu_is_agency_outsourcing_article' ) && hu_is_agency_outsourcing_article();
		$is_website_relaunch   = function_exists( 'hu_is_website_relaunch_article' ) && hu_is_website_relaunch_article();
		$is_agentic_coding     = function_exists( 'hu_is_agentic_coding_article' ) && hu_is_agentic_coding_article();
		$whitelabel_route_url  = function_exists( 'nexus_get_whitelabel_page_url' ) ? nexus_get_whitelabel_page_url() : home_url( '/whitelabel-retainer/' );

		$post_categories = get_the_category();
		$post_cat_slugs  = ! empty( $post_categories ) && ! is_wp_error( $post_categories ) ? wp_list_pluck( $post_categories, 'slug' ) : [];
		$primary_cat     = ! empty( $post_categories ) && ! is_wp_error( $post_categories ) ? $post_categories[0] : null;
		$category_url    = $primary_cat instanceof WP_Term ? get_category_link( $primary_cat->term_id ) : '';
		$category_url    = is_wp_error( $category_url ) ? '' : $category_url;

		$provider_post_slugs = [
			'aroundhome-solar-einordnung',
			'checkfox-solar-waermepumpe-einordnung',
		];
		$is_provider_post = in_array( $post_slug, $provider_post_slugs, true );
		$is_solar_portal_cta = in_array( $post_slug, [ 'aroundhome-solar-einordnung', 'checkfox-solar-waermepumpe-einordnung' ], true );

		// Neutraler Standard: Der Marktcheck gehört laut CONVERSION_ROUTING.md
		// nur in den Energie-Pfad. Beiträge ohne passende Kategorie führen
		// deshalb zu den WordPress-Leistungen, nicht in den Solar-Einstieg.
		$article_context = [
			'eyebrow'         => __( 'Einordnung', 'blocksy-child' ),
			'title'           => __( 'Dieser Artikel gehört in den größeren Anfrage-Kontext.', 'blocksy-child' ),
			'text'            => __( 'Lesen Sie den Beitrag als Baustein im Zusammenspiel aus Angebot, Sichtbarkeit, Daten und Conversion.', 'blocksy-child' ),
			'primary_label'   => __( 'WordPress-Leistungen ansehen', 'blocksy-child' ),
			'primary_url'     => home_url( '/#angebote' ),
			'secondary_label' => __( 'Projekt anfragen', 'blocksy-child' ),
			'secondary_url'   => function_exists( 'hu_get_commercial_route' ) ? hu_get_commercial_route( 'project_request' ) : home_url( '/kontakt/?type=project' ),
		];

		if ( $is_provider_post ) {
			$article_context = [
				'eyebrow'         => __( 'Eigenes Angebot', 'blocksy-child' ),
				'title'           => __( 'Seriosität und wirtschaftliche Eignung sind zwei verschiedene Fragen.', 'blocksy-child' ),
				'text'            => __( 'Der Beitrag ordnet beides getrennt ein. Für Ihren Betrieb entscheidet am Ende der reale Preis pro gewonnenem Auftrag.', 'blocksy-child' ),
				'primary_label'   => __( 'Portal-Zukauf und eigenen Anfrageweg vergleichen', 'blocksy-child' ),
				'primary_url'     => $portal_url,
				'secondary_label' => __( 'Regionalen Marktcheck starten', 'blocksy-child' ),
				'secondary_url'   => $audit_url,
			];
			if ( $is_solar_portal_cta ) {
				$solar_pricing = function_exists( 'hu_pricing_canon' ) ? hu_pricing_canon() : [];
				$solar_setup_price = (int) ( $solar_pricing['entry_setup_price'] ?? 790 );
				$solar_setup_days = (int) ( $solar_pricing['entry_setup_business_days'] ?? 5 );
				$article_context['title'] = __( 'Ihre Portal-Anfragen in unter 60 Sekunden anrufen', 'blocksy-child' );
				$article_context['text'] = sprintf( '%s netto einmalig, %d Werktage, wirkt auf die Anfragen, die Sie heute schon kaufen.', function_exists( 'hu_format_eur' ) ? hu_format_eur( $solar_setup_price ) : number_format( $solar_setup_price, 0, ',', '.' ) . ' €', $solar_setup_days );
				$article_context['primary_label'] = __( 'Sofortkontakt-Setup ansehen', 'blocksy-child' );
				$article_context['primary_url'] = home_url( '/solar-waermepumpen-leadgenerierung/#sofortkontakt' );
				$article_context['secondary_label'] = __( 'Lohnt sich ein eigener Anfrageweg? Marktcheck', 'blocksy-child' );
				$article_context['secondary_url'] = $audit_url;
				// Slug-Prüfung nach der Aroundhome-Messung (bis 03.01.2027) entfernen, dann gilt die Reihenfolge für beide Beiträge.
				if ( $is_checkfox_decision_request ) {
					$article_context['primary_label'] = 'Marktcheck, ' . hu_marketcheck_price();
					$article_context['primary_url'] = $audit_url;
					$article_context['primary_track'] = 'cta_portal_to_marktcheck';
					$article_context['secondary_label'] = 'Sofortkontakt-Setup, ' . hu_format_eur( $solar_setup_price );
					$article_context['secondary_url'] = home_url( '/solar-waermepumpen-leadgenerierung/#sofortkontakt' );
					$article_context['secondary_track'] = 'cta_portal_to_sofortkontakt';
				}
			}
		} elseif ( hu_is_b2b_campaign_article( $post_slug ) ) {
			$article_context = [
				'eyebrow'         => __( 'B2B-Kampagnen', 'blocksy-child' ),
				'title'           => __( 'Welche Anzeigen bringen Ihrem Vertrieb passende Anfragen?', 'blocksy-child' ),
				'text'            => __( 'Wenn die Herkunft der Anfragen unklar ist, prüfen Sie zuerst die Messung. Steht die Zuordnung, können Sie Kampagnen und Zielseiten nach der Qualität der Anfragen beurteilen.', 'blocksy-child' ),
				'primary_label'   => __( 'Performance Marketing für B2B', 'blocksy-child' ),
				'primary_url'     => $primary_urls['performance_marketing'] ?? home_url( '/performance-marketing/' ),
				'secondary_label' => __( 'Conversion-Tracking einrichten lassen', 'blocksy-child' ),
				'secondary_url'   => hu_get_commercial_route( 'tracking_setup' ),
			];
		} elseif ( array_intersect( [ 'markteinordnung', 'owned-leads' ], $post_cat_slugs ) ) {
			$article_context = [
				'eyebrow'         => __( 'Portal-Abhängigkeit', 'blocksy-child' ),
				'title'           => __( 'Portal-Leads sind nur ein Kostenblock. Entscheidend ist der CPO.', 'blocksy-child' ),
				'text'            => __( 'Dieser Artikel gehört in die Frage, ob Nachfrage dauerhaft gemietet oder als eigenes System aufgebaut werden sollte.', 'blocksy-child' ),
				'primary_label'   => __( 'TCO-Vergleich ansehen', 'blocksy-child' ),
				'primary_url'     => $portal_url,
				'secondary_label' => __( 'Kosten pro Anfrage und Auftrag ansehen', 'blocksy-child' ),
				'secondary_url'   => $cpl_url,
			];
		} elseif ( 'server-side-tracking-kosten' === $post_slug || in_array( 'tracking', $post_cat_slugs, true ) ) {
			$article_context = [
				'eyebrow'         => __( 'Tracking & Daten', 'blocksy-child' ),
				'title'           => __( 'Brauchen Sie für die Messung einen eigenen Server?', 'blocksy-child' ),
				'text'            => __( 'Vergleichen Sie die Messung im Browser mit Server-Side Tracking. Die Pakete zeigen, wann die Anbindung an Ihr CRM dazukommt.', 'blocksy-child' ),
				'primary_label'   => __( 'Server-Side Tracking ansehen', 'blocksy-child' ),
				'primary_url'     => $tracking_url,
				'secondary_label' => __( 'Tracking-Pakete vergleichen', 'blocksy-child' ),
				'secondary_url'   => hu_get_commercial_route( 'tracking_setup' ) . '#messleiter',
			];
		} elseif ( 'wordpress-wartung-kosten' === $post_slug ) {
			$article_context = [
				'eyebrow'         => __( 'WordPress-Wartung', 'blocksy-child' ),
				'title'           => __( 'Was ist im Monatspreis enthalten?', 'blocksy-child' ),
				'text'            => __( 'Vergleichen Sie die laufende Wartung für Websites und Shops. Wenn Ihre Website bisher jemand anderes betreut, klärt der Übernahme-Check zuerst den technischen Zustand.', 'blocksy-child' ),
				'primary_label'   => __( 'Wartungsleistungen und Preise', 'blocksy-child' ),
				'primary_url'     => hu_get_commercial_route( 'maintenance' ),
				'secondary_label' => __( 'Übernahme-Check ansehen', 'blocksy-child' ),
				'secondary_url'   => hu_get_commercial_route( 'takeover' ),
			];
		} elseif ( 'b2b-landingpage-optimieren' === $post_slug ) {
			$article_context = [
				'eyebrow'         => __( 'B2B-Landingpages', 'blocksy-child' ),
				'title'           => __( 'Bestehende Seite verbessern oder neu starten?', 'blocksy-child' ),
				'text'            => __( 'Ihre Seite hat Besucher, aber kaum Anfragen? Ich prüfe, wo der Weg zum Formular schwierig wird. Für ein neues Angebot können Sie direkt eine Landingpage mit Formular planen.', 'blocksy-child' ),
				'primary_label'   => __( 'Anfrageweg analysieren lassen', 'blocksy-child' ),
				'primary_url'     => hu_get_commercial_route( 'conversion' ),
				'secondary_label' => __( 'Neue Landingpage erstellen lassen', 'blocksy-child' ),
				'secondary_url'   => hu_get_commercial_route( 'landingpage' ),
			];
		} elseif ( array_intersect( [ 'seo', 'cro', 'wordpress-performance', 'strategie', 'wordpress-growth-agentur' ], $post_cat_slugs ) ) {
			$article_context = [
				'eyebrow'         => __( 'WordPress-System', 'blocksy-child' ),
				'title'           => __( 'Einzelhebel wirken erst im verbundenen System.', 'blocksy-child' ),
				'text'            => __( 'Dieser Beitrag ordnet Technik, Sichtbarkeit, Performance oder Conversion in den gesamten Anfragepfad ein.', 'blocksy-child' ),
				'primary_label'   => __( 'WordPress-Agentur in Hannover', 'blocksy-child' ),
				'primary_url'     => $agentur_url,
				'secondary_label' => __( 'Technisches SEO ansehen', 'blocksy-child' ),
				'secondary_url'   => $seo_url,
			];
		} elseif ( array_intersect( [ 'leadgenerierung', 'solar-waermepumpen-anfrage-systeme' ], $post_cat_slugs ) ) {
			$article_context = [
				'eyebrow'         => __( 'Einordnung', 'blocksy-child' ),
				'title'           => __( 'Dieser Artikel gehört in den größeren Anfrage-Kontext.', 'blocksy-child' ),
				'text'            => __( 'Lesen Sie den Beitrag als Baustein im Zusammenspiel aus Angebot, Sichtbarkeit, Daten und Conversion.', 'blocksy-child' ),
				'primary_label'   => __( 'Anfragesystem ansehen', 'blocksy-child' ),
				'primary_url'     => $energy_url,
				'secondary_label' => __( 'Regionalen Marktcheck starten', 'blocksy-child' ),
				'secondary_url'   => $audit_url,
			];
		}

		if ( $is_agency_outsourcing ) {
			$article_context['eyebrow']         = __( 'Für Agenturen', 'blocksy-child' );
			$article_context['title']           = __( 'Welche Aufgabe möchten Sie abgeben?', 'blocksy-child' );
			$article_context['text']            = __( 'Sie behalten den Kundenkontakt. Ich übernehme die vereinbarte WordPress-Aufgabe und dokumentiere die Umsetzung für Ihr Team.', 'blocksy-child' );
			$article_context['primary_label']   = __( 'White-Label-Zusammenarbeit ansehen', 'blocksy-child' );
			$article_context['primary_url']     = $whitelabel_route_url;
			$article_context['secondary_label'] = __( 'Aufgabe für Ihr Kundenprojekt beschreiben', 'blocksy-child' );
			$article_context['secondary_url']   = add_query_arg( 'case', 'aufgabe', $whitelabel_route_url ) . '#aufgabe';
		}

		// Der konkrete Anlass geht vor der gemeinsamen Dossier-Kategorie.
		if ( 'wordpress-seo-keine-anfragen' === $post_slug ) {
			$article_context = [
				'eyebrow'         => __( 'Besucher zu Anfragen machen', 'blocksy-child' ),
				'title'           => __( 'Wo verliert Ihre Website passende Anfragen?', 'blocksy-child' ),
				'text'            => sprintf(
					/* translators: %s: Canonical analysis price including currency. */
					__( 'Die Anfragesystem-Analyse prüft Angebot, Seitenführung, Formular und die Übergabe an den Vertrieb. Für %1$s netto erhalten Sie einen schriftlichen Befund mit priorisierten nächsten Schritten. %2$s', 'blocksy-child' ),
					hu_analysis_price(),
					hu_credit_sentence( HU_ANALYSIS_PRICE )
				),
				'primary_label'   => __( 'Umfang und Preis der Analyse ansehen', 'blocksy-child' ),
				'primary_url'     => hu_get_commercial_route( 'conversion' ),
				'secondary_label' => __( 'Analyse für Ihre Website anfragen', 'blocksy-child' ),
				'secondary_url'   => hu_get_contact_intake_url( 'analysis', 'conversion' ),
			];
		}

		// Relaunch-Leser suchen keine Agentur-Seite, sondern haben ein Projekt:
		// direkt in die Projektanfrage mit vorgewähltem Thema.
		if ( $is_website_relaunch && function_exists( 'hu_get_contact_intake_url' ) ) {
			$article_context['primary_label'] = __( 'Relaunch-Projekt anfragen', 'blocksy-child' );
			$article_context['primary_url']   = hu_get_contact_intake_url( 'project', 'relaunch' );
		}

		// Agentic Coding: Leser mit eigener Website gehen in die Projektanfrage,
		// Agenturen in den White-Label-Weg (CONVERSION_ROUTING.md).
		if ( $is_agentic_coding && function_exists( 'hu_get_contact_intake_url' ) ) {
			$article_context = [
				'eyebrow'         => __( 'Mit Agenten arbeiten', 'blocksy-child' ),
				'title'           => __( 'Schneller gebaut ist noch nicht geprüft.', 'blocksy-child' ),
				'text'            => __( 'Ob Ihre Website mit Coding-Agenten weiterentwickelt wird oder klassisch: Entscheidend ist, wer Auftrag und Abnahme schreibt.', 'blocksy-child' ),
				'primary_label'   => __( 'Projekt anfragen', 'blocksy-child' ),
				'primary_url'     => hu_get_contact_intake_url( 'project', 'website' ),
				'secondary_label' => __( 'White-Label für Agenturen', 'blocksy-child' ),
				'secondary_url'   => $whitelabel_route_url,
			];
		}

		$hannover_article_links = [
			'core-web-vitals-wachstum-seo-und-roas' => [
				'paragraph_end' => 'bevor Plugins oder Hosting gewechselt werden.',
				'sentence'      => 'Liegen die Engpässe im Theme oder in den Vorlagen, kann die %s gezielt an diesen Stellen ansetzen.',
				'label'         => 'WordPress-Entwicklung in Hannover',
			],
			'b2b-landingpage-optimieren' => [
				'paragraph_end' => 'Prüfen Sie vorher, ob sich diese Absichten schon im Einstieg unterscheiden lassen.',
				'sentence'      => 'Steht danach ein Neuaufbau an, können Sie Seitenstruktur, Formular und Tracking gemeinsam mit einer %s planen.',
				'label'         => 'WordPress-Agentur in Hannover',
			],
			'wordpress-ttfb-google-ads-ladezeit' => [
				'paragraph_end' => 'Bevor Plugins, Hosting oder Server getauscht werden, braucht es eine belastbare Ausgangslage.',
				'sentence'      => 'Bei %s helfen diese Messungen zu entscheiden, ob zuerst Hosting oder WordPress selbst untersucht werden sollte.',
				'label'         => 'WordPress-Projekten in der Region Hannover',
			],
			'wordpress-wartung-kosten' => [
				'paragraph_end' => 'Wer ohne Blick auf die Installation sofort einen Festpreis nennt, rechnet mit Ausnahmen im Kleingedruckten.',
				'sentence'      => 'Zeigt die Prüfung größeren Änderungsbedarf, lässt sich die %s getrennt von der laufenden Wartung planen.',
				'label'         => 'Weiterentwicklung Ihrer WordPress-Website in Hannover',
			],
			'website-relaunch' => [
				'paragraph_end' => 'Dann fehlt die Vergleichsbasis, und sie lässt sich nicht nachholen.',
				'sentence'      => 'Wer eine %s beauftragt, sollte diese Ausgangswerte und die Kriterien für die Abnahme ins Briefing aufnehmen.',
				'label'         => 'WordPress-Agentur für einen Relaunch in Hannover',
			],
		];
		$hannover_article_link = $hannover_article_links[ $post_slug ] ?? null;
		$hannover_path = '/wordpress-agentur-hannover/';
		$replace_hannover_next_link = $hannover_article_link
			&& 'website-relaunch' !== $post_slug
			&& $agentur_url === $article_context['primary_url'];
		$has_hannover_article_link = false;
		if ( $replace_hannover_next_link ) {
			$article_context['primary_url'] = $hannover_path;
		}
		$context_bridge = [
			'context'          => $article_context,
			'is_provider_post' => $is_provider_post,
			'is_solar_portal'  => $is_solar_portal_cta,
		];
		?>

		<header class="nexus-article-hero nexus-article-hero--editorial<?php echo esc_attr( $is_design_aesthetics ? ' hu-design-hero' : '' ); ?>" data-track-section="article_hero" aria-labelledby="nexus-article-title">
			<div class="nexus-hero-content">
				<div class="nexus-meta-top">
					<span class="nexus-date"><?php echo esc_html( get_the_date( 'd. M Y' ) ); ?></span>
					<?php if ( $reading_time > 0 ) : ?><span class="nexus-reading-time"><?php echo esc_html( sprintf( '%d Min. Lesezeit', $reading_time ) ); ?></span><?php endif; ?>
				</div>
				<?php if ( $is_design_aesthetics ) : ?>
					<h1 id="nexus-article-title" class="nexus-title hu-design-title">
						<span>Design ist kein Geschmack.</span>
						<em>Es ist Architektur.</em>
					</h1>
				<?php elseif ( $is_aroundhome_decision_request ) : ?>
					<h1 id="nexus-article-title" class="nexus-title">Aroundhome für Handwerker: Kosten, Erfahrungen und Vertragscheck</h1>
				<?php else : ?>
					<h1 id="nexus-article-title" class="nexus-title"><?php echo esc_html( get_the_title() ); ?></h1>
				<?php endif; ?>
				<?php if ( '' !== $article_summary ) : ?><p class="nexus-subtitle"><?php echo esc_html( $article_summary ); ?></p><?php endif; ?>
				<div class="nexus-hero-footer">
					<div class="nexus-author-row">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 48, '', sprintf( __( 'Porträt von %s', 'blocksy-child' ), get_the_author() ) ); ?>
						<div class="nexus-author-info"><span class="by"><?php esc_html_e( 'Geschrieben von', 'blocksy-child' ); ?></span><span class="name"><?php echo esc_html( get_the_author() ); ?></span></div>
					</div>
				</div>
			</div>

			<?php if ( $ratgeber ) : ?><?php hu_ratgeber_hero( $ratgeber ); ?><?php endif; ?>

			<?php if ( $is_design_aesthetics && $has_hero_image ) : ?>
				<figure class="hu-design-hero__art" data-track-section="article_cover">
					<?php the_post_thumbnail( 'full', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 680px) calc(100vw - 2.2rem), (max-width: 1296px) calc(100vw - 3.5rem), 1240px' ] ); ?>
				</figure>
			<?php endif; ?>
		</header>

		<?php
		/*
		 * Portal-Entscheidungsseiten zeigen das Beitragsbild, sofern vorhanden.
		 * Das generierte Ersatzmotiv bleibt dort aus, da post-visual.css fehlt.
		 */
		?>
		<?php if ( ! $ratgeber && ! $is_design_aesthetics && ( $has_hero_image || ! $is_provider_decision_request ) ) : ?>
		<figure class="nexus-article-cover nexus-reveal" data-track-section="article_cover">
			<div class="nexus-hero-image<?php echo esc_attr( $has_hero_image ? '' : ' nexus-hero-image--generated' ); ?>">
				<?php if ( $has_hero_image ) : ?>
					<?php the_post_thumbnail( 'full', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 720px) calc(100vw - 2.2rem), (max-width: 1156px) calc(100vw - 3.5rem), 1100px' ] ); ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/post-title-visual', null, [ 'post_id' => $post_id, 'variant' => 'hero' ] ); ?>
				<?php endif; ?>
			</div>
		</figure>
		<?php endif; ?>

		<?php // Ratgeber beginnen mit dem Inhalt; ihr Kontaktweg steht in der Abschluss-Tafel. ?>
		<?php if ( ! $ratgeber && ! $is_design_aesthetics && ! $is_provider_decision_request ) : ?>
			<?php get_template_part( 'template-parts/article-context-bridge', null, $context_bridge ); ?>
		<?php endif; ?>

		<div class="nexus-post-layout<?php echo esc_attr( $is_design_aesthetics ? ' nexus-post-layout--design-essay' : '' ); ?>">
			<aside class="nexus-sidebar nexus-reader-toc<?php echo esc_attr( $is_design_aesthetics ? ' hu-design-toc' : '' ); ?>" aria-label="<?php esc_attr_e( 'Inhaltsverzeichnis', 'blocksy-child' ); ?>">
				<div class="sticky-toc nexus-reader-toc__shell">
					<?php if ( $is_design_aesthetics ) : ?>
						<div class="hu-design-toc__head">
							<h2><?php esc_html_e( 'Lesepfad', 'blocksy-child' ); ?></h2>
							<span class="hu-design-toc__percent" data-design-toc-progress>00%</span>
						</div>
						<span class="hu-design-toc__rail" aria-hidden="true"><span data-design-toc-fill></span></span>
					<?php else : ?>
						<h2><?php esc_html_e( 'Inhalt', 'blocksy-child' ); ?></h2>
					<?php endif; ?>
					<ul id="toc-list"></ul>
				</div>
			</aside>

			<?php if ( $is_provider_decision_request ) : ?>
				<div class="nexus-article-content nexus-article-content--decision" data-track-section="article_content">
					<?php if ( $is_checkfox_decision_request ) : ?>
						<?php get_template_part( 'template-parts/checkfox-decision-cockpit', null, [ 'context_bridge' => $context_bridge ] ); ?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/aroundhome-decision-cockpit', null, [ 'context_bridge' => $context_bridge ] ); ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<article class="nexus-article-content" id="article-content" data-track-section="article_content">
					<?php
					if ( $hannover_article_link ) {
						// Editor-owned articles keep their stored content and the regular WordPress filters.
						ob_start();
						the_content();
						$article_html = (string) ob_get_clean();
						$paragraph_end = $hannover_article_link['paragraph_end'] . '</p>';
						if ( 1 === substr_count( $article_html, $paragraph_end ) ) {
							$link = sprintf( '<a href="%s">%s</a>', esc_url( $hannover_path ), esc_html( $hannover_article_link['label'] ) );
							$sentence = sprintf( esc_html( $hannover_article_link['sentence'] ), $link );
							$article_html = str_replace( $paragraph_end, $hannover_article_link['paragraph_end'] . ' ' . $sentence . '</p>', $article_html );
							$has_hannover_article_link = true;
						}
						echo $article_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content() output plus the escaped link sentence.
					} else {
						the_content();
					}
					?>

				</article>
			<?php endif; ?>
		</div>

		<?php if ( ! $is_design_aesthetics ) : ?>
		<?php
		$article_next_links = [];
		if ( $category_url ) {
			$article_next_links[] = [
				'label' => sprintf( __( 'Mehr aus %s', 'blocksy-child' ), function_exists( 'hu_get_public_category_label' ) ? hu_get_public_category_label( $primary_cat ) : $primary_cat->name ),
				'url'   => $category_url,
			];
		}
		// Keep the existing link if an editor has changed the destination paragraph.
		if ( ! ( $replace_hannover_next_link && $has_hannover_article_link ) ) {
			$article_next_links[] = [ 'label' => $article_context['primary_label'], 'url' => $article_context['primary_url'] ];
		}
		$article_next_links[] = [ 'label' => $article_context['secondary_label'], 'url' => $article_context['secondary_url'] ];
		?>
		<section class="nexus-article-next" data-track-section="article_next_steps" aria-labelledby="nexus-article-next-heading">
			<span class="nexus-article-next__eyebrow"><?php esc_html_e( 'Weiterarbeiten', 'blocksy-child' ); ?></span>
			<h2 id="nexus-article-next-heading" class="nexus-article-next__title"><?php esc_html_e( 'Nächster sinnvoller Schritt.', 'blocksy-child' ); ?></h2>
			<div class="nexus-article-next__links">
				<?php foreach ( $article_next_links as $next_link ) : ?>
					<?php if ( empty( $next_link['url'] ) || empty( $next_link['label'] ) ) : continue; endif; ?>
					<a class="nexus-article-next__link" href="<?php echo esc_url( $next_link['url'] ); ?>"><?php echo esc_html( $next_link['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<section class="nexus-rating nexus-reveal" data-track-section="article_rating" aria-labelledby="nexus-rating-title">
			<div class="nexus-rating__label"><?php esc_html_e( 'Feedback', 'blocksy-child' ); ?></div>
			<h2 id="nexus-rating-title" class="nexus-rating__title"><?php esc_html_e( 'War dieser Artikel hilfreich?', 'blocksy-child' ); ?></h2>
			<p class="nexus-rating__sub"><?php esc_html_e( 'Ihre Rückmeldung verbessert die nächsten Beiträge — kein Login nötig.', 'blocksy-child' ); ?></p>
			<div class="nexus-rating__buttons">
				<button class="nexus-rating__btn" type="button" data-rating="yes"><?php esc_html_e( 'Hilfreich', 'blocksy-child' ); ?></button>
				<button class="nexus-rating__btn" type="button" data-rating="no"><?php esc_html_e( 'Nicht hilfreich', 'blocksy-child' ); ?></button>
			</div>
			<div class="nexus-rating__feedback" aria-live="polite"><label class="screen-reader-text" for="nexus-rating-text"><?php esc_html_e( 'Optionale Rückmeldung', 'blocksy-child' ); ?></label><textarea id="nexus-rating-text" placeholder="<?php esc_attr_e( 'Was hat gefehlt? (optional)', 'blocksy-child' ); ?>"></textarea><div class="nexus-rating__feedback-actions"><button class="nexus-rating__skip" type="button"><?php esc_html_e( 'Überspringen', 'blocksy-child' ); ?></button><button class="nexus-rating__submit" type="button"><?php esc_html_e( 'Feedback senden', 'blocksy-child' ); ?></button></div></div>
			<p class="nexus-rating__thanks" role="status"><?php esc_html_e( '✓ Danke für Ihr Feedback.', 'blocksy-child' ); ?></p>
			<p class="nexus-rating__error" role="alert"></p>
		</section>

		<?php if ( ! $is_provider_decision_request ) : ?><?php get_template_part( 'template-parts/blog-notify', null, [ 'variant' => 'full' ] ); ?><?php endif; ?>

		<div class="nexus-bottom-share" data-track-section="article_share">
			<h3><?php esc_html_e( 'Diesen Artikel teilen', 'blocksy-child' ); ?></h3>
			<?php if ( function_exists( 'nexus_render_share_buttons' ) ) { nexus_render_share_buttons(); } ?>
		</div>

		<?php
		$canonical_author = function_exists( 'hu_get_canonical_author_person' ) ? hu_get_canonical_author_person() : [];
		$author_name      = ! empty( $canonical_author['name'] ) ? (string) $canonical_author['name'] : get_the_author();
		$author_role      = ! empty( $canonical_author['jobTitle'] ) ? (string) $canonical_author['jobTitle'] . ' · Hannover' : __( 'WordPress-Entwickler · Tracking & Conversion · Hannover', 'blocksy-child' );
		$author_text      = ! empty( $canonical_author['description'] ) ? (string) $canonical_author['description'] : __( 'Ich verbinde WordPress-Entwicklung, technische Sichtbarkeit, Tracking und Conversion zu belastbaren Anfragepfaden.', 'blocksy-child' );
		$author_portrait  = function_exists( 'nexus_asset_url' ) ? nexus_asset_url( 'img/hasim-portrait-192.webp' ) : get_stylesheet_directory_uri() . '/assets/img/hasim-portrait-192.webp';
		?>
		<section class="nexus-author-bio nexus-reveal" data-track-section="article_author_bio" aria-labelledby="nexus-author-bio-name">
			<div class="nexus-author-bio__avatar" aria-hidden="true"><img class="nexus-author-bio__avatar-img" src="<?php echo esc_url( $author_portrait ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async"></div>
			<div class="nexus-author-bio__content">
				<span class="nexus-author-bio__label"><?php esc_html_e( 'Über den Autor', 'blocksy-child' ); ?></span>
				<h2 id="nexus-author-bio-name" class="nexus-author-bio__name"><?php echo esc_html( $author_name ); ?></h2>
				<p class="nexus-author-bio__role"><?php echo esc_html( $author_role ); ?></p>
				<p class="nexus-author-bio__text"><?php echo esc_html( $author_text ); ?></p>
			</div>
		</section>

		<?php if ( ! $is_provider_decision_request ) : ?>
			<?php set_query_var( 'related_heading', __( 'Das könnte Sie auch interessieren', 'blocksy-child' ) ); set_query_var( 'related_count', 3 ); set_query_var( 'related_type', 'post' ); get_template_part( 'template-parts/related-content' ); ?>
			<?php
			if ( $ratgeber ) {
				// Der Artikel schliesst schon mit einer Kontakt-Tafel.
				set_query_var( 'nexus_hide_footer_primary_cta', true );
			} else {
				get_template_part( 'template-parts/footer-cta' );
			}
			?>
		<?php endif; ?>
	<?php endwhile; ?>
</div>

<button class="nexus-back-to-top" type="button" aria-label="<?php esc_attr_e( 'Zum Seitenanfang', 'blocksy-child' ); ?>">↑</button>

<?php get_footer(); ?>
