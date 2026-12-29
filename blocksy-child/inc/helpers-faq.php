<?php
/**
 * Public FAQ copy per route.
 *
 * Fragen und Antworten für Template und FAQPage-Schema. Geladen von helpers.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the FAQ set for the consolidated local WordPress agency page.
 *
 * Shared between the page template and centralized JSON-LD output.
 *
 * @return array<int, array{question: string, answer: string, link?: array{label: string, url: string}}>
 */
function nexus_get_agentur_faq_items() {
	return [
		[
			'question' => 'Welche WordPress-Agentur in Hannover passt für B2B-Projekte?',
			'answer'   => 'Das entscheidet das Arbeitsmodell, nicht die Größe. Brauchen Sie mehrere Teams parallel, feste Vertretung oder ein SLA, nehmen Sie eine größere Agentur. Gehören WordPress, technisches SEO, Tracking und Conversion zusammen, spart ein direkter Ansprechpartner Übergaben und Missverständnisse.',
		],
		[
			'question' => 'Was passiert bei Urlaub, Krankheit oder einem späteren Wechsel?',
			'answer'   => sprintf( '%s Domain, Hosting, Code-Repository und Zugänge laufen auf Ihren Namen. Die wichtigsten Abläufe sind so dokumentiert, dass jeder andere WordPress-Entwickler übernehmen kann. Eine feste Vertretung oder 24/7-Bereitschaft biete ich als Einzelunternehmer nicht an.', HU_HANDOVER_PROMISE ),
		],
		[
			'question' => 'Was kostet eine WordPress-Website oder ein Relaunch?',
			'answer'   => sprintf( '%1$s Festpreis für Grundsystem und erste Hauptseite. Weitere Standardseiten kosten %2$s, Leistungs- oder Verkaufsseiten %3$s netto. Eine einzelne Landingpage liegt bei %4$s. Im Umfangsrechner sehen Sie Preis und Produktionszeit vor dem ersten Gespräch.', hu_freelancer_website_price( true ), hu_format_eur( HU_WEBSITE_PAGE_STANDARD ), hu_format_eur( HU_WEBSITE_PAGE_SALES ), hu_landingpage_price( true ) ),
		],
		[
			'question' => 'Übernehmen Sie auch eine bestehende WordPress-Website von einer anderen Agentur?',
			'answer'   => sprintf( 'Ja, auch fremde Installationen. Vorab mache ich den Übernahme-Check für %1$s mit schriftlichem Befund zu Technik, Plugins, Zugängen und Risiken. Bei Buchung der Wartung wird er voll angerechnet, beim Folgeprojekt ab %2$s netto innerhalb von %3$d Tagen. Der Befund gehört Ihnen, und ein Relaunch wird nur empfohlen, wenn der Bestand den nächsten Schritt blockiert.', hu_freelancer_takeover_check_price( true ), hu_credit_threshold( HU_FREELANCER_TAKEOVER_CHECK_PRICE ), HU_CREDIT_WINDOW_DAYS ),
		],
		[
			'question' => 'Wie stellen Sie Qualität, Datenschutz und Barrierefreiheit vor dem Livegang sicher?',
			'answer'   => 'Änderungen entstehen versioniert in einer getrennten Testumgebung (Staging), nie direkt auf der Live-Seite. Vor der Freigabe prüfe ich Mobilansicht, Ladezeit, Tastaturbedienung, Kontraste, Consent-Verhalten und eine echte Testanfrage bis ins Postfach oder CRM. Rechtstexte liefern Sie selbst oder über Ihren Anbieter.',
		],
		[
			'question' => 'Bieten Sie WordPress-SEO und Ladezeit-Optimierung in Hannover an?',
			'answer'   => sprintf( 'Ja, technisch: Seitenrollen, interne Verlinkung, Title, Canonical, strukturierte Daten, Core Web Vitals und Weiterleitungen beim Relaunch. Für bestehende Seiten startet die Prüfung beim technischen SEO-Befund für %1$s, %2$s. Pauschale Text- oder Linkpakete biete ich nicht an.', hu_seo_finding_price( true ), hu_credit_short( HU_SEO_FINDING_PRICE ) ),
		],
		[
			'question' => 'Bieten Sie WordPress-Wartung in Hannover an?',
			'answer'   => sprintf( 'Ja. %1$s netto im Monat, für WooCommerce-Shops %2$s. Enthalten sind Updates, externe Backups, Überwachung und jeden Monat eine echte Testanfrage. Bei Ausfall reagiere ich %3$s. Monatlich kündbar, keine 24/7-Bereitschaft. Davor steht der Übernahme-Check.', hu_maintenance_price(), hu_maintenance_price( true ), hu_maintenance_outage_promise() ),
		],
		[
			'question' => 'Übernehmen Sie auch Tracking und Werbekampagnen?',
			'answer'   => sprintf( 'Ja, auch einzeln. Conversion-Tracking im Browser (GA4, Google Tag Manager, Consent Mode, Google Ads) startet bei %1$s netto. Kampagnen bei Google Ads oder Meta baue ich für einmalig %2$s netto je Kanal auf und betreue sie ab %3$s netto im Monat. Mehr dazu steht unter Performance Marketing.', hu_tracking_price( 'measurement', 'setup', 'display' ), hu_campaign_prices()['setup'], hu_campaign_prices()['care_one'] ),
			'link'     => [
				'label' => 'Performance Marketing',
				'url'   => home_url( '/performance-marketing/' ),
			],
		],
		[
			'question' => 'Arbeiten Sie nur für Unternehmen aus Hannover?',
			'answer'   => 'Nein. Mein Sitz ist in Pattensen bei Hannover. Gespräche, Workshops und Abnahmen vor Ort sind in der Region Hannover und in Niedersachsen nach Vereinbarung möglich; Entwicklung, Tracking und Abstimmung laufen remote im ganzen DACH-Raum.',
		],
	];
}

