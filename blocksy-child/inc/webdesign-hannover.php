<?php
/** Fragen der Webdesign-Seite für Template und FAQ-Schema. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hu_webdesign_faq_items() {
	return [
		[
			'question' => 'Was kostet Webdesign in Hannover bei Ihnen?',
			'answer'   => sprintf( 'Die WordPress-Website beginnt bei %1$s netto für das Grundsystem und die erste Hauptseite. Weitere Seiten kosten je nach Seitentyp ab %2$s netto. Im Rechner sehen Sie Preis und Bauzeit für Ihre Seitenzahl.', hu_freelancer_website_price(), hu_format_eur( HU_WEBSITE_PAGE_STANDARD ) ),
			'anchor'   => 'Rechner',
			'target'   => hu_get_commercial_route( 'website' ) . '#angebot',
		],
		[
			'question' => 'Wie lange dauert ein Relaunch?',
			'answer'   => 'Das hängt von der Zahl der Seitentypen und den Zusatzmodulen ab. Der Rechner zeigt die geplante Produktionszeit bis zur Abnahme. Starttermin und Ihre Freigabezeiten kommen dazu.',
		],
		[
			'question' => 'Verliere ich beim Relaunch meine Google-Positionen?',
			'answer'   => 'Vorher prüfen wir, welche Seiten heute Besucher bringen. Jede alte Adresse bekommt eine Weiterleitung auf die passende neue Seite. Die neue Website entsteht auf einer Testumgebung und geht erst nach Ihrer Abnahme live.',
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
