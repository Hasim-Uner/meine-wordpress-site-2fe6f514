<?php
/**
 * Canonical third-party market figures.
 *
 * Abgrenzung zu canon/e3-proof-canon.php: dort stehen gemessene Werte aus dem
 * eigenen dokumentierten Fall, hier ausschliesslich fremde Marktzahlen aus
 * oeffentlich zugaenglichen Quellen. Die Trennung ist der Zweck dieser
 * Datei — eine Marktzahl darf auf keiner Seite so aussehen wie ein eigenes
 * Ergebnis, und ein eigenes Ergebnis nicht wie ein Marktdurchschnitt.
 *
 * Zwei Bestaende, getrennt nach Einsatzort:
 *
 * - hu_market_figures(): Solar/SHK-Cluster. Die Energie-Money-Page gibt die
 *   Liste vollstaendig aus, jede Ausgabe zeigt den Hinweissatz aus
 *   hu_market_figures_disclaimer() in Sichtweite.
 * - hu_b2b_market_figures(): allgemeine B2B-Marktzahlen fuer Fachartikel.
 *   Sie werden einzeln per [hu_markt key="…"] im Fliesstext ausgegeben; die
 *   Quelle steht sichtbar direkt daneben, im Artikel als [hu_notiz]. Diese
 *   Liste darf nie in die Solar-Schleife geraten, sonst stuende eine
 *   B2B-Vertriebszahl zwischen Leadpreisen.
 *
 * Jeder Eintrag traegt seine Quelle mit.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Erhebungsstand der Zahlen. Aendert sich der Stand, aendern sich auch die
// Werte — das Jahr steht deshalb nicht als Literal in der Copy.
define( 'HU_MARKET_FIGURES_YEAR', 2026 );

/**
 * Return the canonical third-party market figures.
 *
 * `value` ist die sichtbare Zahl, `body` der Satz dahinter, `source` die
 * Herkunft. Die Herkunft steht ausserdem gesammelt im Hinweissatz aus
 * hu_market_figures_disclaimer() und wird dort sichtbar genannt.
 *
 * @return array<int, array<string, string>>
 */
function hu_market_figures() {
	return [
		[
			'key'    => 'cpl_range',
			'value'  => '25–200 €',
			'body'   => sprintf(
				'kostet eine Photovoltaik-Anfrage %d je nach Anbieter und Exklusivität. Nicht exklusiv liegt bei rund 30 €, exklusiv und vorqualifiziert bei rund 150 €.',
				HU_MARKET_FIGURES_YEAR
			),
			'source' => 'Anfragenfluss (CPL-Übersicht); Spanne exklusiv/nicht exklusiv: pv magazine',
		],
		[
			'key'    => 'lead_sharing',
			'value'  => '3 bis 5',
			'body'   => 'Betriebe bekommen denselben Kontakt. Wer als Vierter anruft, verkauft über den Preis oder gar nicht.',
			'source' => 'Anfragenfluss; A&M Beratung',
		],
		[
			'key'    => 'cost_per_deal',
			'value'  => '2.000 €',
			'body'   => 'pro gewonnenem Auftrag (Portal-Fall, anderer Betrieb): 84.000 € Lead-Budget, 950 Anfragen, 42 Aufträge. Abschlussquote 4,4 %.',
			'source' => 'A&M Beratung',
		],
	];
}

/**
 * Return general B2B market figures for editorial articles.
 *
 * Gleiche Felder wie hu_market_figures(). `value` traegt ein geschuetztes
 * Leerzeichen vor dem Prozentzeichen, damit es nicht allein umbricht.
 *
 * @return array<int, array<string, string>>
 */