/**
 * Return the FAQ set for the landing page offer /landingpage-erstellen-lassen/.
 *
 * Shared between the page template and the FAQPage node in inc/org-schema.php.
 * Preis und Lieferzeit kommen aus dem Kanon.
 *
 * @return array<int, array{key: string, question: string, answer: string}>
 */
function nexus_get_landingpage_faq_items() {
	$tracking = hu_tracking_product_ladder()['measurement'];

	return [
		[
			'key'      => 'dauer',
			'question' => 'Wie lange dauert es?',
			'answer'   => sprintf( '%s, gerechnet ab dem Tag, an dem alle Angaben, Bilder und Zugangsdaten bei mir sind. Dann liegt die Testanfrage in Ihrem Postfach. Wartet die Seite auf Ihre Freigabe, verschiebt sich der Termin um diese Tage. Die Zusage gilt für die Landingpage. Für die größeren Ausbaustufen steht der Termin im Angebot.', hu_landingpage_delivery() ),
		],
		[
			'key'      => 'wordpress',
			'question' => 'Muss meine Website mit WordPress laufen?',
			'answer'   => 'Die Landingpage baue ich in WordPress. Nutzen Sie ein anderes System, klären wir vor dem Festpreis, wo die Seite liegen kann.',
		],
		[
			'key'      => 'pflege',
			'question' => 'Kann ich die Seite später selbst ändern?',
			'answer'   => 'Ja. Texte und Bilder pflegen Sie im WordPress-Editor. Bei der Übergabe zeige ich Ihnen, wie das geht.',
		],
		[
			'key'      => 'messung',
			'question' => 'Was ist, wenn bei uns noch nichts gemessen wird?',
			'answer'   => sprintf( 'Die Landingpage nutzt Ihre vorhandenen Konten. Ein vollständiges Setup mit GA4, Tag Manager und Consent Mode ist ein eigenes Produkt für %s netto.', $tracking['price'] ),
		],
		[
			'key'      => 'cookies',
			'question' => 'Braucht die Seite einen Cookie-Banner?',
			'answer'   => 'Seite und Formular setzen keine eigenen Tracking-Cookies. Für GA4 oder Google Ads richte ich mich nach Ihrem bestehenden Consent-Setup.',
		],
	];
}

/**
 * Return the FAQ set for the ongoing care offer /online-marketing-freelancer/.
 *
 * Shared between the page template and the FAQPage node in inc/org-schema.php.
 * `link` ist optional und erscheint nur auf der Seite: Ziel, Text, Track-Name.
 *
 * @return array<int, array{key: string, question: string, answer: string, link?: array{0: string, 1: string, 2: string}}>
 */
