<?php
/**
 * Werkzeug: Relaunch-Ziele je Uebergang in Anfragen umrechnen.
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
		'dom_id'   => $args['dom_id'] ?? 'werkzeug-relaunch',
		'rechnung' => 'relaunch',
		'titel'    => 'Was bringt Ihr Relaunch, wenn er gelingt?',
		'satz'     => 'Tragen Sie links ein, was heute gilt, und rechts, was Sie sich vornehmen. Schätzwerte reichen für den Anfang.',
		'spalten'  => [ 'Heute', 'Ziel' ],
		'felder'   => [
			'besucher' => [ 'label' => 'Besucher im Monat', 'hinweis' => 'auf den Seiten, die verkaufen sollen', 'einheit' => '', 'beispiel' => [ 1000, 1000 ] ],
			'start'    => [ 'label' => 'davon beginnen eine Anfrage', 'einheit' => '%', 'max' => 100, 'beispiel' => [ 4, 6 ] ],
			'ab'       => [ 'label' => 'davon schicken sie ab', 'einheit' => '%', 'max' => 100, 'beispiel' => [ 50, 60 ] ],
			'auftrag'  => [ 'label' => 'davon werden zum Auftrag', 'einheit' => '%', 'max' => 100, 'beispiel' => [ 10, 12 ] ],
		],
		'formel'   => 'Die Rechnung dahinter: Besucher mal Anteil, der beginnt, mal Anteil, der abschickt. Füllen Sie alle Felder, dann steht das Ergebnis hier.',
		'ergebnis' => 'Anfragen im Monat',
		'balken'   => [ 'heute', 'Ziel' ],
		'kontakt'  => [
			'satz'   => 'Unsicher, welcher Übergang bei Ihnen bremst?',
			'label'  => hu_first_assessment_enabled() ? 'Ich sehe mir Ihre Website an' : 'Projekt anfragen',
			'url'    => hu_first_assessment_enabled() ? hu_first_assessment_url() : hu_get_contact_intake_url( 'project', 'relaunch' ),
			'action' => 'blog_relaunch_tool_contact',
		],
	]
);
