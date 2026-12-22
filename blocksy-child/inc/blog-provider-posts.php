<?php
/**
 * One-time seeding for public lead-provider market classification posts.
 *
 * These posts started as editorial drafts in content/blog-drafts/. This module
 * publishes them once into WordPress so the editor remains the long-term owner
 * after the initial live creation.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the current seed version for provider markteinordnung posts.
 *
 * @return string
 */
function hu_get_lead_provider_posts_seed_version() {
	return '2026-07-26-1';
}

/**
 * Return the seed data for public provider markteinordnung posts.
 *
 * @return array<int, array<string, mixed>>
 */
function hu_get_lead_provider_posts_seed_data() {
	return [
		[
			'title'            => 'Aroundhome Erfahrungen für Handwerker: Kosten und Einordnung des Vergleichsportal-Modells',
			'slug'             => 'aroundhome-solar-einordnung',
			'seo_title'        => 'Aroundhome Erfahrungen für Handwerker: Kosten & Einordnung',
			'seo_description'  => 'Aroundhome aus Handwerker-Sicht: was öffentliche Erfahrungen zeigen, wie die Kosten-Logik funktioniert und wann eigene Anfragesysteme wirtschaftlicher sind.',
			'excerpt'          => 'Aroundhome aus Handwerker-Sicht eingeordnet: Erfahrungs-Recherche, Kosten-Logik, Verteilungsmechanik, Markenwirkung und die Alternative durch eigene Anfragesysteme.',
			'tags'             => [ 'Solar Leads', 'Aroundhome', 'Photovoltaik', 'Vergleichsportal', 'Markteinordnung' ],
			'markdown_content' => <<<'MD'
> Dieser Beitrag ist eine eigene, anbieterunabhängige Markteinordnung für Solar- und SHK-Betriebe. Er ist kein Erfahrungsbericht, keine Rechtsberatung und keine abschließende Bewertung einzelner Vertragsbedingungen. Alle Angaben beruhen auf öffentlich zugänglichen Informationen. Markenrechte verbleiben bei den jeweiligen Inhabern.

# Aroundhome Erfahrungen für Handwerker: Kosten und Einordnung des Vergleichsportal-Modells

## Kernthese

Aroundhome ist eines der bekanntesten **Vergleichsportale** im deutschen Endkunden-Markt für Handwerks- und Energieprojekte. Das Modell ist breit aufgestellt (PV, Wärmepumpe, Treppenlift, Garten, etc.) und nutzt typischerweise eine **telefonische Vorprüfung** der Endkundenanfragen, bevor sie an Fachbetriebe verteilt werden.

Für Solarteure ist deshalb nicht die Frage, ob das Portal grundsätzlich Nachfrage erzeugen kann. Die wichtigere Frage lautet: **Bleibt daraus eine eigene Kundenbeziehung oder entsteht eine gemietete Lead-Abhängigkeit?**

Vergleichsportale können kurzfristig Volumen liefern. Ein eigenes Anfragesystem baut dagegen ein Betriebs-Asset auf: eigene Sichtbarkeit, eigene Daten, eigene Vorqualifizierung und exklusive Anfragen auf der eigenen Plattform.

## Wer sucht das?

- Handwerker und Solarteure, die vor einer Registrierung **Aroundhome-Erfahrungen und -Kosten** recherchieren
- Solarteure, die das Angebot mehrerer Lead-Anbieter wirtschaftlich einordnen wollen
- Vertriebsleiter, die Vergleichsportale als Kanal evaluieren und Abschlussquoten verbessern müssen
- Inhaber von PV-Betrieben, die Portal-Leads mit eigener Leadgenerierung vergleichen
- Marketing-Verantwortliche im PV-Mittelstand, die von gemieteten Datensätzen zu eigener Anfrage-Infrastruktur wechseln wollen

## Aroundhome-Erfahrungen: die richtige Lesart für Fachbetriebe

Wer nach „Aroundhome Erfahrungen" sucht, findet auf öffentlichen Bewertungsplattformen ein breites und gemischtes Bild – wie bei praktisch allen großen Vermittlungsportalen. Ein Teil der Bewertungen stammt von Endkunden, ein Teil von angeschlossenen Betrieben; beide bewerten unterschiedliche Dinge.

Für Fachbetriebe ist die Einzelbewertung deshalb weniger aussagekräftig als die Systemfrage: Wiederkehrende Themen aus Handwerker-Sicht sind branchenweit die Qualität der Vorqualifizierung, der Reaktionsdruck bei geteilten Anfragen und das Verhältnis von Lead-Kosten zu tatsächlichen Aufträgen. Genau diese drei Punkte lassen sich vor einer Zusammenarbeit rechnerisch prüfen – unabhängig davon, wie einzelne Rezensionen ausfallen.

## Was kostet Aroundhome für Handwerker?

Konkrete Konditionen ergeben sich immer aus dem individuellen Vertrag – nach Gewerk, Region und Modell.

Wirtschaftlich relevant ist der Preis pro Auftrag: Anfragepreis geteilt durch Ihre Abschlussquote, dazu die Vertriebszeit je Anfrage. Diese Rechnung gehört vor jede Registrierung, mit Ihren eigenen Zahlen.

## Wie das Vergleichsportal-Modell funktioniert

Vergleichsportale wie Aroundhome positionieren sich gegenüber dem Endkunden als **neutrale Vermittlungs-Instanz**. Der Endkunde gibt seinen Bedarf an, das Portal stellt den Kontakt zu passenden Fachbetrieben her. Die konkrete Verteilung hängt vom jeweiligen Vertrag, der Region und dem Produkttyp ab. Die typische Mechanik aus Sicht des Fachbetriebs:

- Endkunde füllt ein Formular oder telefoniert mit dem Portal
- Portal qualifiziert grob vor (Region, Projekttyp, Budget-Range)
- Anfrage wird je nach Modell an einen oder mehrere Fachbetriebe weitergegeben
- Fachbetriebe konkurrieren um Kontaktgeschwindigkeit, Vertrauen, Angebot und Preis

Wirtschaftlich heißt das: Der Fachbetrieb kauft nicht automatisch eine exklusive Kundenbeziehung. Er kauft zunächst einen Zugang zu einer Anfrage. Wie wertvoll dieser Zugang ist, entscheidet sich erst durch Exklusivität, technische Vorqualifizierung, Reaktionszeit, Abschlussquote und Marge.

## Drei Bewertungs-Dimensionen

### 1. Telefon-Vorprüfung

Eine telefonische Vorprüfung kann offensichtlich unpassende Anfragen reduzieren. Das ist ein Vorteil gegenüber reinen Online-Formularen ohne menschliche Prüfung.

Für Solarteure reicht eine grobe Vorprüfung aber selten aus. Wirtschaftlich entscheidend sind Fragen wie:

- Passt die Region zum Vertriebsgebiet?
- Ist die Immobilie grundsätzlich geeignet?
- Gibt es eine belastbare Investitionsabsicht?
- Ist der Ansprechpartner erreichbar und entscheidungsfähig?
- Sind Projektwert und Marge hoch genug?

Wenn diese Informationen fehlen, trägt der Vertrieb weiterhin einen großen Teil der Qualifizierungsarbeit selbst.

### 2. Mehrfach-Verteilung

Bei Vergleichsportalen ist Wettbewerb Teil des Nutzer-Versprechens: Der Endkunde erwartet mehrere Angebote oder zumindest eine neutrale Vorauswahl. Je stärker eine Anfrage verteilt wird, desto höher werden Reaktionsdruck und Vergleichbarkeit.

Das muss nicht automatisch schlecht sein. Es wird aber problematisch, wenn der Fachbetrieb:

- nicht innerhalb weniger Minuten reagieren kann
- kein starkes Erstgespräch hat
- keinen klaren Differenzierungsgrund liefert
- im Angebot fast nur über den Preis verglichen wird

Dann kann ein bezahlter Lead schnell zum Margenproblem werden.

### 3. Markenwirkung

Der Endkunde startet seine Reise beim Portal, nicht beim Fachbetrieb. Dadurch entsteht Vertrauen zunächst zur Vermittlungsplattform. Der Solarteur muss dieses Vertrauen im Erstkontakt nachträglich aufbauen.

Das ist der zentrale Unterschied zu einem eigenen Anfragesystem: Bei eigener Sichtbarkeit entsteht die Kundenbeziehung direkt auf der eigenen Website. Die Marke, die Daten, die Anfragehistorie und die Optimierung bleiben beim Betrieb. Genau hier liegt der Unterschied zwischen **Lead-Miete** und **Ownership**.

## Warnsignale, auf die Solarteure achten sollten

- **Datensatz ohne ausreichende technische Information** (Dachgröße, Heizart)
- **Verzögerte Rückmeldung** – erschwert den Erstkontakt
- **Generische Projektbeschreibung** ohne klaren Kaufintent
- **Vertrag mit Mindestabnahme** ohne Volumengarantie für qualifizierte Anfragen
- **Keine klare Trennung zwischen exklusiven und geteilten Anfragen**
- **Kein Zugriff auf die Datenbasis**, mit der Kampagnen und Abschlussquoten verbessert werden können

## Die strategische Alternative: Eigene Anfrage-Infrastruktur

Die Alternative zu gemieteten Portal-Leads ist kein weiteres Tool, sondern eine eigene Anfrage-Infrastruktur:

- eine such- und conversionstarke Money Page
- klare Angebots- und Vertrauensführung
- Vorqualifizierung nach Region, Projektwert und Vertriebsfit
- Server-Side-Tracking auf eigener Datenbasis
- Übergabe an CRM und Vertrieb mit sauberem Kontext

So entsteht ein Betriebs-Asset. Die Anfrage kommt nicht aus einem fremden Portal, sondern aus einer Plattform, die dem Betrieb gehört.

Die [Solar-Fallstudie](/case-study-solar-leadgenerierung/) zeigt den Aufbau eigener Landingpages, Vorqualifizierung, Tracking und CRM-Anbindung. Dort sind Gesamtleadzahl, Besucher-zu-Lead-Conversion und Abschlussquote der vorqualifizierten CRM-Leads mit ihren jeweiligen Bezugsgrößen dokumentiert.

## Wann das Vergleichsportal-Modell trotzdem Sinn ergibt

- Übergangslösung beim **Markteintritt in einer neuen Region** ohne eigene Sichtbarkeit
- **Volumen-Ergänzung** zu einer bereits funktionierenden eigenen Strecke
- **Validierung** einer neuen Zielgruppe vor dem Aufbau eigener Funnels
- kurzfristige Auslastung, wenn der Vertrieb sehr schnell reagieren kann

Als alleinige Lead-Quelle ist das Modell im 2026er Markt für PV/Wärmepumpe jedoch riskant. Es macht Betriebe abhängig von externer Reichweite, fremder Datenbasis und schwankender Lead-Qualität. Eine ausführlichere System-Gegenüberstellung finden Sie im [Kosten und Eigentum: Portal-Leads vs. eigener Anfrageweg](/solar-leads-kaufen-alternative/#vergleich).

Für Betriebe mit eigener Vertriebsverantwortung, hohen Projektwerten und klarem Zielgebiet ist der strategisch stärkere Weg meist: Portal-Leads nicht blind abschalten, sondern parallel eine eigene Anfrage-Infrastruktur aufbauen. So wird aus kurzfristigem Volumen schrittweise ein eigenes Akquise-Asset.

## Nächster Schritt: Solar-Marktcheck

Wenn Sie prüfen möchten, ob sich ein eigenes Anfragesystem für Ihren Solar-, Wärmepumpen- oder Speicherbetrieb wirtschaftlich lohnt, starten Sie den Marktcheck mit Fit-Entscheid. Dabei werden Projektwert, Region, Vertriebsprozess, aktuelle Lead-Kosten und Abhängigkeit von Portalen eingeordnet.

→ [Solar-Marktcheck starten](/solar-waermepumpen-leadgenerierung/#marktcheck)
MD,
		],
		[
			'title'            => 'Checkfox für Solar- und Wärmepumpen-Betriebe: Seriosität, Mechanik und Markteinordnung',
			'slug'             => 'checkfox-solar-waermepumpe-einordnung',
			'seo_title'        => 'Checkfox Erfahrungen: Ist das Portal seriös für Betriebe?',
			'seo_description'  => 'Ist Checkfox seriös? Unabhängige Einordnung für Solar- & Wärmepumpen-Betriebe: Portal-Mechanik, Kosten-Logik und die Alternative zu gekauften Leads.',
			'excerpt'          => 'Checkfox aus Sicht von Solar- und Wärmepumpen-Betrieben eingeordnet: Seriositäts-Frage, Portal-Mechanik über viele Produktkategorien, Kosten-Logik und Ownership.',
			'tags'             => [ 'Checkfox', 'Solar Leads', 'Wärmepumpe', 'Vergleichsportal', 'Markteinordnung' ],
			'markdown_content' => <<<'MD'
> Dieser Beitrag ist eine eigene, anbieterunabhängige Markteinordnung für Solar- und SHK-Betriebe. Er ist kein Erfahrungsbericht, keine Rechtsberatung und keine abschließende Bewertung einzelner Vertragsbedingungen. Alle Angaben beruhen auf öffentlich zugänglichen Informationen. Markenrechte verbleiben bei den jeweiligen Inhabern.

# Checkfox für Solar- und Wärmepumpen-Betriebe: Seriosität, Mechanik und Markteinordnung

## Kernthese

Checkfox ist ein **breit aufgestelltes Vergleichs- und Vermittlungsportal**, das Endkunden-Anfragen über mehrere Produktkategorien hinweg einsammelt – die Suchnachfrage reicht von Versicherungsthemen bis zu Solaranlagen, Wärmepumpen und Treppenliften. Für Fachbetriebe im Solar-/SHK-Segment ist deshalb weniger die Markenfrage entscheidend als die Strukturfrage: **Was bedeutet ein kategorieübergreifendes Portal-Modell für die Qualität und Exklusivität der eigenen Anfragen?**

Wie bei jedem Portal gilt: Kurzfristig kann Volumen entstehen. Langfristig entscheidet, ob der Betrieb eine eigene Kundenbeziehung aufbaut oder gemietete Datensätze nachkauft.

## Wer sucht das?

- Endkunden und Betriebe, die vor einem Kontakt prüfen wollen, **ob Checkfox seriös ist**
- Solarteure und SHK-Betriebe, die Checkfox als möglichen Lead-Kanal einordnen wollen
- Vertriebsleiter, die kategorieübergreifende Portale mit branchenspezialisierten Anbietern vergleichen
- Inhaber, die Portal-Leads gegen eigene Anfrage-Infrastruktur abwägen

## Ist Checkfox seriös?

Die Seriositäts-Frage stellen fast alle, die zum ersten Mal mit einem Vermittlungsportal in Kontakt kommen – als Endkunde wie als Betrieb. Zwei Dinge sollte man dabei trennen:

1. **Die Unternehmens-Ebene:** Checkfox tritt als etabliertes Vermittlungsunternehmen mit öffentlich einsehbarem Firmenprofil auf. Öffentliche Bewertungen zeichnen – wie bei praktisch allen großen Portalen – ein gemischtes Bild aus unterschiedlichen Perspektiven.
2. **Die Wirtschaftlichkeits-Ebene:** Für einen Fachbetrieb ist „seriös" nicht die entscheidende Kategorie. Entscheidend ist, ob der Kanal nach Verteilungslogik, Vorqualifizierung und Kosten pro Auftrag zum eigenen Vertrieb passt. Ein seriöses Portal kann für einen konkreten Betrieb trotzdem unwirtschaftlich sein – und umgekehrt.

Diese Einordnung ersetzt keine eigene Prüfung des konkreten Vertrags. Sie liefert das Raster dafür.

## Wie das kategorieübergreifende Portal-Modell funktioniert

Breite Vergleichsportale bündeln Endkunden-Nachfrage über viele Produktkategorien und monetarisieren die Anfragen durch Vermittlung an angeschlossene Anbieter. Aus Sicht eines Solar- oder Wärmepumpen-Betriebs ergeben sich daraus drei strukturelle Eigenheiten:

- **Breite statt Tiefe:** Die Reichweite entsteht kategorieübergreifend. Die technische Vorqualifizierung einer Solar- oder Wärmepumpen-Anfrage (Dachfläche, Bestandsheizung, Sanierungsstand) ist bei breiten Portalen strukturell schwerer abzubilden als bei branchenspezialisierten Anbietern.
- **Verteilungslogik pro Vertrag:** Ob Anfragen exklusiv oder geteilt weitergegeben werden, klärt nur der Einzelvertrag.
- **Markenwirkung beim Portal:** Der Endkunde startet seine Reise beim Vergleichsportal. Vertrauen, Daten und Optimierungs-Learnings sammeln sich dort – nicht beim Fachbetrieb.

## Die Rechnung, die vor jedem Vertrag stehen sollte

Wirtschaftlich relevant ist der Preis pro Auftrag: Anfragepreis geteilt durch Ihre Abschlussquote, dazu die Vertriebszeit je Anfrage. Diese Rechnung gehört vor jede Registrierung, mit Ihren eigenen Zahlen. Gerade beim beratungsintensiven Heizungstausch kommt die Qualifizierungsarbeit (Bestandsheizung, Gebäude, Fördersituation) oft nachgelagert auf den Betrieb zu.

Wie diese Rechnung für Photovoltaik- und Wärmepumpen-Anfragen im Detail aussieht, zeigt der Ratgeber [Solar- und Wärmepumpen-Leads kaufen – die Alternative](/solar-leads-kaufen-alternative/#kosten).

## Warnsignale, auf die Betriebe achten sollten

- **Datensätze ohne technische Basisangaben** (Dachfläche, Heizart, Sanierungsstand)
- **Unklare Trennung zwischen exklusiven und geteilten Anfragen**
- **Mengen-Verträge ohne Qualitätskriterien** für qualifizierte Anfragen
- **Lange Übergabezeiten** zwischen Endkundenklick und Anfrage-Eingang
- **Kein Zugriff auf Performance- und Abschlussdaten**

## Die strategische Alternative: Eigene Anfrage-Infrastruktur

Die [Solar-Fallstudie](/case-study-solar-leadgenerierung/) zeigt den Aufbau eigener Landingpages, Vorqualifizierung, Tracking und CRM-Anbindung. Dort sind Gesamtleadzahl, Besucher-zu-Lead-Conversion und Abschlussquote der vorqualifizierten CRM-Leads mit ihren jeweiligen Bezugsgrößen dokumentiert.

Die System-Gegenüberstellung finden Sie im [Vergleich Portal-Leads vs. eigener Anfrageweg](/solar-leads-kaufen-alternative/#vergleich).

## Wann das breite Portal-Modell trotzdem Sinn ergibt

- **Kurzfristige Auslastungslücke**, wenn der Vertrieb in Minuten reagieren kann
- **Markteintritt in einer neuen Region** ohne eigene Sichtbarkeit
- **Volumen-Ergänzung** zu einer bereits funktionierenden eigenen Strecke

Als alleinige Dauerstrategie bleibt das Modell riskant: fremde Reichweite, fremde Datenbasis, schwankende Anfragequalität.

## Nächster Schritt: Solar-Marktcheck

Wenn Sie prüfen möchten, ob Portal-Leads, eine Mischstrategie oder ein eigenes Anfragesystem für Ihren Solar-, Wärmepumpen- oder Speicherbetrieb wirtschaftlicher ist, starten Sie den Marktcheck mit Fit-Entscheid.

→ [Solar-Marktcheck starten](/solar-waermepumpen-leadgenerierung/#marktcheck)
MD,
		],
	];
}

/**
 * Convert the constrained draft markdown format into post HTML.
 *
 * @param string $markdown Markdown body.
 * @return string
 */
function hu_lead_provider_markdown_to_html( $markdown ) {
	$lines       = preg_split( '/\r\n|\r|\n/', trim( (string) $markdown ) );
	$html        = '';
	$paragraph   = [];
	$list_items  = [];
	$list_type   = '';
	$flush_list  = static function() use ( &$html, &$list_items, &$list_type ) {
		if ( empty( $list_items ) || '' === $list_type ) {
			return;
		}

		$html .= '<' . $list_type . '>';
		foreach ( $list_items as $item ) {
			$html .= '<li>' . hu_lead_provider_format_inline_markdown( $item ) . '</li>';
		}
		$html       .= '</' . $list_type . '>' . "\n";
		$list_items = [];
		$list_type  = '';
	};
	$flush_para  = static function() use ( &$html, &$paragraph, $flush_list ) {
		$flush_list();

		if ( empty( $paragraph ) ) {
			return;
		}

		$html     .= '<p>' . hu_lead_provider_format_inline_markdown( implode( ' ', $paragraph ) ) . '</p>' . "\n";
		$paragraph = [];
	};

	foreach ( $lines as $line ) {
		$line = trim( (string) $line );

		if ( '' === $line ) {
			$flush_para();
			$flush_list();
			continue;
		}

		if ( hu_lead_provider_starts_with( $line, '# ' ) ) {
			$flush_para();
			$flush_list();
			continue;
		}

		if ( hu_lead_provider_starts_with( $line, '## ' ) ) {
			$flush_para();
			$flush_list();
			$html .= '<h2>' . hu_lead_provider_format_inline_markdown( substr( $line, 3 ) ) . '</h2>' . "\n";
			continue;
		}

		if ( hu_lead_provider_starts_with( $line, '### ' ) ) {
			$flush_para();
			$flush_list();
			$html .= '<h3>' . hu_lead_provider_format_inline_markdown( substr( $line, 4 ) ) . '</h3>' . "\n";
			continue;
		}

		if ( hu_lead_provider_starts_with( $line, '> ' ) ) {
			$flush_para();
			$flush_list();
			$html .= '<blockquote><p>' . hu_lead_provider_format_inline_markdown( substr( $line, 2 ) ) . '</p></blockquote>' . "\n";
			continue;
		}

		if ( hu_lead_provider_starts_with( $line, '- ' ) ) {
			if ( 'ol' === $list_type ) {
				$flush_list();
			}

			$list_type    = 'ul';
			$list_items[] = substr( $line, 2 );
			continue;
		}

		if ( preg_match( '/^\d+\.\s+(.+)$/', $line, $match ) ) {
			if ( 'ul' === $list_type ) {
				$flush_list();
			}

			$list_type    = 'ol';
			$list_items[] = $match[1];
			continue;
		}

		$paragraph[] = $line;
	}

	$flush_para();
	$flush_list();

	return trim( $html );
}

/**
 * PHP-version-safe starts-with helper.
 *
 * @param string $haystack Full string.
 * @param string $needle   Prefix.
 * @return bool
 */
function hu_lead_provider_starts_with( $haystack, $needle ) {
	return 0 === strpos( (string) $haystack, (string) $needle );
}

/**
 * Format constrained inline markdown for links and bold text.
 *
 * @param string $text Plain markdown text.
 * @return string
 */
function hu_lead_provider_format_inline_markdown( $text ) {
	$links = [];
	$text  = preg_replace_callback(
		'/\[([^\]]+)\]\((https?:\/\/[^)]+|\/[^)]+)\)/',
		static function( $matches ) use ( &$links ) {
			$key           = '%%HU_PROVIDER_LINK_' . count( $links ) . '%%';
			$url = 0 === strpos( $matches[2], '/' ) ? home_url( $matches[2] ) : $matches[2];
			$links[ $key ] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $url ),
				esc_html( $matches[1] )
			);

			return $key;
		},
		(string) $text
	);

	$text = esc_html( (string) $text );
	$text = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text );

	foreach ( $links as $key => $link_html ) {
		$text = str_replace( esc_html( $key ), $link_html, $text );
	}

	return $text;
}

/**
 * Ensure a taxonomy term exists and return its ID.
 *
 * @param string $name     Term name.
 * @param string $slug     Term slug.
 * @param string $taxonomy Taxonomy name.
 * @return int
 */
function hu_lead_provider_ensure_term_id( $name, $slug, $taxonomy ) {
	$term = term_exists( $slug, $taxonomy );

	if ( is_array( $term ) && ! empty( $term['term_id'] ) ) {
		return (int) $term['term_id'];
	}

	if ( is_int( $term ) ) {
		return $term;
	}

	$created = wp_insert_term(
		$name,
		$taxonomy,
		[
			'slug' => $slug,
		]
	);

	if ( is_wp_error( $created ) || empty( $created['term_id'] ) ) {
		return 0;
	}

	return (int) $created['term_id'];
}

/**
 * Return an administrator author ID for seeded posts.
 *
 * @return int
 */
function hu_lead_provider_seed_author_id() {
	$users = get_users(
		[
			'role__in' => [ 'administrator' ],
			'number'   => 1,
			'fields'   => 'ID',
			'orderby'  => 'ID',
			'order'    => 'ASC',
		]
	);

	return ! empty( $users ) ? (int) $users[0] : 1;
}

/**
 * Find a post by slug across public and editor statuses.
 *
 * @param string $slug Post slug.
 * @return int
 */
function hu_lead_provider_find_post_id_by_slug( $slug ) {
	$post_ids = get_posts(
		[
			'name'                   => (string) $slug,
			'post_type'              => 'post',
			'post_status'            => [ 'publish', 'draft', 'pending', 'future', 'private' ],
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);

	return ! empty( $post_ids ) ? (int) $post_ids[0] : 0;
}

/**
 * Publish the lead-provider markteinordnung posts once.
 *
 * @return void
 */
function hu_maybe_seed_lead_provider_markteinordnung_posts() {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = hu_get_lead_provider_posts_seed_version();
	$option_key = 'hu_lead_provider_posts_seed_version';

	if ( get_option( $option_key ) === $version ) {
		return;
	}

	$category_ids = array_filter(
		[
			hu_lead_provider_ensure_term_id( 'Markteinordnung', 'markteinordnung', 'category' ),
			hu_lead_provider_ensure_term_id( 'Solar-/Wärmepumpen Anfragesysteme', 'solar-waermepumpen-anfrage-systeme', 'category' ),
		]
	);

	if ( empty( $category_ids ) ) {
		return;
	}

	$author_id = hu_lead_provider_seed_author_id();
	$all_done  = true;

	foreach ( hu_get_lead_provider_posts_seed_data() as $post ) {
		$slug        = sanitize_title( (string) $post['slug'] );
		$existing_id = hu_lead_provider_find_post_id_by_slug( $slug );
		$content     = hu_lead_provider_markdown_to_html( (string) $post['markdown_content'] );
		// Seed-Markdown nutzt relative Pfade; im Post-Content sollen absolute URLs stehen.
		$content     = str_replace( 'href="/', 'href="' . esc_url( untrailingslashit( home_url( '/' ) ) ) . '/', $content );
		$post_data   = [
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => (string) $post['title'],
			'post_name'     => $slug,
			'post_content'  => $content,
			'post_excerpt'  => (string) $post['excerpt'],
			'post_author'   => $author_id,
			'comment_status' => 'closed',
			'ping_status'   => 'closed',
		];

		if ( $existing_id ) {
			$is_seeded     = '1' === (string) get_post_meta( $existing_id, '_hu_lead_provider_seeded', true );
			$should_update = $is_seeded || 'publish' !== (string) get_post_status( $existing_id );

			if ( $should_update ) {
				$post_data['ID'] = $existing_id;
				$result          = wp_update_post( wp_slash( $post_data ), true );
			} else {
				$result = $existing_id;
			}
		} else {
			$result = wp_insert_post( wp_slash( $post_data ), true );
		}

		if ( is_wp_error( $result ) || ! $result ) {
			$all_done = false;
			continue;
		}

		$post_id = (int) $result;

		wp_set_post_terms( $post_id, $category_ids, 'category', false );
		wp_set_post_terms( $post_id, array_map( 'sanitize_text_field', (array) $post['tags'] ), 'post_tag', false );

		update_post_meta( $post_id, 'seo_title', sanitize_text_field( (string) $post['seo_title'] ) );
		update_post_meta( $post_id, 'seo_description', sanitize_text_field( (string) $post['seo_description'] ) );
		update_post_meta( $post_id, '_hu_lead_provider_seeded', '1' );
		update_post_meta( $post_id, '_hu_lead_provider_seed_version', $version );
	}

	if ( $all_done ) {
		update_option( $option_key, $version, false );
	}
}
add_action( 'init', 'hu_maybe_seed_lead_provider_markteinordnung_posts', 31 );

/**
 * Repair only known link/proof defects, preserving the provider's editor copy.
 *
 * @param string $content Stored article HTML.
 * @return string Repaired HTML.
 */
function hu_normalize_solar_provider_editor_content( $content ) {
	$content = preg_replace_callback(
		'/\[([^\]]+)\]\((\/(?:solar-|case-study-solar-|waermepumpen-|b2b-solar-|eigene-leadgenerierung-|cost-per-lead-|lead-funnel-|qualifizierte-pv-)[^)]+)\)/',
		static function ( $match ) {
			$url = home_url( $match[2] );
			$target = hu_get_internal_redirect_target( $url );
			return '<a href="' . esc_url( '' !== $target ? $target : $url ) . '">' . esc_html( $match[1] ) . '</a>';
		},
		(string) $content
	);
	$content = hu_rewrite_internal_redirect_hrefs( (string) $content );
	$content = str_replace(
		[ 'TCO-Vergleich Portal-Leads vs. eigenes Anfragesystem über 24 Monate', 'Vergleichsmatrix Portal-Leads vs. eigenes Anfragesystem mit 8-Kriterien-Bewertung', 'Die vollständige System-Gegenüberstellung über 24 Monate' ],
		[ 'Kosten und Eigentum: Portal-Leads vs. eigener Anfrageweg', 'Qualität und Eigentum: Portal-Leads vs. eigener Anfrageweg', 'Die System-Gegenüberstellung' ],
		$content
	);
	$repaired = preg_replace_callback(
		'#<p>(.*?)</p>#s',
		static function ( $match ) {
			if ( false === strpos( $match[1], 'case-study-solar-leadgenerierung' )
				|| ! preg_match( '/(?:12\s*%|1[.,]750(?:\+)?\s+qualifizierten)/u', $match[1] ) ) {
				return $match[0];
			}
			return '<p>Der <a href="' . esc_url( home_url( '/case-study-solar-leadgenerierung/' ) ) . '">dokumentierte PV-Referenzfall</a> zeigt den Aufbau von Anfrageweg, Vorqualifizierung, Messung und CRM-Übergabe. Die Ergebnisse und ihre Bezugsgrößen stehen in der Fallstudie. Sie sind keine Prognose für diesen Anbieter oder Ihren Betrieb.</p>';
		},
		$content
	);
	return is_string( $repaired ) ? $repaired : $content;
}

/** Run once; do not republish or reseed complete editor-owned provider articles. */
function hu_maybe_migrate_solar_provider_editor_content() {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	$version = '2026-10-14-solar';
	$option = 'hu_solar_provider_content_migration';
	if ( get_option( $option ) === $version ) {
		return;
	}
	$failed = false;
	foreach ( hu_get_lead_provider_posts_seed_data() as $provider ) {
		$id = hu_lead_provider_find_post_id_by_slug( $provider['slug'] );
		if ( ! $id || 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$before = (string) get_post_field( 'post_content', $id, 'raw' );
		$after = hu_normalize_solar_provider_editor_content( $before );
		if ( $before === $after ) {
			continue;
		}
		$result = wp_update_post( wp_slash( [ 'ID' => $id, 'post_content' => $after ] ), true );
		if ( is_wp_error( $result ) || ! $result ) {
			$failed = true;
		}
	}
	if ( ! $failed ) {
		update_option( $option, $version, false );
	}
}
add_action( 'init', 'hu_maybe_migrate_solar_provider_editor_content', 44 );

/**
 * Replace legacy provider claims without reserializing the article HTML.
 *
 * @param string   $content Stored post content.
 * @param string[] $changes Log labels for the changed sentences.
 * @return string
 */
function hu_clean_provider_editor_claims( $content, &$changes ) {
	$notice = 'Dieser Beitrag ist eine eigene, anbieterunabhängige Markteinordnung für Solar- und SHK-Betriebe. Er ist kein Erfahrungsbericht, keine Rechtsberatung und keine abschließende Bewertung einzelner Vertragsbedingungen. Alle Angaben beruhen auf öffentlich zugänglichen Informationen. Markenrechte verbleiben bei den jeweiligen Inhabern.';
	$cost   = 'Wirtschaftlich relevant ist der Preis pro Auftrag: Anfragepreis geteilt durch Ihre Abschlussquote, dazu die Vertriebszeit je Anfrage. Diese Rechnung gehört vor jede Registrierung, mit Ihren eigenen Zahlen.';

	// Preserve Gutenberg comments, block tags and separators in Classic Editor copy.
	$blocks = preg_split( '~(<!--.*?-->|</?(?:p|li|h[1-6]|blockquote|div|section|figure|figcaption|td|th|br)\b[^>]*>|\R{2,})~is', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $blocks ) {
		return $content;
	}

	$plain = static function ( $sentence ) {
		return trim( html_entity_decode( strip_tags( $sentence ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	};
	for ( $block = 0; $block < count( $blocks ); $block += 2 ) {
		// Split at sentence whitespace, skipping inline HTML and dots within numbers.
		$sentences = preg_split( '~<[^>]*>(*SKIP)(*F)|[.!?](?:</[a-z][a-z0-9]*\s*>)*\K((?:\s|&nbsp;|&#160;|&#x0*a0;)+)~iu', $blocks[ $block ], -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( false === $sentences ) {
			continue;
		}

		for ( $i = 0; $i < count( $sentences ); $i += 2 ) {
			$text = $plain( $sentences[ $i ] );
			if ( preg_match( '~\bSystemarchitekt\p{L}*\b~iu', $text ) ) {
				$sentences[ $i ] = $notice;
				$changes[]       = 'Rollenhinweis';
				// Replace the existing notice once, including its known follow-up sentences.
				while ( isset( $sentences[ $i + 2 ] ) && preg_match( '~^(?:Er ist kein Erfahrungsbericht|Alle Angaben beruhen auf öffentlich zugänglichen Informationen|Markenrechte verbleiben bei den jeweiligen Inhabern)\b~u', $plain( $sentences[ $i + 2 ] ) ) ) {
					array_splice( $sentences, $i + 1, 2 );
				}
			} elseif ( preg_match( '~(?<![\d.,])2[.,\h]?(?:667|500)\h*(?:€|Euro)~iu', $text ) ) {
				$sentences[ $i ] = $cost;
				$changes[]       = 'Beispielrechnung';
				// Fold the former formula introduction into its replacement.
				if ( $i >= 2 && preg_match( '~^Wirtschaftlich relevant ist der (?:Cost per Auftrag|Preis pro Auftrag)(?:[,\h.!?]|$)~u', $plain( $sentences[ $i - 2 ] ) ) ) {
					array_splice( $sentences, $i - 2, 2 );
					$i -= 2;
				}
			} elseif ( preg_match( '~(?<![\d.,])(?:25\h*[-–—−]\h*60|80\h*[-–—−]\h*150)\h*(?:€|Euro)~iu', $text ) ) {
				$changes[] = 'Preisspanne';
				if ( isset( $sentences[ $i + 1 ] ) ) {
					array_splice( $sentences, $i, 2 );
					$i -= 2;
				} else {
					array_splice( $sentences, max( 0, $i - 1 ) );
				}
			}
		}
		$blocks[ $block ] = implode( '', $sentences );
	}

	return implode( '', $blocks );
}

/** Apply the provider copy corrections once, via the regular post revision hooks. */
function hu_maybe_migrate_provider_editor_claims() {
	$option = 'hu_provider_posts_hygiene_2026_12';
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option ) ) {
		return;
	}

	global $wpdb;
	// A connection-scoped lock prevents simultaneous first requests from saving twice.
	$db_name = defined( 'DB_NAME' ) ? (string) DB_NAME : '';
	$lock    = 'hu_provider_hygiene_' . md5( $db_name . '|' . $wpdb->options );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
		return;
	}

	try {
		$failed = false;
		foreach ( hu_get_retired_solar_provider_post_slugs() as $slug ) {
			$id = hu_lead_provider_find_post_id_by_slug( $slug );
			if ( ! $id ) {
				continue;
			}

			$before  = (string) get_post_field( 'post_content', $id, 'raw' );
			$changes = [];
			$after   = hu_clean_provider_editor_claims( $before, $changes );
			if ( $before === $after ) {
				continue;
			}

			$result = wp_update_post( wp_slash( [ 'ID' => $id, 'post_content' => $after ] ), true );
			if ( is_wp_error( $result ) || ! $result ) {
				$failed = true;
				error_log( '[HU Provider Hygiene] ' . $slug . ' – Speichern fehlgeschlagen' );
				continue;
			}

			foreach ( $changes as $change ) {
				error_log( '[HU Provider Hygiene] ' . $slug . ' – ' . $change );
			}
		}

		if ( ! $failed ) {
			update_option( $option, '1', false );
		}
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
}
add_action( 'init', 'hu_maybe_migrate_provider_editor_claims', 45 );

/**
 * Provider posts merged into the buying guide on 2026-12-22.
 *
 * Their paths redirect via nexus_get_consolidated_solar_redirect_map(); the
 * posts themselves stay in the editor as drafts so nothing is deleted.
 *
 * @return array<int, string>
 */
function hu_get_retired_solar_provider_post_slugs() {
	return [ 'wattfox-solar-leads-einordnung', 'daa-photovoltaik-leads-einordnung', 'leadfluss-pv-leads-einordnung' ];
}

/**
 * Move the retired provider posts to draft once, so archives, feeds and
 * related-post lists stop listing them. The 301 works on the path and does not
 * depend on the post status.
 *
 * @return void
 */
function hu_maybe_retire_solar_provider_posts() {
	$option = 'hu_solar_provider_posts_retired';
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || '2026-12-22' === get_option( $option ) ) {
		return;
	}

	$failed = false;
	foreach ( hu_get_retired_solar_provider_post_slugs() as $slug ) {
		$id = hu_lead_provider_find_post_id_by_slug( $slug );
		if ( ! $id || 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$result = wp_update_post( [ 'ID' => $id, 'post_status' => 'draft' ], true );
		if ( is_wp_error( $result ) || ! $result ) {
			$failed = true;
			error_log( '[HU Solar Konsolidierung] ' . $slug . ' – Entwurf setzen fehlgeschlagen' );
		}
	}

	if ( ! $failed ) {
		update_option( $option, '2026-12-22', false );
	}
}
add_action( 'init', 'hu_maybe_retire_solar_provider_posts', 46 );
