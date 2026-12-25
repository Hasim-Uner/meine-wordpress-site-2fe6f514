<?php
/**
 * Contact page: option catalogues and focus copy.
 *
 * Anfragearten, Schwerpunkte, Budgets, Zeiträume und Leitfragen. Geladen von contact-page.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the Ersteinschaetzung belongs to the contact options.
 *
 * Formular und Enqueue fragen ohne Argument: dann entscheidet der Schalter im
 * Kanon (HU_EXPERIMENT_ERSTEINSCHAETZUNG). Der Validator fragt mit true, damit
 * eine Einsendung aus einer noch zwischengespeicherten Seite auch nach dem
 * Abschalten ankommt.
 *
 * @param bool $include_inactive Include the entry although the switch is off.
 * @return bool
 */
function nexus_contact_offers_first_assessment( $include_inactive = false ) {
	if ( ! function_exists( 'hu_first_assessment_key' ) ) {
		return false;
	}

	return $include_inactive || hu_first_assessment_enabled();
}

/**
 * Whether a request type is the Ersteinschaetzung.
 *
 * @param string $request_type Request type key.
 * @return bool
 */
function nexus_is_first_assessment_request( $request_type ) {
	return function_exists( 'hu_first_assessment_key' ) && hu_first_assessment_key() === (string) $request_type;
}

/**
 * Return the available contact request type options.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, array<string, string>>
 */
function nexus_get_contact_request_type_options( $include_inactive = false ) {
	$options = [
		'audit' => [
			'label'       => 'Marktcheck',
			'description' => 'Der saubere Ersteinstieg, wenn zuerst Klarheit und Priorisierung gebraucht werden.',
		],
		'analysis' => [
			'label'       => 'Website-Analyse',
			'description' => 'Für B2B-Websites, bei denen vor Relaunch, SEO oder Optimierung zuerst die Priorität geklärt werden soll.',
		],
		'project' => [
			'label'       => 'Projektanfrage',
			'description' => 'Für B2B-Projekte rund um WordPress, technisches SEO, Tracking und Conversion.',
		],
		'implementation' => [
			'label'       => 'Umsetzung / Optimierung',
			'description' => 'Für konkrete Korrekturen, Optimierungen oder einen klar umrissenen Umsetzungsbedarf.',
		],
		'ongoing' => [
			'label'       => 'Laufende Weiterentwicklung',
			'description' => 'Für planbare Growth-Kapazität und kontrollierte Weiterentwicklung ohne Abhängigkeit.',
		],
		'general' => [
			'label'       => 'Allgemeine Anfrage',
			'description' => 'Fragen, Kooperationen oder kurze Abstimmungen ohne Projektrahmen.',
		],
		'client'  => [
			'label'       => 'Bestehender Kunde',
			'description' => 'Laufende Themen, Priorisierung oder nächste Schritte im aktuellen Setup.',
		],
	];

	if ( nexus_contact_offers_first_assessment( $include_inactive ) ) {
		$options[ hu_first_assessment_key() ] = [
			'label'       => hu_first_assessment_text( 'label' ),
			'description' => hu_first_assessment_text( 'cta_note' ),
		];
	}

	return $options;
}

/**
 * Return the selectable contact request type labels.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, string>
 */
function nexus_get_contact_request_type_labels( $include_inactive = false ) {
	$labels = [];

	foreach ( nexus_get_contact_request_type_options( $include_inactive ) as $type_key => $definition ) {
		$labels[ $type_key ] = isset( $definition['label'] ) ? (string) $definition['label'] : (string) $type_key;
	}

	return $labels;
}

/**
 * Return the available contact focus options.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, array<string, mixed>>
 */
