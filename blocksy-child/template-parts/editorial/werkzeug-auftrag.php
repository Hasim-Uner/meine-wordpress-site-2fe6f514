<?php
/**
 * Werkzeug: Auftrag an einen Coding-Agenten schreiben.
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
		'dom_id'  => $args['dom_id'] ?? 'werkzeug-auftrag',
		'titel'   => 'Schreiben Sie Ihren Auftrag an den Agenten',
		'satz'    => 'Fünf Felder, dann haben Sie einen Text, den Sie in jedes Werkzeug einfügen können.',
		'felder'  => [
			'ziel'      => [ 'name' => 'Ziel', 'frage' => 'Was gilt, wenn alles fertig ist?', 'beispiel' => 'Jede abgeschickte Anfrage steht innerhalb einer Minute im CRM.', 'zustand' => true ],
			'lage'      => [ 'name' => 'Ausgangslage', 'frage' => 'Was passiert heute, an einem echten Fall?', 'beispiel' => 'Drei Anfragen vom Montag fehlen im CRM. Das Formular hat trotzdem Erfolg gemeldet.' ],
			'grenzen'   => [ 'name' => 'Grenzen', 'frage' => 'Was darf der Agent nicht anfassen?', 'beispiel' => 'Nur Testumgebung. Keine neuen Plugins. Keine Kundendaten ins Log.' ],
			'abnahme'   => [ 'name' => 'Abnahme', 'frage' => 'Woran sieht jemand ohne Code, dass es stimmt?', 'beispiel' => 'Zehn Testanfragen kommen an. Ist das CRM nicht erreichbar, erscheint ein Fehler und die Anfrage wird später erneut gesendet.' ],
			'uebergabe' => [ 'name' => 'Übergabe', 'frage' => 'In welcher Form kommt das Ergebnis zurück?', 'beispiel' => 'Als Pull Request mit zwei Sätzen: gefundene Ursache und was geändert wurde.' ],
		],
		'kontakt' => [
			'satz'   => 'Sie möchten das lieber abgeben?',
			'label'  => 'Projekt anfragen',
			'url'    => hu_get_contact_intake_url( 'project', 'website' ),
			'action' => 'blog_agentic_tool_contact',
		],
	]
);