function nexus_get_online_marketing_freelancer_faq_items() {
	$campaign = hu_campaign_prices();

	return [
		[
			'key'      => 'kosten',
			'question' => 'Was kostet ein Online Marketing Freelancer?',
			'answer'   => sprintf( 'Bei mir %1$s im Monat netto für den festen Umfang mit zwei Werbekanälen, %2$s mit einem Kanal. Ich rechne die Betreuung nicht nach Stunden ab, sondern nach Umfang. Werbebudget und Lizenzen kommen dazu und laufen über Ihre Konten.', hu_care_role_price(), hu_care_role_price( 'one_channel' ) ),
		],
		[
			'key'      => 'stunden',
			'question' => 'Wie viele Stunden bekomme ich dafür?',
			'answer'   => 'Sie bekommen den Umfang, der oben steht. Für die Weiterentwicklung der Website sind es bis zu 16 Stunden im Monat. Alles andere ist Ergebnis: betreute Kanäle, Testanfrage, Bericht.',
		],
		[
			'key'      => 'bindung',
			'question' => 'Wie lange bin ich gebunden?',
			'answer'   => sprintf( '%s Monate, danach monatlich kündbar. Im dritten Monat steht die Entscheidungsgrundlage schriftlich im Bericht.', ucfirst( hu_pricing_count_word( hu_care_role_term_months() ) ) ),
		],
		[
			'key'      => 'ausfall',
			'question' => 'Was passiert bei Urlaub oder Krankheit?',
			'answer'   => 'Die Kampagnen laufen in Ihren Konten weiter, Urlaub kündige ich vier Wochen vorher an. Alle Konten gehören Ihnen, jede Änderung ist dokumentiert. Eine Vertretung gibt es nicht.',
		],
		[
			'key'      => 'nur-werbung',
			'question' => 'Betreuen Sie auch nur Google Ads oder nur Meta?',
			'answer'   => sprintf( 'Ja. Die Kampagnenbetreuung gibt es einzeln für %1$s mit einem Kanal und %2$s mit zwei Kanälen im Monat.', $campaign['care_one'], $campaign['care_two'] ),
			'link'     => [ home_url( '/performance-marketing/' ), 'Zur Kampagnenbetreuung', 'omf_to_performance' ],
		],
		[
			'key'      => 'garantie',
			'question' => 'Garantieren Sie mehr Anfragen?',
			'answer'   => 'Nein. Ich sage zu, dass gemessen wird, welche Werbung Anfragen bringt, und dass Sie im dritten Monat eine klare Entscheidungsgrundlage haben.',
		],
		[
			'key'      => 'agentur',
			'question' => 'Wir sind eine Agentur und suchen einen Freelancer. Passt das?',
			'answer'   => 'Für Agenturen gibt es ein eigenes Angebot mit Festpreisen für WordPress, Tracking und Anfragestrecken. Kampagnen bleiben dabei bei Ihnen.',
			'link'     => [ hu_get_commercial_route( 'whitelabel' ), 'White-Label für Agenturen', 'omf_to_whitelabel' ],
		],
		[
			'key'      => 'passung',
			'question' => 'Für wen passt das nicht?',
			'answer'   => 'Für Unternehmen ohne WordPress-Website, ohne Werbebudget oder mit dem Wunsch nach täglicher Anwesenheit. Dann ist eine eigene Stelle oder eine Agentur die bessere Wahl.',
		],
	];
}

