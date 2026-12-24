<?php
/**
 * Werkzeug: Was Auslagern die Agentur einschliesslich eigener Zeit kostet.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part(
	'template-parts/editorial/werkzeug',
	'rechner',
	[
		'dom_id'   => $args['dom_id'] ?? 'werkzeug-auslagern',
		'rechnung' => 'auslagern',
		'titel'    => 'Lohnt sich das Abgeben bei dieser Aufgabe?',
		'satz'     => 'Vergleichen Sie eine konkrete Aufgabe. Entscheidend ist die Zeit, die Ihr Team trotz Auslagern noch hineinsteckt.',
		'felder'   => [
			'intern'  => [ 'label' => 'Stunden, wenn Ihr Team es selbst baut', 'einheit' => 'Std.', 'beispiel' => [ 24 ] ],
			'satz'    => [ 'label' => 'Kosten einer internen Stunde', 'hinweis' => 'Gehalt und Nebenkosten, nicht Ihr Verkaufspreis', 'einheit' => '€', 'beispiel' => [ 60 ] ],
			'angebot' => [ 'label' => 'Angebot des Freelancers', 'hinweis' => 'netto für dieselbe Aufgabe', 'einheit' => '€', 'beispiel' => [ 1200 ] ],
			'eigen'   => [ 'label' => 'Eigene Stunden trotzdem', 'hinweis' => 'Briefing, Rückfragen, Abnahme, Nacharbeit', 'einheit' => 'Std.', 'beispiel' => [ 5 ] ],
		],
		'formel'   => 'Die Rechnung dahinter: Angebot plus eigene Stunden mal interne Kosten, verglichen mit dem Selbstbauen. Füllen Sie alle Felder, dann steht das Ergebnis hier.',
		'ergebnis' => 'Kosten der Aufgabe',
		'balken'   => [ 'selbst bauen', 'abgeben' ],
		'kontakt'  => [
			'satz'   => 'Sie haben gerade so eine Aufgabe auf dem Tisch?',
			'label'  => 'Beschreiben Sie sie mir ohne Kundennamen',
			'url'    => add_query_arg( 'case', 'aufgabe', nexus_get_whitelabel_page_url() ) . '#aufgabe',
			'action' => 'blog_auslagern_tool_contact',
		],
	]
);
