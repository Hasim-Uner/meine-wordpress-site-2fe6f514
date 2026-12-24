<?php
/**
 * Native contact page for /kontakt/.
 *
 * Publicly this is the direct-project intake. `request_type` remains part of
 * the payload for REST/CRM compatibility, but it is no longer an extra user
 * decision before the actual topic.
 *
 * @package Blocksy_Child
 */

get_header();

$privacy_url          = function_exists( 'nexus_get_page_url' ) ? nexus_get_page_url( [ 'datenschutz' ], home_url( '/datenschutz/' ) ) : home_url( '/datenschutz/' );
$rest_endpoint        = rest_url( 'nexus/v1/contact-request' );
$request_type_options = function_exists( 'nexus_get_contact_request_type_options' ) ? nexus_get_contact_request_type_options() : [];
$focus_options        = function_exists( 'nexus_get_contact_focus_options' ) ? nexus_get_contact_focus_options() : [];
$budget_options       = function_exists( 'nexus_get_contact_budget_options' ) ? nexus_get_contact_budget_options() : [];
$timeline_options     = function_exists( 'nexus_get_contact_timeline_options' ) ? nexus_get_contact_timeline_options() : [];
$referral_options     = function_exists( 'nexus_get_inquiry_referral_options' ) ? nexus_get_inquiry_referral_options() : [];
$calendar_url         = function_exists( 'nexus_get_audit_calendar_url' ) ? nexus_get_audit_calendar_url() : home_url( '/kontakt/' );
$agency_url           = home_url( '/whitelabel-retainer/' ) . '#aufgabe';
$energy_url           = function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
$contact_email        = function_exists( 'hu_get_contact_email' ) ? hu_get_contact_email() : 'kontakt@hasimuener.de';
$response_window      = function_exists( 'hu_response_promise' ) ? hu_response_promise( 'window' ) : 'zeitnah';
$requested_focus      = isset( $_GET['focus'] ) ? sanitize_key( wp_unslash( $_GET['focus'] ) ) : '';
$requested_type       = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';

// Die Kurzfrage nutzt das vorhandene Paar general/question. Alte Links
// mit type=general behalten ihre bisherige Zuordnung zur Projektanfrage.
$is_question = isset( $_GET['kurzfrage'] ) && '1' === $_GET['kurzfrage'];
if ( $is_question ) {
	$requested_type  = 'general';
	$requested_focus = 'question';
}

// Reguläre Einstiege: Projektanfrage, Website-Analyse
// (?type=analysis, Conversion-Analyse) und die Ersteinschaetzung. Fruehere
// Typen aus alten Links (audit, implementation, ongoing, general, client)
// fuehren seit dem 19.11.2026 in die Projektanfrage; der Server nimmt sie
// fuer zwischengespeicherte Formulare weiter an.
$public_request_types = array_merge( [ 'project', 'analysis' ], function_exists( 'hu_first_assessment_key' ) ? [ hu_first_assessment_key() ] : [] );
if ( ! $is_question && isset( $request_type_options[ $requested_type ] ) && ! in_array( $requested_type, $public_request_types, true ) ) {
	$requested_type = 'project';
}
$selected_type = isset( $request_type_options[ $requested_type ] ) ? $requested_type : 'project';

// Alte ?focus=-Deep-Links bleiben funktionsfähig. Ohne expliziten Typ bleibt
// es bei der Projektanfrage; nur die Ersteinschätzung (Schalter im Kanon) hat
// ein Thema, das ausschließlich ihren eigenen Typ zulässt.
if ( '' === $requested_type && isset( $focus_options[ $requested_focus ] ) ) {
	$focus_types = isset( $focus_options[ $requested_focus ]['types'] ) ? (array) $focus_options[ $requested_focus ]['types'] : [];
	if ( ! in_array( $selected_type, $focus_types, true ) ) {
		foreach ( $public_request_types as $candidate_type ) {
			if ( isset( $request_type_options[ $candidate_type ] ) && in_array( $candidate_type, $focus_types, true ) ) {
				$selected_type = $candidate_type;
				break;
			}
		}
	}
}