/** Visible website FAQs and FAQPage use this single source. */
function nexus_get_website_faq_items() {
	$rules = hu_website_calculator_rules();
	return [
		[ 'key' => 'kosten', 'question' => 'Was kostet es, eine WordPress-Website erstellen zu lassen?', 'answer' => sprintf( 'Ab %1$s für Grundsystem und erste Hauptseite. Jede weitere Seite kostet %2$s, jede Leistungs- oder Verkaufsseite %3$s. Beim Relaunch kommen für jede gewählte Inhaltsseite einschließlich der Hauptseite %4$s netto hinzu. Technisches SEO, die geprüfte Anfrage-Strecke und das Basis-Daten-Cockpit sind enthalten. Texterstellung ist optional. Conversion-Tracking, CRM, individuelles Screendesign und ein individuelles Dashboard mit zusätzlichen Datenquellen können Sie ergänzen; den verbindlichen Gesamtpreis erhalten Sie vor Beauftragung.', hu_freelancer_website_price( true ), hu_format_eur( HU_WEBSITE_PAGE_STANDARD ), hu_format_eur( HU_WEBSITE_PAGE_SALES ), hu_format_eur( $rules['prices']['relaunch_per_page'] ) ) ],
		[ 'key' => 'dauer', 'question' => 'Wie lange dauert die Umsetzung?', 'answer' => sprintf( 'Die Produktionszeit hängt von Seitentypen und Zusatzmodulen ab. Tracking ergänzt einmal %1$s, Standard-CRM %2$s; Texterstellung und individuelles Screendesign haben eigene Zeitbeiträge. Der Rechner zeigt die geplante Produktionszeit bis zum geprüften Abnahmestand. Starttermin und Ihre Freigabezeiten kommen separat dazu.', number_format( (float) $rules['days']['tracking'], 0, ',', '.' ) . ' Werktag', number_format( (float) $rules['days']['crm'], 0, ',', '.' ) . ' Werktage' ) ],
		[ 'key' => 'design', 'question' => 'Was ist der Unterschied zwischen Basisdesign und Screendesign?', 'answer' => 'Beim enthaltenen Basisdesign passe ich bewährte responsive Layouts, Typografie und Farben an Ihr Unternehmen an. Beim individuellen Screendesign entwickle ich eine eigene Gestaltungsrichtung in Figma für Desktop und Mobil. Wiederverwendete Seitenlayouts zählen nur einmal.' ],
		[ 'key' => 'texte', 'question' => 'Muss ich die Texte selbst liefern?', 'answer' => 'Nein. Fertige, freigegebene Texte pflege ich ohne Texterstellungs-Aufpreis ein. Wenn ich die Texte auf Basis Ihrer Angaben entwickle, kalkuliert der Rechner den Zusatzaufwand nach Seitentyp. Rechtstexte liefern Sie selbst.' ],
		[ 'key' => 'lizenzen', 'question' => 'Bin ich danach an Wartung, Pagebuilder oder Hosting gebunden?', 'answer' => 'Nein. Die Website läuft auf Ihrem Hosting, Domain und Zugänge bleiben bei Ihnen und Sie erhalten den Projektcode. Im Grundprodukt gibt es keine Pflichtwartung und keine Pflichtlizenzen für Theme oder Pagebuilder. Externe Dienste mit laufenden Kosten werden vor Beauftragung benannt.' ],
		[ 'key' => 'uebernahme', 'question' => 'Übernehmen Sie auch eine bestehende WordPress-Website?', 'answer' => sprintf( 'Ja. Bei einem Relaunch prüfe ich Bestand, URLs und technische Voraussetzungen. Für unklare oder fremde Setups gibt es vorab den Übernahme-Check für %1$s. %2$s', hu_freelancer_takeover_check_price( true ), hu_takeover_credit_sentence() ) ],
	];
}

/**
 * Return the FAQ set for the conversion offer /conversion-optimierung/.
 *
 * Shared between the page template and the FAQPage node in inc/org-schema.php.
 * Fünf Fragen seit 2026-10-30: Kosten und "kein Conversion-Problem" kamen
 * dazu, weil genau diese Fragen in Suche und KI-Antworten gestellt werden
 * und die Seite sie sonst nur verstreut beantwortet. Beträge kommen aus dem
 * Kanon. "Warum kein A/B-Test" bleibt Marginalie in Abschnitt 3.
 *
 * @return array<int, array{key: string, question: string, answer: string}>
 */
