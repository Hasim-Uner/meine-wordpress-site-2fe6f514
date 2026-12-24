<?php
/**
 * Marktcheck intake: option catalogues.
 *
 * Status-, Prioritäts- und Feldoptionen des Intakes. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the internal review status map.
 *
 * @return array<string, string>
 */
function nexus_get_review_status_options() {
	return [
		'new'       => 'Neu',
		'in_review' => 'In Bearbeitung',
		'sent'      => 'Rückmeldung gesendet',
		'won'       => 'Gespräch / Auftrag',
		'archived'  => 'Archiviert',
	];
}

/**
 * Return the priority map for review requests.
 *
 * @return array<string, string>
 */
function nexus_get_review_priority_options() {
	return [
		'normal' => 'Normal',
		'high'   => 'Hoch',
	];
}

/**
 * Return the selectable focus areas from the intake form.
 *
 * @return array<string, string>
 */
function nexus_get_review_focus_area_options() {
	return [
		'seo_visibility'            => 'SEO / Sichtbarkeit',
		'performance_cwv'           => 'Performance / Core Web Vitals',
		'conversion_inquiry_flow'   => 'Conversion / Anfrageführung',
		'tracking_data_quality'     => 'Tracking / Datenqualität',
		'positioning_page_message'  => 'Positionierung / Seitenbotschaft',
		'not_sure_yet'              => 'Ich bin mir noch nicht sicher',
	];
}

/**
 * Return the selectable primary goals from the intake form.
 *
 * @return array<string, string>
 */
function nexus_get_review_primary_goal_options() {
	return [
		'more_qualified_inquiries'         => 'mehr qualifizierte Anfragen',
		'clearer_positioning'              => 'klarere Positionierung',
		'better_google_visibility'         => 'bessere Sichtbarkeit bei Google',
		'better_user_guidance_conversion'  => 'bessere Nutzerführung / Conversion',
		'better_technical_quality'         => 'bessere technische Qualität',
		'clearer_decision_data'            => 'klarere Datenbasis für Entscheidungen',
	];
}

/**
 * Return the supported audit request types.
 *
 * @return array<string, string>
 */
function nexus_get_audit_request_type_options() {
	return [
		'growth_audit'     => 'Marktcheck',
		'b2b_system_intake' => 'Marktcheck',
		'growth_blueprint' => 'Growth Blueprint',
		'implementation'   => 'Umsetzung / Weiterentwicklung',
		'anfragesystem_analyse' => 'Anfragesystem-Analyse',
		'sofortkontakt_setup' => 'Sofortkontakt-Setup',
	];
}

/**
 * Return the public label for the energy-systems intake variant.
 *
 * @return string
 */
function nexus_get_energy_intake_variant_label() {
	return 'Branchen-Landingpage: Solar / Wärmepumpe / Speicher';
}

/**
 * Check whether the request comes from the simplified marketcheck landing page.
 *
 * @param string $variant Intake variant slug.
 * @return bool
 */
function nexus_is_growth_audit_simple_intake_variant( $variant ) {
	return 'growth_audit_simple' === sanitize_key( (string) $variant );
}

/**
 * Return the public label for the simplified marketcheck intake.
 *
 * @return string
 */
function nexus_get_growth_audit_simple_intake_variant_label() {
	return 'Marktcheck Landingpage';
}

/**
 * Return field option definitions for the energy-systems intake.
 *
 * @return array<string, array<string, array<string, string>>>
 */