function hu_b2b_market_figures() {
	return [
		[
			'key'    => 'gartner_b2b_rep_share',
			'value'  => "17\u{00A0}%",
			'body'   => 'des gesamten Kaufprozesses im B2B entfallen auf Gespräche mit Vertriebsleuten.',
			'source' => 'Gartner, 5 Ways the Shift in B2B Buying Will Reconfigure B2B Selling, 2020, aktualisiert 2022; zitiert in der Gartner-Mitteilung vom 27.03.2023',
		],

		// Marktzahlen für den Kostenvergleich zu Server-Side Tracking.
		[
			'key'    => 'sst_einrichtung_je_empfaenger',
			'value'  => '500 bis 1.000 €',
			'body'   => 'Einrichtung je Datenempfänger für einfache bis mittlere Websites durch einen externen Dienstleister.',
			'source' => 'traffic3, Serverside Tracking Kosten, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_umzug_ga4',
			'value'  => 'nicht mehr als 1.000 €',
			'body'   => 'Umzug von Google Analytics auf serverseitiges GTM bei vorhandenem Web-GTM.',
			'source' => 'traffic3, Serverside Tracking Kosten, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_festpreis_spezialist',
			'value'  => '1.500 bis 2.300 €',
			'body'   => 'Festpreise von Analytics bis zu zwei Werbeplattformen, ohne Angabe zur Umsatzsteuer.',
			'source' => 'Tobias Batke, Preise, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_laufend_klein',
			'value'  => '20 bis 200 €',
			'body'   => 'Laufende Kosten pro Monat für kleine Websites mit einfacher Standardlösung, ohne Implementierung.',
			'source' => 'traffic3, Serverside Tracking Kosten, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_budget_anteil',
			'value'  => '3 bis 5 %',
			'body'   => 'Laufende Kosten bis 3 % des Online-Marketing-Budgets empfohlen, in Einzelfällen bis 5 % vertretbar.',
			'source' => 'traffic3, Serverside Tracking Kosten, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_hosting_stape_einstieg',
			'value'  => '20 $',
			'body'   => 'Pro-Tarif im Monat bei monatlicher Zahlung mit bis zu 500.000 Requests, 17 $ bei jährlicher Zahlung.',
			'source' => 'Stape, Pricing and plans (stape.io/price), abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_stape_free_requests',
			'value'  => '10.000 Requests',
			'body'   => 'Monatliches Request-Limit im Free-Plan.',
			'source' => 'Stape, Pricing and plans (stape.io/price), abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_taggrs_free_requests',
			'value'  => '10.000 Requests',
			'body'   => 'Monatliches Request-Limit im Free-Plan.',
			'source' => 'TAGGRS, Server-side Tracking costs, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_cloudrun_je_server',
			'value'  => 'rund 45 $',
			'body'   => 'Pro Serverinstanz und Monat mit 1 vCPU, 0,5 GB Arbeitsspeicher und dauerhaft zugewiesener CPU.',
			'source' => 'Google, Set up server-side tagging with Cloud Run, abgerufen am 06.12.2026',
		],
		[
			'key'    => 'sst_cloudrun_logging_requests',
			'value'  => 'einer Million Requests',
			'body'   => 'Beispiel für ein monatliches Request-Volumen, oberhalb dessen das Standard-Logging spürbare Zusatzkosten verursachen kann.',
			'source' => 'Google, Set up server-side tagging with Cloud Run, abgerufen am 06.12.2026',
		],

		// Marktpreise WordPress-Wartung (Fachartikel /wordpress-wartung-kosten/).
		// Öffentliche Listenpreise, abgerufen am 26.10.2026. Fremde Preise,
		// keine eigenen; die eigenen kommen aus pricing-canon.php.
		[
			'key'    => 'wp_wartung_einstieg',
			'value'  => '25 bis 35 €',
			'body'   => 'netto im Monat kosten Einstiegspakete deutscher Anbieter.',
			'source' => 'Kopf und Stift, WordPress-Wartung ab 25 € netto; WP-Wartung24 ab 35 € zzgl. MwSt. laut hosttest-Vergleich vom 13.08.2026; abgerufen am 26.10.2026',
		],
		[
			'key'    => 'wp_wartung_business_usd',
			'value'  => '100 bis 300 US-Dollar',
			'body'   => 'im Monat nennt WPBeginner für die Wartung von Geschäftswebsites.',
			'source' => 'WPBeginner, WordPress Maintenance Costs, deutsche Fassung; abgerufen am 26.10.2026',
		],

		// Core Web Vitals (Fachartikel /core-web-vitals-wachstum-seo-und-roas/).
		// Googles Grenzwerte, Zeitraeume und Auswertungen stammen von den
		// Originalseiten, abgerufen am 28.12.2026. Von den Studien lag jeweils
		// die Zusammenfassung vor, nicht der Volltext. Im Artikel steht jede
		// Zahl neben ihrer verlinkten Quelle.
		[
			'key'    => 'cwv_lcp_good',
			'value'  => "2,5\u{00A0}Sekunden",
			'body'   => 'gelten bei Google als Obergrenze für einen guten LCP.',
			'source' => 'web.dev, Web Vitals; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_inp_good',
			'value'  => "200\u{00A0}Millisekunden",
			'body'   => 'gelten bei Google als Obergrenze für einen guten INP.',
			'source' => 'web.dev, Web Vitals; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_cls_good',
			'value'  => '0,1',
			'body'   => 'gilt bei Google als Obergrenze für einen guten CLS.',
			'source' => 'web.dev, Web Vitals; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_field_window_days',
			'value'  => '28',
			'body'   => 'Tage umfasst der Zeitraum der Felddaten in PageSpeed Insights.',
			'source' => 'Google, About PageSpeed Insights; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_crux_origins',
			'value'  => "rund 18\u{00A0}Millionen",
			'body'   => 'Websites wertete Google für November 2026 aus.',
			'source' => 'Chrome for Developers, CrUX release notes, November 2026; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_crux_good_inp',
			'value'  => "85,2\u{00A0}%",
			'body'   => 'der ausgewerteten Websites hatten einen guten INP.',
			'source' => 'Chrome for Developers, CrUX release notes, November 2026; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_crux_good_cls',
			'value'  => "82,0\u{00A0}%",
			'body'   => 'der ausgewerteten Websites hatten einen guten CLS.',
			'source' => 'Chrome for Developers, CrUX release notes, November 2026; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_crux_good_lcp',
			'value'  => "70,1\u{00A0}%",
			'body'   => 'der ausgewerteten Websites hatten einen guten LCP.',
			'source' => 'Chrome for Developers, CrUX release notes, November 2026; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_crux_good_all',
			'value'  => "57,5\u{00A0}%",
			'body'   => 'der ausgewerteten Websites schafften alle drei Werte zugleich.',
			'source' => 'Chrome for Developers, CrUX release notes, November 2026; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_galletta_n',
			'value'  => '196',
			'body'   => 'Studierende nahmen am Experiment zu Wartezeiten auf Websites teil.',
			'source' => 'Galletta, Henry, McCoy, Polak (2004), Web Site Delays: How Tolerant are Users?, Journal of the Association for Information Systems, doi.org/10.17705/1jais.00044; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_galletta_delay',
			'value'  => "0 bis 12\u{00A0}Sekunden",
			'body'   => 'Wartezeit wurden im Experiment verglichen.',
			'source' => 'Galletta u. a. (2004), doi.org/10.17705/1jais.00044; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_galletta_variance',
			'value'  => "2 bis 7\u{00A0}%",
			'body'   => 'der Unterschiede in Leistung, Einstellung und Verhaltensabsicht erklärte die Wartezeit, gerundet.',
			'source' => 'Galletta u. a. (2004), doi.org/10.17705/1jais.00044; Zusammenfassung gelesen',
		],
		[
			'key'    => 'mclean_2017_n',
			'value'  => '195',
			'body'   => 'Teilnehmende hatte das Experiment zum Erlebnis auf Websites von Beratungsunternehmen.',
			'source' => 'McLean (2017), Investigating the online customer experience – a B2B perspective, Marketing Intelligence & Planning, doi.org/10.1108/MIP-12-2016-0222; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_kunz_js_share',
			'value'  => "77,9\u{00A0}%",
			'body'   => 'der Datenmenge von fremden Servern entfallen auf JavaScript.',
			'source' => 'Kunz, Kawollek, Alhamwy, Hohlfeld (2026), A Fresh Look at Website Complexity, Proceedings of the 2026 ACM Internet Measurement Conference, doi.org/10.1145/3777912.3839809; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_kunz_tag_manager',
			'value'  => "67,1\u{00A0}%",
			'body'   => 'der untersuchten Websites laden einen Tag Manager.',
			'source' => 'Kunz u. a. (2026), doi.org/10.1145/3777912.3839809; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_lcp_phase_share',
			'value'  => "40\u{00A0}%",
			'body'   => 'der LCP-Zeit nennt Google als Richtwert je für die Antwort des Servers und für das Laden des Elements.',
			'source' => 'web.dev, Optimize LCP; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_good_share',
			'value'  => 'drei von vier',
			'body'   => 'Seitenaufrufen müssen einen Grenzwert schaffen, damit er als eingehalten gilt (75. Perzentil), getrennt nach Handy und Desktop.',
			'source' => 'web.dev, Web Vitals; abgerufen am 28.12.2026',
		],
		[
			'key'    => 'cwv_galletta_plateau',
			'value'  => 'vier Sekunden',
			'body'   => 'Wartezeit: Etwa ab diesem Wert flachte der Rückgang bei Leistung und Verhaltensabsicht ab.',
			'source' => 'Galletta u. a. (2004), doi.org/10.17705/1jais.00044; Zusammenfassung gelesen',
		],
		[
			'key'    => 'cwv_hericko_runs',
			'value'  => 'Fünf Läufe',
			'body'   => 'hintereinander und davon der mittlere Wert verringern die Streuung eines Labortests deutlich.',
			'source' => 'Heričko, Šumak, Brdnik (2021), doi.org/10.18690/978-961-286-516-0.9; Zusammenfassung gelesen',
		],

		// Gestaltung und erster Eindruck (Fachartikel /design-ist-mehr-als-aesthetik/).
		// Stichproben und Ergebnisse aus den Zusammenfassungen der Studien;
		// die Einschraenkungen stehen im Artikel neben der Zahl. Die Studie
		// von McLean steht oben unter mclean_2017_n.
		[
			'key'    => 'lindgaard_2011_exposure',
			'value'  => "50\u{00A0}Millisekunden",
			'body'   => 'lang sahen Testpersonen die Startseiten, bevor sie Aussehen, Bedienbarkeit und Vertrauenswürdigkeit einschätzten.',
			'source' => 'Lindgaard u. a. (2011), doi.org/10.1145/1959022.1959023; Zusammenfassung gelesen',
		],
		[
			'key'    => 'thielsch_2014_survey_n',
			'value'  => '330',
			'body'   => 'befragte Nutzer nannten den Inhalt als das Wichtigste an einer Website.',
			'source' => 'Thielsch, Blotenberg, Jaron (2014), doi.org/10.1093/iwc/iwt033; Zusammenfassung gelesen',
		],
		[
			'key'    => 'thielsch_2014_test_n',
			'value'  => '300',
			'body'   => 'Personen probierten in der zweiten Studie vier Websites aus.',
			'source' => 'Thielsch, Blotenberg, Jaron (2014), doi.org/10.1093/iwc/iwt033; Zusammenfassung gelesen',
		],
		[
			'key'    => 'thielsch_2014_third_n',
			'value'  => '512',
			'body'   => 'Personen nahmen an der dritten Studie teil.',
			'source' => 'Thielsch, Blotenberg, Jaron (2014), doi.org/10.1093/iwc/iwt033; Zusammenfassung gelesen',
		],
		[
			'key'    => 'thielsch_2014_third_sites',
			'value'  => '42',
			'body'   => 'Websites umfasste die dritte Studie.',
			'source' => 'Thielsch, Blotenberg, Jaron (2014), doi.org/10.1093/iwc/iwt033; Zusammenfassung gelesen',
		],
		[
			'key'    => 'miniukovich_2023_n',
			'value'  => '1.530',
			'body'   => 'Personen beurteilten Webseiten verschiedener Art.',
			'source' => 'Miniukovich, Figl (2023), doi.org/10.1016/j.ijhcs.2023.103103; Zusammenfassung gelesen',
		],
		[
			'key'    => 'miniukovich_2023_variance',
			'value'  => "29 bis 68\u{00A0}%",
			'body'   => 'der Unterschiede bei der Vertrauenswürdigkeit erklärten das Typische, Aussehen und Bedienbarkeit zusammen, je nach Art der Seite.',
			'source' => 'Miniukovich, Figl (2023), doi.org/10.1016/j.ijhcs.2023.103103; Zusammenfassung gelesen',
		],
		[
			'key'    => 'schlamann_2026_studies',
			'value'  => '31',
			'body'   => 'Studien zu Benutzeroberflächen wertete die Meta-Analyse aus.',
			'source' => 'Schlamann, Nestler, Thielsch (2026), doi.org/10.1080/10447318.2026.2664081; Zusammenfassung gelesen',
		],
		[
			'key'    => 'schlamann_2026_n',
			'value'  => '18.794',
			'body'   => 'Teilnehmende umfassten die ausgewerteten Studien zusammen.',
			'source' => 'Schlamann, Nestler, Thielsch (2026), doi.org/10.1080/10447318.2026.2664081; Zusammenfassung gelesen',
		],
		[
			'key'    => 'thielsch_2019_n',
			'value'  => '331',
			'body'   => 'Teilnehmende hatte das Experiment, das keinen nachweisbaren Unterschied fand.',
			'source' => 'Thielsch, Haines, Flacke (2019), doi.org/10.7717/peerj.6516; Zusammenfassung gelesen',
		],
		[
			'key'    => 'moshagen_2009_n',
			'value'  => '257',
			'body'   => 'Teilnehmende hatte das Experiment, in dem gute Gestaltung schlechte Bedienbarkeit bei der Bearbeitungszeit ein Stück weit ausglich.',
			'source' => 'Moshagen, Musch, Göritz (2009), doi.org/10.1080/00140130903061717; Zusammenfassung gelesen',
		],
		[
			'key'    => 'tuch_2012_n',
			'value'  => '80',
			'body'   => 'Teilnehmende hatte das Experiment mit einem Online-Shop.',
			'source' => 'Tuch u. a. (2012), doi.org/10.1016/j.chb.2012.03.024; Zusammenfassung gelesen',
		],
		[
			'key'    => 'hamborg_2014_n',
			'value'  => '88',
			'body'   => 'Teilnehmende hatte das Experiment mit einem Telefon-Prototyp.',
			'source' => 'Hamborg, Hülsmann, Kaspar (2014), doi.org/10.1155/2014/946239; Zusammenfassung gelesen',
		],
		[
			'key'    => 'scheibehenne_2010_experiments',
			'value'  => '50',
			'body'   => 'Experimente zur Größe der Auswahl wertete die Meta-Analyse aus.',
			'source' => 'Scheibehenne, Greifeneder, Todd (2010), doi.org/10.1086/651235; Zusammenfassung gelesen',
		],
		[
			'key'    => 'scheibehenne_2010_n',
			'value'  => '5.036',
			'body'   => 'Teilnehmende umfassten die ausgewerteten Experimente zusammen.',
			'source' => 'Scheibehenne, Greifeneder, Todd (2010), doi.org/10.1086/651235; Zusammenfassung gelesen',
		],
		[
			'key'    => 'chernev_2015_observations',
			'value'  => '99',
			'body'   => 'Beobachtungen wertete die Meta-Analyse aus.',
			'source' => 'Chernev, Böckenholt, Goodman (2015), doi.org/10.1016/j.jcps.2014.08.002; Zusammenfassung gelesen',
		],
		[
			'key'    => 'chernev_2015_n',
			'value'  => '7.202',
			'body'   => 'Teilnehmende umfassten die ausgewerteten Beobachtungen zusammen.',
			'source' => 'Chernev, Böckenholt, Goodman (2015), doi.org/10.1016/j.jcps.2014.08.002; Zusammenfassung gelesen',
		],

		// Formulare und A/B-Tests (Fachartikel /b2b-landingpage-optimieren/).
		// Stichproben und Ergebnisse aus den Zusammenfassungen der Studien;
		// die Einschraenkungen stehen im Artikel neben der Zahl.
		[
			'key'    => 'miltgen_2009_n',
			'value'  => '252',
			'body'   => 'Mitglieder eines französischen Online-Panels füllten im Experiment ein Formular mit mehr oder weniger heiklen Angaben aus.',
			'source' => 'Lancelot Miltgen (2009), doi.org/10.3917/sim.093.0009; Zusammenfassung gelesen',
		],
		[
			'key'    => 'berman_2022_experiments',
			'value'  => '2.766',
			'body'   => 'Experimente einer kommerziellen A/B-Test-Plattform wertete die Studie aus.',
			'source' => 'Berman, Van den Bulte (2022), doi.org/10.1287/mnsc.2021.4207; Zusammenfassung gelesen',
		],
		[
			'key'    => 'berman_2022_false_share',
			'value'  => 'jedes fünfte',
			'body'   => 'an der 5-Prozent-Schwelle signifikante Ergebnis war nach Schätzung der Autoren in Wahrheit wirkungslos.',
			'source' => 'Berman, Van den Bulte (2022), doi.org/10.1287/mnsc.2021.4207; Zusammenfassung gelesen',
		],
		[
			'key'    => 'kohavi_2026_patterns',
			'value'  => 'vier',
			'body'   => 'Gestaltungsmuster, für die große Steigerungen berichtet worden waren, testeten die Autoren nach.',
			'source' => 'Kohavi u. a. (2026), doi.org/10.1145/3770855.3818498; Zusammenfassung gelesen',
		],
		[
			'key'    => 'kohavi_2026_experiments',
			'value'  => 'acht',
			'body'   => 'Experimente umfasste die Nachprüfung; alle Effekte fielen deutlich kleiner aus als berichtet.',
			'source' => 'Kohavi u. a. (2026), doi.org/10.1145/3770855.3818498; Zusammenfassung gelesen',
		],
		[
			'key'    => 'kohavi_2026_median_users',
			'value'  => "2,4\u{00A0}Millionen",
			'body'   => 'Nutzer hatten die Experimente im Median.',
			'source' => 'Kohavi u. a. (2026), doi.org/10.1145/3770855.3818498; Zusammenfassung gelesen',
		],

		// Anzeigenmessung (Fachartikel /meta-ads-fuer-b2b/). Stichproben und
		// Ergebnisse aus den Zusammenfassungen; an beiden Arbeiten haben
		// Forscher von Meta mitgeschrieben, das steht im Artikel.
		[
			'key'    => 'gordon_2026_experiments',
			'value'  => '2.226',
			'body'   => 'Experimente auf Meta verglichen die Zuordnung nach dem letzten Klick mit einer Kontrollgruppe ohne Anzeigen.',
			'source' => 'Gordon, Moakler, Zettelmeyer (2026), doi.org/10.1287/mnsc.2023.01108; Zusammenfassung gelesen, Mitautor von Meta',
		],
		[
			'key'    => 'gordon_2026_disagreement',
			'value'  => "12 bis 20\u{00A0}%",
			'body'   => 'der Kampagnen: So oft führte die Zuordnung nach dem letzten Klick zu einer anderen Entscheidung als das Experiment.',
			'source' => 'Gordon, Moakler, Zettelmeyer (2026), doi.org/10.1287/mnsc.2023.01108; Zusammenfassung gelesen, Mitautor von Meta',
		],
		[
			'key'    => 'wernerfelt_2024_cost_increase',
			'value'  => "31\u{00A0}%",
			'body'   => 'höher lägen die Kosten je zusätzlichen Kunden im Median ohne Daten von außerhalb der Plattform; Experiment mit mehr als 70.000 Werbekunden.',
			'source' => 'Wernerfelt u. a. (2024), NBER Working Paper 32765, doi.org/10.3386/w32765; Zusammenfassung gelesen, Mitautoren von Meta',
		],

		// Suche und konkrete Sprache (Fachartikel /wordpress-seo-keine-anfragen/).
		// Stichproben und Ergebnisse aus den Zusammenfassungen; keine der Arbeiten
		// untersucht Websites kleiner B2B-Anbieter, der Artikel nennt je Stelle,
		// was gemessen wurde.
		[
			'key'    => 'kim_2022_keywords',
			'value'  => '9.355',
			'body'   => 'Suchbegriffe aus den Suchanzeigen eines Kfz-Versicherers in Südkorea gingen in die Auswertung ein.',
			'source' => 'Kim, Kang (2022), doi.org/10.1080/02650487.2021.1988392; Zusammenfassung gelesen',
		],
		[
			'key'    => 'rothschild_2025_gain',
			'value'  => "8 bis 15\u{00A0}Prozentpunkte",
			'body'   => 'treffsicherer ließ sich die Kaufabsicht einschätzen, wenn statt der einzelnen Suchanfrage etwa fünf Tage Suchverlauf eingingen; Bing-Suchen in den USA, 2021.',
			'source' => 'Rothschild u. a. (2025), doi.org/10.3389/fcomm.2025.1560141; Zusammenfassung gelesen',
		],
		[
			'key'    => 'humphreys_2021_studies',
			'value'  => 'sechs',
			'body'   => 'Teilstudien einer Arbeit stützen, dass Verbraucher eher auf Suchergebnisse und Anzeigen klicken, deren Sprache so konkret ist wie ihre Suchanfrage.',
			'source' => 'Humphreys, Isaac, Wang (2021), doi.org/10.1177/0022243720940693; Zusammenfassung gelesen',
		],
		[
			'key'    => 'humphreys_2021_impressions',
			'value'  => '128.000',
			'body'   => 'Anzeigeneinblendungen umfasste der Feldversuch mindestens.',
			'source' => 'Humphreys, Isaac, Wang (2021), doi.org/10.1177/0022243720940693; Zusammenfassung gelesen',
		],
		[
			'key'    => 'hansen_2010_experiments',
			'value'  => 'vier',
			'body'   => 'Experimente zur Wirkung konkreter Sprache auf das Wahrheitsurteil; Versuchspersonen, keine Einkäufer.',
			'source' => 'Hansen, Wänke (2010), doi.org/10.1177/0146167210386238; Zusammenfassung gelesen',
		],

		// Relaunch und Formulare (Fachartikel /website-relaunch/).
		// Stichproben und Ergebnisse aus den Zusammenfassungen; keine der Arbeiten
		// misst Anfragen einer Unternehmenswebsite, das steht im Artikel.
		[
			'key'    => 'krijestorac_2021_n',
			'value'  => '196',
			'body'   => 'Einkäufer in Unternehmen beantworteten die Befragung zu digitalen Quellen im B2B-Einkauf; Zusammenhänge, kein Experiment.',
			'source' => 'Krijestorac, Garg, Konana (2021), doi.org/10.1111/poms.13363; Zusammenfassung gelesen',
		],
		[
			'key'    => 'wilson_2025_pageviews',
			'value'  => "1,25\u{00A0}%",
			'body'   => 'höher lagen die stündlichen Seitenaufrufe von Wikipedia im Januar 2023, dem Startmonat der neuen Oberfläche, nach Schätzung der Autoren.',
			'source' => 'Wilson, Gandharv, Vachuska (2025), doi.org/10.3390/informatics12030097; Zusammenfassung gelesen',
		],
		[
			'key'    => 'mavletova_2015_studies',
			'value'  => '14',
			'body'   => 'Studien mit 39 unabhängigen Stichproben gingen in die Meta-Analyse zu Abbrüchen bei Online-Befragungen am Handy ein.',
			'source' => 'Mavletova, Couper (2015), doi.org/10.5334/bar.f; Zusammenfassung gelesen',
		],

		// Pausierte Suchanzeigen (Fachartikel /owned-leads-statt-ad-miete/).
		// Angaben aus den Zusammenfassungen; alle Arbeiten betreffen das Geschäft
		// mit Verbrauchern, das steht im Artikel.
		[
			'key'    => 'beknazarova_2026_brands',
			'value'  => 'acht',
			'body'   => 'kleine Marken, die nur online direkt verkaufen, stoppten ihre Suchanzeigen auf den eigenen Markennamen; die Verkäufe änderten sich bei keiner signifikant.',
			'source' => 'Beknazarova u. a. (2026), doi.org/10.1016/j.jbusres.2026.116485; Zusammenfassung gelesen, Berichtigung vom Dezember 2026 nicht eingesehen',
		],
		[
			'key'    => 'beknazarova_2026_experiments',
			'value'  => 'neun',
			'body'   => 'Feldversuche umfasst die Arbeit insgesamt, einschließlich der Versuche mit allgemeinen Suchanzeigen.',
			'source' => 'Beknazarova u. a. (2026), doi.org/10.1016/j.jbusres.2026.116485; Zusammenfassung gelesen, Berichtigung vom Dezember 2026 nicht eingesehen',
		],
		[
			'key'    => 'coviello_2017_traffic_loss',
			'value'  => 'mehr als die Hälfte',
			'body'   => 'der bezahlten Besucher ging bei Edmunds.com verloren, als die bezahlten Suchtreffer abgeschaltet wurden.',
			'source' => 'Coviello, Gneezy, Goette (2017), Arbeitspapier, doi.org/10.2139/ssrn.3061698; Zusammenfassung gelesen',
		],

		// Ausgelagerte Softwareprojekte (Fachartikel /wordpress-projekte-auslagern/).
		// Angaben aus den Zusammenfassungen; keine der Arbeiten untersucht Agenturen
		// und Freelancer im selben Land, das steht im Artikel.
		[
			'key'    => 'dibbern_2008_projects',
			'value'  => 'sechs',
			'body'   => 'nach Indien vergebene Softwareprojekte eines großen deutschen Finanzdienstleisters beschreibt die Fallstudie zum Zusatzaufwand des Auftraggebers.',
			'source' => 'Dibbern, Winkler, Heinzl (2008), doi.org/10.2307/25148843; Zusammenfassung gelesen',
		],
		[
			'key'    => 'rai_2009_projects',
			'value'  => '155',
			'body'   => 'strategisch wichtige, ins Ausland vergebene IT-Projekte von 22 Projektleitern gingen in die Feldstudie zu Austausch, Vertrauen und Kostenüberschreitung ein; Zusammenhänge.',
			'source' => 'Rai, Maruping, Venkatesh (2009), doi.org/10.2307/20650313; Zusammenfassung gelesen',
		],
		[
			'key'    => 'joergensen_2017_studies',
			'value'  => 'zwei',
			'body'   => 'Auswertungen verbinden Festpreisverträge mit einem höheren Risiko des Scheiterns als die Abrechnung nach Aufwand; Zusammenhänge.',
			'source' => 'Jørgensen, Mohagheghi, Grimstad (2017), doi.org/10.1016/j.ijproman.2017.09.003; Zusammenfassung gelesen',
		],
		[
			'key'    => 'gopal_2010_projects',
			'value'  => '100',
			'body'   => 'Softwareprojekte eines indischen Anbieters liegen der Auswertung zu Vertragsart und Qualität zugrunde.',
			'source' => 'Gopal, Koka (2010), doi.org/10.1111/j.1540-5915.2010.00278.x; Zusammenfassung gelesen',
		],

		// KI in der Softwareentwicklung (Fachartikel /agentic-coding/).
		// Studien und Umfragen mit eigener Methodik; im Artikel steht jede
		// Zahl neben ihrer Quelle, die Einschraenkungen stehen im Text.
		[
			'key'    => 'metr_2025_devs',
			'value'  => '16',
			'body'   => 'erfahrene Open-Source-Entwickler nahmen an der randomisierten Studie teil.',
			'source' => 'METR, Measuring the Impact of Early-2025 AI on Experienced Open-Source Developer Productivity, 10.07.2025',
		],
		[
			'key'    => 'metr_2025_tasks',
			'value'  => '246',
			'body'   => 'echte Aufgaben aus Projekten, die die Teilnehmenden selbst pflegen.',
			'source' => 'METR, Studie vom 10.07.2025',
		],
		[
			'key'    => 'metr_2025_slowdown',
			'value'  => "19\u{00A0}%",
			'body'   => 'mehr Zeit brauchten die Entwickler mit KI-Werkzeugen von Anfang 2025.',
			'source' => 'METR, Studie vom 10.07.2025',
		],
		[
			'key'    => 'metr_2025_expected',
			'value'  => "24\u{00A0}%",
			'body'   => 'Zeitersparnis erwarteten die Entwickler vorher.',
			'source' => 'METR, Studie vom 10.07.2025',
		],
		[
			'key'    => 'metr_2025_believed',
			'value'  => "20\u{00A0}%",
			'body'   => 'Zeitersparnis glaubten die Entwickler hinterher erzielt zu haben.',
			'source' => 'METR, Studie vom 10.07.2025',
		],
		[
			'key'    => 'so_2025_agent_use',
			'value'  => "31\u{00A0}%",
			'body'   => 'der Befragten nutzten 2025 KI-Agenten.',
			'source' => 'Stack Overflow Developer Survey 2025, zusammengefasst im Stack Overflow Blog vom 30.09.2026',
		],
		[
			'key'    => 'so_2026_agent_use',
			'value'  => "59\u{00A0}%",
			'body'   => 'nutzten in der kleineren Folgebefragung im April 2026 KI-Agenten.',
			'source' => 'Stack Overflow Blog vom 30.09.2026',
		],
		[
			'key'    => 'so_2025_distrust',
			'value'  => "46\u{00A0}%",
			'body'   => 'misstrauen der Genauigkeit von KI-Ergebnissen.',
			'source' => 'Stack Overflow Developer Survey 2025, berichtet von InfoWorld am 29.07.2025',
		],
		[
			'key'    => 'so_2025_agent_time',
			'value'  => "70\u{00A0}%",
			'body'   => 'der Agenten-Nutzer sehen weniger Zeitaufwand für einzelne Aufgaben.',
			'source' => 'Stack Overflow Developer Survey 2025, berichtet von InfoWorld am 29.07.2025',
		],
		[
			'key'    => 'so_2025_agent_quality',
			'value'  => "38\u{00A0}%",
			'body'   => 'der Agenten-Nutzer sehen bessere Codequalität.',
			'source' => 'Stack Overflow Developer Survey 2025, berichtet von InfoWorld am 29.07.2025',
		],
		[
			'key'    => 'so_2026_decision_trust',
			'value'  => "6,6\u{00A0}%",
			'body'   => 'würden KI eine wichtige Entscheidung überlassen.',
			'source' => 'Stack Overflow Developer Survey 2026, berichtet von IT Brief',
		],

		// Forschung zu KI-Assistenten und Coding-Agenten (/agentic-coding/).
		// Jede Zahl stammt aus der Zusammenfassung (Abstract) der Studie, der
		// Volltext wurde nicht gelesen. Vorabdrucke sind so gekennzeichnet.
		// Im Artikel steht die Studie im selben Satz verlinkt.
		[
			'key'    => 'cui_2026_devs',
			'value'  => '4.867',
			'body'   => 'Entwickler in drei Feldversuchen bei Microsoft, Accenture und einem weiteren Großunternehmen.',
			'source' => 'Cui u. a., The Effects of Generative AI on High-Skilled Work, Management Science 2026, doi:10.1287/mnsc.2025.00535; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'cui_2026_tasks',
			'value'  => "26\u{00A0}%",
			'body'   => 'mehr erledigte Aufgaben in der Gruppe mit KI-Assistent, gerundet von 26,08 % bei einem Standardfehler von 10,3 %.',
			'source' => 'Cui u. a., Management Science 2026, doi:10.1287/mnsc.2025.00535; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'maier_2026_studies',
			'value'  => '23',
			'body'   => 'Studien fasst die Meta-Analyse zur Wirkung von KI-Assistenten beim Programmieren zusammen.',
			'source' => 'Maier u. a., A meta-analysis of the effect of generative AI on productivity and learning in programming, Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2605.04779; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'vijayvargiya_2026_gain',
			'value'  => "74\u{00A0}%",
			'body'   => 'besser fielen die Ergebnisse höchstens aus, wenn die Modelle bei lückenhaften Aufgaben nachfragen durften.',
			'source' => 'Vijayvargiya u. a., Ambig-SWE, International Conference on Learning Representations 2026, doi:10.48550/arXiv.2502.13069 (arXiv-Fassung); Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'watanabe_2026_prs',
			'value'  => '567',
			'body'   => 'Pull Requests aus 157 Open-Source-Projekten, entstanden mit Claude Code.',
			'source' => 'Watanabe u. a., On the Use of Agentic Coding, ACM Transactions on Software Engineering and Methodology 2026, doi:10.1145/3798166; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'watanabe_2026_merged',
			'value'  => "83,8\u{00A0}%",
			'body'   => 'dieser Pull Requests wurden von den Projektverantwortlichen übernommen.',
			'source' => 'Watanabe u. a., ACM Transactions on Software Engineering and Methodology 2026, doi:10.1145/3798166; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'watanabe_2026_reworked',
			'value'  => "45,1\u{00A0}%",
			'body'   => 'der übernommenen Pull Requests brauchten vorher Nacharbeit durch Menschen.',
			'source' => 'Watanabe u. a., ACM Transactions on Software Engineering and Methodology 2026, doi:10.1145/3798166; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'ehsani_2026_prs',
			'value'  => '33.000',
			'body'   => 'Pull Requests von fünf Coding-Agenten auf GitHub, in der Studie als 33k angegeben.',
			'source' => 'Ehsani u. a., Where Do AI Coding Agents Fail?, International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793579; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'oukhay_2026_reverts',
			'value'  => '500',
			'body'   => 'zurückgenommene Änderungen von Coding-Agenten wurden von Hand ausgewertet.',
			'source' => 'Oukhay u. a., When AI Code Doesn’t Stick, International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793587; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'oukhay_2026_side_effects',
			'value'  => "22,3\u{00A0}%",
			'body'   => 'der Rücknahmen gingen auf unbeabsichtigte Nebenwirkungen zurück, gerundet von 22,33 %.',
			'source' => 'Oukhay u. a., International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793587; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'oukhay_2026_overengineering',
			'value'  => "22,1\u{00A0}%",
			'body'   => 'der Rücknahmen gingen auf unnötig aufwendige Lösungen zurück, gerundet von 22,13 %.',
			'source' => 'Oukhay u. a., International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793587; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'oukhay_2026_incorrect',
			'value'  => "17,7\u{00A0}%",
			'body'   => 'der Rücknahmen gingen auf fachlich falsches Verhalten zurück, gerundet von 17,71 %.',
			'source' => 'Oukhay u. a., International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793587; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'oukhay_2026_revert_share',
			'value'  => "2,66\u{00A0}%",
			'body'   => 'von 33.580 untersuchten Agenten-Pull-Requests enthielten mindestens eine Rücknahme.',
			'source' => 'Oukhay u. a., International Conference on Mining Software Repositories 2026, doi:10.1145/3793302.3793587; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'konstantinou_2026_after_code',
			'value'  => "14\u{00A0}%",
			'body'   => 'Fehlererkennung, wenn das Modell die Tests erst nach fehlerhaftem Code schrieb.',
			'source' => 'Konstantinou u. a., On the risk of coding before testing, Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2607.05139; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'konstantinou_2026_independent',
			'value'  => "25\u{00A0}%",
			'body'   => 'Fehlererkennung mit unabhängig vom Code erzeugten Tests.',
			'source' => 'Konstantinou u. a., Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2607.05139; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'kaufman_2026_devs',
			'value'  => '86',
			'body'   => 'Python-Entwickler beurteilten im Experiment von einer KI erzeugte Prüfbedingungen.',
			'source' => 'Kaufman u. a., Programmers Are Poor and Overconfident Judges of LLM-Generated Assertions, Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2607.08885; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'kaufman_2026_correct',
			'value'  => "74\u{00A0}%",
			'body'   => 'der korrekten Prüfbedingungen wurden richtig beurteilt.',
			'source' => 'Kaufman u. a., Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2607.08885; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'kaufman_2026_incorrect',
			'value'  => "49\u{00A0}%",
			'body'   => 'der fehlerhaften Prüfbedingungen wurden richtig beurteilt.',
			'source' => 'Kaufman u. a., Vorabdruck, arXiv 2026, doi:10.48550/arXiv.2607.08885; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'martin_lopez_2026_participants',
			'value'  => '69',
			'body'   => 'Teilnehmende, davon 47 Studierende, 8 Forschende und 14 Berufsentwickler.',
			'source' => 'Martin-Lopez u. a., More Code, Less Understanding?, IEEE Transactions on Software Engineering 2026, doi:10.1109/TSE.2026.3679627; Zusammenfassung gelesen am 28.12.2026',
		],
		[
			'key'    => 'martin_lopez_2026_understanding',
			'value'  => "12,5\u{00A0}%",
			'body'   => 'schlechter schnitten die Teilnehmenden mit KI-Unterstützung bei Fragen zum entstandenen Code ab.',
			'source' => 'Martin-Lopez u. a., IEEE Transactions on Software Engineering 2026, doi:10.1109/TSE.2026.3679627; Zusammenfassung gelesen am 28.12.2026',
		],
	];
}

/**
 * Return one field of a third-party market figure by key.
 *
 * Sucht in beiden Bestaenden. Ein unbekannter Schluessel liefert den
 * Fallback, nie eine Zahl aus einem anderen Eintrag.
 *
 * @param string $key      Figure key.
 * @param string $field    Field name: value, body or source.
 * @param string $fallback Returned for an unknown key or field.
 * @return string
 */
function hu_market_figure( $key, $field = 'value', $fallback = '' ) {
	$key = (string) $key;

	foreach ( array_merge( hu_market_figures(), hu_b2b_market_figures() ) as $figure ) {
		if ( isset( $figure['key'] ) && $key === $figure['key'] ) {
			return isset( $figure[ $field ] ) ? (string) $figure[ $field ] : $fallback;
		}
	}

	return $fallback;
}