function nexus_get_conversion_faq_items() {
	$analysis_days = function_exists( 'hu_diagnose_canon' ) ? (int) hu_diagnose_canon()['primary_days'] : 0;

	return [
		[
			'key'      => 'kosten',
			'question' => 'Was kostet Conversion-Optimierung?',
			'answer'   => sprintf(
				'Der Einstieg ist die Anfragesystem-Analyse zum Festpreis von %1$s netto, fertig in %2$d Werktagen. %5$s Die Umsetzung hat feste Preise: eine Landingpage %3$s, Conversion-Tracking %4$s, beides netto. Umgesetzt wird nur, was im Befund steht.',
				hu_analysis_price(),
				$analysis_days,
				hu_landingpage_price(),
				hu_tracking_price( 'measurement', 'setup' ),
				hu_credit_sentence( HU_ANALYSIS_PRICE )
			),
		],
		[
			'key'      => 'kein-problem',
			'question' => 'Was, wenn meine Website gar kein Conversion-Problem hat?',
			'answer'   => 'Dann steht genau das im Befund. Ist das Angebot zu teuer, die Zielgruppe falsch oder kommt schlicht zu wenig Besuch, nützt eine umgebaute Seite wenig. Der Befund sagt dann, wo die Ursache liegt und was ich ausdrücklich nicht empfehle.',
		],
		[
			'key'      => 'traffic',
			'question' => 'Wie viel Traffic braucht meine Seite?',
			'answer'   => 'Keine feste Grenze. Es sollten Besucher kommen und zumindest vereinzelt Anfragen. Ohne Besucher ist zuerst Sichtbarkeit das Thema.',
		],
		[
			'key'      => 'wordpress',
			'question' => 'Muss meine Website mit WordPress gebaut sein?',
			'answer'   => 'Für die Analyse nicht. Umsetzen kann ich in WordPress. Bei anderen Systemen steht im Befund, was Ihr Team selbst erledigen kann.',
		],
		[
			'key'      => 'ki',
			'question' => 'Arbeitet eine KI mit meinen Anfragen?',
			'answer'   => 'Nur wenn Sie die Einordnung beauftragen, und nur für Freitext. Entscheidungen treffen feste Regeln. Verarbeitet wird auf Wunsch in Deutschland oder der EU.',
		],
	];
}

/**
 * Return the FAQ set for the Aroundhome cost decision page.
 *
 * The visible disclosures and the FAQPage node both consume this array. Facts
 * about the provider stay deliberately narrow and point back to the current
 * written offer; the page must not turn public marketing copy into a promise
 * about an individual partner contract.
 *
 * @return array<int, array{key: string, question: string, answer: string}>
 */
function nexus_get_aroundhome_faq_items() {
	return [
		[
			'key'      => 'kosten',
			'question' => 'Was kostet Aroundhome für Handwerker?',
			'answer'   => 'Aroundhome nennt keinen öffentlichen Preis. Laut Partnerseite zahlen Fachbetriebe einen Festpreis pro übermittelter Anfrage, abhängig vom gewählten Produkt; der Betrag wird erst im digitalen Vertragsprozess angezeigt. Eine Provision auf den Auftrag fällt nicht an, die Gebühr aber auch dann, wenn kein Auftrag entsteht.',
		],
		[
			'key'      => 'serioes',
			'question' => 'Ist Aroundhome seriös?',
			'answer'   => 'Aroundhome veröffentlicht Partner-AGB und beschreibt sein Abrechnungsmodell offen auf der Partnerseite. Seriosität sagt aber nichts darüber, ob der Kanal für Ihren Betrieb wirtschaftlich ist. Das entscheiden Ihr Vertrag und Ihre Kosten pro gewonnenem Auftrag.',
		],
		[
			'key'      => 'funktioniert',
			'question' => 'Funktioniert Aroundhome für Solar- und SHK-Betriebe?',
			'answer'   => 'Es funktioniert, wenn Sie schnell reagieren und genug Anfragen in Aufträge verwandeln. Jede Anfrage geht laut Aroundhome an bis zu drei Fachbetriebe, wer zuerst anruft, hat die besten Chancen. Ob es sich rechnet, zeigt der Rechner oben mit Ihrer Abschlussquote.',
		],
		[
			'key'      => 'exklusivitaet',
			'question' => 'Sind Aroundhome-Leads exklusiv?',
			'answer'   => 'In der Regel nicht. Aroundhome beschreibt eine Vermittlung an höchstens drei Fachpartner, also bis zu zwei Mitbewerber pro Anfrage. Was für Ihr Produkt gilt, steht im Vertrag.',
		],
		[
			'key'      => 'laufzeit',
			'question' => 'Gibt es eine Mindestlaufzeit?',
			'answer'   => 'Laut Partnerseite ist die Zusammenarbeit in den meisten Fällen monatlich kündbar. Pausen, etwa im Urlaub, können beantragt werden, werden aber geprüft. Lassen Sie sich Laufzeit, Mengen und Pausenregeln schriftlich bestätigen.',
		],
		[
			'key'      => 'erfahrungen',
			'question' => 'Welche Aroundhome-Erfahrungen sind aussagekräftig?',
			'answer'   => 'Nur solche, die Gewerk, Region, Zeitraum und Abschlussquote nennen. Einzelne Online-Bewertungen liefern gute Fragen für das Vertragsgespräch, aber keinen Beleg für Ihre Kosten pro Auftrag. Belastbarer sind Ihre eigenen CRM-Zahlen nach zwei bis drei Monaten.',
		],
		[
			'key'      => 'alternativen',
			'question' => 'Welche Alternativen gibt es zu Aroundhome?',
			'answer'   => 'Andere Portale wie Checkfox, Wattfox oder DAA verkaufen Anfragen nach ähnlichem Prinzip. Die eigentliche Alternative ist ein eigener Anfrageweg über Ihre Website: Die Anfragen gehören nur Ihnen und die Daten bleiben im Betrieb. Übergangsweise funktioniert beides parallel, wenn Sie die Quellen getrennt messen.',
		],
		[
			'key'      => 'beratung',
			'question' => 'Ersetzt diese Seite eine Vertragsberatung?',
			'answer'   => 'Nein. Sie ist eine wirtschaftliche Entscheidungshilfe, keine Rechtsberatung. Rechtliche Fragen zu Ihrem Vertrag gehören zu einer qualifizierten Beratung.',
		],
	];
}

