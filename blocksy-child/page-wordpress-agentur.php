<?php
/**
 * Template Name: WordPress Agentur Hannover
 * Description: Lokale Seite für den Agentur-Intent: Kampagnenerfahrung und Belege, danach der Vergleich und die Leistungen.
 *
 * Die Startseite besitzt den direkten WordPress-/Freelancer-Kaufintent.
 *
 * Copy-Regel der Route: kurze Sätze, Punkt statt Gedankenstrich-Kette.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'hu-wayfinding-active';
	$classes[] = 'hu-wayfinding-results';
	$classes[] = 'hu-agentur-decision-page';
	return array_values( array_unique( $classes ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$navigation_css = '/assets/css/navigation-ecosystem.css';
	$navigation_js  = '/assets/js/navigation-ecosystem.js';
	$route_css      = '/assets/css/agentur-decision.css';

	if ( is_file( $dir . $navigation_css ) ) {
		wp_enqueue_style( 'hu-navigation-ecosystem', $uri . $navigation_css, [], (string) filemtime( $dir . $navigation_css ) );
	}
	if ( is_file( $dir . $route_css ) ) {
		wp_enqueue_style( 'hu-agentur-decision', $uri . $route_css, [ 'nexus-system-css', 'hu-navigation-ecosystem' ], (string) filemtime( $dir . $route_css ) );
	}
	if ( is_file( $dir . $navigation_js ) ) {
		wp_enqueue_script( 'hu-navigation-ecosystem', $uri . $navigation_js, [], (string) filemtime( $dir . $navigation_js ), true );
	}
}, 90 );

add_action( 'wp_body_open', function () {
	?>
	<div class="hu-wayfinding-breadcrumb agentur-breadcrumb">
		<ol aria-label="Navigationspfad">
			<li>Startseite</li>
			<li><span aria-current="page">WordPress Agentur Hannover</span></li>
		</ol>
	</div>
	<?php
}, 30 );

add_action( 'wp_body_open', function () {
	$items = [
		[ 'id' => 'belege', 'label' => 'Beleg' ],
		[ 'id' => 'vergleich', 'label' => 'Vergleich' ],
		[ 'id' => 'zusammenarbeit', 'label' => 'Leistung' ],
		[ 'id' => 'woocommerce', 'label' => 'WooCommerce' ],
		[ 'id' => 'hannover', 'label' => 'Hannover' ],
		[ 'id' => 'faq', 'label' => 'FAQ' ],
	];
	?>
	<nav class="hu-page-toc hu-results-register" aria-label="Abschnitte dieses Dokuments" data-hu-rail="true" data-hu-results-register-ready="true" data-track-section="page_toc">
		<span class="hu-results-register__marke" aria-hidden="true"><span class="hu-results-register__marke-short">Reg.</span><span class="hu-results-register__marke-full">Register</span></span>
		<div class="hu-results-register__entries">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php $number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ); ?>
				<a href="#<?php echo esc_attr( $item['id'] ); ?>" data-track-action="toc_agentur_<?php echo esc_attr( sanitize_key( $item['id'] ) ); ?>" data-track-category="navigation"><span class="hu-results-register__nr"><?php echo esc_html( $number ); ?></span><span class="hu-results-register__txt"><?php echo esc_html( $item['label'] ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php
}, 31 );

// Ohne Vorauswahl: Wer „WordPress Agentur“ sucht, will meist eine neue
// Website oder einen Relaunch. Die Kontaktseite fragt das Vorhaben selbst ab,
// statt jede Anfrage als „Bestehende Website weiterentwickeln“ abzulegen.
$contact_url    = hu_get_navigation_project_request_url();
$shop_contact_url = hu_get_contact_intake_url( 'project', 'implementation_scope' );
$website_url    = hu_get_commercial_route( 'website', home_url( '/wordpress-website-erstellen-lassen/' ) );
$references_url = hu_get_commercial_route( 'references', home_url( '/referenzen/' ) );
$case_url       = nexus_get_results_url();
$response       = hu_response_promise( 'compact' );
$faqs           = function_exists( 'nexus_get_agentur_faq_items' ) ? nexus_get_agentur_faq_items() : [];

// Öffentlich prüfbare Projekte. Beschreibungen folgen /referenzen/ – dort
// steht der eigene Beitrag je Projekt. Keine Zahlen ohne Beleg.
$projects = [
	[
		'url'    => 'https://civaka-azad.org/',
		'name'   => 'civaka-azad.org',
		'kind'   => 'Redaktionelle Website',
		'detail' => 'Ich habe Navigation und Archive so gegliedert, dass Leser die Beiträge zu einem Thema an einer Stelle finden.',
		'track'  => 'agentur_proof_project_civaka_azad',
	],
	[
		'url'    => 'https://kurdischer-rat.org/',
		'name'   => 'kurdischer-rat.org',
		'kind'   => 'Organisationswebsite',
		'detail' => 'Klare Hierarchie. Veröffentlichung über einen versionierten, kontrollierten Ablauf.',
		'track'  => 'agentur_proof_project_kurdischer_rat',
	],
];

// Leistungen = Angebotsseiten. Eine Karte pro Ausgangslage; Umfang und Preis
// stehen auf der Zielseite, nicht hier.
$services = [
	[
		'key'    => 'website',
		'label'  => 'Neu',
		'title'  => 'WordPress-Website erstellen lassen',
		'detail' => 'Neubau oder Relaunch. Der Preis steht vor dem Start fest.',
		'track'  => 'agentur_to_website_offer',
	],
	[
		'url'    => home_url( '/webdesign-hannover/' ),
		'label'  => 'Gestaltung',
		'title'  => 'Webdesign in Hannover',
		'detail' => 'Arbeitsproben zu Seitenaufbau, Navigation und Formularen.',
		'track'  => 'agentur_to_webdesign',
	],
	[
		'key'    => 'takeover',
		'label'  => 'Bestand',
		'title'  => 'Bestehende Website übernehmen',
		'detail' => 'Erst geprüft, dann weiterentwickelt. Auch fremde Installationen.',
		'track'  => 'agentur_to_takeover_offer',
	],
	[
		'key'    => 'technical_seo',
		'label'  => 'Sichtbarkeit',
		'title'  => 'Technisches SEO für WordPress',
		'detail' => 'Seitenrollen, Canonicals, Schema, Weiterleitungen.',
		'track'  => 'agentur_to_technical_seo_offer',
	],
	[
		'key'    => 'tracking_setup',
		'label'  => 'Messung',
		'title'  => 'Conversion-Tracking einrichten lassen',
		'detail' => 'Woher jede Anfrage kommt. GA4 und Tag Manager.',
		'track'  => 'agentur_to_tracking_offer',
	],
	[
		'key'    => 'conversion',
		'label'  => 'Wirkung',
		'title'  => 'Conversion-Optimierung für B2B',
		'detail' => 'Besucher sind da. Passende Anfragen fehlen.',
		'track'  => 'agentur_to_conversion_offer',
	],
	[
		'key'    => 'maintenance',
		'label'  => 'Betrieb',
		'title'  => 'WordPress-Wartung mit Anfrage-Test',
		'detail' => 'Jeden Monat geprüft: Kommen Anfragen an?',
		'track'  => 'agentur_to_maintenance_offer',
	],
	[
		'url'    => home_url( '/wordpress-agentur-hannover/#woocommerce' ),
		'label'  => 'Bestehender Shop',
		'title'  => 'WooCommerce-Shop optimieren',
		'detail' => 'Tracking, Checkout-Conversion und Wartung bestehender Shops.',
		'track'  => 'agentur_to_woocommerce_scope',
	],
];

$comparison = [
	[ 'Wenn die falschen Anfragen kommen', 'Kampagnen- und Webteam stimmen sich ab', 'dieselbe Person prüft Anzeige, Seite und Formular', true ],
	[ 'Erfahrung hinter der Umsetzung', 'je nach Team', 'eigene Kampagnen und B2B-Vertrieb', true ],
	[ 'Entscheidungsweg', 'Projektleitung und Fachteam getrennt', 'Entscheidung und Umsetzung in einem Gespräch', true ],
	[ 'WordPress, SEO, Tracking, CRO', 'hängt an Übergaben', 'ein gemeinsamer technischer Kontext', true ],
	[ 'Viele Rollen gleichzeitig', 'stark mit parallelen Teams', 'bewusst begrenzter Umfang', false ],
	[ 'Vertretung, SLA, 24/7', 'feste Vertretung möglich', 'keine 24/7-Bereitschaft, keine Vertretung', false ],
	[ 'Typischer Fit', 'großer Rollout, Ausschreibung, mehrere Gewerke', 'B2B-Website, Relaunch, Landingpage, Weiterentwicklung', true ],
];

$portrait_base   = content_url( '/uploads/2026/12/hasim-uener-portrait-4faf1a39' );
$portrait_src    = $portrait_base . '-768x960.jpg';
$portrait_srcset = $portrait_src . ' 768w, ' . $portrait_base . '-819x1024.jpg 819w';
$stations        = [ 'Anzeige', 'Website', 'Formular', 'Messung', 'Rückruf' ];
$handoffs        = [ 'Kampagne', 'Webentwicklung', 'Tracking', 'Vertrieb' ];
$places          = [ 'Pattensen', 'Hannover', 'Hildesheim', 'Braunschweig', 'Wolfsburg', 'Celle' ];

get_header();
?>

<div class="site-main doku agentur-decision" data-motion-page data-track-page="wordpress_agentur_hannover_decision">
	<header id="hero" class="agentur-hero" data-track-section="agentur_hero">
		<div class="agentur-breite">
			<div class="agentur-hero-text">
				<p class="agentur-label">WordPress Agentur Hannover · Entwicklung und Performance Marketing in einer Hand</p>
				<h1><span>WordPress Agentur Hannover.</span> Website, Kampagne und Anfrage aus einer Hand.</h1>
				<p class="aufriss">Ich entwickle Ihre WordPress-Website selbst. Vorher habe ich Werbekampagnen gesteuert und acht Jahre im B2B-Vertrieb verkauft. Deshalb plane ich die Seite nicht bis zum Absenden des Formulars, sondern bis zu der Anfrage, mit der Ihr Vertrieb arbeiten kann.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_hero_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
					<a class="tun still" href="<?php echo esc_url( $website_url . '#angebot' ); ?>" data-track-action="cta_agentur_hero_website" data-track-category="navigation">Umfang und Preis Ihrer Website berechnen</a>
				</div>
				<p class="agentur-metazeile"><?php echo esc_html( $response ); ?> · Pattensen bei Hannover · DACH-weit</p>
			</div>

			<figure class="agentur-portrait">
				<img src="<?php echo esc_url( $portrait_src ); ?>"
					srcset="<?php echo esc_attr( $portrait_srcset ); ?>"
					sizes="(max-width: 460px) calc(100vw - 2.5rem), (max-width: 1000px) 420px, 430px"
					width="768" height="960" alt="Haşim Üner, WordPress-Entwickler aus Pattensen bei Hannover"
					fetchpriority="high" decoding="async">
				<figcaption><span>Haşim Üner</span><span>Entwickelt selbst</span></figcaption>
			</figure>

			<a class="agentur-proofline" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_hero_case" data-track-category="proof">
				<strong>−<?php echo esc_html( (string) HU_E3_CPL_REDUCTION_PERCENT ); ?> %</strong>
				<span>Kosten pro qualifizierter Anfrage · Landingpages, Formulare und Kampagnen für einen mittelständischen PV-Betrieb, mit Rückmeldung aus dem CRM an die Werbekonten</span>
				<span class="agentur-label">Fall ansehen <span aria-hidden="true">→</span></span>
			</a>
		</div>
	</header>

	<section id="belege" aria-labelledby="belege-titel" data-track-section="agentur_proof">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile auf">
				<div>
					<p class="agentur-label">01 · Beleg</p>
					<h2 id="belege-titel">Ein Ansprechpartner, der auch die Kampagne versteht.</h2>
				</div>
				<p>Fehlen passende Anfragen, liegt die Ursache selten nur in der Anzeige oder nur auf der Website. Meist liegt sie dazwischen: bei der Erwartung, die eine Anzeige weckt, einer Information, die auf der Seite fehlt, oder einem Formular, das die falschen Fragen stellt. Diese Strecke prüfe und baue ich als eine Person.</p>
			</div>

			<figure class="agentur-strecke auf" aria-label="Von der Anzeige bis zum Rückruf. Häufig gibt es Übergaben zwischen Kampagne, Webentwicklung, Tracking und Vertrieb. Hier betreut Haşim Üner die Strecke mit Ihrem Vertrieb.">
				<?php foreach ( [ 'Häufig', 'Hier' ] as $row_label ) : ?>
					<?php $direct = 'Hier' === $row_label; ?>
					<div class="agentur-strecke-reihe<?php echo $direct ? ' agentur-strecke-direkt' : ''; ?>">
						<span class="agentur-label"><?php echo esc_html( $row_label ); ?></span>
						<div>
							<ol class="agentur-stationen" aria-label="Stationen bis zum Rückruf">
								<?php foreach ( $stations as $station ) : ?>
									<li><?php echo esc_html( $station ); ?></li>
								<?php endforeach; ?>
							</ol>
							<div class="agentur-klammern" aria-hidden="true">
								<?php if ( $direct ) : ?>
									<span class="agentur-klammer agentur-klammer-durchgehend">Haşim Üner · mit Ihrem Vertrieb</span>
								<?php else : ?>
									<?php foreach ( $handoffs as $handoff ) : ?>
										<span class="agentur-klammer"><?php echo esc_html( $handoff ); ?></span>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</figure>

			<div class="agentur-projektphasen">
				<h3 id="projektphasen-titel" class="agentur-phasen-titel">Was das im Projekt heißt</h3>
				<div class="agentur-szenen">
					<div class="agentur-szene auf">
						<p class="agentur-label">Im ersten Gespräch</p>
						<h4>Welche Anfragen sind wertvoll?</h4>
						<p>Wir klären, welche Anfragen für Ihr Unternehmen wertvoll sind. Davon hängen Seitenaufbau und Formular ab.</p>
					</div>
					<div class="agentur-szene auf">
						<p class="agentur-label">Beim Bau</p>
						<h4>Das Formular fragt, was der Vertrieb braucht.</h4>
						<p>Das Formular fragt ab, was Ihr Vertrieb für den ersten Rückruf braucht. Die Messung zeigt, woher jede Anfrage kommt.</p>
					</div>
					<div class="agentur-szene auf">
						<p class="agentur-label">Im Betrieb</p>
						<h4>Änderung ohne Ticket.</h4>
						<p>Ich sehe mir mit Ihrem Vertrieb konkrete Anfragen an und ändere Anzeige, Seite oder Formular selbst. Ohne Ticket zwischen zwei Teams.</p>
					</div>
				</div>
			</div>

			<div class="agentur-fall agentur-dunkel auf">
				<div class="agentur-fall-zahl">
					<p class="agentur-label">Dokumentierter Fall</p>
					<strong>−<?php echo esc_html( (string) HU_E3_CPL_REDUCTION_PERCENT ); ?><sup>%</sup></strong>
					<p class="agentur-metazeile">Kosten pro qualifizierter Anfrage</p>
				</div>
				<div class="agentur-fall-text">
					<h3>Vom Portal-Einkauf zu eigenen Anfragen.</h3>
					<p>Für einen mittelständischen PV-Installationsbetrieb habe ich Landingpages, Vorqualifizierung, Tracking und Kampagnen gebaut. Qualifizierte Anfragen liefen aus dem CRM zurück an die Werbekonten.</p>
					<a class="agentur-textlink" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_proof_case" data-track-category="proof">Methodik und Zahlen <span aria-hidden="true">→</span></a>
					<p class="agentur-metazeile">Keine Erfolgszusage für Ihr Projekt.</p>
				</div>
			</div>

			<div class="beleg-links">
				<?php foreach ( $projects as $project ) : ?>
					<a class="beleg-link" href="<?php echo esc_url( $project['url'] ); ?>" data-track-action="<?php echo esc_attr( $project['track'] ); ?>" data-track-category="proof">
						<span class="agentur-label"><?php echo esc_html( $project['kind'] ); ?></span>
						<strong><?php echo esc_html( $project['name'] ); ?></strong>
						<span><?php echo esc_html( $project['detail'] ); ?></span>
					</a>
				<?php endforeach; ?>
				<a class="beleg-link" href="<?php echo esc_url( $references_url ); ?>" data-track-action="agentur_proof_references" data-track-category="proof">
					<span class="agentur-label">Öffentlich prüfbar</span>
					<strong>Alle Projekte</strong>
					<span>Mit meinem Beitrag je Projekt. Reale URLs statt Logo-Wand.</span>
				</a>
				<a class="beleg-link" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_proof_case" data-track-category="proof">
					<span class="agentur-label">Dokumentierter Fall</span>
					<strong>Methodik und Zahlen</strong>
					<span>Die −<?php echo esc_html( (string) HU_E3_CPL_REDUCTION_PERCENT ); ?> % im Zusammenhang.</span>
				</a>
			</div>
		</div>
	</section>

	<section id="vergleich" class="agentur-dunkel" aria-labelledby="vergleich-titel" data-track-section="agentur_comparison">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile auf">
				<div>
					<p class="agentur-label">02 · Größere Agentur oder direkt</p>
					<h2 id="vergleich-titel">Nicht das Etikett entscheidet. Ihr Projekt entscheidet.</h2>
				</div>
				<p>Jede Übergabe kostet Kontext. Manche Projekte brauchen trotzdem ein großes Team. So sehen Sie, welches Modell Ihr Risiko senkt.</p>
			</div>

			<table class="agentur-tabelle auf" role="table" aria-labelledby="vergleich-titel">
				<thead role="rowgroup">
					<tr role="row">
						<th scope="col" role="columnheader">Anforderung</th>
						<th scope="col" role="columnheader">Größere Agentur</th>
						<th scope="col" role="columnheader">Direkt mit Haşim Üner</th>
					</tr>
				</thead>
				<tbody role="rowgroup">
					<?php foreach ( $comparison as [ $requirement, $agency, $direct_service, $emphasized ] ) : ?>
						<tr role="row">
							<th scope="row" role="rowheader"><?php echo esc_html( $requirement ); ?></th>
							<td role="cell" data-k="Größere Agentur"><?php echo esc_html( $agency ); ?></td>
							<td role="cell" data-k="Direkt">
								<?php if ( $emphasized ) : ?>
									<strong><?php echo esc_html( $direct_service ); ?></strong>
								<?php else : ?>
									<?php echo esc_html( $direct_service ); ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<div class="agentur-vergleich-grenze auf">
				<p class="agentur-label">Nicht passend</p>
				<div>
					<p>Große Shops, reine Design-Relaunches, 24/7-Bereitschaft, mehrere volle Teams parallel. Dafür ist eine größere Agentur die bessere Wahl.</p>
					<a class="agentur-textlink" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-track-action="cta_vergleich_direkt" data-track-category="navigation">Wie die direkte Zusammenarbeit im Detail abläuft <span aria-hidden="true">→</span></a>
				</div>
			</div>
		</div>
	</section>

	<section id="zusammenarbeit" aria-labelledby="zusammenarbeit-titel" data-track-section="agentur_collaboration">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile auf">
				<div>
					<p class="agentur-label">03 · Leistungen</p>
					<h2 id="zusammenarbeit-titel">Was ich für Unternehmen in Hannover baue.</h2>
				</div>
				<p>Wählen Sie die passende Ausgangslage. Details stehen beim jeweiligen Angebot.</p>
			</div>

			<nav aria-label="Leistungen">
				<ul class="agentur-index auf">
					<?php foreach ( $services as $service ) : ?>
						<li>
							<a href="<?php echo esc_url( $service['url'] ?? hu_get_commercial_route( $service['key'] ) ); ?>" data-track-action="<?php echo esc_attr( $service['track'] ); ?>" data-track-category="internal_link">
								<span class="agentur-label"><?php echo esc_html( $service['label'] ); ?></span>
								<strong><?php echo esc_html( $service['title'] ); ?></strong>
								<span><?php echo esc_html( $service['detail'] ); ?></span>
								<span class="agentur-index-pfeil" aria-hidden="true">→</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="ausgang">
				<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_collaboration_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section id="woocommerce" aria-labelledby="woocommerce-titel" data-track-section="agentur_woocommerce">
		<div class="agentur-breite agentur-shop">
			<div class="auf">
				<p class="agentur-label">04 · Arbeit am Bestand</p>
				<h2 id="woocommerce-titel">Bestehende WooCommerce-Shops weiterentwickeln.</h2>
				<p>Ihr Shop läuft bereits. Ich prüfe, ob Käufe korrekt gemessen werden, behebe technische Hürden in Warenkorb und Checkout und übernehme die Wartung. Änderungen werden vor dem Livegang auf Staging geprüft.</p>
				<p class="agentur-shop-grenze">Den Umfang klären wir anhand Ihres bestehenden Shops, seiner Plugins und Schnittstellen. Sie planen einen neuen Shop? Hier finden Sie mein Angebot für <a class="satzlink" href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/#neubau' ) ); ?>" data-track-action="agentur_to_woocommerce_new" data-track-category="internal_link">WooCommerce-Neubau und Relaunch</a>.</p>
				<div class="ausgang">
					<a class="tun still" href="<?php echo esc_url( $shop_contact_url ); ?>" data-track-action="cta_agentur_woocommerce_project" data-track-category="lead_gen">Bestehenden Shop prüfen lassen <span class="pf" aria-hidden="true">→</span></a>
				</div>
			</div>
			<ul class="agentur-pruefliste auf" aria-label="Was ich am Shop prüfe">
				<li>Werden Käufe korrekt gemessen?</li>
				<li>Wo hakt es in Warenkorb und Checkout?</li>
				<li>Änderungen zuerst auf Staging</li>
				<li>Wartung nach dem Livegang</li>
			</ul>
		</div>
	</section>

	<section id="hannover" aria-labelledby="hannover-titel" data-track-section="agentur_local">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile auf">
				<div>
					<p class="agentur-label">05 · Lokal erreichbar</p>
					<h2 id="hannover-titel">Vor Ort, wenn es hilft. Remote, wenn es reicht.</h2>
				</div>
				<p>Sitz in Pattensen bei Hannover. Workshops und Reviews vor Ort nach Vereinbarung, auch in Hildesheim, Braunschweig, Wolfsburg und Celle. Entwicklung, Tracking und Abstimmung laufen remote, im ganzen DACH-Raum.</p>
			</div>

			<p class="agentur-orte auf" role="group" aria-label="Vor Ort in <?php echo esc_attr( implode( ', ', $places ) ); ?>">
				<?php foreach ( $places as $index => $place ) : ?>
					<?php if ( $index > 0 ) : ?>
						<span class="agentur-ort-trenner" aria-hidden="true">·</span>
					<?php endif; ?>
					<span class="agentur-ort"><?php echo esc_html( $place ); ?></span>
				<?php endforeach; ?>
			</p>

			<dl class="agentur-ort-fakten auf">
				<div><dt class="agentur-label">Sitz</dt><dd>Pattensen bei Hannover</dd></div>
				<div><dt class="agentur-label">Vor Ort</dt><dd>Region Hannover und Niedersachsen</dd></div>
				<div><dt class="agentur-label">Remote</dt><dd>Deutschland, Österreich, Schweiz</dd></div>
			</dl>
		</div>
	</section>

	<section id="faq" aria-labelledby="faq-titel" data-track-section="agentur_faq">
		<div class="agentur-breite agentur-faq">
			<div class="agentur-faq-kopf">
				<p class="agentur-label">06 · Vor der Entscheidung</p>
				<h2 id="faq-titel">Fragen zur WordPress Agentur in Hannover.</h2>
				<p>Ihre Frage fehlt? Sie bekommen eine Antwort <?php echo esc_html( hu_response_promise( 'value' ) ); ?>.</p>
			</div>

			<?php if ( ! empty( $faqs ) ) : ?>
				<?php // name= öffnet immer nur eine Antwort; data-faq-group ist der JS-Rückfall in nexus-core.js. ?>
				<div class="agentur-fragen auf" data-faq-group>
					<?php foreach ( $faqs as $index => $item ) : ?>
						<?php
						$question = isset( $item['question'] ) ? (string) $item['question'] : '';
						$answer   = isset( $item['answer'] ) ? (string) $item['answer'] : '';
						if ( '' === $question || '' === $answer ) {
							continue;
						}
						$link         = $item['link'] ?? null;
						$answer_parts = $link ? explode( $link['label'], $answer, 2 ) : [];
						?>
						<details name="agentur-faq">
							<summary data-track-action="agentur_faq_open" data-track-label="<?php echo esc_attr( (string) ( $index + 1 ) ); ?>" data-track-category="engagement" data-track-section="agentur_faq"><?php echo esc_html( $question ); ?><span aria-hidden="true">+</span></summary>
							<p class="antwort"><?php
								if ( 2 === count( $answer_parts ) ) {
									echo esc_html( $answer_parts[0] );
									?><a class="satzlink" href="<?php echo esc_url( $link['url'] ); ?>" data-track-action="cta_faq_performance" data-track-category="navigation"><?php echo esc_html( $link['label'] ); ?></a><?php
									echo esc_html( $answer_parts[1] );
								} else {
									echo esc_html( $answer );
								}
							?></p>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="anfrage" class="agentur-dunkel" aria-labelledby="anfrage-titel" data-track-section="agentur_final_cta">
		<div class="agentur-breite agentur-abschluss">
			<img class="auf" src="<?php echo esc_url( $portrait_src ); ?>" width="768" height="960" loading="lazy" decoding="async" alt="">
			<div class="auf">
				<p class="agentur-label">Nächster Schritt</p>
				<h2 id="anfrage-titel">Nicht die größte Struktur gewinnt. Die passende.</h2>
				<p>Drei Angaben reichen: Website, Ziel, Engpass. Sie bekommen eine klare Einordnung. Auch ein Nein, wenn ein größeres Team besser passt.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_final_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
				</div>
				<p class="agentur-metazeile">Ausgang: Umfang, passende Angebotsseite oder ein klares Nein. Kein Pflicht-Relaunch.  <?php echo esc_html( $response ); ?></p>
			</div>
		</div>
	</section>
</div>
<?php
get_footer();
