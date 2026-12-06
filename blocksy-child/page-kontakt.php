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

// Sichtbar sind drei Formulare: Projektanfrage, Website-Analyse
// (?type=analysis, Conversion-Analyse) und die Ersteinschaetzung. Fruehere
// Typen aus alten Links (audit, implementation, ongoing, general, client)
// fuehren seit dem 19.11.2026 in die Projektanfrage; der Server nimmt sie
// fuer zwischengespeicherte Formulare weiter an.
$public_request_types = array_merge( [ 'project', 'analysis' ], function_exists( 'hu_first_assessment_key' ) ? [ hu_first_assessment_key() ] : [] );
if ( isset( $request_type_options[ $requested_type ] ) && ! in_array( $requested_type, $public_request_types, true ) ) {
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
	// Sechs Vorhaben statt einzelner Themen (nexus_get_contact_project_focus_groups()).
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

$hero_titles = [
	'audit'          => 'Was soll zuerst fachlich geprüft werden?',
	'analysis'       => 'Was soll auf Ihrer Website klarer werden?',
	'project'        => 'Worum geht es bei Ihrem Projekt?',
	'implementation' => 'Was soll technisch sauber umgesetzt werden?',
	'ongoing'        => 'Was soll planbar besser werden?',
	'general'        => 'Worum geht es?',
	'client'         => 'Was ist der nächste sinnvolle Schritt?',
];
$submit_labels = [
	'audit'          => 'Marktcheck anfragen',
	'analysis'       => 'Website-Analyse anfragen',
	'project'        => 'Projekt anfragen',
	'implementation' => 'Umsetzung anfragen',
	'ongoing'        => 'Weiterentwicklung anfragen',
	'general'        => 'Anfrage senden',
	'client'         => 'Kundenanliegen senden',
];

$current_type_label  = isset( $request_type_options[ $selected_type ]['label'] ) ? (string) $request_type_options[ $selected_type ]['label'] : 'Projektanfrage';
$hero_title          = isset( $hero_titles[ $selected_type ] ) ? $hero_titles[ $selected_type ] : $hero_titles['project'];
$submit_label        = isset( $submit_labels[ $selected_type ] ) ? $submit_labels[ $selected_type ] : $submit_labels['project'];
$message_minlength   = 'general' === $selected_type ? 18 : 24;
$show_timeline_field = in_array( $selected_type, [ 'analysis', 'project', 'implementation', 'ongoing', 'client' ], true );
$show_budget_field   = in_array( $selected_type, [ 'project', 'implementation', 'ongoing' ], true );
$is_scoped_focus     = '' !== $selected_focus;
$visible_step_count  = 3 - ( $is_scoped_focus ? 1 : 0 );
$form_title          = $is_scoped_focus ? 'Zwei kurze Schritte. Direkte fachliche Einordnung.' : 'Drei kurze Schritte. Klare Anfrage statt langem Briefing.';
$form_intro          = $is_scoped_focus ? 'Seite, Engpass, Ziel – mehr brauche ich für den ersten fachlichen Check nicht.' : 'Nur die Angaben, die ich für eine erste fachliche Einordnung wirklich brauche.';
$message_step_title  = $is_scoped_focus ? 'Wo liegt der Engpass?' : 'Was soll messbar besser werden?';
$message_label       = 'Ausgangslage und Ziel';
$message_help        = 'Nennen Sie Seite, Angebot und Engpass. Das reicht für eine erste fachliche Einordnung.';
$message_placeholder = '';
$project_focus_copy  = nexus_get_contact_project_focus_copy();
$form_eyebrow        = 'Projektbriefing';
$page_classes        = 'site-main doku contact-page' . ( $is_scoped_focus ? ' contact-page--scoped' : '' );
$website_placeholder = 'https://example.de';

$website_scope = nexus_get_website_request_scope( [
	'focus' => $selected_focus, 'request_type' => $selected_type,
] + wp_unslash( $_GET ) );
if ( is_wp_error( $website_scope ) ) { $website_scope = []; }
$energy_scope = nexus_get_energy_request_scope( [
	'focus' => $selected_focus, 'request_type' => $selected_type,
] + wp_unslash( $_GET ) );
if ( is_wp_error( $energy_scope ) ) { $energy_scope = []; }
if ( 'energy' === $selected_focus ) {
	$hero_title = 'Ihr Anfragesystem für Solar und Wärmepumpe.';
	$form_intro = 'Beschreiben Sie Ihr Zielgebiet, Ihre bisherigen Anfragequellen und den gewünschten Start.';
	$message_step_title = 'Welche Anfragen möchten Sie gewinnen?';
	$submit_label = 'Anfragesystem anfragen';
} elseif ( 'sofortkontakt' === $selected_focus ) {
	$hero_title = 'Vorhandene Anfragen schneller bearbeiten.';
	$form_intro = 'Beschreiben Sie, wo Ihre Anfragen eingehen, welches CRM Sie nutzen und wer zurückruft.';
	$message_step_title = 'Wo kommen Ihre Anfragen heute an?';
	$submit_label = 'Sofortkontakt anfragen';
}
if ( 'website' === $selected_focus ) {
	$hero_title = 'Was soll Ihre Anfrage-Website können?';
	$form_title = empty( $website_scope ) ? 'Zwei kurze Schritte zu Ihrer Website-Anfrage.' : 'Ihr Umfang steht. Zwei kurze Schritte zur Anfrage.';
	$form_intro = 'Beschreiben Sie kurz Ihr Angebot und den gewünschten Starttermin.';
	$message_step_title = 'Was bieten Sie an, und bis wann soll die Website stehen?';
	$submit_label = 'Website-Projekt anfragen';
} elseif ( 'landingpage' === $selected_focus ) {
	$hero_title = 'Eine Landingpage für Ihr Angebot.';
	$form_title = 'Zwei kurze Schritte zu Ihrer Landingpage-Anfrage.';
	$form_intro = 'Beschreiben Sie Ihr Angebot, die geplante Besucherquelle und den gewünschten Termin.';
	$message_step_title = 'Welches Angebot soll die Landingpage verkaufen?';
} elseif ( 'anfragestrecke' === $selected_focus ) {
	$hero_title = 'Ihre Anfragestrecke: von der Seite bis zum Vertrieb.';
	$form_title = 'Zwei kurze Schritte zu Ihrer Anfragestrecke.';
	$form_intro = 'Beschreiben Sie Ihr Angebot, woher Anfragen heute kommen und welches CRM Sie nutzen. Ihre Anfrage ist unverbindlich.';
	$message_step_title = 'Für welches Angebot sollen Anfragen kommen?';
} elseif ( 'takeover' === $selected_focus ) {
	$hero_title = 'Ihre bestehende WordPress-Website übernehmen.';
	$form_title = 'Zwei kurze Schritte zum Übernahme-Check.';
	$form_intro = 'Beschreiben Sie Ihre Website und den Anlass der Übernahme. Ihre Anfrage ist unverbindlich.';
	$message_step_title = 'Welche Website soll übernommen werden?';
} elseif ( 'wartung' === $selected_focus ) {
	$hero_title = 'WordPress-Wartung mit Anfrage-Test.';
	$form_title = 'Zwei kurze Schritte zur Wartungsanfrage.';
	$form_intro = 'Nennen Sie Ihre Website und kurz, worauf ich bei der Wartung achten soll. Ich melde mich zu Ihrer Anfrage und zum möglichen Start.';
	$message_step_title = 'Welche Website soll gewartet werden?';
} elseif ( 'tracking' === $selected_focus && 'project' === $selected_type ) {
	$hero_title = 'Worum geht es bei Ihrem Tracking-Projekt?';
	$form_title = 'Zwei kurze Schritte zu Ihrer Tracking-Anfrage.';
	$form_intro = 'Beschreiben Sie kurz Ihre Website, genutzte Systeme (GA4, GTM, Ads) und Ihr Messziel. Ihre Anfrage ist unverbindlich.';
	$message_step_title = 'Was soll gemessen oder bereinigt werden?';
} elseif ( 'seo' === $selected_focus && 'project' === $selected_type ) {
	$hero_title = 'Technisches SEO für Ihre WordPress-Website.';
	$form_title = 'Zwei kurze Schritte zu Ihrer SEO-Projektanfrage.';
	$form_intro = 'Beschreiben Sie die betroffenen Seiten und das beobachtete Problem. Ihre Anfrage ist unverbindlich; Umfang und Preis klären wir vor dem Start.';
	$message_step_title = 'Welche Seiten machen Probleme?';
}

if ( 'project' === $selected_type && isset( $project_focus_copy[ $selected_focus ] ) ) {
	$focus_copy          = $project_focus_copy[ $selected_focus ];
	$message_label       = $focus_copy['messageLabel'];
	$message_help        = $focus_copy['messageHelp'];
	$message_placeholder = $focus_copy['messagePlaceholder'];
	$submit_label        = $focus_copy['submitLabel'];
}

// Versuch Ersteinschätzung (/kontakt/?focus=ersteinschaetzung). Den Typ gibt
// es nur bei eingeschaltetem Schalter; alle Texte kommen aus dem Kanon.
$is_first_assessment = function_exists( 'nexus_is_first_assessment_request' ) && nexus_is_first_assessment_request( $selected_type );
if ( $is_first_assessment ) {
	$hero_title   = hu_first_assessment_text( 'title' );
	$submit_label = hu_first_assessment_text( 'submit' );
	$form_eyebrow = hu_first_assessment_text( 'label' );
	$form_title   = hu_first_assessment_text( 'card_title' );
}

// Kopf "Was passiert danach?" auf jeder Variante. Antwortzeit aus dem Kanon;
// der Satz zur kostenlosen Ersteinschaetzung nur, solange der Versuch laeuft.
$after_text = 'Ich lese jede Anfrage selbst und antworte ' . $response_window . ' — mit Rückfragen oder einem Festpreis.';
if ( $is_first_assessment ) {
	$after_text .= ' Die ' . hu_first_assessment_text( 'label' ) . ' ist kostenlos und verpflichtet zu nichts.';
} elseif ( 'project' === $selected_type ) {
	$after_text .= ' Die Anfrage ist unverbindlich. Ein Projekt beginnt erst nach Ihrer Zusage.';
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
?>

<div class="<?php echo esc_attr( $page_classes ); ?>" data-track-section="contact_page">
	<div class="contact-page__shell">
		<aside class="contact-intro" aria-labelledby="contact-title">
			<?php // Zwei Gruppen, damit mobil das Formular direkt auf den Titel folgen kann (contact.css). ?>
			<div class="contact-intro__kopf">
				<p class="contact-eyebrow"><?php echo esc_html( $current_type_label ); ?></p>
				<h1 id="contact-title" class="contact-title"><?php echo esc_html( $hero_title ); ?></h1>
				<div class="contact-after">
					<p class="contact-after__label">Was passiert danach?</p>
					<p class="contact-after__text"><?php echo esc_html( $after_text ); ?></p>
				</div>
				<?php if ( ! $is_first_assessment ) : ?>
				<p class="contact-lead">WordPress, Tracking, Conversion oder technisches SEO: kurz einordnen, Engpass benennen, direkt bei mir landen.</p>
				<?php endif; ?>
				<p class="contact-alternatives">
					<a href="<?php echo esc_url( $calendar_url ); ?>" data-track-action="cta_click_contact_call_superflow" data-track-category="contact" data-track-section="contact_intro">Termin wählen</a>
					<span>oder</span>
					<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">E-Mail schreiben</a>
				</p>
			</div>

			<div class="contact-intro__mehr">
				<div class="contact-intro__facts" aria-label="Ablauf">
					<p><span>01</span><strong>Einordnen</strong> Kontext statt langem Briefing-Fragebogen.</p>
					<p><span>02</span><strong>Prüfen</strong> Ich lese jede Anfrage selbst.</p>
					<p><span>03</span><strong>Antwort</strong> Persönlich <?php echo esc_html( $response_window ); ?>.</p>
				</div>

				<?php // Die Weiche steht immer da: auch wer über einen Angebotslink kommt, kann eine Agentur sein. ?>
				<nav class="contact-route-list" aria-label="Andere Einstiege">
					<p class="contact-route-list__label">Andere Einstiege</p>
					<a href="<?php echo esc_url( $agency_url ); ?>" data-track-action="contact_route_agency" data-track-category="contact" data-track-section="contact_routes">
						<span>Für Agenturen</span><strong>White-Label-Aufgabe beschreiben</strong>
					</a>
					<a href="<?php echo esc_url( $energy_url ); ?>" data-track-action="contact_route_energy" data-track-category="contact" data-track-section="contact_routes">
						<span>Solar &amp; Wärmepumpe</span><strong>Zum Marktcheck</strong>
					</a>
				</nav>

				<a class="contact-direct-mail" href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
			</div>
		</aside>

		<section class="contact-form-panel" id="kontakt-form" aria-labelledby="contact-form-title">
			<header class="contact-section-head">
				<div class="contact-section-head__meta">
					<p class="contact-section-head__eyebrow"><?php echo esc_html( $form_eyebrow ); ?></p>
					<p class="contact-section-head__trust"><span aria-hidden="true">●</span> Persönlich geprüft · Antwort <?php echo esc_html( $response_window ); ?></p>
				</div>
				<h2 id="contact-form-title"><?php echo esc_html( $form_title ); ?></h2>
				<?php if ( ! $is_first_assessment ) : ?>
				<p><?php echo esc_html( $form_intro ); ?></p>
				<?php endif; ?>
			</header>

			<div class="contact-error-summary is-hidden" role="alert" aria-live="assertive" data-contact-error-summary tabindex="-1">
				<p class="contact-error-summary__title">Bitte prüfen Sie folgende Angaben:</p>
				<ul class="contact-error-summary__list" data-contact-error-list></ul>
			</div>

			<form class="contact-form contact-form--superflow" data-contact-form
				data-contact-events-variant="<?php echo esc_attr( $is_first_assessment ? 'kurz' : ( $is_scoped_focus ? 'mit_thema' : 'ohne_thema' ) ); ?>"
				<?php if ( 'project' === $selected_type ) : ?>data-contact-focus-copy="<?php echo esc_attr( wp_json_encode( $project_focus_copy ) ); ?>"<?php endif; ?>
				action="<?php echo esc_url( $rest_endpoint ); ?>" method="post" novalidate>
				<?php if ( ! empty( $energy_scope ) ) : ?>
				<p class="contact-website-scope" data-energy-scope><?php echo esc_html( nexus_get_energy_scope_summary( $energy_scope ) ); ?></p>
				<input type="hidden" name="products" value="<?php echo esc_attr( $energy_scope['products'] ); ?>">
				<?php endif; ?>
				<?php if ( ! empty( $website_scope ) ) : ?>
				<p class="contact-website-scope" data-website-scope><?php echo esc_html( nexus_get_website_scope_summary( $website_scope ) ); ?></p>
				<input type="hidden" name="seiten" value="<?php echo esc_attr( $website_scope['seiten'] ); ?>">
				<input type="hidden" name="kurz" value="<?php echo esc_attr( $website_scope['kurz'] ); ?>">
				<input type="hidden" name="standard" value="<?php echo esc_attr( $website_scope['standard'] ); ?>">
				<input type="hidden" name="leistung" value="<?php echo esc_attr( $website_scope['leistung'] ); ?>">
				<input type="hidden" name="art" value="<?php echo esc_attr( $website_scope['art'] ); ?>">
				<input type="hidden" name="tracking" value="<?php echo esc_attr( $website_scope['tracking'] ); ?>">
				<?php foreach ( [ 'texte', 'screendesign', 'crm', 'dashboard', 'design' ] as $option ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( $website_scope[ $option ] ); ?>">
				<?php endforeach; ?>
				<?php if ( $website_scope['screendesign'] ) : ?>
				<input type="hidden" name="design_layouts" value="<?php echo esc_attr( $website_scope['design_layouts'] ); ?>">
				<?php endif; ?>
				<?php endif; ?>

				<div class="contact-form__honeypot" aria-hidden="true">
					<label for="contact-company-website">Website</label>
					<input id="contact-company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
				</div>

				<input type="hidden" name="landing_page_url" value="">
				<input type="hidden" name="entry_page_url" value="">
				<input type="hidden" name="previous_internal_url" value="">
				<input type="hidden" name="referrer_url" value="">
				<input type="hidden" name="ads_source" id="ads_source" value="">
				<input type="hidden" name="ads_keyword" id="ads_keyword" value="">
				<input type="hidden" name="utm_medium" id="utm_medium" value="">
				<input type="hidden" name="utm_campaign" id="utm_campaign" value="">
				<input type="hidden" name="gclid" id="gclid" value="">
				<input type="hidden" name="matchtype" id="matchtype" value="">
				<input type="radio" name="request_type" value="<?php echo esc_attr( $selected_type ); ?>" data-contact-type-input checked required hidden>

				<?php if ( ! $is_first_assessment ) : ?>
				<div class="contact-flow-progress" aria-label="Fortschritt">
					<div>
						<span data-contact-step-label><?php echo esc_html( sprintf( 'Schritt 1 von %d', $visible_step_count ) ); ?></span>
						<strong data-contact-progress-value><?php echo esc_html( (string) (int) round( 100 / max( 1, $visible_step_count ) ) . '%' ); ?></strong>
					</div>
					<div class="contact-flow-progress__bar" aria-hidden="true"><span data-contact-progress-fill></span></div>
				</div>
				<?php endif; ?>

				<div class="contact-flow-stage">
					<?php if ( $is_first_assessment ) : // Kurzvariante: ein Schritt, drei Felder. Thema und Typ sind fest, der Name entfällt. Ohne data-contact-step-label: contact.js nutzt das Attribut für die Fortschrittszeile. ?>
					<input type="hidden" name="focus" value="<?php echo esc_attr( $selected_type ); ?>">
					<section class="contact-flow-step contact-flow-step--short" data-contact-step="message">
						<div class="contact-field" data-contact-field="website_url">
							<label for="contact-website"><?php echo esc_html( hu_first_assessment_text( 'website_label' ) ); ?></label>
							<input id="contact-website" name="website_url" type="url" autocomplete="url" inputmode="url" placeholder="<?php echo esc_attr( $website_placeholder ); ?>" value="<?php echo esc_attr( $prefill_url ); ?>" required aria-describedby="contact-website-error" data-contact-website data-contact-required-error="<?php echo esc_attr( hu_first_assessment_text( 'website_missing' ) ); ?>">
							<p class="contact-field__error is-hidden" id="contact-website-error" aria-live="polite"></p>
						</div>
						<div class="contact-field" data-contact-field="message">
							<label for="contact-message"><?php echo esc_html( hu_first_assessment_text( 'goal_label' ) ); ?> <span><?php echo esc_html( hu_first_assessment_text( 'goal_hint' ) ); ?></span></label>
							<input id="contact-message" name="message" type="text" maxlength="<?php echo esc_attr( (string) HU_FIRST_ASSESSMENT_GOAL_MAXLENGTH ); ?>" data-contact-message data-contact-message-optional>
						</div>
						<div class="contact-field" data-contact-field="email">
							<label for="contact-email">E-Mail</label>
							<input id="contact-email" name="email" type="email" autocomplete="email" inputmode="email" required aria-describedby="contact-email-error"<?php echo '' !== $prefill_url ? ' autofocus' : ''; // raw-ok -- static attribute. ?>>
							<p class="contact-field__error is-hidden" id="contact-email-error" aria-live="polite"></p>
						</div>
						<label class="contact-consent" data-contact-field="consent">
							<input type="checkbox" name="consent" value="1" required aria-describedby="contact-consent-error">
							<span>Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden. Mehr dazu in der <a href="<?php echo esc_url( $privacy_url ); ?>">Datenschutzerklärung</a>.</span>
							<p class="contact-field__error is-hidden" id="contact-consent-error" aria-live="polite"></p>
						</label>
					</section>
					<?php else : ?>
					<section class="contact-flow-step" data-contact-step="focus" data-contact-step-label="Thema" <?php echo $is_scoped_focus ? 'data-contact-step-skip="true"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static boolean attribute ?>>
						<div class="contact-step-head"><span>01</span><p><?php echo esc_html( 'project' === $selected_type ? 'Was steht an?' : 'Worum geht es?' ); ?></p></div>
						<div class="contact-field" data-contact-field="focus">
							<label for="contact-focus" data-contact-focus-label><?php echo esc_html( 'project' === $selected_type ? 'Vorhaben' : 'Welcher Bereich soll zuerst geprüft werden?' ); ?></label>
							<p id="contact-focus-help" class="contact-field__help" data-contact-focus-help>Wählen Sie, was Ihrem Vorhaben am nächsten kommt.</p>
							<select id="contact-focus" name="focus" required data-contact-focus-select aria-describedby="contact-focus-help contact-focus-error">
								<option value="" <?php selected( '', $selected_focus ); ?> disabled>Bitte auswählen</option>
								<?php foreach ( $public_focus_options as $focus_key => $focus_definition ) : ?>
									<option value="<?php echo esc_attr( $focus_key ); ?>" data-types="<?php echo esc_attr( implode( ',', array_map( 'sanitize_key', (array) $focus_definition['types'] ) ) ); ?>" <?php selected( $selected_focus, $focus_key ); ?>><?php echo esc_html( $focus_definition['label'] ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="contact-field__error is-hidden" id="contact-focus-error" aria-live="polite"></p>
						</div>
					</section>

					<section class="contact-flow-step" data-contact-step="message" data-contact-step-label="Ausgangslage">
						<div class="contact-step-head"><span><?php echo esc_html( $is_scoped_focus ? '01' : '02' ); ?></span><p><?php echo esc_html( $message_step_title ); ?></p></div>
						<div class="contact-field" data-contact-field="message">
							<label for="contact-message" data-contact-message-label><?php echo esc_html( $message_label ); ?></label>
							<p id="contact-message-help" class="contact-field__help" data-contact-message-help><?php echo esc_html( $message_help ); ?></p>
							<textarea id="contact-message" name="message" rows="6" required minlength="<?php echo esc_attr( (string) $message_minlength ); ?>" placeholder="<?php echo esc_attr( $message_placeholder ); ?>" aria-describedby="contact-message-help contact-message-error" data-contact-message><?php echo esc_textarea( $prefill_message ); ?></textarea>
							<p class="contact-field__error is-hidden" id="contact-message-error" aria-live="polite"></p>
						</div>

						<div class="contact-brief-meta">
							<div class="contact-field">
								<label for="contact-website">Website <span>optional</span></label>
								<input id="contact-website" name="website_url" type="url" autocomplete="url" inputmode="url" placeholder="<?php echo esc_attr( $website_placeholder ); ?>" value="<?php echo esc_attr( $prefill_url ); ?>">
							</div>
							<div class="contact-field<?php echo esc_attr( $show_timeline_field ? '' : ' is-hidden' ); ?>" data-contact-context-field="timeline">
								<label for="contact-timeline" data-contact-timeline-label>Zeitfenster <span>optional</span></label>
								<select id="contact-timeline" name="timeline" data-contact-timeline-select>
									<option value="" selected>Optional auswählen</option>
									<?php foreach ( $timeline_options as $timeline_key => $timeline_option_label ) : ?>
										<option value="<?php echo esc_attr( $timeline_key ); ?>"><?php echo esc_html( $timeline_option_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					</section>

					<section class="contact-flow-step" data-contact-step="identity" data-contact-step-label="Kontakt">
						<div class="contact-step-head"><span><?php echo esc_html( $is_scoped_focus ? '02' : '03' ); ?></span><p>Wie erreiche ich Sie?</p></div>
						<div class="contact-form__row">
							<div class="contact-field" data-contact-field="name">
								<label for="contact-name">Name</label>
								<input id="contact-name" name="name" type="text" autocomplete="name" required aria-describedby="contact-name-error">
								<p class="contact-field__error is-hidden" id="contact-name-error" aria-live="polite"></p>
							</div>
							<div class="contact-field" data-contact-field="email">
								<label for="contact-email">E-Mail</label>
								<input id="contact-email" name="email" type="email" autocomplete="email" required aria-describedby="contact-email-error">
								<p class="contact-field__error is-hidden" id="contact-email-error" aria-live="polite"></p>
							</div>
						</div>

						<?php if ( ! empty( $referral_options ) ) : ?>
							<div class="contact-field">
								<label for="contact-referral">Wie sind Sie auf mich aufmerksam geworden? <span>optional</span></label>
								<select id="contact-referral" name="referral_source">
									<option value="" selected>Optional auswählen</option>
									<?php foreach ( $referral_options as $referral_key => $referral_label ) : ?>
										<option value="<?php echo esc_attr( $referral_key ); ?>"><?php echo esc_html( $referral_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endif; ?>

						<?php
						// Früher stand hier zusätzlich LinkedIn. Für die erste Einordnung
						// qualifiziert der Budgetrahmen, das Profil nicht; der Server nimmt
						// linkedin_url aus älteren Formularen weiterhin an.
						?>
						<?php if ( $show_budget_field ) : ?>
							<details class="contact-optional" data-contact-optional>
								<summary class="contact-optional__toggle"><span>Budgetrahmen angeben <small>optional</small></span><span aria-hidden="true">+</span></summary>
								<div class="contact-optional__body">
									<div class="contact-field" data-contact-context-field="budget">
										<label for="contact-budget">Budget <span>optional</span></label>
										<select id="contact-budget" name="budget">
											<option value="" selected>Optional auswählen</option>
											<?php foreach ( $budget_options as $budget_key => $budget_label ) : ?>
												<option value="<?php echo esc_attr( $budget_key ); ?>"><?php echo esc_html( $budget_label ); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							</details>
						<?php endif; ?>

						<label class="contact-consent" data-contact-field="consent">
							<input type="checkbox" name="consent" value="1" required aria-describedby="contact-consent-error">
							<span>Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden. Mehr dazu in der <a href="<?php echo esc_url( $privacy_url ); ?>">Datenschutzerklärung</a>.</span>
							<p class="contact-field__error is-hidden" id="contact-consent-error" aria-live="polite"></p>
						</label>
					</section>
					<?php endif; ?>
				</div>

				<div class="contact-form__actions contact-form__actions--flow">
					<div class="contact-form__assurance" aria-label="Bearbeitung">
						<strong>Direkt bei mir.</strong>
						<span>Kein Vertriebsteam, keine Sales-Schleife.</span>
					</div>
					<div class="contact-form__button-row">
						<button class="contact-btn contact-btn--ghost" type="button" data-contact-prev hidden>Zurück</button>
						<button class="contact-btn contact-btn--primary" type="button" data-contact-next hidden>Weiter</button>
						<button class="contact-submit" type="submit" data-contact-submit data-contact-submit-label="<?php echo esc_attr( $submit_label ); ?>" data-track-action="contact_submit" data-track-category="contact" data-track-section="contact_superflow"><?php echo esc_html( $submit_label ); ?></button>
					</div>
					<a class="contact-form__aux-link" href="<?php echo esc_url( $calendar_url ); ?>" data-track-action="cta_click_contact_call_superflow" data-track-category="contact" data-track-section="contact_superflow">Lieber direkt Termin buchen <span aria-hidden="true">→</span></a>
					<?php if ( $is_first_assessment ) : ?>
					<p class="contact-form__promise"><?php echo esc_html( hu_first_assessment_text( 'submit_note' ) ); ?></p>
					<?php else : ?>
					<p class="contact-form__promise">Sie bekommen <?php echo esc_html( $response_window ); ?> eine Antwort von mir persönlich. Keine automatische Mailserie.</p>
					<?php endif; ?>
				</div>

				<div class="contact-form__feedback" data-contact-feedback aria-live="polite" role="status"></div>
			</form>
		</section>
	</div>
</div>

<?php get_footer(); ?>