/**
 * Return the FAQ set for the Checkfox decision page.
 *
 * Gleiche Bauart wie nexus_get_aroundhome_faq_items(): sichtbare Antworten und
 * FAQPage-Node lesen dasselbe Array und koennen nicht auseinanderlaufen.
 *
 * Die Fragen stammen aus echten Suchanfragen der Route
 * (seo-research/2026-09/, 90d: "checkfox serioes" 785 Impressionen,
 * "checkfox erfahrungen" 311, "checkfox bewertung" 69, "was ist checkfox" 27) —
 * nicht aus erfundenen Prompt-Beispielen.
 *
 * Die Antworten halten die Linie der Seite: keine Preise, Exklusivitaetsregeln
 * oder Qualitaetsquoten eines Anbieters, keine Rechtsauskunft und kein Urteil
 * ueber konkrete Vertraege. Was hier steht, muss der Betrieb selbst pruefen
 * koennen.
 *
 * @return array<int, array{key: string, question: string, answer: string}>
 */
function nexus_get_checkfox_faq_items() {
	return [
		[
			'key'      => 'serioesitaet',
			'question' => 'Ist Checkfox seriös?',
			'answer'   => 'Seriosität lässt sich an prüfbaren Merkmalen festmachen statt am Bauchgefühl: vollständiges Impressum, nachvollziehbare Datenschutzhinweise und ein einsehbares Vertragswerk, in dem Exklusivität, Anzahl paralleler Empfänger, Reklamationsgründe und Kündigungsfrist geregelt sind. Diese Prüfung können Sie vor der Unterschrift selbst durchführen. Ob sich der Kanal für Ihren Betrieb rechnet, ist eine davon getrennte Frage — sie entscheidet sich an Ihrer Abschlussquote und Ihrer Vertriebszeit, nicht an der Seriosität des Anbieters.',
		],
		[
			'key'      => 'was-ist',
			'question' => 'Was ist Checkfox?',
			'answer'   => 'Checkfox tritt als Portal auf: Endkundenanfragen aus dem Solar- und Wärmepumpen-Bereich werden gesammelt und an ausführende Betriebe weitergegeben. Der Weg lautet Endkunde → Portal → Verteilung laut Vertrag → Betrieb. Die Nachfrage entsteht damit über die Reichweite des Portals, nicht über Ihre eigene. Wie viele Betriebe eine Anfrage parallel erhalten und welche Exklusivität gilt, steht im jeweiligen Vertrag und nicht in einer allgemeinen Marktaussage.',
		],
		[
			'key'      => 'kosten-pro-auftrag',
			'question' => 'Was kostet eine Anfrage bei Checkfox?',
			'answer'   => 'Diese Seite nennt bewusst keinen Preis: Konditionen sind vertragsabhängig und ohne Einsicht in Ihr konkretes Angebot nicht belegbar. Entscheidend ist ohnehin nicht der Stückpreis, sondern was ein gewonnener Auftrag kostet. Die Rechnung lautet: Anfragepreis geteilt durch Abschlussquote. Rechenbeispiel mit frei gewählten Zahlen: 100 € pro Anfrage bei 10 % Abschlussquote ergeben 1.000 € pro Auftrag, nicht 100 €. Setzen Sie Ihre eigenen Werte ein — erst damit wird die Rechnung belastbar.',
		],
		[
			'key'      => 'erfahrungen',
			'question' => 'Welche Erfahrungen gibt es mit Checkfox?',
			'answer'   => 'Öffentliche Bewertungen schwanken stark und bilden meist Einzelfälle ab; sie ersetzen die Prüfung Ihres konkreten Vertrags nicht. Diese Seite sammelt deshalb keine Erfahrungsberichte, sondern gibt zwei überprüfbare Schritte an die Hand: den Vertragscheck vor der Unterschrift und die Rechnung Kosten pro Auftrag nach den ersten Anfragen. Beides können Sie nachrechnen, einen fremden Erfahrungsbericht nicht.',
		],
		[
			'key'      => 'beratung',
			'question' => 'Ersetzt diese Einordnung eine Rechts- oder Vertragsberatung?',
			'answer'   => 'Nein. Die Seite ist eine wirtschaftliche Entscheidungshilfe und keine Rechtsberatung. Rechtliche Fragen und die Auslegung Ihres konkreten Vertrags gehören in eine qualifizierte rechtliche Prüfung.',
		],
	];
}

