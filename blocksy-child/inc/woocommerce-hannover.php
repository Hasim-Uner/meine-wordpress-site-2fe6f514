<?php
/** Gemeinsame Angaben für Shop-Seite und FAQ-Schema. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hu_shop_prices() {
	return [
		'check'    => hu_freelancer_takeover_check_price(),
		'tracking' => hu_tracking_price( 'measurement', 'setup' ),
		'server'   => hu_tracking_price( 'standard', 'setup' ),
		'new'      => hu_format_eur( HU_WOOCOMMERCE_SHOP_MIN ),
		'care'     => hu_maintenance_price( true ),
	];
}

function hu_shop_faq_items() {
	$p = hu_shop_prices();
	return [
		[
			'question' => 'Was kostet ein WooCommerce-Shop?',
			'answer'   => sprintf( 'Neubau oder Relaunch ab %s, Übernahme-Check %s, Conversion-Tracking %s, Server-Side-Tracking ab %s und Wartung %s im Monat, jeweils netto. Im Angebot sehen Sie, was darin enthalten ist.', $p['new'], $p['check'], $p['tracking'], $p['server'], $p['care'] ),
			'anchor'   => 'Angebot',
			'target'   => '#angebot',
		],
		[
			'question' => 'WooCommerce oder Shopify?',
			'answer'   => 'Meinen eigenen Shop habe ich mit Shopify betrieben. Sie können damit schneller starten, weil Shopify Ihnen Technik abnimmt. Dafür zahlen Sie laufende Gebühren und bleiben an die Plattform gebunden. Ein WooCommerce-Shop gehört Ihnen und braucht regelmäßige Pflege.',
		],
		[
			'question' => 'Übernehmen Sie einen bestehenden Shop?',
			'answer'   => sprintf( 'Ja. Ich beginne mit dem Übernahme-Check für %s netto. Danach wissen Sie, was sich weiterverwenden lässt und was zuerst repariert werden sollte.', $p['check'] ),
		],
		[
			'question' => 'Kümmern Sie sich um die Rechtstexte?',
			'answer'   => 'Sie oder Ihr Rechtstexte-Anbieter liefern die Inhalte. Ich übernehme die technische Einbindung. Die Aufteilung steht im Abschnitt zur Zusammenarbeit.',
			'anchor'   => 'Zusammenarbeit',
			'target'   => '#zusammenarbeit',
		],
		[
			'question' => 'Sitzen Sie in Hannover?',
			'answer'   => 'Mein Sitz ist in Pattensen in der Region Hannover. Von dort betreue ich Händler in der Stadt und der Region.',
		],
	];
}
