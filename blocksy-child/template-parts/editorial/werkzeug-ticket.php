<?php
/**
 * Werkzeug: Ticket fuer eine ausgelagerte WordPress-Aufgabe schreiben.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part(
	'template-parts/editorial/werkzeug',
	'baukasten',
	[
		'dom_id'  => $args['dom_id'] ?? 'werkzeug-ticket',
		'titel'   => 'Schreiben Sie das Ticket für Ihre Aufgabe',
		'satz'    => 'Sechs Felder, die ein Entwickler braucht, um Aufwand und Termin nennen zu können. Der Text gehört Ihnen, egal wen Sie beauftragen.',
		'felder'  => [
			'ergebnis' => [ 'name' => 'Ergebnis', 'frage' => 'Was kann der Nutzer danach?', 'beispiel' => 'Die auf der Leistungsseite gewählte Leistung steht im Formular und in der E-Mail an das Testpostfach.', 'zustand' => true ],
			'vorlage'  => [ 'name' => 'Vorlagen', 'frage' => 'Wo liegen Design, Texte und Zugänge?', 'beispiel' => 'Figma-Datei mit Handy-Ansicht, Texte im Ordner „Formular“, Zugang nur zur Testumgebung.' ],
			'nicht'    => [ 'name' => 'Gehört nicht dazu', 'frage' => 'Was wird ausdrücklich nicht gebaut?', 'beispiel' => 'Keine Zuweisung im CRM, keine neuen Pflichtfelder.' ],
			'abnahme'  => [ 'name' => 'Abnahme', 'frage' => 'Wer prüft was, und wo?', 'beispiel' => 'Projektleitung wählt auf der Testumgebung drei Leistungen aus und vergleicht die eingegangenen E-Mails.' ],
			'live'     => [ 'name' => 'Livegang', 'frage' => 'Wer stellt es wann live, und wie geht es zurück?', 'beispiel' => 'Die Agentur gibt frei, der Entwickler stellt dienstags bis 12 Uhr live. Die Sicherung von vorher bleibt sieben Tage liegen.' ],
			'fragen'   => [ 'name' => 'Rückfragen', 'frage' => 'Wer antwortet, und wie schnell?', 'beispiel' => 'Eine Ansprechperson in der Agentur, Antwort am selben Tag. Kein direkter Kontakt zum Endkunden.' ],
		],
		'kontakt' => [
			'satz'   => 'Ticket fertig und niemand frei?',
			'label'  => 'Schicken Sie es mir ohne Kundennamen',
			'url'    => add_query_arg( 'case', 'aufgabe', nexus_get_whitelabel_page_url() ) . '#aufgabe',
			'action' => 'blog_auslagern_ticket_contact',
		],
	]
);
