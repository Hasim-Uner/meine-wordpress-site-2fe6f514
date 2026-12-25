<?php
/** Mailvorlage: Maskierung, Textfassung und was der Versand daraus an Brevo gibt. Kein Netz, kein Versand. */
require __DIR__ . '/intake-wordpress-doubles.php';
foreach ( [ 'canon/messaging-canon', 'canon/pricing-canon', 'canon/e3-proof-canon', 'crm', 'fahrplan', 'contact-page', 'whitelabel-request', 'review-crm' ] as $module ) {
	require __DIR__ . '/../../blocksy-child/inc/' . $module . '.php';
}
function check( $condition, $message ) { if ( ! $condition ) throw new RuntimeException( 'FAIL: ' . $message ); }

$html = hu_mail( [
	'vorschau'   => 'Vorschau <b>',
	'titel'      => '<script>alert(1)</script>',
	'einleitung' => 'Zeile & Zeichen',
	'bausteine'  => [
		[ 'art' => 'daten', 'zeilen' => [ 'Budget' => '100 % <i>', 'Leer' => '', 'Seite' => [ 'Startseite', 'https://example.test/' ], 'E-Mail' => [ 'a@example.test', 'mailto:a@example.test' ] ] ],
		[ 'art' => 'text', 'titel' => 'Rabatt 20 %', 'text' => "Eins\nZwei <img src=x>" ],
	],
] );
$text = hu_mail_text( $html );
check( ! str_contains( $html, '<script>' ) && ! str_contains( $html, '<img src=x>' ) && ! str_contains( $html, '<i>' ), 'Nutzertext ist im HTML maskiert' );
check( str_contains( $html, 'Rabatt 20 %</h2>' ) && str_contains( $html, '100 % &lt;i&gt;' ), 'Prozentzeichen bleiben erhalten' );
check( ! str_contains( $html, 'Leer' ) && ! str_contains( $text, 'Leer' ), 'Leere Angaben entfallen' );
check( str_contains( $text, "Eins\nZwei <img src=x>" ) && str_contains( $text, 'Seite: Startseite (https://example.test/)' ) && str_contains( $text, "E-Mail: a@example.test\n" ), 'Textfassung lesbar, Adressen ausgeschrieben' );
check( 1 === substr_count( $html, 'Vorschau &lt;b&gt;' ) && str_contains( $html, '<title></title>' ), 'Vorschautext steht genau einmal' );
check( '' === hu_mail_text( '<p>fremd</p>' ), 'Fremde Mails haben keine Textfassung' );

$base = [ 'sender' => [ 'email' => 'kontakt@example.test', 'name' => 'Alt' ], 'to' => [ [ 'email' => 'a@example.test' ] ], 'htmlContent' => $html ];
$sent = hu_mail_brevo_payload( $base + [ 'tags' => [ 'lead_confirmation' ] ] );
check( $text === $sent['textContent'] && $html === $sent['htmlContent'], 'Brevo bekommt HTML und Text' );
check( get_bloginfo( 'name' ) === $sent['sender']['name'], 'Bestätigung trägt den Namen der Website' );
check( 'Website Haşim Üner' === hu_mail_brevo_payload( $base + [ 'tags' => [ 'internal_notification' ] ] )['sender']['name'], 'Interne Meldung ist am Absender erkennbar' );
$foreign = [ 'htmlContent' => '<p>fremd</p>' ] + $base;
check( $foreign === hu_mail_brevo_payload( $foreign ), 'Mails ausserhalb der Vorlage bleiben unverändert' );

$mailer = (object) [ 'Body' => $html, 'AltBody' => '' ];
hu_mail_phpmailer_text( $mailer );
check( $text === $mailer->AltBody, 'SMTP-Weg bekommt dieselbe Textfassung' );

$rows = nexus_get_review_request_mail_rows( [ 'intake_variant' => 'energy_systems', 'audit_type' => 'b2b_system_intake', 'solution_focus_label' => 'Photovoltaik', 'position' => 'Freitext', 'phone' => '0511', 'domain' => 'fremd.test' ], [ 'Leistung', 'Projekte' ] );
check( [ 'Leistung' => 'Photovoltaik' ] === $rows, 'Marktcheck-Bestätigung zeigt nur Auswahlfelder' );
echo "OK mail-vorlage\n";
