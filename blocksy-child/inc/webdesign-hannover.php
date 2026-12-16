<?php
/** Fragen der Webdesign-Seite für Template und FAQ-Schema. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hu_webdesign_faq_items() {
	return [
		[
			'question' => 'Was kostet eine weitere Seite?',
			'answer'   => sprintf( 'Eine zusätzliche Standardseite kostet %1$s netto, eine Verkaufsseite %2$s netto. Im Rechner sehen Sie Preis und Bauzeit für Ihre Seitenzahl.', hu_format_eur( HU_WEBSITE_PAGE_STANDARD ), hu_format_eur( HU_WEBSITE_PAGE_SALES ) ),
			'anchor'   => 'Rechner',
			'target'   => hu_get_commercial_route( 'website' ) . '#angebot',
		],
		[
			'question' => 'Wie lange dauert ein Relaunch?',
			'answer'   => 'Das hängt von der Zahl der Seitentypen und den Zusatzmodulen ab. Der Rechner zeigt die geplante Produktionszeit bis zur Abnahme. Starttermin und Ihre Freigabezeiten kommen dazu.',
		],
		[
			'question' => 'Verliere ich beim Relaunch meine Google-Positionen?',
			'answer'   => 'Positionen können sich ändern. Vor dem Relaunch prüfe ich, welche Seiten über Google Besucher bekommen. Wichtige Adressen bleiben möglichst erhalten. Bei einem Wechsel leite ich die alte URL auf die passende neue Seite weiter und teste die Weiterleitung.',
		],
		[
			'question' => 'Können Sie unser Corporate Design übernehmen?',
			'answer'   => 'Ja. Schicken Sie mir Ihr Logo, die Schriften, Farben und ein typisches Beispiel, etwa eine Broschüre. Ich zeige Ihnen am Seitenentwurf, wie sich das Erscheinungsbild auf kleine Bildschirme übertragen lässt.',
		],
		[
			'question' => 'Wie werden unsere Leistungen in Google und KI-Antworten auffindbar?',
			'answer'   => 'Ich beschreibe jede Leistung mit Einsatzgebiet, Ablauf und konkreten Beispielen. Wichtige Angaben wie Preise und Voraussetzungen stehen als lesbarer Text auf der Seite. Das hilft Suchmaschinen, Zusammenhänge zu erkennen. Über Platzierungen oder die Auswahl als Quelle für KI-Antworten entscheiden die jeweiligen Anbieter.',
		],
		[
			'question' => 'Muss ich die Texte selbst schreiben?',
			'answer'   => 'Nein. Fertige Texte setze ich ohne Aufpreis ein. Wenn ich die Texte aus Ihren Angaben entwickle, kalkuliere ich das nach Umfang. Rechtstexte liefern Sie selbst.',
		],
		[
			'question' => 'Bin ich danach an Sie gebunden?',
			'answer'   => 'Nein. Die Website läuft auf Ihrem Hosting, Domain und Zugänge bleiben bei Ihnen. Es gibt keine Pflichtwartung und keine Pflichtlizenz für einen Pagebuilder.',
		],
		[
			'question' => 'Kommen Sie für einen Termin vorbei?',
			'answer'   => 'Ja. Ich arbeite in Pattensen und komme in Hannover und der Region gern zu Ihnen. Abstimmungen dazwischen laufen per Telefon oder Video.',
		],
	];
}