/**
 * Return the objection set for the anonymized solar methodology case.
 *
 * Shared between the page template and centralized JSON-LD output, so the
 * visible answers and the FAQPage node can never drift apart.
 *
 * Every figure comes from blocksy-child/inc/canon/: case metrics from the E3
 * canon, the Anfragestrecke price from hu_anfragestrecke_price() (since
 * 2026-10-23 the case is proof for that product, not only for the Marktcheck).
 *
 * @return array<int, array{question: string, answer: string}>
 */
function nexus_get_e3_case_faq_items() {
	$cpl_after = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_after' ) : '22 €';
	$timeline  = hu_e3_canon()['timeline'];

	return [
		[
			'question' => sprintf( 'Sind %s pro Anfrage auf meinen Betrieb übertragbar?', $cpl_after ),
			'answer'   => sprintf( 'Nicht als Zusage. %s war ein erreichter Wert der optimierten Kampagnen, kein Durchschnitt des gesamten Projekts und kein Tarif. Was die Kosten pro Anfrage in Ihrem Fall bestimmt, sind Region, Produktmix und der Werbedruck Ihrer Mitbewerber. Übertragbar ist die Mechanik: Kaufabsicht, Exklusivität, Vorqualifizierung und Reaktionszeit lassen sich in jedem Betrieb mit eigenem Vertrieb nachbauen. Die Zahl, die dabei herauskommt, ist von Fall zu Fall verschieden.', $cpl_after ),
		],
		[
			'question' => 'Worauf beziehen sich Leadzahl und Conversion-Raten?',
			'answer'   => hu_e3_summary( 'definitions' ),
		],
		[
			'question' => 'Wie lange dauert es, bis eigene Anfragen ankommen?',
			'answer'   => $timeline['preparation'] . ' ' . $timeline['campaign'] . ' ' . $timeline['optimization'] . ' ' . $timeline['followup'],
		],
		[
			'question' => 'Was kostet der Aufbau eines eigenen Anfragesystems?',
			'answer'   => function_exists( 'hu_anfragestrecke_price' )
				? sprintf( 'Die Strecke aus diesem Fall gibt es heute als Festpreis: Landingpage, mehrstufiges Formular, Conversion-Tracking und Benachrichtigung für %1$s netto, mit CRM-Anbindung und Rückmeldung an Google Ads für %2$s netto. Werbebudget kommt dazu und läuft über Ihre eigenen Konten. Für Solar- und Wärmepumpenbetriebe gibt es zusätzlich den kostenlosen Marktcheck.', hu_anfragestrecke_price(), hu_anfragestrecke_price( true ) )
				: 'Das hängt davon ab, was bereits steht. Ein Betrieb mit sauberem CRM und funktionierender Website braucht etwas anderes als einer, der bei Tracking und Anfragestrecke bei null anfängt.',
		],
		[
			'question' => 'Was muss der Betrieb selbst leisten?',
			'answer'   => 'Drei Dinge. Erstens einen Vertrieb, der neue Anfragen zügig anruft — die Reaktionszeit ist ein Teil des Systems, kein Randthema. Zweitens einen Ansprechpartner mit Entscheidungsbefugnis für Rückfragen zu Angebot und Zielgebiet. Drittens Zugriff auf Werbekonten, Website und CRM. Der Aufbau selbst liegt nicht beim Betrieb.',
		],
		[
			'question' => 'Funktioniert das auch ohne eigenen Außendienst?',
			'answer'   => 'Nein. Ein Anfragesystem erzeugt Gespräche, keine Aufträge. Die Abschlussquote in diesem Mandat entstand, weil hinter den Anfragen eine Vertriebsmannschaft stand, die Termine wahrnehmen und Angebote schreiben konnte. Ohne diesen Anschluss verlagert ein besseres System das Problem nur nach hinten.',
		],
		[
			'question' => 'Ersetzt das den Portal-Einkauf sofort?',
			'answer'   => 'Nein, nicht sofort. Portal-Einkauf und eigene Strecke liefen parallel. Heruntergefahren wurde der Einkauf erst, als die eigene Strecke messbar lieferte. So hatte der Vertrieb in der Anlaufphase keine Lücke.',
		],
		[
			'question' => 'Wem gehören die Anfragen und die Daten?',
			'answer'   => 'Dem Betrieb. Eigene Domain, eigenes Formular, eigene Datenbank, eigene Werbekonten. Das ist kein Nebeneffekt, sondern der Kern des Unterschieds zum Portal-Einkauf: Eine gekaufte Anfrage ist ein Vorgang, eine eigene Anfrage ist ein Bestand, der auch nächstes Jahr noch zählt.',
		],
	];
}