$selected_focus = '';
if ( 'project' === $selected_type ) {
	// Feste Vorhaben statt einzelner Themen (nexus_get_contact_project_focus_groups()).
	// Ein früherer ?focus=-Schlüssel wählt seine Gruppe vor. Gilt er für
	// Projekte, sendet die Option weiter genau diesen Schlüssel: Texte,
	// Website-/Solar-Umfang, Mail- und CRM-Label bleiben wie bisher. Sonst
	// sendet sie den Schlüssel der Gruppe.
	$public_focus_options = [];
	foreach ( nexus_get_contact_project_focus_groups() as $group_key => $group_members ) {
		if ( ! isset( $focus_options[ $group_key ] ) ) {
			continue;
		}
		$option_key   = $group_key;
		$is_requested = in_array( $requested_focus, $group_members, true );
		if ( $is_requested && isset( $focus_options[ $requested_focus ] ) && in_array( 'project', (array) $focus_options[ $requested_focus ]['types'], true ) ) {
			$option_key = $requested_focus;
		}
		$public_focus_options[ $option_key ] = [
			'label' => $focus_options[ $group_key ]['label'],
			'types' => (array) $focus_options[ $option_key ]['types'],
		];
		if ( $is_requested ) {
			$selected_focus = $option_key;
		}
	}

	// Angebotsgebundenes Vorhaben (nexus_get_contact_offer_focus_keys()): nur
	// per Link vorgewaehlt, dann als eigene, sichtbare Option an erster Stelle.
	if ( in_array( $requested_focus, nexus_get_contact_offer_focus_keys(), true ) && isset( $focus_options[ $requested_focus ] ) ) {
		$public_focus_options = [
			$requested_focus => [
				'label' => $focus_options[ $requested_focus ]['label'],
				'types' => (array) $focus_options[ $requested_focus ]['types'],
			],
		] + $public_focus_options;
		$selected_focus = $requested_focus;
	}
} else {
	$public_focus_options = array_filter(
		$focus_options,
		static function ( $focus_definition ) use ( $selected_type ) {
			$focus_types = isset( $focus_definition['types'] ) ? (array) $focus_definition['types'] : [];
			return in_array( $selected_type, $focus_types, true );
		}
	);
	$selected_focus = isset( $public_focus_options[ $requested_focus ] ) ? $requested_focus : '';
}

$current_type_label = isset( $request_type_options[ $selected_type ]['label'] ) ? (string) $request_type_options[ $selected_type ]['label'] : 'Projektanfrage';
$hero_title         = 'analysis' === $selected_type ? 'Was soll klarer werden?' : ( $is_question ? 'Ihre Frage an mich.' : 'Ihre Anfrage landet bei mir.' );
$submit_label       = $is_question ? 'Frage senden' : 'Anfrage senden';
$is_scoped_focus    = '' !== $selected_focus;
$project_focus_copy = nexus_get_contact_project_focus_copy();

$website_scope = nexus_get_website_request_scope( [
	'focus' => $selected_focus, 'request_type' => $selected_type,
] + wp_unslash( $_GET ) );
if ( is_wp_error( $website_scope ) ) { $website_scope = []; }
$energy_scope = nexus_get_energy_request_scope( [
	'focus' => $selected_focus, 'request_type' => $selected_type,
] + wp_unslash( $_GET ) );
if ( is_wp_error( $energy_scope ) ) { $energy_scope = []; }
// Wer ueber ein Angebot kommt, liest es in der Ueberschrift wieder.
$focus_titles = [
	'energy'             => 'Ihr eigenes Anfragesystem.',
	'sofortkontakt'      => 'Sofortkontakt einrichten.',
	'website'            => 'Ihre neue Website.',
	'woocommerce'        => 'Ihr WooCommerce-Shop.',
	'landingpage'        => 'Landingpage für Ihr Angebot.',
	'anfragestrecke'     => 'Ihre Anfragestrecke.',
	'takeover'           => 'Ihre Website übernehmen.',
	'wartung'            => 'Wartung mit Anfrage-Test.',
	'meta_ads_betreuung' => 'Ihre Meta-Kampagnen besprechen.',
	'kampagnen'          => 'Ihre Werbung betreuen lassen.',
	'tracking'           => 'Ihr Tracking-Projekt.',
	'seo'                => 'Technisches SEO für WordPress.',
];
if ( 'project' === $selected_type && isset( $focus_titles[ $selected_focus ] ) ) {
	$hero_title = $focus_titles[ $selected_focus ];
}