function nexus_get_contact_focus_options( $include_inactive = false ) {
	// Alle Schluessel bleiben gueltig (alte Links, zwischengespeicherte
	// Formulare). Die Labels der Gruppen-Schluessel aus
	// nexus_get_contact_project_focus_groups() sind die sichtbaren Vorhaben;
	// Mail, CRM und Aktivitaet tragen denselben Text.
	$options = [
		'audit_scope'      => [
			'label' => 'Marktcheck / Erstdiagnose',
			'types' => [ 'audit' ],
		],
		'followup_scope'   => [
			'label' => 'Website-Analyse / Priorisierung',
			'types' => [ 'analysis', 'project' ],
		],
		'implementation_scope' => [
			'label' => 'Bestehende Website übernehmen, warten, weiterentwickeln',
			'types' => [ 'implementation', 'project' ],
		],
		'takeover' => [
			'label' => 'WordPress-Übernahme-Check',
			'types' => [ 'project' ],
		],
		'wartung' => [
			'label' => 'WordPress-Wartung mit Anfrage-Test',
			'types' => [ 'project' ],
		],
		// Angebotsgebunden: nur ueber /meta-ads-solar-betreuung/ erreichbar,
		// nicht in der Vorhaben-Liste (nexus_get_contact_offer_focus_keys()).
		'meta_ads_betreuung' => [
			'label' => 'Meta-Ads-Betreuung für PV-Betriebe',
			'types' => [ 'project' ],
		],
		// Eigenes Vorhaben fuer Google Ads und Meta (/performance-marketing/).
		// Nicht 'performance': Dieser Schluessel steht seit jeher fuer Ladezeit.
		'kampagnen' => [
			'label' => 'Google Ads oder Meta betreuen lassen',
			'types' => [ 'project' ],
		],
		'ongoing_scope'    => [
			'label' => 'Laufende Weiterentwicklung',
			'types' => [ 'ongoing', 'client' ],
		],
		'website_strategy' => [
			'label' => 'Positionierung / Seitenbotschaft',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'seo'              => [
			'label' => 'Technisches SEO',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'performance'      => [
			'label' => 'Performance / Ladezeit',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'tracking'         => [
			'label' => 'Tracking und Messung',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'conversion'       => [
			'label' => 'Anfrageweg / Conversion-Optimierung',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'landingpage' => [
			'label' => 'WordPress-Landingpage für ein Angebot',
			'types' => [ 'project' ],
		],
		'website' => [
			'label' => 'Website oder Relaunch',
			'types' => [ 'project' ],
		],
		// Shop-Links (/woocommerce-agentur-hannover/, Startseite) waehlen das
		// Vorhaben Website vor und senden diesen Schluessel weiter, damit Mail
		// und CRM den Shop-Kontext tragen.
		'woocommerce' => [
			'label' => 'WooCommerce-Shop',
			'types' => [ 'project' ],
		],
		'landingpage_anfragestrecke' => [
			'label' => 'Landingpage oder Anfragestrecke',
			'types' => [ 'project' ],
		],
		'analyse_sonstiges' => [
			'label' => 'Analyse oder etwas anderes',
			'types' => [ 'project' ],
		],
		'anfragestrecke' => [
			'label' => 'Anfragestrecke · Landingpage, Formular, Tracking, CRM',
			'types' => [ 'project' ],
		],
		'energy' => [
			'label' => 'Anfragesystem Solar und Wärmepumpe',
			'types' => [ 'project' ],
		],
		'sofortkontakt' => [
			'label' => 'Sofortkontakt für vorhandene Anfragen',
			'types' => [ 'project' ],
		],
		'relaunch'         => [
			'label' => 'Relaunch oder neue Website',
			'types' => [ 'analysis', 'project', 'implementation' ],
		],
		'support'          => [
			'label' => 'Support / Weiterentwicklung',
			'types' => [ 'implementation', 'ongoing', 'client' ],
		],
		'existing_client'  => [
			'label' => 'Laufendes Projekt / Kundenanliegen',
			'types' => [ 'client' ],
		],
		'question'         => [
			'label' => 'Allgemeine Frage',
			'types' => [ 'general' ],
		],
		'cooperation'      => [
			'label' => 'Kooperation / Netzwerk / Sonstiges',
			'types' => [ 'general' ],
		],
	];

	// Thema und Typ tragen dieselbe Kennung: ?focus=ersteinschaetzung waehlt
	// damit beides vor, und die Typ/Thema-Pruefung bleibt unveraendert.
	if ( nexus_contact_offers_first_assessment( $include_inactive ) ) {
		$options[ hu_first_assessment_key() ] = [
			'label' => hu_first_assessment_text( 'label' ),
			'types' => [ hu_first_assessment_key() ],
		];
	}

	return $options;
}

/**
 * Die sieben sichtbaren Vorhaben der Projektanfrage (seit 19.11.2026,
 * Kampagnen seit 24.12.2026).
 *
 * Schluessel ist der Fokus, den die Option sendet, wenn sie in der Liste
 * gewaehlt wird; sein Label in nexus_get_contact_focus_options() ist der
 * sichtbare Text. `members` sind alle frueheren Fokus-Schluessel, die diese
 * Option vorauswaehlen (?focus=…). Jeder Schluessel aus
 * nexus_get_contact_focus_options() steht in genau einer Gruppe, die
 * Ersteinschaetzung ausgenommen (eigener Typ, eigenes Formular).
 *
 * @return array<string, string[]> Gruppen-Schluessel => Mitglieder.
 */
function nexus_get_contact_project_focus_groups() {
	return [
		'website'                    => [ 'website', 'relaunch', 'woocommerce' ],
		'landingpage_anfragestrecke' => [ 'landingpage_anfragestrecke', 'landingpage', 'anfragestrecke' ],
		'tracking'                   => [ 'tracking' ],
		'kampagnen'                  => [ 'kampagnen' ],
		'implementation_scope'       => [ 'implementation_scope', 'takeover', 'wartung', 'ongoing_scope', 'support', 'existing_client' ],
		'energy'                     => [ 'energy', 'sofortkontakt' ],
		'analyse_sonstiges'          => [ 'analyse_sonstiges', 'followup_scope', 'conversion', 'seo', 'performance', 'website_strategy', 'audit_scope', 'question', 'cooperation' ],
	];
}

/**
 * Angebotsgebundene Vorhaben der Projektanfrage.
 *
 * Diese Schluessel stehen in keiner der Gruppen und erscheinen nicht in
 * der Vorhaben-Liste. Nur ein Link mit ?focus=<schluessel> waehlt sie vor; das
 * Formular zeigt das Vorhaben dann sichtbar an und sendet genau diesen
 * Schluessel, damit Mail, CRM und Aktivitaet den Angebotskontext tragen.
 *
 * @return string[]
 */
function nexus_get_contact_offer_focus_keys() {
	return [ 'meta_ads_betreuung' ];
}

/**
 * Gruppe eines Fokus-Schluessels in der Projektanfrage.
 *
 * @param string $focus Fokus-Schluessel, auch ein frueherer.
 * @return string Gruppen-Schluessel oder '' fuer unbekannt.
 */
function nexus_get_contact_project_focus_group( $focus ) {
	foreach ( nexus_get_contact_project_focus_groups() as $group => $members ) {
		if ( in_array( (string) $focus, $members, true ) ) {
			return $group;
		}
	}

	return '';
}

/**
 * Return the selectable contact focus labels.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, string>
 */
function nexus_get_contact_focus_labels( $include_inactive = false ) {
	$labels = [];

	foreach ( nexus_get_contact_focus_options( $include_inactive ) as $focus_key => $definition ) {
		$labels[ $focus_key ] = isset( $definition['label'] ) ? (string) $definition['label'] : (string) $focus_key;
	}

	return $labels;
}

/**
 * Product briefing copy shared by the rendered intake and its topic switch.
 * The keys remain the existing request_type=project focus values.
 *
 * @return array<string, array<string, string>>
 */
function nexus_get_contact_project_focus_copy() {
	return [
		'seo' => [
			'messageLabel'       => 'Website, betroffene Seiten und beobachtetes Problem',
			'messageHelp'        => 'Welche URLs oder Seitentypen sind betroffen? Was fällt auf, und was wurde zuletzt geändert? Umfang und Preis werden vor dem Start vereinbart. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Website: … · Betroffene Seiten: … · Problem oder letzte Änderung: …',
			'submitLabel'        => 'SEO-Projekt anfragen',
		],
		'takeover' => [
			'messageLabel'       => 'Website und Anlass der Übernahme',
			'messageHelp'        => sprintf( 'Welche Website soll übernommen werden, und was bleibt liegen? Der Check kostet %s netto und beginnt erst nach Beauftragung. Bitte keine Passwörter eintragen.', hu_freelancer_takeover_check_price() ),
			'messagePlaceholder' => 'Website: … · Bisherige Betreuung: … · Als Nächstes soll …',
			'submitLabel'        => 'Übernahme-Check anfragen',
		],
		'wartung' => [
			'messageLabel'       => 'Website-Adresse und Ihr Anliegen',
			'messageHelp'        => sprintf( 'Ein kurzer Satz reicht. Läuft darauf ein WooCommerce-Shop, erwähnen Sie ihn bitte. Der Übernahme-Check für %s netto beginnt nach Beauftragung und wird bei Buchung der Wartung angerechnet. Bitte keine Zugangsdaten eintragen.', hu_freelancer_takeover_check_price() ),
			'messagePlaceholder' => 'https://ihre-firma.de – Wir möchten Updates und Kontaktformular regelmäßig prüfen lassen.',
			'submitLabel'        => 'Wartung anfragen',
		],
		'website' => [
			'messageLabel'       => 'Ihr Angebot und gewünschter Starttermin',
			'messageHelp'        => 'Welche Leistungen zeigen Sie, und bis wann soll die Website stehen?',
			'messagePlaceholder' => 'Wir bieten … an. Die Website soll … live gehen.',
			'submitLabel'        => 'Website-Projekt anfragen',
		],
		'landingpage' => [
			'messageLabel'       => 'Angebot, Besucherquelle und Termin',
			'messageHelp'        => 'Was bieten Sie an, woher kommen die Besucher und wann soll die Seite live gehen?',
			'messagePlaceholder' => 'Angebot: … · Besucherquelle: … · Gewünschter Termin: …',
			'submitLabel'        => 'Landingpage anfragen',
		],
		'anfragestrecke' => [
			'messageLabel'       => 'Angebot, Anfragequellen und CRM',
			'messageHelp'        => sprintf( 'Für welches Angebot sollen Anfragen kommen, woher kommen sie heute, und welches CRM nutzen Sie? Die Anfragestrecke kostet %1$s netto, mit CRM-Anbindung %2$s netto. Bitte keine Zugangsdaten eintragen.', hu_anfragestrecke_price(), hu_anfragestrecke_price( true ) ),
			'messagePlaceholder' => 'Angebot: … · Anfragen kommen heute über … · Unser CRM: …',
			'submitLabel'        => 'Anfragestrecke anfragen',
		],
		'energy' => [
			'messageLabel'       => 'Zielgebiet, Anfragequellen und Start',
			'messageHelp'        => 'In welcher Region möchten Sie Anfragen gewinnen, woher kommen sie heute und wann möchten Sie starten?',
			'messagePlaceholder' => 'Zielgebiet: … · Bisherige Anfragequellen: … · Gewünschter Start: …',
			'submitLabel'        => 'Anfragesystem anfragen',
		],
		'sofortkontakt' => [
			'messageLabel'       => 'Anfragequellen, CRM und Rückruf',
			'messageHelp'        => 'Wo gehen Ihre Anfragen ein, welches CRM nutzen Sie und wer übernimmt den Rückruf?',
			'messagePlaceholder' => 'Anfragen kommen über … · Unser CRM: … · Den Rückruf übernimmt …',
			'submitLabel'        => 'Sofortkontakt anfragen',
		],
		'meta_ads_betreuung' => [
			'messageLabel'       => 'Laufende Kampagnen, Einsatzgebiet und Weg der Anfragen',
			'messageHelp'        => 'Welche Kampagnen laufen auf Facebook und Instagram, wer betreut sie heute, wo montieren Sie und wo landen die Anfragen? Stichworte reichen. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Kampagnen: … · Betreut bisher: … · Einsatzgebiet: … · Anfragen landen in …',
			'submitLabel'        => 'Betreuung besprechen',
		],
		'kampagnen' => [
			'messageLabel'       => 'Angebot, laufende Werbung und Ziel',
			'messageHelp'        => 'Was bieten Sie an, wo werben Sie heute, und was kostet Sie eine Anfrage? Wenn Sie es nicht wissen, schreiben Sie das einfach. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Angebot: … · Werbung läuft bei … · Eine Anfrage kostet etwa …',
			'submitLabel'        => 'Betreuung anfragen',
		],
		'woocommerce' => [
			'messageLabel'       => 'Shop, Sortiment und Ziel',
			'messageHelp'        => 'Neuer Shop oder bestehender? Wie viele Produkte etwa, und was soll der Shop besser können? Stichworte reichen. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Shop: neu / bestehend unter … · Etwa … Produkte · Ziel: …',
			'submitLabel'        => 'Shop-Projekt anfragen',
		],
		'tracking' => [
			'messageLabel'       => 'Website, Messziel und aktuelles Setup',
			'messageHelp'        => 'Welche Website und welche Anfragen oder Buchungen sollen gemessen werden? Was läuft bereits, etwa GA4 oder Google Ads?',
			'messagePlaceholder' => 'Website: … · Wir möchten … messen. · Bisher läuft …',
			'submitLabel'        => 'Tracking anfragen',
		],
	];
}

/**
 * Frage und Antwort gehen als lesbarer Teil der bestehenden Nachricht ein.
 * Mit Konfigurator ist die Projektart bereits bekannt.
 */
function hu_contact_guided_questions( $configured_website, $configured_energy = false ) {
	$questions = [
		'website' => [
			'Was steht bei Ihrer Website an?',
			[ 'Eine neue Website', 'Ein Relaunch', 'Eine einzelne Angebotsseite', 'Ich brauche eine Einschätzung' ],
		],
		'landingpage_anfragestrecke' => [
			'Wo brauchen Sie Unterstützung?',
			[ 'Landingpage für ein Angebot', 'Mehr passende Anfragen', 'Formular verbessern', 'Anfragen ins CRM übertragen' ],
		],
		'tracking' => [
			'Was soll bei der Messung besser werden?',
			[ 'Tracking neu einrichten', 'Abweichende Zahlen klären', 'Doppelte Anfragen erkennen', 'Abschlüsse im CRM zuordnen' ],
		],
		'implementation_scope' => [
			'Was braucht Ihre bestehende Website?',
			[ 'Betreuung übernehmen', 'Regelmäßig warten', 'Fehler beheben', 'Neue Funktionen entwickeln' ],
		],
		'energy' => [
			'Für welche Anlagen suchen Sie Kunden?',
			[ 'Photovoltaik', 'Wärmepumpen', 'Stromspeicher', 'Mehrere Produkte' ],
		],
		'seo' => [
			'Was fällt Ihnen an Ihrer Website auf?',
			[ 'Seiten fehlen bei Google', 'Website lädt zu langsam', 'Weniger Besucher', 'Relaunch vorbereiten' ],
		],
		'conversion' => [
			'Wo hakt es bei Ihren Anfragen?',
			[ 'Zu wenige Anfragen', 'Unpassende Anfragen', 'Abbrüche im Formular', 'Ursache noch unklar' ],
		],
		'landingpage' => [
			'Woher kommen Ihre Besucher?',
			[ 'Google Ads', 'Facebook oder Instagram', 'Organische Suche', 'Mehrere Quellen' ],
		],
		'anfragestrecke' => [
			'Was möchten Sie zuerst verbessern?',
			[ 'Mehr Anfragen gewinnen', 'Passendere Anfragen erhalten', 'Herkunft messen', 'Übergabe an den Vertrieb' ],
		],
		'takeover' => [
			'Warum möchten Sie die Betreuung wechseln?',
			[ 'Bisherige Betreuung endet', 'Technische Probleme', 'Änderungen bleiben liegen', 'Ich möchte den Stand prüfen lassen' ],
		],
		'wartung' => [
			'Welche Website soll ich betreuen?',
			[ 'Unternehmenswebsite', 'WooCommerce-Shop', 'Mehrere Websites', 'Andere WordPress-Website' ],
		],
		'sofortkontakt' => [
			'Wo gehen Ihre Anfragen bisher ein?',
			[ 'Im E-Mail-Postfach', 'Im CRM', 'Bei einem Portal', 'An mehreren Stellen' ],
		],
		'meta_ads_betreuung' => [
			'Worum geht es bei Ihren Kampagnen?',
			[ 'Anfragen sind zu teuer', 'Zu wenige Termine', 'Abschlüsse sind unklar', 'Ich möchte die Betreuung abgeben' ],
		],
		'kampagnen' => [
			'Was soll Ihre Werbung besser machen?',
			[ 'Mehr passende Anfragen', 'Anfragen sind zu teuer', 'Ergebnis ist unklar', 'Ich möchte neu starten' ],
		],
		'woocommerce' => [
			'Worum geht es bei Ihrem Shop?',
			[ 'Ein neuer Shop', 'Ein Relaunch', 'Den bestehenden Shop verbessern', 'Ich brauche eine Einschätzung' ],
		],
		'analyse_sonstiges' => [
			'Was stört Sie gerade am meisten?',
			[ 'Zu wenige Anfragen', 'Unpassende Anfragen', 'Die Website ist veraltet', 'Die Zahlen passen nicht zusammen' ],
		],
		'performance' => [
			'Wann ist Ihre Website zu langsam?',
			[ 'Beim ersten Aufruf', 'Auf dem Smartphone', 'Beim Ausfüllen des Formulars', 'Im Shop' ],
		],
	];
	// Produkte stehen beim konfigurierten Anfragesystem schon fest.
	if ( $configured_energy ) {
		$questions['energy'] = [
			'Woher kommen Ihre Anfragen heute?',
			[ 'Portale und gekaufte Leads', 'Empfehlungen', 'Eigene Werbung', 'Es kommen kaum welche' ],
		];
	}
	if ( $configured_website ) {
		$questions['website'] = [
			'Was soll Ihre neue Website leisten?',
			[ 'Anfragen gewinnen', 'Leistungen vorstellen', 'Bei Google gefunden werden', 'Buchungen ermöglichen' ],
		];
	}
	return $questions;
}

/**
 * Return the available budget options for implementation and ongoing requests.
 *
 * @return array<string, string>
 */
function nexus_get_contact_budget_options() {
	return [
		'under_2000' => 'unter 2.000 EUR',
		'2000_5000'  => '2.000 - 5.000 EUR',
		'5000_10000' => '5.000 - 10.000 EUR',
		'10000_plus' => '10.000 EUR+',
	];
}

/**
 * Return the selectable advertising platforms for tracking intake forms.
 *
 * Rendered as single checkboxes named `ad_platform_<key>`, not as a group.
 * The shared form JS flattens FormData into a JSON object, so repeated field
 * names would overwrite each other — distinct names keep every selection.
 *
 * @return array<string, string>
 */
function nexus_get_contact_ad_platform_options() {
	return [
		'google_ads' => 'Google Ads',
		'meta'       => 'Meta (Facebook/Instagram)',
		'microsoft'  => 'Microsoft Ads',
		'linkedin'   => 'LinkedIn Ads',
		'tiktok'     => 'TikTok Ads',
		'other'      => 'Andere',
	];
}

/**
 * Return the available monthly advertising budget ranges for tracking intakes.
 *
 * Separate from nexus_get_contact_budget_options(): that one asks for the
 * project budget, this one for recurring media spend.
 *
 * @return array<string, string>
 */
function nexus_get_contact_ad_budget_options() {
	return [
		'under_1000' => 'unter 1.000 € pro Monat',
		'1000_5000'  => '1.000 – 5.000 € pro Monat',
		'5000_15000' => '5.000 – 15.000 € pro Monat',
		'15000_plus' => 'über 15.000 € pro Monat',
		'unsure'     => 'Noch offen',
	];
}

/**
 * Return the available timing options for follow-up, implementation and client requests.
 *
 * @return array<string, string>
 */
function nexus_get_contact_timeline_options() {
	return [
		'this_week'         => 'Heute / diese Woche',
		'two_to_four_weeks' => 'In 2-4 Wochen',
		'this_quarter'      => 'In diesem Quartal',
		'flexible'          => 'Noch offen',
	];
}