/**
 * Return the FAQ set for the White-Label partner funnel.
 *
 * Shared between the page template and centralized JSON-LD output so the
 * visible answers, tracking labels, and FAQPage node cannot drift apart.
 *
 * Seit dem Relaunch auf dem Strecke-System (2026-09) stehen hier nur noch
 * Fragen, die die Seite nicht schon selbst beantwortet. Preise und
 * Test-Sprint-Umfang stehen in Abschnitt 05, Fehler oder Aenderung
 * im Ablauf (04), Zugaenge, Eigentum und Ausstieg in der Absicherung (06). Die Schluessel bleiben
 * stabil, weil sie als data-track-label der FAQ-Klicks laufen.
 *
 * @return array<int, array{key: string, question: string, answer: string}>
 */
function nexus_get_whitelabel_faq_items() {
	return [
		[
			'key'      => 'kapazitaet',
			'question' => 'Wie viel Kapazität hast du?',
			'answer'   => 'Wie viel in welchem Zeitraum frei ist, klären wir vor dem Angebot, Abwesenheiten plane ich offen ein. Braucht ihr mehrere Entwickler parallel oder Bereitschaft rund um die Uhr, sprechen wir das ebenfalls vorher an.',
		],
		[
			'key'      => 'bestand',
			'question' => 'Arbeitest du auch in bestehenden WordPress-Installationen?',
			'answer'   => 'Ja. Die meisten Aufgaben betreffen laufende Installationen: Weiterentwicklung, Fehler, Ladezeit und Erweiterungen.',
		],
		[
			'key'      => 'stack',
			'question' => 'Müssen wir unseren Stack ändern?',
			'answer'   => 'Nein. Hosting, Theme, Page Builder, Git und Deployment bleiben, wenn sie technisch funktionieren. Ich arbeite in eurem Workflow. Gibt es noch keinen, reicht meist eine Trennung zwischen Staging und Live.',
		],
		[
			'key'      => 'vor-ort',
			'question' => 'Kommst du auch vor Ort?',
			'answer'   => 'Zu Kickoff, Workshop oder Abnahme in der Region Hannover, Hildesheim, Braunschweig, Wolfsburg und Celle ja. Die Umsetzung läuft remote. Termine weiter weg stimmen wir einzeln ab.',
		],
		[
			'key'      => 'recht',
			'question' => 'Arbeitest du als Subunternehmer?',
			'answer'   => 'Ja. Ich trete als eigenes Unternehmen auf, arbeite mit eigenen Arbeitsmitteln zu selbst gewählten Zeiten und rechne vereinbarte Leistungen ab, nicht Anwesenheit. Auch das Monatskontingent gilt für definierte Aufgaben, nicht für eine Einbindung in eure Dienstpläne. Wo personenbezogene Daten im Spiel sind, schließen wir zusätzlich einen Vertrag zur Auftragsverarbeitung nach DSGVO.',
		],
	];
}