// Versuch Ersteinschätzung (/kontakt/?focus=ersteinschaetzung). Den Typ gibt
// es nur bei eingeschaltetem Schalter; alle Texte kommen aus dem Kanon.
$is_first_assessment = function_exists( 'nexus_is_first_assessment_request' ) && nexus_is_first_assessment_request( $selected_type );
$is_offer_focus      = 'project' === $selected_type && in_array( $selected_focus, nexus_get_contact_offer_focus_keys(), true );
if ( $is_first_assessment ) {
	$hero_title   = hu_first_assessment_text( 'title' );
	$submit_label = hu_first_assessment_text( 'submit' );
}

// Satz neben der Ueberschrift. Antwortzeit aus dem Kanon; der Hinweis auf die
// kostenlose Ersteinschaetzung nur, solange der Versuch laeuft.
$after_text = 'Ich bin Haşim Üner und lese jede Anfrage selbst. Sie bekommen ' . $response_window . ' eine Einschätzung oder gezielte Rückfragen. Wenn ich nicht der Richtige bin, sage ich Ihnen das.';
if ( $is_first_assessment ) {
	$after_text = hu_first_assessment_text( 'intro' ) . ' Die ' . hu_first_assessment_text( 'label' ) . ' ist kostenlos und verpflichtet zu nichts.';
} elseif ( $is_question ) {
	$after_text = 'Ich antworte Ihnen persönlich ' . $response_window . '.';
}