function nexus_get_energy_intake_field_options() {
	return [
		'lead_volume' => [
			'unter_20'    => [
				'label'       => 'Unter 20 pro Monat',
				'description' => 'Vertrieb hat freie Kapazität, aber zu wenige qualifizierte Anfragen kommen rein.',
			],
			'20_bis_50'   => [
				'label'       => '20–50 pro Monat',
				'description' => 'Volumen vorhanden, aber unklar, welcher Anteil tragend ist und welcher verpufft.',
			],
			'51_bis_120'  => [
				'label'       => '51–120 pro Monat',
				'description' => 'Stabiler Anfrage-Korridor — der Hebel liegt bei Qualität, Zuordnung und Eigentum.',
			],
			'ueber_120'   => [
				'label'       => 'Über 120 pro Monat',
				'description' => 'Hohes Volumen — Skalierung greift nur, wenn Tracking, Datenebene und Vertriebsfluss sauber sind.',
			],
		],
		'cpl_range' => [
			'unter_80'    => [
				'label'       => 'Unter 80 €',
				'description' => 'Niedriger CPL — meist organisch, Empfehlungen oder bestehende Eigenkanäle.',
			],
			'80_bis_150'  => [
				'label'       => '80–150 €',
				'description' => 'Typischer Korridor für Portal-Zukauf oder ungeöffnete Performance-Kampagnen.',
			],
			'151_bis_300' => [
				'label'       => '151–300 €',
				'description' => 'Spürbar hoher CPL — meist Mischung aus Portal-Leads, Streuverlust und schwacher Conversion.',
			],
			'ueber_300'   => [
				'label'       => 'Über 300 €',
				'description' => 'Akut unwirtschaftlich — Skalierung ist ohne strukturellen Eingriff nicht tragfähig.',
			],
		],
		'primary_bottleneck' => [
			'lead_menge'           => [
				'label'       => 'Lead-Menge',
				'description' => 'Vertrieb hat freie Kapazität, aber zu wenige Anfragen.',
			],
			'lead_qualitaet'       => [
				'label'       => 'Lead-Qualität',
				'description' => 'Anfragen kommen rein, aber zu viele unpassende Kontakte landen beim Vertrieb.',
			],
			'tracking_klarheit'    => [
				'label'       => 'Tracking-Klarheit',
				'description' => 'Unklar, welcher Kanal welche Abschlüsse bringt — Entscheidungen im Nebel.',
			],
			'eigentum_abhaengigkeit' => [
				'label'       => 'Eigentum / Abhängigkeit',
				'description' => 'System läuft, aber liegt bei Portal oder Agentur — Sie mieten den Hebel.',
			],
		],
		'solution_focus' => [
			'photovoltaik' => [
				'label'       => 'Photovoltaik',
				'description' => 'PV-Anlagen, Planung oder Vertrieb mit erklärungsbedürftigem Anfrageprozess.',
			],
			'waermepumpen' => [
				'label'       => 'Wärmepumpen',
				'description' => 'Wärmepumpen-Angebote mit Beratungs- und Vertriebsdruck vor Ort oder regional.',
			],
			'speicher' => [
				'label'       => 'Speicher',
				'description' => 'Speicherlösungen, die Vertrauen, Klarheit und bessere Vorqualifizierung brauchen.',
			],
			'mehrere_loesungen' => [
				'label'       => 'Mehrere Lösungen',
				'description' => 'Wenn PV, Wärmepumpe, Speicher oder ergänzende Leistungen gemeinsam verkauft werden.',
			],
			'sonstiges' => [
				'label'       => 'Sonstiges',
				'description' => 'Angrenzende Energielösungen oder ein hybrides Setup mit mehreren Angebotslinien.',
			],
		],
		'business_fit' => [
			'b2c_high_value_own_sales' => [
				'label'       => 'B2C ab ca. 15k € mit eigenem Vertrieb',
				'description' => 'Privatkundenprojekte mit tragfähigem Projektwert und eigenem Verkaufsprozess.',
			],
			'b2b_high_value_own_sales' => [
				'label'       => 'B2B ab ca. 50k € mit eigenem Vertrieb',
				'description' => 'Gewerbeprojekte mit definiertem Zielgebiet, höherem Beratungsbedarf und Abschlusswert.',
			],
			'founder_led_regional' => [
				'label'       => 'Klein, aber vertriebsstark',
				'description' => 'Geschäftsführung verkauft selbst; Region, Marge und Abschlusskraft stimmen.',
			],
			'resale_or_short_term' => [
				'label'       => 'Eher Vermittlung oder kurzfristiger Lead-Bedarf',
				'description' => 'Hinweis auf möglichen Nicht-Fit für ein eigenes Anfrage-Asset über 12–24 Monate.',
			],
		],
		'sales_team_size' => [
			'none' => [
				'label'       => 'Geschäftsführung verkauft selbst',
				'description' => 'Der Vertrieb ist inhabergeführt; eine feste Vertriebsverantwortung ist vorhanden.',
			],
			'one' => [
				'label'       => '1 Person',
				'description' => 'Eine Person übernimmt den Vertrieb verbindlich.',
			],
			'two_to_five' => [
				'label'       => '2 bis 5 Personen',
				'description' => 'Ein kleines Vertriebsteam kann qualifizierte Anfragen strukturiert bearbeiten.',
			],
			'more_than_five' => [
				'label'       => 'Mehr als 5 Personen',
				'description' => 'Ein größeres Vertriebsteam braucht einen belastbaren Anfrage- und Übergabeprozess.',
			],
			'no_owner' => [
				'label'       => 'Aktuell keine feste Vertriebsverantwortung',
				'description' => 'Noch ist niemand verbindlich für Bearbeitung und Abschluss neuer Anfragen zuständig.',
			],
		],
		'sales_audience' => [
			'privatkunden' => [
				'label'       => 'Privatkunden',
				'description' => 'Der Anfragepfad muss schnell Vertrauen und nächsten Schritt für B2C schaffen.',
			],
			'unternehmen' => [
				'label'       => 'Unternehmen / Gewerbe',
				'description' => 'Komplexere B2B-Entscheidungen brauchen saubere Struktur, Proof und klare Führung.',
			],
			'beides' => [
				'label'       => 'Privatkunden + Unternehmen',
				'description' => 'Die Website muss unterschiedliche Entscheidungslogiken sauber auseinanderhalten.',
			],
		],
		'region_scope' => [
			'lokal' => [
				'label'       => 'Lokal',
				'description' => 'Ein lokaler Markt mit starkem Vertrauens- und Verfügbarkeitsfaktor.',
			],
			'regional' => [
				'label'       => 'Regional',
				'description' => 'Mehrere Orte oder Regionen mit wiederkehrendem Vertriebs- und Routing-Bedarf.',
			],
			'deutschlandweit' => [
				'label'       => 'Deutschlandweit',
				'description' => 'Höhere Anforderungen an Landingpages, Segmentierung und klare Anfrageprozesse.',
			],
		],
		'primary_challenge' => [
			'zu_wenig_anfragen' => [
				'label'       => 'Zu wenige Anfragen',
				'description' => 'Es kommt zu wenig qualifizierte Nachfrage über die Website an.',
			],
			'zu_viele_unpassende_anfragen' => [
				'label'       => 'Zu viele unpassende Anfragen',
				'description' => 'Der Vertrieb verliert Zeit, weil Vorqualifizierung und Nutzerführung zu schwach sind.',
			],
			'website_konvertiert_schlecht' => [
				'label'       => 'Website konvertiert schlecht',
				'description' => 'Es gibt Aufmerksamkeit, aber der nächste sinnvolle Schritt ist zu schwach gebaut.',
			],
			'tracking_fehlt' => [
				'label'       => 'Tracking / Messbarkeit fehlt',
				'description' => 'Niemand kann sauber sehen, welche Seiten und Schritte Anfragen wirklich erzeugen.',
			],
			'seo_zu_schwach' => [
				'label'       => 'SEO / Sichtbarkeit zu schwach',
				'description' => 'Die Seite erreicht die richtige Suchintention noch nicht stabil genug.',
			],
			'potenzial_unklar' => [
				'label'       => 'Unklar, wo Potenzial verloren geht',
				'description' => 'Das Problem ist sichtbar, aber die eigentliche Bremse noch nicht klar priorisiert.',
			],
		],
		'measurement_state' => [
			'klar' => [
				'label'       => 'Schon recht klar',
				'description' => 'Es gibt bereits brauchbare Signale, aber sie greifen noch nicht sauber genug.',
			],
			'teilweise' => [
				'label'       => 'Teilweise messbar',
				'description' => 'Einzelne Datenpunkte existieren, aber Entscheidungen bleiben zu oft im Nebel.',
			],
			'kaum' => [
				'label'       => 'Kaum messbar',
				'description' => 'Es fehlt eine saubere Grundlage, um Nachfrage, Qualität und Verluste einzuordnen.',
			],
		],
		'acquisition_mix' => [
			'empfehlungen' => [
				'label'       => 'Empfehlungen',
				'description' => 'Die Website soll endlich mehr aus bestehendem Vertrauen und Mundpropaganda machen.',
			],
			'google_ads' => [
				'label'       => 'Google Ads',
				'description' => 'Die Zielseiten und Formulare müssen vorhandenes Mediabudget besser verwerten.',
			],
			'seo_organisch' => [
				'label'       => 'SEO / organisch',
				'description' => 'Suchintention, Angebotsstruktur und Conversion sollen stärker zusammenarbeiten.',
			],
			'portale_leadanbieter' => [
				'label'       => 'Portale / Lead-Anbieter',
				'description' => 'Eigene Nachfrage und bessere Lead-Qualität sollen unabhängiger vom Zukauf werden.',
			],
			'mehrere_kanaele' => [
				'label'       => 'Mehrere Kanäle',
				'description' => 'Die Website muss unterschiedlich eintreffende Nachfrage sauber bündeln und qualifizieren.',
			],
			'kaum_strukturiert' => [
				'label'       => 'Kaum strukturiert',
				'description' => 'Es fehlt noch ein belastbarer digitaler Anfrageprozess über mehrere Touchpoints hinweg.',
			],
		],
		'site_state' => [
			'ja_aktiv' => [
				'label'       => 'Ja, aktiv',
				'description' => 'Es gibt bereits eine Website oder Landingpage, die Anfragen mitträgt.',
			],
			'teilweise' => [
				'label'       => 'Teilweise',
				'description' => 'Ein Setup ist da, aber es arbeitet noch nicht konsistent für Vertrieb und Qualifizierung.',
			],
			'nein' => [
				'label'       => 'Nein',
				'description' => 'Der digitale Anfragepfad ist noch nicht als echtes Vertriebssystem aufgebaut.',
			],
		],
		'improvement_goal' => [
			'mehr_anfragen' => [
				'label'       => 'Mehr Anfragen',
				'description' => 'Mehr passende Nachfrage statt unklarer Streuung.',
			],
			'bessere_lead_qualitaet' => [
				'label'       => 'Bessere Lead-Qualität',
				'description' => 'Weniger Streuverlust und klarere Übergabe an Vertrieb oder Innendienst.',
			],
			'bessere_conversion' => [
				'label'       => 'Bessere Conversion',
				'description' => 'Mehr Wirkung aus vorhandenem Traffic und bestehenden Landingpages.',
			],
			'sauberes_tracking' => [
				'label'       => 'Sauberes Tracking',
				'description' => 'Messbare Anfragepfade statt Vermutungen und Reporting-Rauschen.',
			],
			'klarere_struktur' => [
				'label'       => 'Klarere Struktur',
				'description' => 'Schneller verständliche Nutzerführung, Angebotslogik und CTA-Reihenfolge.',
			],
			'alles_zusammen' => [
				'label'       => 'Alles zusammen',
				'description' => 'Wenn Website, Messbarkeit und Anfrageprozess sichtbar als Systemproblem auftreten.',
			],
		],
		'project_timing' => [
			'sofort' => [
				'label'       => 'Sofort',
				'description' => 'Es besteht akuter Handlungsdruck oder laufender Vertriebsbedarf.',
			],
			'naechste_4_wochen' => [
				'label'       => 'In den nächsten 4 Wochen',
				'description' => 'Das Thema ist konkret, aber muss noch sauber priorisiert werden.',
			],
			'eins_bis_drei_monate' => [
				'label'       => 'In 1-3 Monaten',
				'description' => 'Die Entscheidung steht bevor, braucht aber noch etwas Vorbereitung.',
			],
			'erstmal_orientierung' => [
				'label'       => 'Erstmal Orientierung',
				'description' => 'Zuerst soll klar werden, wo Nachfrage und Conversion heute verloren gehen.',
			],
		],
		'contact_preference' => [
			'email_only' => [
				'label'       => 'Einordnung per E-Mail reicht',
				'description' => 'Sie bekommen die Ersteinschätzung schriftlich — klar, konkret, ohne Pflicht-Call.',
			],
			'email_und_telefon' => [
				'label'       => 'Gerne auch telefonisch',
				'description' => 'Falls ein kurzer Austausch die Einordnung beschleunigt, rufe ich Sie an.',
			],
		],
	];
}
