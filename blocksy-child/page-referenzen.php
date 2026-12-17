<?php
/**
 * Template Name: WordPress-Referenzen
 * Description: Kompakte Projektfälle mit eigenem Beitrag und öffentlichem Beleg.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$projects = hu_reference_case_projects();
$domdar   = hu_domdar_profile();
$routes   = hu_get_commercial_route_map();
$img_url  = get_stylesheet_directory_uri() . '/assets/img/';

get_header();
?>
<div class="doku referenzen" id="references-content" data-track-page="references">
	<header class="referenzen-intro">
		<div class="blatt kopfteil">
			<div class="referenzen-titel">
				<p class="gegenstand">WordPress-Referenzen</p>
				<h1>Ausgewählte<br><em>Projekte.</em></h1>
				<p class="aufriss">Bei E3 New Energy geht es um den Weg zum Angebot, bei Civaka Azad um die Suche im Archiv. Bei Domdar stand ich selbst hinter der Ladentheke.</p>
			</div>
			<div class="referenzen-mappe" aria-hidden="true">
				<?php foreach ( $projects as $index => $project ) : ?>
					<div class="referenzen-abzug">
						<img src="<?php echo esc_url( $img_url . $project['screenshot'] ); ?>" width="960" height="600" alt="" decoding="async">
						<span><?php echo esc_html( sprintf( 'Nr. %02d', $index + 1 ) ); ?></span>
					</div>
				<?php endforeach; ?>
				<svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="9" focusable="false">
					<path d="M50 0v100M0 50h100M25 6.7l50 86.6M6.7 25l86.6 50M6.7 75l86.6-50M25 93.3l50-86.6"/>
				</svg>
			</div>
			<nav class="referenzen-index" aria-label="Projekte auf dieser Seite">
				<?php foreach ( $projects as $index => $project ) : ?>
					<a href="#<?php echo esc_attr( $project['id'] ); ?>" data-track-action="references_open_<?php echo esc_attr( $project['id'] ); ?>" data-track-category="navigation" data-track-section="references_intro">
						<span class="mono" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						<strong><?php echo esc_html( $project['name'] ); ?></strong>
						<span class="referenzen-rolle"><?php echo esc_html( $project['role'] ); ?></span>
						<span aria-hidden="true">↓</span>
					</a>
				<?php endforeach; ?>
				<a href="#eigener-shop" data-track-action="references_open_shop" data-track-category="navigation" data-track-section="references_intro">
					<span class="mono" aria-hidden="true">03</span>
					<strong>Domdar</strong>
					<span class="referenzen-rolle">Shopify</span>
					<span aria-hidden="true">↓</span>
				</a>
			</nav>
		</div>
	</header>

	<?php foreach ( $projects as $index => $project ) : ?>
		<section class="referenzen-fall" id="<?php echo esc_attr( $project['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $project['id'] ); ?>-title" data-track-section="reference_<?php echo esc_attr( $project['id'] ); ?>">
			<div class="blatt referenzen-projekt">
				<header>
					<p class="gegenstand"><?php echo esc_html( sprintf( '%02d / %s', $index + 1, $project['role'] ) ); ?></p>
					<h2 class="kopf" id="<?php echo esc_attr( $project['id'] ); ?>-title"><?php echo esc_html( $project['name'] ); ?></h2>
				</header>
				<figure class="referenzen-bild">
					<div class="referenzen-rahmen">
						<img src="<?php echo esc_url( $img_url . $project['screenshot'] ); ?>" alt="<?php echo esc_attr( $project['alt'] ); ?>" width="960" height="600" loading="lazy" decoding="async">
						<button type="button" popovertarget="ansicht-<?php echo esc_attr( $project['id'] ); ?>"><span aria-hidden="true">⤢</span> Ansicht vergrößern</button>
					</div>
					<div class="referenzen-zoom" role="group" aria-label="<?php echo esc_attr( $project['name'] ); ?>" id="ansicht-<?php echo esc_attr( $project['id'] ); ?>" popover>
						<button type="button" popovertarget="ansicht-<?php echo esc_attr( $project['id'] ); ?>" popovertargetaction="hide">Schließen ×</button>
						<div class="referenzen-ausschnitt" tabindex="0" role="region" aria-label="Website-Ansicht, auf kleinen Bildschirmen horizontal scrollbar">
							<img src="<?php echo esc_url( $img_url . $project['screenshot'] ); ?>" alt="<?php echo esc_attr( $project['alt'] ); ?>" width="960" height="600" loading="lazy" decoding="async">
						</div>
					</div>
					<figcaption><?php echo esc_html( $project['limit'] ); ?></figcaption>
				</figure>
				<div class="referenzen-copy">
					<h3><?php echo esc_html( $project['title'] ); ?></h3>
					<p><?php echo esc_html( $project['context'] ); ?></p>
					<h4>Mein Beitrag</h4>
					<ul>
						<?php foreach ( $project['work'] as $work ) : ?>
							<li><?php echo esc_html( $work ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( 'e3-new-energy' === $project['id'] ) : ?>
						<p><a class="satzlink" href="<?php echo esc_url( home_url( '/webdesign-hannover/#arbeiten' ) ); ?>" data-track-action="references_e3_webdesign" data-track-category="proof" data-track-section="reference_e3-new-energy">So führt die E3-Website zum Anfrageformular</a></p>
					<?php endif; ?>
					<a class="textlink" href="<?php echo esc_url( $project['url'] ); ?>" target="_blank" rel="noopener noreferrer" data-track-action="references_visit_<?php echo esc_attr( $project['id'] ); ?>" data-track-category="trust" data-track-section="reference_<?php echo esc_attr( $project['id'] ); ?>">Website ansehen <span aria-hidden="true">↗</span><span class="nur-vorlesen"> (<?php echo esc_html( $project['name'] ); ?>, öffnet in neuem Tab)</span></a>
				</div>
			</div>
		</section>
	<?php endforeach; ?>

	<section id="eigener-shop" class="referenzen-shop" aria-labelledby="shop-title" data-track-section="reference_shop">
		<div class="blatt">
			<div>
				<p class="gegenstand">03 / Eigenprojekt · Shopify</p>
				<h2 class="kopf leise" id="shop-title">Domdar. Vom einzelnen Glas zum Set.</h2>
				<p>In meinem früheren Shop verkaufte ich nachhaltige Haushaltsartikel. Bei den Vorratsgläsern aus Borosilikatglas sollten Käufer schon auf der Produktseite erkennen, wie der Bambus- oder Korkverschluss sitzt.</p>
				<p>Ich überarbeitete Bilder und Texte, stellte Sets zusammen und vereinfachte die Kasse. Auch SEO, Anzeigen, E-Mail-Marketing, Rabattaktionen und Server-Side-Tracking lagen bei mir.</p>
				<a class="textlink" href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/#strecke' ) ); ?>" data-track-action="references_shop_demo" data-track-category="proof" data-track-section="reference_shop">So prüfe ich den Kaufweg in WooCommerce <span aria-hidden="true">→</span></a>
			</div>
			<div>
				<?php get_template_part( 'template-parts/domdar' ); ?>
				<a class="textlink" href="<?php echo esc_url( $domdar['instagram'] ); ?>" data-track-action="references_domdar_instagram" data-track-category="proof" data-track-section="reference_shop">Neue Bildentwürfe · Domdar auf Instagram ↗</a>
			</div>
			<dl>
				<?php foreach ( hu_own_shop_results() as $metric => $values ) : ?>
					<div>
						<dt><?php echo esc_html( $metric ); ?></dt>
						<dd><span class="nur-vorlesen">Vorher </span><?php echo esc_html( $values[0] ); ?> <span aria-hidden="true">→</span> <span class="nur-vorlesen">Nachher </span><strong><?php echo esc_html( $values[1] ); ?></strong></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<p class="referenzen-hinweis"><?php echo esc_html( $domdar['note'] ); ?></p>
		</div>
	</section>

	<section class="referenzen-agentur" aria-labelledby="agentur-title">
		<div class="blatt">
			<div>
				<p class="gegenstand">Für Agenturen</p>
				<h2 class="kopf leise" id="agentur-title">White-Label-Projekte</h2>
			</div>
			<div>
				<p>Für Agenturen setze ich WooCommerce-Produktseiten und B2B-Landingpages unter ihrem Namen um. Zur Übergabe gehört je nach Auftrag ein Testkauf oder eine Testanfrage bis ins CRM. Kundennamen und Screenshots zeige ich nur mit Freigabe.</p>
				<a class="textlink" href="<?php echo esc_url( $routes['whitelabel'] ); ?>" data-track-action="references_agency_collaboration" data-track-category="navigation" data-track-section="references_agency">So arbeite ich mit Agenturen <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section id="zusammenarbeit" class="tafel" aria-labelledby="zusammenarbeit-title">
		<div class="blatt referenzen-abschluss">
			<img src="<?php echo esc_url( $img_url . 'hasim-freelancer-portrait-480x600.webp' ); ?>" alt="Haşim Üner" width="480" height="600" loading="lazy" decoding="async">
			<div>
				<p class="gegenstand">Haşim Üner · Zusammenarbeit</p>
				<h2 class="kopf" id="zusammenarbeit-title">Was soll Ihre Website als Nächstes können?</h2>
				<p class="vorspann">Was funktioniert heute schon gut und wo kommen Ihre Besucher nicht weiter? Ein paar Sätze genügen. Bei einem <a class="satzlink" href="<?php echo esc_url( $routes['agentur_local'] . '#hannover' ); ?>" data-track-action="references_local_wordpress" data-track-category="navigation" data-track-section="references_close">WordPress-Projekt in der Region Hannover</a> können wir den Umfang auch vor Ort klären.</p>
			</div>
			<div class="referenzen-aktionen">
				<a class="tun" href="<?php echo esc_url( $routes['project_request'] ); ?>" data-track-action="references_request_project" data-track-category="lead_gen" data-track-section="references_close">Projekt beschreiben <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>
</div>
<?php get_footer(); ?>