// URL aus dem Feld der Startseite (?url=…). "beispiel.de" ohne Schema wird
// zu https://beispiel.de; alles andere als http(s) verwirft esc_url_raw().
$prefill_url = '';
if ( isset( $_GET['url'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only prefill.
	$raw_url = trim( sanitize_text_field( wp_unslash( $_GET['url'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( preg_match( '#^([a-z][a-z0-9+.-]*):#i', $raw_url, $scheme ) && ! in_array( strtolower( $scheme[1] ), [ 'http', 'https' ], true ) ) {
		$raw_url = ''; // Fremdes Schema (javascript:, data:, …) wird nicht vorbefüllt.
	} elseif ( '' !== $raw_url && ! preg_match( '#^https?://#i', $raw_url ) ) {
		$raw_url = 'https://' . ltrim( $raw_url, '/' );
	}
	$prefill_url = '' === $raw_url ? '' : esc_url_raw( $raw_url, [ 'http', 'https' ] );
}

// Ausgangslage aus Schritt 1 der Fallstudie (?ausgangslage=…). Nur bekannte
// Schluessel; der Text kommt aus hu_contact_situation_options().
$prefill_message = '';
if ( isset( $_GET['ausgangslage'] ) && function_exists( 'hu_contact_situation_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only prefill.
	$situation_key     = sanitize_key( wp_unslash( $_GET['ausgangslage'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$situation_options = hu_contact_situation_options();
	if ( isset( $situation_options[ $situation_key ] ) ) {
		$prefill_message = 'Ausgangslage: ' . $situation_options[ $situation_key ] . "\n";
	}
}

// Fragen und Antworten je Vorhaben (hu_contact_guided_questions()). Alle
// Gruppen stehen im Markup, damit ein geaendertes Vorhaben sofort seine Frage hat.
$questions   = hu_contact_guided_questions( ! empty( $website_scope ), ! empty( $energy_scope ) );
$topic_cards = [
	'website'                    => [ 'titel' => 'Website & WordPress', 'text' => 'Neubau oder Relaunch', 'zeichen' => 'website' ],
	'landingpage_anfragestrecke' => [ 'titel' => 'Mehr Anfragen', 'text' => 'Landingpage, Formular oder CRM', 'zeichen' => 'anfragen' ],
	'tracking'                   => [ 'titel' => 'Tracking & Messung', 'text' => 'Anfragen und Kampagnen messen', 'zeichen' => 'messung' ],
	'kampagnen'                  => [ 'titel' => 'Werbung betreuen lassen', 'text' => 'Google Ads und Meta', 'zeichen' => 'werbung' ],
	'implementation_scope'       => [ 'titel' => 'Bestehende Website', 'text' => 'Übernahme, Wartung oder Ausbau', 'zeichen' => 'bestand' ],
	'energy'                     => [ 'titel' => 'Solar & Wärmepumpe', 'text' => 'Eigene Anfragen gewinnen', 'zeichen' => 'sonne' ],
	'analyse_sonstiges'          => [ 'titel' => 'Noch nicht sicher', 'text' => 'Wir finden es heraus', 'zeichen' => 'offen', 'leise' => true ],
];

// Gruppen-Schluessel einer Option, auch wenn ein frueherer Fokus sie vorwaehlt.
$topic_answers = [];
foreach ( $public_focus_options as $focus_key => $focus_definition ) {
	$group = 'project' === $selected_type ? nexus_get_contact_project_focus_group( $focus_key ) : '';
	$card  = $topic_cards[ $group ] ?? [ 'titel' => $focus_definition['label'] ];
	if ( $focus_key === $selected_focus && $focus_key !== $group ) {
		$card = [ 'titel' => $focus_options[ $focus_key ]['label'], 'text' => '' ] + $card;
	}
	$card['attr'] = [ 'data-types' => implode( ',', array_map( 'sanitize_key', (array) $focus_definition['types'] ) ) ];
	$topic_answers[ $focus_key ] = $card;
}

// Welche Frage, welche Preisorientierung und welche Schreibhilfe zu welchem
// Vorhaben gehoert. fahrplan-kontakt.js blendet danach um.
$focus_plan = [];
foreach ( $public_focus_options as $focus_key => $focus_definition ) {
	$group    = nexus_get_contact_project_focus_group( $focus_key );
	$question = isset( $questions[ $focus_key ] ) ? $focus_key : ( isset( $questions[ $group ] ) ? $group : '' );
	$rahmen   = 'project' === $selected_type ? hu_fahrplan_rahmen( $focus_key ) : [ 'text' => '', 'ab' => 0, 'statt' => [] ];
	$klein    = [];
	foreach ( array_keys( $budget_options ) as $budget_key ) {
		if ( ! empty( $rahmen['statt'] ) && false === hu_fahrplan_budget_reicht( $focus_key, $budget_key ) ) {
			$klein[] = $budget_key;
		}
	}
	$focus_plan[ $focus_key ] = [
		'frage'   => $question,
		// Projektbudget, Werbebudget oder gar nichts: Festpreise und der Umfang
		// aus einem Rechner brauchen keine zweite Preisfrage.
		'rahmen'  => 'project' !== $selected_type || in_array( $focus_key, [ 'takeover', 'wartung', 'sofortkontakt' ], true ) || ( 'website' === $focus_key && $website_scope ) || ( 'energy' === $focus_key && $energy_scope )
			? ''
			: ( in_array( $focus_key, [ 'kampagnen', 'meta_ads_betreuung' ], true ) ? 'werbung' : 'projekt' ),
		'preis'   => $rahmen['text'],
		'klein'   => $klein,
		'statt'   => $rahmen['statt'],
		'hilfe'   => $project_focus_copy[ $focus_key ]['messageHelp'] ?? '',
		'muster'  => $project_focus_copy[ $focus_key ]['messagePlaceholder'] ?? '',
	];
}

$question_groups = [];
foreach ( $focus_plan as $plan ) {
	if ( '' !== $plan['frage'] ) {
		$question_groups[ $plan['frage'] ] = $questions[ $plan['frage'] ];
	}
}

$campaign      = hu_campaign_prices();
$is_short      = $is_first_assessment || $is_question;
$start_step    = $is_short ? 'frage' : ( $is_scoped_focus ? ( '' !== $prefill_message ? 'zeit' : 'lage' ) : 'thema' );
$shows_budget  = $is_scoped_focus ? '' !== $focus_plan[ $selected_focus ]['rahmen'] : 'project' === $selected_type;
$route_stops   = $is_short
	? [ 'frage' => [ $is_question ? 'Ihre Frage' : 'Ihre Website', $is_question ? 'offen' : 'website' ] ]
	: [
		'thema'   => [ 'Vorhaben', 'website' ],
		'lage'    => [ 'Ausgangslage', 'lage' ],
		'zeit'    => [ 'Zeit', 'zeit' ],
		'rahmen'  => [ 'Budget', 'rahmen', ! $shows_budget ],
		'kontakt' => [ 'Ihre E-Mail', 'kontakt' ],
	];
$hidden_fields = [ 'landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'ads_keyword', 'utm_medium', 'utm_campaign', 'gclid', 'matchtype' ];

$email_field = static function () {
	hu_fahrplan_feld( 'email', 'E-Mail', [ 'id' => 'contact-email', 'typ' => 'email', 'pflicht' => 'Bitte eine gültige E-Mail-Adresse angeben.', 'attr' => [ 'autocomplete' => 'email', 'inputmode' => 'email', 'data-fp-zeige' => '' ] ] );
};
$consent_text = sprintf(
	'Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden. Mehr dazu in der <a href="%s">Datenschutzerklärung</a>.',
	esc_url( $privacy_url )
);
?>

<div class="site-main doku contact-page" data-track-section="contact_page" data-motion-page>
	<header class="kontakt-kopf">
		<h1 id="contact-title" class="kontakt-kopf__titel"><?php echo esc_html( $hero_title ); ?></h1>
		<p class="kontakt-kopf__text"><?php echo esc_html( $after_text ); ?></p>
	</header>

	<section class="contact-form-panel fp" id="kontakt-form" aria-label="<?php echo esc_attr( $current_type_label ); ?>" data-fahrplan="kontakt" data-fp-start="<?php echo esc_attr( $start_step ); ?>">
		<div class="fp-karte">
		<?php hu_fahrplan_strecke( $route_stops, [ 'titel' => $is_question ? 'Ihre Frage' : 'Ihre Anfrage' ] ); ?>

		<div class="fp-buehne">
			<form class="fp-form" data-contact-form data-fp-form
				data-contact-events-variant="<?php echo esc_attr( $is_short ? 'kurz' : ( $is_scoped_focus ? 'mit_thema' : 'ohne_thema' ) ); ?>"
				<?php if ( ! $is_short ) : ?>data-fp-plan="<?php echo esc_attr( wp_json_encode( $focus_plan ) ); ?>"<?php endif; ?>
				action="<?php echo esc_url( $rest_endpoint ); ?>" method="post" novalidate>
				<?php hu_fahrplan_koeder(); ?>
				<input type="hidden" name="request_type" value="<?php echo esc_attr( $selected_type ); ?>">
				<?php foreach ( $hidden_fields as $hidden_field ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $hidden_field ); ?>" value="">
				<?php endforeach; ?>
				<?php if ( ! $is_first_assessment ) : ?>
				<input type="hidden" name="contact_variant" value="guided">
				<?php endif; ?>
				<?php if ( ! empty( $energy_scope ) ) : ?>
				<input type="hidden" name="products" value="<?php echo esc_attr( $energy_scope['products'] ); ?>">
				<?php endif; ?>
				<?php if ( ! empty( $website_scope ) ) : ?>
				<?php foreach ( [ 'seiten', 'kurz', 'standard', 'leistung', 'art', 'tracking', 'texte', 'screendesign', 'crm', 'dashboard', 'design' ] as $option ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( $website_scope[ $option ] ); ?>">
				<?php endforeach; ?>
				<?php if ( $website_scope['screendesign'] ) : ?>
				<input type="hidden" name="design_layouts" value="<?php echo esc_attr( $website_scope['design_layouts'] ); ?>">
				<?php endif; ?>
				<?php endif; ?>

				<?php if ( ! empty( $website_scope ) || ! empty( $energy_scope ) ) : ?>
				<details class="fp-umfang" data-fp-umfang="<?php echo esc_attr( $selected_focus ); ?>">
					<summary><?php echo esc_html( ! empty( $website_scope )
						? sprintf( 'Ihre Auswahl: %1$d %2$s, %3$s netto', $website_scope['seiten'], 1 === (int) $website_scope['seiten'] ? 'Seite' : 'Seiten', hu_format_eur( $website_scope['website_price'] ) )
						: sprintf( 'Ihre Auswahl: %1$s, %2$s netto', $energy_scope['energy_products_label'], hu_format_eur( $energy_scope['energy_price'] ) ) ); ?></summary>
					<p <?php echo ! empty( $website_scope ) ? 'data-website-scope' : 'data-energy-scope'; ?>><?php echo esc_html( ! empty( $website_scope ) ? nexus_get_website_scope_summary( $website_scope ) : nexus_get_energy_scope_summary( $energy_scope ) ); ?></p>
				</details>
				<?php endif; ?>

				<?php if ( $is_short ) : // Kurzvariante: eine Ansicht. Thema und Typ sind fest, der Name entfaellt. ?>
				<input type="hidden" name="focus" value="<?php echo esc_attr( $is_question ? 'question' : $selected_type ); ?>">
				<div class="fp-schritt" data-fp-schritt="frage" data-fp-meldet="step_message">
					<?php if ( $is_question ) : ?>
					<h2 class="fp-frage" id="fp-frage-frage" tabindex="-1">Was möchten Sie wissen?</h2>
					<div class="fp-feld" data-fp-feld="message">
						<label class="fp-nur-lesen" for="contact-message">Ihre Frage</label>
						<textarea id="contact-message" name="message" rows="4" required minlength="18" data-fp-zeige data-fp-fehlt="Bitte schreiben Sie Ihre Frage in einem Satz." aria-describedby="contact-message-error"></textarea>
						<p class="fp-fehler" id="contact-message-error" data-fp-fehler hidden></p>
					</div>
					<?php else : ?>
					<h2 class="fp-frage" id="fp-frage-frage" tabindex="-1"><?php echo esc_html( hu_first_assessment_text( 'card_title' ) ); ?></h2>
					<?php
					hu_fahrplan_feld( 'website_url', hu_first_assessment_text( 'website_label' ), [ 'id' => 'contact-website_url', 'typ' => 'url', 'wert' => $prefill_url, 'pflicht' => hu_first_assessment_text( 'website_missing' ), 'attr' => [ 'autocomplete' => 'url', 'inputmode' => 'url', 'placeholder' => 'ihre-firma.de', 'data-fp-zeige' => '' ] ] );
					hu_fahrplan_feld( 'message', hu_first_assessment_text( 'goal_label' ), [ 'id' => 'contact-message', 'zusatz' => hu_first_assessment_text( 'goal_hint' ), 'attr' => [ 'maxlength' => (string) HU_FIRST_ASSESSMENT_GOAL_MAXLENGTH ] ] );
					?>
					<?php endif; ?>
					<?php $email_field(); ?>
					<?php hu_fahrplan_einwilligung( 'consent', $consent_text ); ?>
					<?php if ( $is_first_assessment ) : ?>
					<p class="fp-hilfe"><?php echo esc_html( hu_first_assessment_text( 'submit_note' ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php else : ?>
				<div class="fp-schritt" data-fp-schritt="thema" data-fp-meldet="step_focus"<?php if ( 'thema' !== $start_step ) : ?> hidden<?php endif; ?>>
					<h2 class="fp-frage" id="fp-frage-thema" tabindex="-1"><?php echo esc_html( 'project' === $selected_type ? 'Worum geht es?' : 'Was soll ich zuerst prüfen?' ); ?></h2>
					<p class="fp-hilfe">Ein Tipp genügt, dann geht es direkt weiter.</p>
					<?php hu_fahrplan_antworten( 'focus', $topic_answers, [ 'frage' => 'fp-frage-thema', 'gewaehlt' => $is_scoped_focus ? $selected_focus : null, 'fehlt' => 'Bitte wählen Sie, was Ihrem Vorhaben am nächsten kommt.', 'haken' => 'data-contact-topic' ] ); ?>
					<?php if ( 'project' === $selected_type ) : ?>
					<p class="fp-neben">
						<a href="<?php echo esc_url( home_url( '/kontakt/?kurzfrage=1' ) ); ?>" data-fp-link>Nur eine kurze Frage</a>
						<a href="<?php echo esc_url( home_url( '/kontakt/?type=project&focus=seo' ) ); ?>" data-fp-link>Technisches SEO</a>
						<a href="<?php echo esc_url( $agency_url ); ?>" data-fp-link data-track-action="contact_route_agency" data-track-category="contact" data-track-section="contact_routes">Für Agenturen</a>
					</p>
					<?php endif; ?>
				</div>

				<div class="fp-schritt" data-fp-schritt="lage" data-fp-meldet="step_message"<?php if ( 'lage' !== $start_step ) : ?> hidden<?php endif; ?>>
					<?php foreach ( $question_groups as $question_key => $question ) :
						$answers = [];
						foreach ( $question[1] as $answer ) {
							$answers[ $answer ] = [ 'titel' => $answer ];
						}
						$answers['eigene'] = [ 'titel' => 'Etwas anderes', 'offen' => true, 'leise' => true ];
						$is_current        = $is_scoped_focus && $focus_plan[ $selected_focus ]['frage'] === $question_key;
						?>
					<h2 class="fp-frage" id="fp-frage-lage-<?php echo esc_attr( $question_key ); ?>" tabindex="-1" data-fp-fuer="<?php echo esc_attr( $question_key ); ?>"<?php if ( ! $is_current ) : ?> hidden<?php endif; ?>><?php echo esc_html( $question[0] ); ?></h2>
					<?php hu_fahrplan_antworten( 'fp_lage', $answers, [ 'frage' => 'fp-frage-lage-' . $question_key, 'fuer' => $question_key, 'aus' => ! $is_current, 'gewaehlt' => $is_current && '' !== $prefill_message ? 'eigene' : null ] ); ?>
					<?php endforeach; ?>
					<h2 class="fp-frage" id="fp-frage-lage-text" tabindex="-1" data-fp-fuer="text" hidden>Was möchten Sie erreichen?</h2>
					<p class="fp-hilfe fp-hilfe--preis" data-fp-festpreis hidden></p>
					<?php hu_fahrplan_feld( 'fp_text', 'In Ihren Worten', [ 'id' => 'contact-text', 'typ' => 'textarea', 'wert' => trim( $prefill_message ), 'hilfe' => '', 'aus' => '' === $prefill_message, 'attr' => [ 'rows' => '4', 'data-fp-fehlt' => 'Ein kurzer Satz reicht: Worum geht es?' ] ] ); ?>
				</div>

				<div class="fp-schritt" data-fp-schritt="zeit" data-fp-meldet="step_timeline"<?php if ( 'zeit' !== $start_step ) : ?> hidden<?php endif; ?>>
					<h2 class="fp-frage" id="fp-frage-zeit" tabindex="-1">Wann soll es losgehen?</h2>
					<?php
					$timing = [];
					foreach ( array_keys( $timeline_options ) as $position => $timeline_key ) {
						$timing[ $timeline_key ] = [ 'titel' => hu_fahrplan_stufentext( $timeline_options[ $timeline_key ] ), 'zeichen' => 'zeit' . ( $position + 1 ) ];
					}
					hu_fahrplan_antworten( 'timeline', $timing, [ 'frage' => 'fp-frage-zeit', 'klasse' => 'fp-wahl--kachel' ] );
					?>
				</div>

				<div class="fp-schritt" data-fp-schritt="rahmen" data-fp-meldet="step_budget" hidden<?php if ( ! $shows_budget ) : ?> data-fp-aus<?php endif; ?>>
					<h2 class="fp-frage" id="fp-frage-rahmen-projekt" tabindex="-1" data-fp-fuer="projekt" hidden>Welchen Rahmen haben Sie eingeplant?</h2>
					<h2 class="fp-frage" id="fp-frage-rahmen-werbung" tabindex="-1" data-fp-fuer="werbung" hidden>Wie viel fließt im Monat in Ihre Werbung?</h2>
					<p class="fp-hilfe" data-fp-fuer="projekt" data-fp-preis hidden></p>
					<p class="fp-hilfe" data-fp-fuer="werbung" hidden><?php echo esc_html( sprintf( 'Gemeint ist Ihr Budget bei Google oder Meta, ohne Betreuung. Ab %s im Monat lohnt sich eine laufende Betreuung.', $campaign['min_budget'] ) ); ?></p>
					<?php
					$budgets = [];
					foreach ( array_keys( $budget_options ) as $position => $budget_key ) {
						$budgets[ $budget_key ] = [ 'titel' => hu_fahrplan_stufentext( $budget_options[ $budget_key ] ), 'zeichen' => 'stufe' . ( $position + 1 ) ];
					}
					$budgets[''] = [ 'titel' => 'Noch offen', 'leise' => true ];
					hu_fahrplan_antworten( 'budget', $budgets, [ 'frage' => 'fp-frage-rahmen-projekt', 'fuer' => 'projekt', 'aus' => true, 'klasse' => 'fp-wahl--kachel' ] );

					$ad_budgets = [];
					foreach ( nexus_get_contact_ad_budget_options() as $ad_key => $ad_label ) {
						$ad_budgets[ $ad_key ] = [ 'titel' => hu_fahrplan_stufentext( $ad_label ) ] + ( 'unsure' === $ad_key ? [ 'leise' => true ] : [ 'zeichen' => 'stufe' . ( count( $ad_budgets ) + 1 ) ] );
					}
					hu_fahrplan_antworten( 'ad_budget', $ad_budgets, [ 'frage' => 'fp-frage-rahmen-werbung', 'fuer' => 'werbung', 'aus' => true, 'klasse' => 'fp-wahl--kachel' ] );
					?>
					<div class="fp-rat" data-fp-rat aria-live="polite" hidden>
						<p data-fp-rat-text></p>
						<p class="fp-rat__wege">
							<button type="button" class="fp-weiter" data-fp-rat-ja hidden></button>
							<a class="fp-weiter" data-fp-rat-link hidden></a>
							<button type="button" class="fp-zurueck" data-fp-rat-nein>Trotzdem anfragen</button>
						</p>
					</div>
				</div>

				<div class="fp-schritt" data-fp-schritt="kontakt" data-fp-meldet="step_identity" hidden>
					<h2 class="fp-frage" id="fp-frage-kontakt" tabindex="-1">Wohin darf ich antworten?</h2>
					<?php
					$email_field();
					hu_fahrplan_feld( 'website_url', 'Website', [ 'id' => 'contact-website_url', 'wert' => $prefill_url, 'zusatz' => 'falls vorhanden', 'typ' => 'url', 'attr' => [ 'autocomplete' => 'url', 'inputmode' => 'url', 'placeholder' => 'ihre-firma.de' ] ] );
					hu_fahrplan_feld( 'name', 'Name', [ 'id' => 'contact-name', 'zusatz' => 'optional', 'attr' => [ 'autocomplete' => 'name' ] ] );
					?>
					<details class="fp-mehr">
						<summary>Noch etwas mitgeben</summary>
						<?php
						hu_fahrplan_feld( 'fp_notiz', 'Was sollte ich vorher wissen?', [ 'id' => 'contact-notiz', 'zusatz' => 'optional', 'typ' => 'textarea', 'hilfe' => '', 'attr' => [ 'rows' => '3', 'data-fp-muster' => '' ] ] );
						if ( ! empty( $referral_options ) ) {
							hu_fahrplan_feld( 'referral_source', 'Wie sind Sie auf mich aufmerksam geworden?', [ 'id' => 'contact-referral', 'zusatz' => 'optional', 'typ' => 'select', 'optionen' => $referral_options ] );
						}
						?>
					</details>
					<?php hu_fahrplan_einwilligung( 'consent', $consent_text ); ?>
				</div>
				<?php endif; ?>

				<?php
				hu_fahrplan_knoepfe( $submit_label, [
					'data-contact-submit' => '',
					'data-track-action'   => 'contact_submit',
					'data-track-category' => 'contact',
					'data-track-section'  => 'contact_superflow',
				] );
				?>
			</form>
			<?php
			hu_fahrplan_danke( [
				'text'        => $is_question ? 'Ihre Frage ist da. Ich lese sie selbst und schreibe Ihnen zurück.' : 'Ihre Anfrage ist da. Ich lese sie selbst und schreibe Ihnen zurück.',
				'termin'      => $is_question ? '' : $calendar_url,
				'termin_text' => 'Lieber gleich sprechen?',
				'attr'        => [
					'data-track-action'   => 'cta_click_contact_call_superflow',
					'data-track-category' => 'contact',
					'data-track-section'  => 'contact_superflow',
				],
			] );
			?>
			<noscript><p class="fp-ohne-skript">Ohne JavaScript sendet dieses Formular nicht. Schreiben Sie mir direkt an <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>.</p></noscript>
		</div>
		</div>
	</section>

	<nav class="kontakt-wege" aria-label="Andere Wege">
		<a href="<?php echo esc_url( $calendar_url ); ?>" data-track-action="cta_click_contact_call_superflow" data-track-category="contact" data-track-section="contact_intro"><small>Lieber sprechen</small><strong>Termin wählen</strong></a>
		<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><small>Lieber schreiben</small><strong><?php echo esc_html( $contact_email ); ?></strong></a>
		<a href="<?php echo esc_url( $agency_url ); ?>" data-track-action="contact_route_agency" data-track-category="contact" data-track-section="contact_routes"><small>Für Agenturen</small><strong>White-Label-Aufgabe beschreiben</strong></a>
		<?php if ( ! $is_offer_focus ) : // Wer laufende Kampagnen bespricht, wird nicht zum Marktcheck umgelenkt. ?>
		<a href="<?php echo esc_url( $energy_url ); ?>" data-track-action="contact_route_energy" data-track-category="contact" data-track-section="contact_routes"><small>Solar &amp; Wärmepumpe</small><strong>Zum Marktcheck</strong></a>
		<?php endif; ?>
	</nav>
</div>

<?php get_footer(); ?>
